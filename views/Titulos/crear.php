<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo($pdo);
$publicadores = $tituloModel->obtenerPublicadores();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'id_titulo'    => strtoupper(trim($_POST['id_titulo'])),
        'titulo'       => trim($_POST['titulo']),
        'tipo'         => trim($_POST['tipo']),
        'id_pub'       => trim($_POST['id_pub']),
        'precio'       => trim($_POST['precio']),
        'avance'       => trim($_POST['avance']) !== '' ? trim($_POST['avance']) : 0,
        'total_ventas' => trim($_POST['total_ventas']) !== '' ? trim($_POST['total_ventas']) : 0,
        'notas'        => trim($_POST['notas'])
    ];

    try {
        $tituloModel->crear($datos);
        header("Location: titulo.php");
        exit;
    } catch (PDOException $e) {
        $error = "Error al guardar (verifica que el ID de 6 caracteres no exista): " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Nuevo Libro - MiBiblioteca</title>

    <link href="../../assets/css/styles.css" rel="stylesheet" />
</head>
<body>

    <?php include __DIR__ . '/../../includes/navbar.php'; ?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card shadow">
                    <div class="card-header text-white" style="background-color: #1e3a8a;">
                        <h4 class="mb-0"><i class="bi-book me-2"></i>Registrar Nuevo Libro</h4>
                    </div>
                    <div class="card-body p-4">

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">ID Título *</label>
                                    <input type="text" name="id_titulo" class="form-control" maxlength="6" placeholder="Ej: BK1050" required>
                                    <small class="text-muted">Máx. 6 caracteres</small>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold">Título del Libro *</label>
                                    <input type="text" name="titulo" class="form-control" maxlength="60" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Categoría (Tipo) *</label>
                                    <select name="tipo" class="form-select" required>
                                        <option value="business">Business</option>
                                        <option value="mod_cook">Modern Cooking</option>
                                        <option value="trad_cook">Traditional Cooking</option>
                                        <option value="popular_comp">Popular Computing</option>
                                        <option value="psychology">Psychology</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Editorial *</label>
                                    <select name="id_pub" class="form-select" required>
                                        <?php foreach ($publicadores as $pub): ?>
                                            <option value="<?= htmlspecialchars($pub['id_pub']) ?>">
                                                <?= htmlspecialchars($pub['nombre_pub']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Precio ($)</label>
                                    <input type="number" step="0.01" name="precio" class="form-control" placeholder="19.99">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Avance ($)</label>
                                    <input type="number" step="0.01" name="avance" class="form-control" value="0">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Ventas Totales</label>
                                    <input type="number" name="total_ventas" class="form-control" value="0">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Sinopsis / Notas</label>
                                    <textarea name="notas" class="form-control" rows="3" maxlength="255" placeholder="Breve descripción del libro..."></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="titulo.php" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar Libro</button>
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
