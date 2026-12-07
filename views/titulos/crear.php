<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$editoriales = $tituloModel->getEditoriales();
$tipos       = $tituloModel->getTipos();

$datos   = ['contrato' => '1', 'fecha_pub' => date('Y-m-d')];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos   = $_POST;
    $errores = $tituloModel->validar($_POST, true);

    if (!$errores) {
        try {
            $tituloModel->create($_POST);
            flash('success', 'Título creado correctamente.');
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $errores[] = 'No se pudo guardar el título. Inténtalo de nuevo.';
        }
    }
}

$base          = '../../';
$pageTitle     = 'Nuevo título';
$active        = 'titulos';
$esNuevo       = true;
$etiquetaBoton = 'Guardar título';
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
