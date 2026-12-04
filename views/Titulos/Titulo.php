<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';
require_once __DIR__ . '/../../models/Tiendas.php';

$tituloModel = new Titulo($pdo);
$tiendaModel = new Tienda($pdo);

$id_tienda = $_GET['tienda'] ?? null;
$tiendaActual = null;

if ($id_tienda) {
    $libros = $tituloModel->obtenerPorTienda($id_tienda);
    $tiendaActual = $tiendaModel->obtenerPorId($id_tienda);
} else {
    $libros = $tituloModel->obtenerTodos();
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Catálogo de Libros - MiBiblioteca</title>
        <link rel="icon" type="image/x-icon" href="../../assets/favicon.ico" />
        
        <link href="../../assets/css/styles.css" rel="stylesheet" />

        <style>
            .tarjeta-libro {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .tarjeta-libro:hover {
                transform: scale(1.04);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
                z-index: 10;
            }
            .tarjeta-libro .info-extra {
                max-height: 0;
                opacity: 0;
                overflow: hidden;
                transition: max-height 0.4s ease, opacity 0.3s ease;
            }
            .tarjeta-libro:hover .info-extra {
                max-height: 180px;
                opacity: 1;
            }
        </style>
    </head>
    <body>
        
        <?php include __DIR__ . '/../../includes/navbar.php'; ?>

        <header class="py-4" style="background-color: #1e3a8a;">
            <div class="container px-4 px-lg-5 my-3 text-center text-white">
                <h1 class="display-5 fw-bolder">
                    <?= $tiendaActual ? 'Libros en ' . htmlspecialchars($tiendaActual['nombre_tienda']) : 'Catálogo Completo de Libros' ?>
                </h1>
                <p class="lead fw-normal text-white-50 mb-0">
                    <?= $tiendaActual ? htmlspecialchars($tiendaActual['direcc_tienda'] . ', ' . $tiendaActual['ciudad']) : 'Explora todos los títulos disponibles' ?>
                </p>
            </div>
        </header>

        <section class="py-5">
            <div class="container px-4 px-lg-5 mt-2">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <?php if ($tiendaActual): ?>
                            <a href="titulo.php" class="btn btn-outline-secondary btn-sm">
                                <i class="bi-arrow-left"></i> Ver todos los libros
                            </a>
                        <?php else: ?>
                            <h3 class="fw-bold mb-0">Títulos Disponibles (<?= count($libros) ?>)</h3>
                        <?php endif; ?>
                    </div>
                    <a href="crear.php" class="btn btn-primary">
                        <i class="bi-plus-circle me-1"></i> Nuevo Libro
                    </a>
                </div>

                <?php if (empty($libros)): ?>
                    <div class="alert alert-info text-center">
                        No hay libros registrados en esta librería todavía.
                    </div>
                <?php else: ?>
                    <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-md-2 row-cols-xl-4 justify-content-center">
                        <?php foreach ($libros as $libro): ?>
                            <div class="col mb-5">
                                <div class="card h-100 shadow-sm tarjeta-libro">
                                    
                                    <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">
                                        <?= htmlspecialchars($libro['tipo']) ?>
                                    </div>

                                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light border-bottom" style="height: 170px;">
                                        <i class="bi-book-half text-primary" style="font-size: 4rem;"></i>
                                    </div>

                                    <div class="card-body p-4 text-center">
                                        <h6 class="fw-bolder"><?= htmlspecialchars($libro['titulo']) ?></h6>
                                        <p class="text-success fw-bold mb-2">
                                            <?= $libro['precio'] ? '$' . number_format($libro['precio'], 2) : 'Precio no disponible' ?>
                                        </p>

                                        <div class="info-extra text-start small border-top pt-2 mt-2">
                                            <p class="mb-1"><strong>ID:</strong> <?= htmlspecialchars($libro['id_titulo']) ?></p>
                                            <p class="mb-1"><strong>Autor:</strong> <?= $libro['autores'] ? htmlspecialchars($libro['autores']) : 'Anónimo' ?></p>
                                            <p class="mb-1"><strong>Editorial:</strong> <?= htmlspecialchars($libro['editorial']) ?></p>
                                            <p class="text-muted fst-italic mb-0">
                                                <?= $libro['notas'] ? htmlspecialchars(substr($libro['notas'], 0, 75)) . '...' : 'Sin sinopsis.' ?>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="card-footer p-3 pt-0 border-top-0 bg-transparent">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a class="btn btn-outline-dark btn-sm" href="editar.php?id=<?= urlencode($libro['id_titulo']) ?>">
                                                <i class="bi-pencil-square"></i> Editar
                                            </a>
                                            <a class="btn btn-outline-danger btn-sm" href="eliminar.php?id=<?= urlencode($libro['id_titulo']) ?>" onclick="return confirm('¿Seguro que deseas eliminar este libro?');">
                                                <i class="bi-trash"></i> Eliminar
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </div>
        </section>

        <?php include __DIR__ . '/../../includes/footer.php'; ?>
        
    </body>
</html>

