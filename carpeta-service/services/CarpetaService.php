<?php
declare(strict_types=1);

require_once __DIR__ . '/../repositories/CarpetaRepository.php';

final class CarpetaService
{
    private const ESTADOS = ['ARCHIVO_CENTRAL', 'PRESTADA', 'DESARCHIVADA'];

    private CarpetaRepository $repository;

    public function __construct()
    {
        $this->repository = new CarpetaRepository();
    }

    public function list(array $filters): array
    {
        return $this->repository->all($filters);
    }

    public function find(int $id): array
    {
        $carpeta = $this->repository->findById($id);
        if (!$carpeta) {
            throw new InvalidArgumentException('La carpeta fiscal no existe');
        }

        return $carpeta;
    }

    public function findByNumero(string $numero): array
    {
        $carpeta = $this->repository->findByNumero(trim($numero));
        if (!$carpeta) {
            throw new InvalidArgumentException('No se encontro una carpeta fiscal con ese numero');
        }

        return $carpeta;
    }

    public function create(array $input): array
    {
        $data = $this->normalize($input);

        if ($this->repository->findByNumero($data['numero_carpeta_fiscal'])) {
            throw new InvalidArgumentException('No se puede registrar una carpeta duplicada');
        }

        $this->validateCatalogos($data);

        return $this->repository->transaction(function () use ($data) {
            $id = $this->repository->create($data);
            $this->repository->registerMovimiento(
                $id,
                'REGISTRO',
                null,
                'ARCHIVO_CENTRAL',
                'Registro inicial de carpeta fiscal ' . $data['numero_carpeta_fiscal'],
                $data['usuario_responsable'] ?? 'Archivo Central'
            );

            return $this->repository->findById($id);
        });
    }

    public function update(int $id, array $input): array
    {
        $current = $this->find($id);
        $data = $this->normalize($input);
        $duplicated = $this->repository->findByNumero($data['numero_carpeta_fiscal']);

        if ($duplicated && (int)$duplicated['id'] !== $id) {
            throw new InvalidArgumentException('Ya existe otra carpeta con el numero indicado');
        }

        $this->validateCatalogos($data);

        return $this->repository->transaction(function () use ($id, $data, $current) {
            $this->repository->update($id, $data);
            $this->repository->registerMovimiento(
                $id,
                'ACTUALIZACION',
                $current['estado_archivo'],
                $current['estado_archivo'],
                'Actualizacion de datos de la carpeta fiscal ' . $data['numero_carpeta_fiscal'],
                $data['usuario_responsable'] ?? 'Archivo Central'
            );

            return $this->repository->findById($id);
        });
    }

    public function changeEstado(int $id, array $input): array
    {
        $carpeta = $this->find($id);
        $estadoNuevo = strtoupper(trim((string)($input['estado_archivo'] ?? $input['estado'] ?? '')));

        if (!in_array($estadoNuevo, self::ESTADOS, true)) {
            throw new InvalidArgumentException('Estado de carpeta no valido');
        }

        $tipo = strtoupper(trim((string)($input['tipo_movimiento'] ?? 'ACTUALIZACION')));
        $descripcion = trim((string)($input['descripcion'] ?? 'Cambio de estado de carpeta fiscal'));
        $usuario = trim((string)($input['usuario_responsable'] ?? 'Archivo Central'));

        return $this->repository->transaction(function () use ($id, $carpeta, $estadoNuevo, $tipo, $descripcion, $usuario) {
            $this->repository->updateEstado($id, $estadoNuevo);
            $this->repository->registerMovimiento(
                $id,
                $tipo,
                $carpeta['estado_archivo'],
                $estadoNuevo,
                $descripcion,
                $usuario
            );

            return $this->repository->findById($id);
        });
    }

    public function disponibilidadPrestamo(int $id): array
    {
        $carpeta = $this->find($id);
        $disponible = $carpeta['estado_archivo'] === 'ARCHIVO_CENTRAL';

        return [
            'disponible' => $disponible,
            'estado_actual' => $carpeta['estado_archivo'],
            'mensaje' => $disponible ? 'La carpeta esta disponible para prestamo' : 'Solo se puede prestar una carpeta en Archivo Central',
            'carpeta' => $carpeta,
        ];
    }

    public function disponibilidadDesarchivamiento(int $id): array
    {
        $carpeta = $this->find($id);
        $disponible = $carpeta['estado_archivo'] === 'ARCHIVO_CENTRAL';

        return [
            'disponible' => $disponible,
            'estado_actual' => $carpeta['estado_archivo'],
            'mensaje' => $disponible ? 'La carpeta esta disponible para desarchivamiento' : 'Solo se puede desarchivar una carpeta en Archivo Central',
            'carpeta' => $carpeta,
        ];
    }

    private function normalize(array $input): array
    {
        $data = [
            'numero_carpeta_fiscal' => trim((string)($input['numero_carpeta_fiscal'] ?? '')),
            'imputado' => trim((string)($input['imputado'] ?? '')),
            'agraviado' => trim((string)($input['agraviado'] ?? '')),
            'delito' => trim((string)($input['delito'] ?? '')),
            'fiscalia_id' => (int)($input['fiscalia_id'] ?? 0),
            'despacho_id' => (int)($input['despacho_id'] ?? 0),
            'fiscal_responsable' => trim((string)($input['fiscal_responsable'] ?? '')),
            'folios' => (int)($input['folios'] ?? 0),
            'estado_documental' => trim((string)($input['estado_documental'] ?? '')),
            'correo_electronico' => trim((string)($input['correo_electronico'] ?? '')),
            'usuario_responsable' => trim((string)($input['usuario_responsable'] ?? 'Archivo Central')),
        ];

        foreach (['numero_carpeta_fiscal', 'imputado', 'agraviado', 'delito', 'fiscal_responsable', 'estado_documental', 'correo_electronico'] as $field) {
            if ($data[$field] === '') {
                throw new InvalidArgumentException('Todos los campos obligatorios de la carpeta deben completarse');
            }
        }

        if ($data['fiscalia_id'] <= 0 || $data['despacho_id'] <= 0) {
            throw new InvalidArgumentException('Debe seleccionar una fiscalia y un despacho validos');
        }

        if ($data['folios'] < 0) {
            throw new InvalidArgumentException('El numero de folios no puede ser negativo');
        }

        if (!filter_var($data['correo_electronico'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('El correo electronico no tiene un formato valido');
        }

        return $data;
    }

    private function validateCatalogos(array $data): void
    {
        if (!$this->repository->fiscaliaActiva($data['fiscalia_id'])) {
            throw new InvalidArgumentException('No se puede registrar una carpeta con fiscalia inexistente o inactiva');
        }

        if (!$this->repository->despachoActivo($data['despacho_id'])) {
            throw new InvalidArgumentException('No se puede registrar una carpeta con despacho inexistente o inactivo');
        }

        if (!$this->repository->despachoBelongsToFiscalia($data['despacho_id'], $data['fiscalia_id'])) {
            throw new InvalidArgumentException('El despacho seleccionado no pertenece a la fiscalia indicada');
        }
    }
}
