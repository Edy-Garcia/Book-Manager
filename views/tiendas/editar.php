<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = (string)($_GET['id'] ?? '');
$tienda = $id !== '' ? $tiendaModel->getById($id) : null;

if ($tienda === null) {
    flash('warning', 'La tienda solicitada no existe.');
    header('Location: index.php');
    exit;
}

$datos   = $tienda;   // formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos   = $_POST;
    $datos['id_tienda'] = $id;
    $errores = $tiendaModel->validar($datos, false);

    if (!$errores) {
        try {
            $tiendaModel->update($id, $datos);
            flash('success', 'Tienda actualizada correctamente.');
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $errores[] = 'No se pudo actualizar la tienda. Inténtalo de nuevo.';
        }
    }
}

$base          = '../../';
$pageTitle     = 'Editar tienda';
$active        = 'tiendas';
$esNuevo       = false;
$etiquetaBoton = 'Guardar cambios';
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
