<?php
/**
 * Cabecera + menú lateral.
 * Antes de incluirla, cada página define:
 *   $base       -> ruta relativa a la raíz del proyecto ('./' o '../../')
 *   $pageTitle  -> título de la página
 *   $active     -> 'inicio' | 'tiendas' | 'titulos'
 */
require_once __DIR__ . '/helpers.php';

$base      = $base      ?? './';
$pageTitle = $pageTitle ?? 'BookManager';
$active    = $active    ?? 'inicio';
$flash     = tomarFlash();

$menu = [
    'inicio'  => ['Inicio',  $base . 'index.php',                'bi-speedometer2'],
    'tiendas' => ['Tiendas', $base . 'views/tiendas/index.php',  'bi-shop'],
    'titulos' => ['Títulos', $base . 'views/titulos/index.php',  'bi-book'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e($base) ?>assets/css/dashboard.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="d-flex" id="wrapper">

    <!-- Sidebar -->
    <nav id="sidebar" class="bg-dark text-white">
        <a class="sidebar-brand d-flex align-items-center text-white text-decoration-none px-3 py-4" href="<?= e($base) ?>index.php">
            <i class="bi bi-journal-bookmark-fill fs-3 me-2"></i>
            <span class="fs-5 fw-semibold">BookManager</span>
        </a>
        <hr class="my-0 border-secondary">
        <ul class="nav flex-column p-2">
            <?php foreach ($menu as $clave => [$texto, $url, $icono]): ?>
                <li class="nav-item">
                    <a class="nav-link text-white rounded <?= $clave === $active ? 'active-link' : '' ?>"
                       href="<?= e($url) ?>">
                        <i class="bi <?= e($icono) ?> me-2"></i><?= e($texto) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- Contenido -->
    <div id="content" class="flex-grow-1">
        <header class="topbar bg-white border-bottom px-4 py-3">
            <h1 class="h4 mb-0"><?= e($pageTitle) ?></h1>
        </header>
        <main class="p-4">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['tipo']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['mensaje']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>