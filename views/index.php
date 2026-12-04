<?php
// 1. Cargamos la conexión y el modelo desde la raíz
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Tiendas.php';

// 2. Traemos las 7 librerías desde la base de datos
$tiendaModel = new Tienda($pdo);
$tiendas = $tiendaModel->obtenerTodas();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>MiBiblioteca - Inicio</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        
       
        
        <link href="../assets/css/styles.css" rel="stylesheet" />

        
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
        
        <?php include __DIR__ . '/../includes/navbar.php'; ?>

        <!-- Header azul -->
        <header class="py-5" style="background-color: #1e3a8a;">
            <div class="container px-4 px-lg-5 my-5">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bolder">Todas las librerías en un solo lugar</h1>
                    <p class="lead fw-normal text-white-50 mb-4">Tu app de confianza</p>
                    
                    <!-- Botones principales de navegación -->
                    <div class="d-flex justify-content-center gap-3">
                        <a href="Titulos/Titulo.php" class="btn btn-light btn-lg fw-bold">
                            <i class="bi-book me-1"></i> Explorar Libros
                        </a>
                        <a href="tiendas/tienda.php" class="btn btn-outline-light btn-lg">
                            <i class="bi-gear me-1"></i> Gestionar Librerías
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Sección de Librerías -->
        <section class="py-5">
            <div class="container px-4 px-lg-5 mt-3">
                <h2 class="fw-bolder text-center mb-5">Nuestras Librerías Asociadas</h2>

                <div class="row gx-4 gx-lg-5 row-cols-1 row-cols-md-2 row-cols-xl-3 justify-content-center">
                    
                    <?php foreach ($tiendas as $tienda): ?>
                        <div class="col mb-5">
                            <div class="card h-100 shadow-sm tarjeta-tienda">
                                
                                <!-- Cantidad de libros -->
                                <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">
                                    <i class="bi-book me-1"></i> <?= $tienda['total_libros'] ?> libros
                                </div>

                                <!-- Ícono de tienda -->
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light border-bottom" style="height: 180px;">
                                    <i class="bi-shop text-primary" style="font-size: 4.5rem;"></i>
                                </div>

                                <!-- Datos principales + datos ocultos en :hover -->
                                <div class="card-body p-4">
                                    <div class="text-center">
                                        <h5 class="fw-bolder"><?= htmlspecialchars($tienda['nombre_tienda']) ?></h5>
                                        <p class="text-muted mb-2">
                                            <i class="bi-geo-alt-fill text-danger"></i> 
                                            <?= htmlspecialchars($tienda['ciudad']) ?>, <?= htmlspecialchars($tienda['estado']) ?> (<?= htmlspecialchars($tienda['pais']) ?>)
                                        </p>

                                        <div class="info-extra text-start small border-top pt-2 mt-2">
                                            <p class="mb-1"><strong>Dirección:</strong> <?= htmlspecialchars($tienda['direcc_tienda']) ?></p>
                                            <p class="mb-1"><strong>Cód. Postal:</strong> <?= htmlspecialchars($tienda['cod_postal']) ?></p>
                                            <p class="mb-0"><strong>Términos:</strong> <?= htmlspecialchars($tienda['terminos']) ?></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Botón para ver el catálogo de esa librería -->
                                <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                    <div class="text-center">
                                        <a class="btn btn-outline-primary mt-auto w-100" href="Titulos/Titulo.php?tienda=<?= urlencode($tienda['id_tienda']) ?>">
                                            Ver catálogo de libros
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </section>

        <?php include __DIR__ . '/../includes/footer.php'; ?>

        
    </body>
</html>
