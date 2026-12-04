<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tiendas.php';

$tiendaModel = new Tienda($pdo);
$tiendas = $tiendaModel->obtenerTodas();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Administrar Librerías - MiBiblioteca</title>
        <link rel="icon" type="image/x-icon" href="../../assets/favicon.ico" />
      
        <link href="../../assets/css/styles.css" rel="stylesheet" />

        <style>
            .tarjeta-tienda {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .tarjeta-tienda:hover {
                transform: scale(1.04);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
                z-index: 10;
            }
            .tarjeta-tienda .info-extra {
                max-height: 0;
                opacity: 0;
                overflow: hidden;
                transition: max-height 0.4s ease, opacity 0.3s ease;
            }
            .tarjeta-tienda:hover .info-extra {
                max-height: 150px;
                opacity: 1;
            }
        </style>
    </head>
    <body>
        
        <?php include __DIR__ . '/../../includes/navbar.php'; ?>

        <header class="py-4" style="background-color: #1e3a8a;">
            <div class="container px-4 px-lg-5 my-3 text-center text-white">
                <h1 class="display-5 fw-bolder">Administración de Librerías</h1>
                <p class="lead fw-normal text-white-50 mb-0">Agrega, edita o elimina tiendas registradas</p>
            </div>
        </header>

        <section class="py-5">
            <div class="container px-4 px-lg-5 mt-2">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0">Librerías Registradas (<?= count($tiendas) ?>)</h3>
                    <a href="crear.php" class="btn btn-primary">
                        <i class="bi-plus-circle me-1"></i> Nueva Librería
                    </a>
                </div>

                <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-md-2 row-cols-xl-3 justify-content-center">
                    <?php foreach ($tiendas as $tienda): ?>
                        <div class="col mb-5">
                            <div class="card h-100 shadow-sm tarjeta-tienda">
                                
                                <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">
                                    <i class="bi-book me-1"></i> <?= $tienda['total_libros'] ?> libros
                                </div>

                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light border-bottom" style="height: 170px;">
                                    <i class="bi-shop text-primary" style="font-size: 4rem;"></i>
                                </div>

                                <div class="card-body p-4 text-center">
                                    <h5 class="fw-bolder"><?= htmlspecialchars($tienda['nombre_tienda']) ?></h5>
                                    <p class="text-muted mb-2">
                                        <i class="bi-geo-alt-fill text-danger"></i> 
                                        <?= htmlspecialchars($tienda['ciudad']) ?>, <?= htmlspecialchars($tienda['estado']) ?> (<?= htmlspecialchars($tienda['pais']) ?>)
                                    </p>

                                    <div class="info-extra text-start small border-top pt-2 mt-2">
                                        <p class="mb-1"><strong>ID:</strong> <?= htmlspecialchars($tienda['id_tienda']) ?></p>
                                        <p class="mb-1"><strong>Dirección:</strong> <?= htmlspecialchars($tienda['direcc_tienda']) ?></p>
                                        <p class="mb-1"><strong>Cód. Postal:</strong> <?= htmlspecialchars($tienda['cod_postal']) ?></p>
                                        <p class="mb-0"><strong>Términos:</strong> <?= htmlspecialchars($tienda['terminos']) ?></p>
                                    </div>
                                </div>

                                <div class="card-footer p-3 pt-0 border-top-0 bg-transparent">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a class="btn btn-outline-dark btn-sm" href="editar.php?id=<?= urlencode($tienda['id_tienda']) ?>">
                                            <i class="bi-pencil-square"></i> Editar
                                        </a>
                                        <a class="btn btn-outline-danger btn-sm" href="eliminar.php?id=<?= urlencode($tienda['id_tienda']) ?>" onclick="return confirm('¿Seguro que deseas eliminar esta librería?');">
                                            <i class="bi-trash"></i> Eliminar
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>

        <?php include __DIR__ . '/../../includes/footer.php'; ?>
        
    </body>
</html>
