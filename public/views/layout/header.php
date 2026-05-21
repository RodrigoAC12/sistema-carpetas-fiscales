<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Sistema de Carpetas Fiscales';
$active = $active ?? '';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$appRoot = strstr($scriptName, '/public', true);
$appRoot = $appRoot === false ? '' : $appRoot;
$publicUrl = $appRoot . '/public';
$apiBase = $appRoot . '/api-gateway/index.php';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> | Archivo Central</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= htmlspecialchars($publicUrl) ?>/assets/css/styles.css" rel="stylesheet">
</head>
<body data-page="<?= htmlspecialchars($active) ?>">
<div class="app-layout">
