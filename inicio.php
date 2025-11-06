<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bodega Isasmendi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
    <!-- Estilos CSS internos para el carrusel -->
    <style>
        /* Estilos para el carrusel con imágenes uniformes */
        .carousel-item {
            height: 300px; /* Altura fija para todas las slides */
        }

        .carousel-item img {
            height: 100%;
            width: 100%;
            object-fit: cover; /* Mantiene la proporción y recorta si es necesario */
            object-position: center; /* Centra la imagen */
        }

        /* Para pantallas más pequeñas */
        @media (max-width: 768px) {
            .carousel-item {
                height: 250px; /* Altura menor en móviles */
            }
        }

        @media (max-width: 480px) {
            .carousel-item {
                height: 200px; /* Altura aún menor en pantallas muy pequeñas */
            }
        }
    </style>
</head>
<body>

    
<!-- Carrusel mejorado con controles de navegación -->
<div id="carouselBodegaIsamendi" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
    <!-- Indicadores -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselBodegaIsamendi" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselBodegaIsamendi" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselBodegaIsamendi" data-bs-slide-to="2"></button>
    </div>

    <!-- Slides del carrusel -->
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="img/foto1.webp" class="d-block w-100" alt="Bodega Isasmendi - Viñedos">
        </div>
        <div class="carousel-item">
            <img src="img/foto2.jpeg" class="d-block w-100" alt="Bodega Isasmendi - Vinos premium">
        </div>
        <div class="carousel-item">
            <img src="img/bodega.jpg" class="d-block w-100" alt="Bodega Isasmendi - Instalaciones">
        </div>
    </div>

    <!-- Controles de navegación -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselBodegaIsamendi" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselBodegaIsamendi" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Siguiente</span>
    </button>
</div>

    <?php include 'menu.php'; ?>

    <!-- Contenido principal -->
    <div class="container my-5">
        <h1 class="text-center mb-4">!Bienvenido¡</h1>
        
        <div class="row">
            <?php
            include 'conexion.php';
            $consulta = "SELECT * FROM productos LIMIT 8";
            $resultado = mysqli_query($conexion, $consulta);
            
            while($producto = mysqli_fetch_assoc($resultado)) {
                ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card card-producto h-100">
                        <img src="img/<?php echo htmlspecialchars($producto['imagen']); ?>"
                             class="card-img-top producto-imagen"
                             alt="<?php echo htmlspecialchars($producto['producto']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($producto['producto']); ?></h5>
                            <h6 class="descripcion"><?php echo htmlspecialchars($producto['descripcion']) ?></h6>
                            <p class="card-text fw-bold text-primary">
                                $<?php echo number_format($producto['precio'], 2); ?>
                            </p>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <form action="agregar_carrito.php" method="POST" class="d-inline">
                                    <input type="hidden" name="idProducto" value="<?php echo $producto['idProducto']; ?>">
                                    <input type="hidden" name="cantidad" value="1">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-cart-plus"></i> Comprar
                                    </button>
                                </form>
                                <form action="agregar_carrito.php" method="POST" class="d-inline">
                                    <input type="hidden" name="idProducto" value="<?php echo $producto['idProducto']; ?>">
                                    <input type="hidden" name="cantidad" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-cart-plus"></i> Añadir al carrito
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-custom text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Bodega Isasmendi</h5>
                    <p>Vinos de la mejor calidad</p>
                </div>
                <div class="col-md-4">
                    <h5>Contacto</h5>
                    <p>
                        <i class="fas fa-phone"></i> +54 123 456 7890<br>
                        <i class="fas fa-envelope"></i> info@electrostore.com
                    </p>
                </div>
                <div class="col-md-4">
                    <h5>Síguenos</h5>
                    <div class="social-icons">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS y Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>