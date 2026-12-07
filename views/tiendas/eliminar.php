<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = (string)($_GET['id'] ?? $_POST['id'] ?? '');
$tienda = $id !== '' ? $tiendaModel->getById($id) : null;

if ($tienda === null) {
    flash('warning', 'La tienda solicitada no existe.');
    header('Location: index.php');
    exit;
}

$relacionados = $tiendaModel->contarVentas($id);

// La eliminación solo se ejecuta por POST (nunca por un simple enlace).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $relacionados === 0) {
    try {
        $tiendaModel->delete($id);
        flash('success', 'Tienda eliminada correctamente.');
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        flash('danger', 'No se pudo eliminar la tienda.');
    }
    header('Location: index.php');
    exit;
}

$base      = '../../';
$pageTitle = 'Eliminar tienda';
$active    = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm border-danger">
    <div class="card-header bg-danger text-white">Confirmar eliminación</div>
    <div class="card-body">
        <p>¿Seguro que deseas eliminar la tienda
            <strong><?= e($tienda['nombre_tienda']) ?></strong> (ID <?= e($tienda['id_tienda']) ?>)?</p>

        <?php if ($relacionados > 0): ?>
            <div class="alert alert-warning mb-0">
                No se puede eliminar: la tienda tiene <?= $relacionados ?> registro(s) de ventas asociados.
            </div>
        <?php else: ?>
            <p class="text-muted">Esta acción no se puede deshacer.</p>
            <form method="post" class="d-flex gap-2">
                <input type="hidden" name="id" value="<?= e($id) ?>">
                <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
            </form>
        <?php endif; ?>
    </div>
    <?php if ($relacionados > 0): ?>
        <div class="card-footer bg-white"><a href="index.php" class="btn btn-outline-secondary">Volver</a></div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
