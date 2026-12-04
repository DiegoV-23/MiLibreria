<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tiendas.php';

$tiendaModel = new Tienda($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'id_tienda'     => trim($_POST['id_tienda']),
        'nombre_tienda' => trim($_POST['nombre_tienda']),
        'direcc_tienda' => trim($_POST['direcc_tienda']),
        'ciudad'        => trim($_POST['ciudad']),
        'estado'        => strtoupper(trim($_POST['estado'])),
        'pais'          => strtoupper(trim($_POST['pais'])),
        'cod_postal'    => trim($_POST['cod_postal']),
        'terminos'      => trim($_POST['terminos'])
    ];

    try {
        $tiendaModel->crear($datos);
        header("Location: tienda.php");
        exit;
    } catch (PDOException $e) {
        $error = "Error al guardar (verifica que el ID de 4 caracteres no exista): " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Nueva Librería - MiBiblioteca</title>
  
    <link href="../../assets/css/styles.css" rel="stylesheet" />
</head>
<body>

    <?php include __DIR__ . '/../../includes/navbar.php'; ?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header text-white" style="background-color: #1e3a8a;">
                        <h4 class="mb-0"><i class="bi-shop me-2"></i>Registrar Nueva Librería</h4>
                    </div>
                    <div class="card-body p-4">

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">ID Tienda *</label>
                                    <input type="text" name="id_tienda" class="form-control" maxlength="4" placeholder="Ej: 9010" required>
                                    <small class="text-muted">Máx. 4 caracteres</small>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Nombre de la Librería *</label>
                                    <input type="text" name="nombre_tienda" class="form-control" maxlength="40" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Dirección *</label>
                                    <input type="text" name="direcc_tienda" class="form-control" maxlength="40" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Ciudad *</label>
                                    <input type="text" name="ciudad" class="form-control" maxlength="15" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Estado *</label>
                                    <input type="text" name="estado" class="form-control" maxlength="2" placeholder="CA" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">País *</label>
                                    <input type="text" name="pais" class="form-control" maxlength="3" value="USA" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Código Postal *</label>
                                    <input type="text" name="cod_postal" class="form-control" maxlength="5" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Términos de Pago *</label>
                                    <select name="terminos" class="form-select" required>
                                        <option value="Net 30">Net 30</option>
                                        <option value="Net 60">Net 60</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="tienda.php" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar Librería</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../../includes/footer.php'; ?>
    \
</body>
</html>
