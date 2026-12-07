<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$base      = '../../';
$pageTitle = 'Tiendas';
$active    = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Listado de tiendas (<?= count($tiendas) ?>)</span>
        <a href="crear.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nueva tienda</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>C.P.</th>
                    <th>Términos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tiendas as $t): ?>
                <tr>
                    <td><?= e($t['id_tienda']) ?></td>
                    <td class="fw-semibold"><?= e($t['nombre_tienda']) ?></td>
                    <td><?= e($t['direcc_tienda']) ?></td>
                    <td><?= e($t['ciudad']) ?></td>
                    <td><?= e($t['estado']) ?></td>
                    <td><?= e($t['pais']) ?></td>
                    <td><?= e($t['cod_postal']) ?></td>
                    <td><span class="badge text-bg-secondary"><?= e($t['terminos']) ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i> Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$tiendas): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">No hay tiendas registradas.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
