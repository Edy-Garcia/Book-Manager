<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();
$totalTiendas = (new Tienda($db))->contar();
$totalTitulos = (new Titulo($db))->contar();

$base      = './';
$pageTitle = 'Inicio';
$active    = 'inicio';
require __DIR__ . '/includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small fw-bold text-primary">Tiendas registradas</div>
                    <div class="display-6"><?= $totalTiendas ?></div>
                </div>
                <i class="bi bi-shop fs-1 text-secondary"></i>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="views/tiendas/index.php" class="btn btn-sm btn-primary">Administrar tiendas</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card green shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small fw-bold text-success">Títulos en inventario</div>
                    <div class="display-6"><?= $totalTitulos ?></div>
                </div>
                <i class="bi bi-book fs-1 text-secondary"></i>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="views/titulos/index.php" class="btn btn-sm btn-success">Administrar títulos</a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5">Bienvenido a BookManager</h2>
        <p class="mb-0 text-muted">
            Sistema de gestión de librería: administra el inventario de libros (títulos)
            y la red de distribución (tiendas) usando el menú lateral.
        </p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
