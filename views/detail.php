<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?php echo $producto['nombre']; ?></title>
    <link rel="stylesheet" href="/Proyecto_2P_PHP/assets/style.css">
</head>

<body>

    <header class="topbar">
        <h2>DEYYER TECNOLOGIC</h2>
        <p>Tu tienda confiable de tecnología</p>
    </header>

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="/Proyecto_2P_PHP">INICIO</a> /
        <span><?php echo $producto['nombre']; ?></span>
    </div>

    <!-- BUSCADOR -->
    <form method="get" action="/Proyecto_2P_PHP" class="search-bar">
        <input type="text" name="search" placeholder="Buscar en toda la tienda">
        <button type="submit">Buscar</button>
    </form>

    <!-- CONTENEDOR PRINCIPAL -->
    <div class="detail-container">

        <!-- GALERIA -->
        <div class="gallery">
            <div class="thumbs">
                <img src="/Proyecto_2P_PHP/assets/product.png" onclick="changeImage(this)">
                <img src="/Proyecto_2P_PHP/assets/product.png" onclick="changeImage(this)">
                <img src="/Proyecto_2P_PHP/assets/product.png" onclick="changeImage(this)">
                <img src="/Proyecto_2P_PHP/assets/product.png" onclick="changeImage(this)">
            </div>

            <div class="main-image">
                <img id="mainImg" src="/Proyecto_2P_PHP/assets/product.png">
            </div>
        </div>

        <!-- INFO PRODUCTO -->
        <div class="product-info">
            <h2><?php echo $producto['nombre']; ?></h2>
            <p><?php echo $producto['caracteristicas']; ?></p>

            <h3>$<?php echo $producto['precio']; ?></h3>

            <a href="/Proyecto_2P_PHP?action=buy&id=<?php echo $producto['id']; ?>" class="buy-btn">
                COMPRAR
            </a>
        </div>

    </div>

    <script>
        function changeImage(img) {
            document.getElementById("mainImg").src = img.src;
        }
    </script>

    <h3>Productos relacionados</h3>

    <div class="carousel-container">
        <button class="carousel-btn left" onclick="scrollLeft()">❮</button>

        <div class="carousel-track" id="carouselTrack">
            <?php foreach ($relacionados as $p): ?>
                <div class="carousel-item">
                    <a href="/Proyecto_2P_PHP?action=detail&id=<?php echo $p['id']; ?>">
                        <img src="/Proyecto_2P_PHP/assets/product.png">
                        <p><?php echo $p['nombre']; ?></p>
                        <strong>$<?php echo $p['precio']; ?></strong>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <button class="carousel-btn right" onclick="scrollRight()">❯</button>
    </div>


    <footer class="footer">
        <p>Proyecto PHP MVC - Tienda</p>
    </footer>

    <script>
        const track = document.getElementById("carouselTrack");

        function scrollRight() {
            track.scrollBy({
                left: 300,
                behavior: 'smooth'
            });
        }

        function scrollLeft() {
            track.scrollBy({
                left: -300,
                behavior: 'smooth'
            });
        }
    </script>



</body>

</html>