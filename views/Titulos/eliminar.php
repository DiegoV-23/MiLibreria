<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $tituloModel = new Titulo($pdo);
    $tituloModel->eliminar($id);
}

header("Location: titulo.php");
exit;
?>
