<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tiendas.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $tiendaModel = new Tienda($pdo);
    $tiendaModel->eliminar($id);
}

header("Location: tienda.php");
exit;
?>
