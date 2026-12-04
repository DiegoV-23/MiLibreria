<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo($pdo);
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: titulo.php");
    exit;
}

$libro = $tituloModel->obtenerPorId($id);
if (!$libro) {
    header("Location: titulo.php");
    exit;
}

$publicadores = $tituloModel->obtenerPublicadores();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'titulo' => trim($_POST['titulo']),
        'tipo'   => trim($_POST['tipo']),
        'id_pub' => trim($_POST['id_pub']),
        'precio' => trim($_POST['precio']),
        'notas'  => trim($_POST['notas'])
    ];

    try {
        $tituloModel->actualizar($id, $datos);
        header("Location: titulo.php");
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
    <title>Editar Libro - MiBiblioteca</title>
    
    <link href="../../assets/css/styles.css" rel="stylesheet" />
</head>
<body>

    <?php include __DIR__ . '/../../includes/navbar.php'; ?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><i class="bi-pencil-square me-2"></i>Editar Libro (ID: <?= htmlspecialchars($libro['id_titulo']) ?>)</h4>
                    </div>
                    <div class="card-body p-4">

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Título del Libro *</label>
                                    <input type="text" name="titulo" class="form-control" maxlength="60" value="<?= htmlspecialchars($libro['titulo']) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Categoría (Tipo) *</label>
                                    <select name="tipo" class="form-select" required>
                                        <?php 
                                        $tipos = ['business', 'mod_cook', 'trad_cook', 'popular_comp', 'psychology', 'UNDECIDED'];
                                        foreach ($tipos as $t): 
                                        ?>
                                            <option value="<?= $t ?>" <?= trim($libro['tipo']) === $t ? 'selected' : '' ?>>
                                                <?= ucfirst($t) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Editorial *</label>
                                    <select name="id_pub" class="form-select" required>
                                        <?php foreach ($publicadores as $pub): ?>
                                            <option value="<?= htmlspecialchars($pub['id_pub']) ?>" <?= $libro['id_pub'] === $pub['id_pub'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($pub['nombre_pub']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Precio ($)</label>
                                    <input type="number" step="0.01" name="precio" class="form-control" value="<?= htmlspecialchars($libro['precio'] ?? '') ?>">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Sinopsis / Notas</label>
                                    <textarea name="notas" class="form-control" rows="3" maxlength="255"><?= htmlspecialchars($libro['notas']) ?></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="titulo.php" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-warning">Actualizar Libro</button>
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
