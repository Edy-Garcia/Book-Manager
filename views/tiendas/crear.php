<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$datos   = ['terminos' => 'Net 30', 'pais' => 'USA'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos   = $_POST;
    $errores = $tiendaModel->validar($_POST, true);

    if (!$errores) {
        try {
            $tiendaModel->create($_POST);
            flash('success', 'Tienda creada correctamente.');
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $errores[] = 'No se pudo guardar la tienda. Inténtalo de nuevo.';
        }
    }
}

$base          = '../../';
$pageTitle     = 'Nueva tienda';
$active        = 'tiendas';
$esNuevo       = true;
$etiquetaBoton = 'Guardar tienda';
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
