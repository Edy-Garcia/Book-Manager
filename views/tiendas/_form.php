<?php
/**
 * Formulario compartido por crear.php y editar.php.
 * Variables esperadas: $datos (array), $errores (array), $esNuevo (bool), $etiquetaBoton (string)
 */
$v = fn(string $campo): string => e($datos[$campo] ?? '');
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
            <label class="form-label" for="id_tienda">ID de tienda</label>
            <input type="text" class="form-control" id="id_tienda" name="id_tienda" maxlength="4"
                   value="<?= $v('id_tienda') ?>" <?= $esNuevo ? 'required' : 'readonly' ?>>
        </div>
        <div class="col-md-9">
            <label class="form-label" for="nombre_tienda">Nombre de la tienda</label>
            <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="40"
                   value="<?= $v('nombre_tienda') ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label" for="direcc_tienda">Dirección</label>
            <input type="text" class="form-control" id="direcc_tienda" name="direcc_tienda" maxlength="40"
                   value="<?= $v('direcc_tienda') ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="ciudad">Ciudad</label>
            <input type="text" class="form-control" id="ciudad" name="ciudad" maxlength="15"
                   value="<?= $v('ciudad') ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="estado">Estado</label>
            <input type="text" class="form-control" id="estado" name="estado" maxlength="2"
                   value="<?= $v('estado') ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="pais">País</label>
            <input type="text" class="form-control" id="pais" name="pais" maxlength="3"
                   value="<?= $v('pais') ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="cod_postal">Cód. postal</label>
            <input type="text" class="form-control" id="cod_postal" name="cod_postal" maxlength="5"
                   value="<?= $v('cod_postal') ?>" required>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="terminos">Términos</label>
            <input type="text" class="form-control" id="terminos" name="terminos" maxlength="6"
                   list="lista-terminos" value="<?= $v('terminos') ?>" required>
            <datalist id="lista-terminos">
                <option value="Net 30"><option value="Net 60">
            </datalist>
        </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= e($etiquetaBoton) ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
