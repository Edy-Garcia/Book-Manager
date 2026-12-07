<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = (string)($_GET['id'] ?? '');
$titulo = $id !== '' ? $tituloModel->getById($id) : null;

if ($titulo === null) {
    flash('warning', 'El título solicitado no existe.');
    header('Location: index.php');
    exit;
}

$editoriales = $tituloModel->getEditoriales();
$tipos       = $tituloModel->getTipos();

$datos   = $titulo;   // formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $datos['id_titulo'] = $id;
    $errores = $tituloModel->validar($datos, false);

    if (!$errores) {
        try {
            $tituloModel->update($id, $datos);
            flash('success', 'Título actualizado correctamente.');
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $errores[] = 'No se pudo actualizar el título. Inténtalo de nuevo.';
        }
    }
}

$base          = '../../';
$pageTitle     = 'Editar título';
$active        = 'titulos';
$esNuevo       = false;
$etiquetaBoton = 'Guardar cambios';
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
