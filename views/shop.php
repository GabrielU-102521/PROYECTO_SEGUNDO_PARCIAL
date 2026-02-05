<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda</title>
    <link rel="stylesheet" href="/Proyecto_2P_PHP/assets/style.css">
</head>
<body>

<header class="topbar">
    <h2>DEYYER TECNOLOGIC</h2>
    <p>Tu tienda confiable de tecnología</p>
</header>

<div class="layout">

    <!-- PANEL IZQUIERDO -->
    <aside class="sidebar">
        <h3>Categorías</h3>
        <ul>
            <li><a href="/Proyecto_2P_PHP">Todos</a></li>
            <li><a href="/Proyecto_2P_PHP?type=Monitor">Monitores</a></li>
            <li><a href="/Proyecto_2P_PHP?type=Laptop">Laptops</a></li>
            <li><a href="/Proyecto_2P_PHP?type=PC">PC</a></li>
            <li><a href="/Proyecto_2P_PHP?type=Componente">Componentes</a></li>
            <li><a href="/Proyecto_2P_PHP?type=Telefono">Teléfonos</a></li>
            <li><a href="/Proyecto_2P_PHP?type=Driver">Drivers</a></li>
        </ul>
    </aside>

    <!-- CONTENIDO DERECHO -->
    <main class="content">

        <!-- BUSCADOR -->
        <form method="get" action="/Proyecto_2P_PHP" class="search-bar">
            <input type="text" name="search" placeholder="Buscar producto...">
            <button type="submit">Buscar</button>
        </form>

        <!-- PRODUCTOS -->
        <div class="products-grid">
            <?php if (!empty($productos)): ?>
                <?php foreach ($productos as $p): ?>
                    <div class="product-card">
                        <a href="/Proyecto_2P_PHP?action=detail&id=<?php echo $p['id']; ?>">
                            <img src="/Proyecto_2P_PHP/assets/product.png" alt="Producto">
                            <h4><?php echo $p['nombre']; ?></h4>
                            <p><?php echo $p['tipo']; ?></p>
                            <strong>$<?php echo $p['precio']; ?></strong>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay productos disponibles.</p>
            <?php endif; ?>
        </div>

    </main>
</div>

<!-- FOOTER -->
<footer class="footer">
    <p>Proyecto PHP MVC - Tienda</p>
</footer>

</body>
</html>
