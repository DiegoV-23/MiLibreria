<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tiendas.php';

$tiendaModel = new Tienda($pdo);
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: tienda.php");
    exit;
}

$tienda = $tiendaModel->obtenerPorId($id);
if (!$tienda) {
    header("Location: tienda.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre_tienda' => trim($_POST['nombre_tienda']),
        'direcc_tienda' => trim($_POST['direcc_tienda']),
        'ciudad'        => trim($_POST['ciudad']),
        'estado'        => strtoupper(trim($_POST['estado'])),
        'pais'          => strtoupper(trim($_POST['pais'])),
        'cod_postal'    => trim($_POST['cod_postal']),
        'terminos'      => trim($_POST['terminos'])
    ];

    try {
        $tiendaModel->actualizar($id, $datos);
        header("Location: tienda.php");
        exit;
    } catch (PDOException $e) {
        $error = "Error al actualizar: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Editar Librería - MiBiblioteca</title>
    
    <link href="../../assets/css/styles.css" rel="stylesheet" />
</head>
<body>

    <?php include __DIR__ . '/../../includes/navbar.php'; ?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><i class="bi-pencil-square me-2"></i>Editar Librería (ID: <?= htmlspecialchars($tienda['id_tienda']) ?>)</h4>
                    </div>
                    <div class="card-body p-4">

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Nombre de la Librería *</label>
                                    <input type="text" name="nombre_tienda" class="form-control" maxlength="40" value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Dirección *</label>
                                    <input type="text" name="direcc_tienda" class="form-control" maxlength="40" value="<?= htmlspecialchars($tienda['direcc_tienda']) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Ciudad *</label>
                                    <input type="text" name="ciudad" class="form-control" maxlength="15" value="<?= htmlspecialchars($tienda['ciudad']) ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Estado *</label>
                                    <input type="text" name="estado" class="form-control" maxlength="2" value="<?= htmlspecialchars($tienda['estado']) ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">País *</label>
                                    <input type="text" name="pais" class="form-control" maxlength="3" value="<?= htmlspecialchars($tienda['pais']) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Código Postal *</label>
                                    <input type="text" name="cod_postal" class="form-control" maxlength="5" value="<?= htmlspecialchars($tienda['cod_postal']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Términos de Pago *</label>
                                    <select name="terminos" class="form-select" required>
                                        <option value="Net 30" <?= $tienda['terminos'] === 'Net 30' ? 'selected' : '' ?>>Net 30</option>
                                        <option value="Net 60" <?= $tienda['terminos'] === 'Net 60' ? 'selected' : '' ?>>Net 60</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="tienda.php" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-warning">Actualizar Cambios</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../../includes/footer.php'; ?>
    
</body>
</html>
