CREATE DATABASE IF NOT EXISTS sistema_carpetas_fiscales
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sistema_carpetas_fiscales;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS notificaciones;
DROP TABLE IF EXISTS movimientos;
DROP TABLE IF EXISTS desarchivamientos;
DROP TABLE IF EXISTS prestamos;
DROP TABLE IF EXISTS carpetas;
DROP TABLE IF EXISTS despachos;
DROP TABLE IF EXISTS fiscalias;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  correo VARCHAR(160) NOT NULL UNIQUE,
  rol VARCHAR(60) NOT NULL DEFAULT 'ARCHIVO_CENTRAL',
  estado TINYINT(1) NOT NULL DEFAULT 1,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE fiscalias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(30) NOT NULL UNIQUE,
  nombre VARCHAR(160) NOT NULL,
  estado TINYINT(1) NOT NULL DEFAULT 1,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_fiscalias_estado (estado),
  INDEX idx_fiscalias_codigo (codigo)
) ENGINE=InnoDB;

CREATE TABLE despachos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fiscalia_id INT NOT NULL,
  codigo VARCHAR(30) NOT NULL,
  nombre VARCHAR(160) NOT NULL,
  estado TINYINT(1) NOT NULL DEFAULT 1,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_despacho_fiscalia_codigo (fiscalia_id, codigo),
  INDEX idx_despachos_fiscalia (fiscalia_id),
  INDEX idx_despachos_estado (estado),
  CONSTRAINT fk_despachos_fiscalias
    FOREIGN KEY (fiscalia_id) REFERENCES fiscalias(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE carpetas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  numero_carpeta_fiscal VARCHAR(60) NOT NULL UNIQUE,
  imputado VARCHAR(180) NOT NULL,
  agraviado VARCHAR(180) NOT NULL,
  delito VARCHAR(180) NOT NULL,
  fiscalia_id INT NOT NULL,
  despacho_id INT NOT NULL,
  fiscal_responsable VARCHAR(160) NOT NULL,
  folios INT NOT NULL DEFAULT 0,
  estado_documental VARCHAR(120) NOT NULL,
  correo_electronico VARCHAR(180) NOT NULL,
  estado_archivo ENUM('ARCHIVO_CENTRAL','PRESTADA','DESARCHIVADA') NOT NULL DEFAULT 'ARCHIVO_CENTRAL',
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_carpetas_numero (numero_carpeta_fiscal),
  INDEX idx_carpetas_estado_archivo (estado_archivo),
  INDEX idx_carpetas_fiscalia (fiscalia_id),
  INDEX idx_carpetas_despacho (despacho_id),
  CONSTRAINT fk_carpetas_fiscalias
    FOREIGN KEY (fiscalia_id) REFERENCES fiscalias(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT fk_carpetas_despachos
    FOREIGN KEY (despacho_id) REFERENCES despachos(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE prestamos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  carpeta_id INT NOT NULL,
  fiscalia_solicitante_id INT NOT NULL,
  solicitante VARCHAR(160) NOT NULL,
  fecha_prestamo DATE NOT NULL,
  motivo_prestamo TEXT NOT NULL,
  estado_prestamo ENUM('ACTIVO','DEVUELTO','VENCIDO') NOT NULL DEFAULT 'ACTIVO',
  fecha_devolucion DATE NULL,
  observacion_devolucion TEXT NULL,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_prestamos_carpeta_estado (carpeta_id, estado_prestamo),
  INDEX idx_prestamos_estado (estado_prestamo),
  INDEX idx_prestamos_fecha (fecha_prestamo),
  CONSTRAINT fk_prestamos_carpetas
    FOREIGN KEY (carpeta_id) REFERENCES carpetas(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT fk_prestamos_fiscalias
    FOREIGN KEY (fiscalia_solicitante_id) REFERENCES fiscalias(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE desarchivamientos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  carpeta_id INT NOT NULL,
  fecha_desarchivamiento DATE NOT NULL,
  motivo TEXT NOT NULL,
  solicitante VARCHAR(160) NOT NULL,
  observacion TEXT NULL,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_desarchivamientos_carpeta (carpeta_id),
  INDEX idx_desarchivamientos_fecha (fecha_desarchivamiento),
  CONSTRAINT fk_desarchivamientos_carpetas
    FOREIGN KEY (carpeta_id) REFERENCES carpetas(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE movimientos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  carpeta_id INT NOT NULL,
  tipo_movimiento ENUM('REGISTRO','PRESTAMO','DEVOLUCION','DESARCHIVAMIENTO','ACTUALIZACION') NOT NULL,
  fecha_movimiento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  estado_anterior VARCHAR(40) NULL,
  estado_nuevo VARCHAR(40) NOT NULL,
  descripcion TEXT NOT NULL,
  usuario_responsable VARCHAR(160) NOT NULL DEFAULT 'Archivo Central',
  INDEX idx_movimientos_carpeta (carpeta_id),
  INDEX idx_movimientos_tipo (tipo_movimiento),
  INDEX idx_movimientos_fecha (fecha_movimiento),
  CONSTRAINT fk_movimientos_carpetas
    FOREIGN KEY (carpeta_id) REFERENCES carpetas(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE notificaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  prestamo_id INT NOT NULL,
  carpeta_id INT NOT NULL,
  correo_destino VARCHAR(180) NOT NULL,
  tipo_alerta VARCHAR(60) NOT NULL,
  dias_transcurridos INT NOT NULL,
  fecha_envio DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  estado_envio VARCHAR(40) NOT NULL DEFAULT 'SIMULADO',
  UNIQUE KEY uq_notificacion_prestamo_tipo (prestamo_id, tipo_alerta),
  INDEX idx_notificaciones_carpeta (carpeta_id),
  INDEX idx_notificaciones_fecha (fecha_envio),
  CONSTRAINT fk_notificaciones_prestamos
    FOREIGN KEY (prestamo_id) REFERENCES prestamos(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT fk_notificaciones_carpetas
    FOREIGN KEY (carpeta_id) REFERENCES carpetas(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO usuarios (nombre, correo, rol) VALUES
('Administrador Archivo Central', 'archivo.central@mp.gob.pe', 'ADMINISTRADOR');

INSERT INTO fiscalias (codigo, nombre, estado) VALUES
('4FPPC-HYO', '4ta Fiscalia Provincial Penal Corporativa de Huancayo', 1),
('2FPPC-HYO', '2da Fiscalia Provincial Penal Corporativa de Huancayo', 1),
('FAMILIA-HYO', 'Fiscalia Provincial de Familia de Huancayo', 1);

INSERT INTO despachos (fiscalia_id, codigo, nombre, estado) VALUES
(1, '3D', 'Tercer Despacho', 1),
(1, '1D', 'Primer Despacho', 1),
(2, '2D', 'Segundo Despacho', 1),
(3, 'FD-01', 'Despacho Familia 01', 1);

INSERT INTO carpetas (
  numero_carpeta_fiscal, imputado, agraviado, delito, fiscalia_id, despacho_id,
  fiscal_responsable, folios, estado_documental, correo_electronico, estado_archivo, fecha_registro
) VALUES
('12-2026', 'Juan Perez Quispe', 'Rosa Cardenas Lopez', 'Robo simple', 1, 1, 'Milagros Amaya Linares', 200, 'Archivo consentido', 'm.amaya@mp.gob.pe', 'PRESTADA', DATE_SUB(NOW(), INTERVAL 6 DAY)),
('18-2026', 'Carlos Huaman Rojas', 'Empresa Andina SAC', 'Estafa', 1, 2, 'Ana Salazar Vega', 145, 'Archivo definitivo', 'ana.salazar@mp.gob.pe', 'ARCHIVO_CENTRAL', DATE_SUB(NOW(), INTERVAL 2 DAY)),
('25-2026', 'Luis Gomez Poma', 'Maria Torres Diaz', 'Lesiones leves', 2, 3, 'Jorge Medina Soto', 90, 'Archivo consentido', 'j.medina@mp.gob.pe', 'DESARCHIVADA', DATE_SUB(NOW(), INTERVAL 15 DAY)),
('31-2026', 'Pedro Ramos Curi', 'Estado Peruano', 'Peculado', 3, 4, 'Elena Paredes Ramos', 310, 'Archivo provisional', 'e.paredes@mp.gob.pe', 'ARCHIVO_CENTRAL', NOW());

INSERT INTO prestamos (
  carpeta_id, fiscalia_solicitante_id, solicitante, fecha_prestamo,
  motivo_prestamo, estado_prestamo, fecha_devolucion, observacion_devolucion
) VALUES
(1, 1, 'Milagros Amaya Linares', DATE_SUB(CURDATE(), INTERVAL 6 DAY), 'Copia de actuados', 'ACTIVO', NULL, NULL),
(2, 2, 'Jorge Medina Soto', DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'Revision de diligencias', 'DEVUELTO', DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'Devuelto sin observaciones');

INSERT INTO desarchivamientos (
  carpeta_id, fecha_desarchivamiento, motivo, solicitante, observacion
) VALUES
(3, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Reapertura por nueva evidencia', 'Ana Salazar Vega', 'Se remite para tramite fiscal');

INSERT INTO movimientos (
  carpeta_id, tipo_movimiento, estado_anterior, estado_nuevo, descripcion, usuario_responsable, fecha_movimiento
) VALUES
(1, 'REGISTRO', NULL, 'ARCHIVO_CENTRAL', 'Registro inicial de carpeta fiscal 12-2026', 'Archivo Central', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(1, 'PRESTAMO', 'ARCHIVO_CENTRAL', 'PRESTADA', 'Prestamo por copia de actuados', 'Milagros Amaya Linares', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(2, 'REGISTRO', NULL, 'ARCHIVO_CENTRAL', 'Registro inicial de carpeta fiscal 18-2026', 'Archivo Central', DATE_SUB(NOW(), INTERVAL 12 DAY)),
(2, 'PRESTAMO', 'ARCHIVO_CENTRAL', 'PRESTADA', 'Prestamo por revision de diligencias', 'Jorge Medina Soto', DATE_SUB(NOW(), INTERVAL 12 DAY)),
(2, 'DEVOLUCION', 'PRESTADA', 'ARCHIVO_CENTRAL', 'Devolucion registrada: Devuelto sin observaciones', 'Archivo Central', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(3, 'REGISTRO', NULL, 'ARCHIVO_CENTRAL', 'Registro inicial de carpeta fiscal 25-2026', 'Archivo Central', DATE_SUB(NOW(), INTERVAL 15 DAY)),
(3, 'DESARCHIVAMIENTO', 'ARCHIVO_CENTRAL', 'DESARCHIVADA', 'Desarchivamiento por reapertura por nueva evidencia', 'Ana Salazar Vega', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(4, 'REGISTRO', NULL, 'ARCHIVO_CENTRAL', 'Registro inicial de carpeta fiscal 31-2026', 'Archivo Central', NOW());

INSERT INTO notificaciones (
  prestamo_id, carpeta_id, correo_destino, tipo_alerta, dias_transcurridos, estado_envio, fecha_envio
) VALUES
(1, 1, 'm.amaya@mp.gob.pe', 'RECORDATORIO_DIA_5', 5, 'SIMULADO', DATE_SUB(NOW(), INTERVAL 1 DAY));
