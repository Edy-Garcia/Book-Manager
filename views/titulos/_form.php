<?php
/**
 * Formulario compartido por crear.php y editar.php.
 * Variables esperadas: $datos, $errores, $esNuevo, $etiquetaBoton, $editoriales, $tipos
 */
$v = fn(string $campo): string => e($datos[$campo] ?? '');
$fechaValor = e(substr((string)($datos['fecha_pub'] ?? date('Y-m-d')), 0, 10));
$contratoActual = (string)($datos['contrato'] ?? '1');
?>
<?php if ($errores): ?>
    <div class="alert alert-danger">
        <strong>Corrige lo siguiente:</strong>
        <ul class="mb-0">
            <?php foreach ($errores as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="card shadow-sm" novalidate>
    <div class="card-body row g-3">
        <div class="col-md-3">
            <label class="form-label" for="id_titulo">ID del título</label>
            <input type="text" class="form-control" id="id_titulo" name="id_titulo" maxlength="6"
                   value="<?= $v('id_titulo') ?>" <?= $esNuevo ? 'required' : 'readonly' ?>>
        </div>
        <div class="col-md-9">
            <label class="form-label" for="titulo">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo" maxlength="60"
                   value="<?= $v('titulo') ?>" required>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="id_pub">Editorial</label>
            <select class="form-select" id="id_pub" name="id_pub" required>
                <option value="">— Selecciona una editorial —</option>
                <?php foreach ($editoriales as $ed): ?>
                    <option value="<?= e($ed['id_pub']) ?>"
                        <?= (string)($datos['id_pub'] ?? '') === (string)$ed['id_pub'] ? 'selected' : '' ?>>
                        <?= e($ed['nombre_pub']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="tipo">Tipo</label>
            <input type="text" class="form-control" id="tipo" name="tipo" maxlength="15"
                   list="lista-tipos" value="<?= $v('tipo') ?>" required>
            <datalist id="lista-tipos">
                <?php foreach ($tipos as $tp): ?>
                    <option value="<?= e($tp) ?>">
                <?php endforeach; ?>
            </datalist>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="fecha_pub">Fecha de publicación</label>
            <input type="date" class="form-control" id="fecha_pub" name="fecha_pub"
                   value="<?= $fechaValor ?>" required>
        </div>

        <div class="col-md-3">
            <label class="form-label" for="precio">Precio</label>
            <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio"
                   value="<?= $v('precio') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="avance">Avance</label>
            <input type="number" step="0.01" min="0" class="form-control" id="avance" name="avance"
                   value="<?= $v('avance') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="total_ventas">Total de ventas</label>
            <input type="number" step="1" min="0" class="form-control" id="total_ventas" name="total_ventas"
                   value="<?= $v('total_ventas') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="contrato">Contrato</label>
            <select class="form-select" id="contrato" name="contrato">
                <option value="1" <?= $contratoActual === '1' ? 'selected' : '' ?>>Sí</option>
                <option value="0" <?= $contratoActual === '0' ? 'selected' : '' ?>>No</option>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label" for="notas">Notas</label>
            <textarea class="form-control" id="notas" name="notas" rows="3" maxlength="255"><?= $v('notas') ?></textarea>
        </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= e($etiquetaBoton) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
