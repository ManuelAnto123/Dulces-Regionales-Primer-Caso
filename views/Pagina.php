<?php
    // Usamos tus archivos existentes
    require_once __DIR__ . '/../controller/ProductoController.php';
    $prodCtrl = new ProductoController();
    
    // Llamamos a tu método listar() que ya tienes listo
    $productos = $prodCtrl->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas Armas - Equipamiento Táctico</title>
    <link rel="stylesheet" href="../assetes/css/style_pagina.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">💪 GYM TOTAL</div> 
            <ul class="nav-links">
                <li><a href="#">Catálogo</a></li>
                <li><a href="login.php" class="btn-login">Acceso Sistema</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-container">
            <div class="hero-text">
                <h1>Entrenamiento inteligente y organizado</h1>
                <p>Equípate con lo mejor para tu transformación. Cada producto que agregues en el sistema aparecerá aquí automáticamente.</p>
                <a href="#productos" class="btn-main">Ver Catálogo</a>
            </div>
            <div class="hero-image">
                <div class="circle-icon">
                    <img src="../imagenes/logo2.png" alt="Logo" class="hero-logo">
                </div>
            </div>
        </div>
    </section>

    <section id="productos" class="services">
        <div class="section-tag">Novedades</div>
        <h2>Membresías y Equipamiento</h2>
        <p class="subtitle">Selecciona el equipo que deseas y gestiona tu solicitud.</p>

        <div class="grid-planes">
            <?php if (!empty($productos)): ?>
                <?php foreach ($productos as $p): ?>
                    <div class="card">
                        <div class="card-icon">⚡</div>
                        
                        <h3><?php echo htmlspecialchars($p['nombre_producto']); ?></h3>
                        
                        <p><strong>Marca:</strong> <?php echo htmlspecialchars($p['marca'] ?? 'N/A'); ?></p>
                        <p style="font-size: 0.85rem; color: #555;">Categoría: <?php echo htmlspecialchars($p['nombre_categoria']); ?></p>
                        
                        <div class="price">S/ <?php echo number_format($p['precio_venta'], 2); ?></div>
                        
                        <p style="margin-bottom: 15px; font-weight: bold; color: #2ecc71;">
                            Stock: <?php echo $p['stock_actual']; ?> unidades
                        </p>

                        <a class="btn-card" href="inscripcion_start.php?id=<?php echo $p['id_producto']; ?>">
                            Inscribirme / Pedir
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1;">No hay productos registrados actualmente.</p>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h4>Soporte</h4>
                <p>📍 Pucallpa, Perú</p>
                <p>© 2026 Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>