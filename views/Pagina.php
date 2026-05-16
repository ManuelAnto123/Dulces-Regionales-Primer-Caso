<?php
    // Usamos tus archivos existentes de lógica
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
    <link rel="icon" href="../imagenes/iconos.ico">
    <title>Arsenal & Equipamiento Táctico | Armería Total</title>
    
    <style>
        /* VARIABLES GLOBALES - DISEÑO TÁCTICO PREMIUM */
        :root {
            --primary-dark: #0b1115;     /* Negro táctico profundo para Navbar y Footer */
            --bg-body: #101920;         /* Gris/Negro industrial de fondo general */
            --card-bg: #16222f;          /* Fondo azul acero oscuro para tarjetas */
            --accent-gold: #d4af37;       /* Dorado/Arena militar para destaques e iconos */
            --text-light: #ffffff;       /* Texto blanco */
            --text-muted: #a0aec0;       /* Texto secundario gris */
            --success-green: #2ecc71;    /* Color del indicador de stock activo */
            --transition: all 0.25s ease;
        }

        /* RESET GENERAL */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-light);
            line-height: 1.6;
        }

        /* BARRA DE NAVEGACIÓN SUPERIOR */
        .navbar {
            background-color: var(--primary-dark);
            padding: 1.2rem 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--accent-gold);
            box-sizing: border-box;
        }

        .logo {
            color: var(--text-light);
            font-weight: 800;
            font-size: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 30px;
            margin: 0;
            padding: 0;
        }

        .nav-links a {
            text-decoration: none;
            color: #e3e3e3;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--accent-gold);
        }

        .btn-login {
            background-color: var(--accent-gold);
            color: var(--primary-dark) !important;
            padding: 10px 22px;
            border-radius: 6px;
            font-weight: 700;
        }

        /* SECCIÓN HERO (BANNER PRINCIPAL) */
        .hero {
            padding: 80px 8%;
            background: linear-gradient(135deg, #0b1115 0%, #16222f 100%);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 40px;
        }

        .hero-text {
            flex: 1.2;
        }

        .hero-text h1 {
            font-size: 3.2rem;
            line-height: 1.2;
            margin: 0 0 20px 0;
            font-weight: 800;
            color: var(--text-light);
        }

        .hero-text p {
            font-size: 1.15rem;
            color: var(--text-muted);
            margin: 0 0 35px 0;
        }

        .btn-main {
            display: inline-block;
            background-color: var(--accent-gold);
            color: var(--primary-dark);
            padding: 14px 35px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 700;
            font-size: 1.05rem;
            transition: var(--transition);
        }

        .btn-main:hover {
            background-color: #ffffff;
            transform: translateY(-3px);
        }

        .hero-image {
            flex: 0.8;
            display: flex;
            justify-content: center;
        }

        .tactical-shield {
            width: 150px;
            height: 150px;
            background-color: rgba(255, 255, 255, 0.03);
            border: 3px dashed var(--accent-gold);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 4rem;
            animation: pulse 2.5s infinite ease-in-out;
        }

        /* SECCIÓN DEL CATÁLOGO */
        .services {
            padding: 80px 8%;
            text-align: center;
        }

        .section-tag {
            background-color: rgba(214, 175, 55, 0.1);
            color: var(--accent-gold);
            padding: 6px 18px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 15px;
            border: 1px solid rgba(214, 175, 55, 0.3);
        }

        .services h2 {
            color: var(--text-light);
            font-size: 2.5rem;
            margin: 5px 0 15px 0;
            font-weight: 800;
        }

        .subtitle {
            color: var(--text-muted);
            margin-bottom: 50px;
            font-size: 1.1rem;
        }

        /* CONTENEDOR GRID DE TARJETAS MODERNO */
        .grid-planes {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        /* TARJETAS OPERATIVAS OPTIMIZADAS SIN IMAGEN */
        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 30px;
            width: calc(33.333% - 20px); /* 3 columnas en escritorio */
            min-width: 290px;
            max-width: 380px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: left;
            transition: var(--transition);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .card:hover {
            transform: translateY(-8px);
            border-color: var(--accent-gold);
            box-shadow: 0 15px 35px rgba(214, 175, 55, 0.1);
        }

        .card-header-tactical {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-dynamic-icon {
            font-size: 2.2rem;
            background: rgba(255, 255, 255, 0.05);
            padding: 12px;
            border-radius: 8px;
            line-height: 1;
        }

        .badge-categoria {
            background-color: rgba(214, 175, 55, 0.15);
            color: var(--accent-gold);
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            border: 1px solid rgba(214, 175, 55, 0.2);
        }

        .card h3 {
            color: var(--text-light);
            font-size: 1.4rem;
            margin: 10px 0 5px 0;
            font-weight: 700;
        }

        .product-meta {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin: 0 0 20px 0;
        }

        .price {
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--text-light);
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .stock-indicator {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stock-dot {
            width: 8px;
            height: 8px;
            background-color: var(--success-green);
            border-radius: 50%;
            display: inline-block;
        }

        .btn-card {
            display: block;
            text-align: center;
            text-decoration: none;
            background-color: var(--primary-dark);
            color: var(--text-light);
            padding: 13px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.95rem;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-card:hover {
            background-color: var(--accent-gold);
            color: var(--primary-dark);
            border-color: var(--accent-gold);
        }

        .no-products {
            color: var(--text-muted);
            background: var(--card-bg);
            padding: 50px;
            border-radius: 12px;
            text-align: center;
            width: 100%;
            border: 1px dashed rgba(255, 255, 255, 0.1);
        }

        /* ==========================================================================
           FOOTER COMPLETO, ALINEADO Y BONITO (IGUAL A TU REFERENCIA)
           ========================================================================== */
        footer {
            background-color: var(--primary-dark);
            color: var(--text-muted);
            padding: 70px 8% 30px 8%;
            margin-top: 100px;
            border-top: 4px solid var(--accent-gold);
            font-size: 0.9rem;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column {
            flex: 1;
            min-width: 220px;
            box-sizing: border-box;
        }

        .footer-column.about-col {
            flex: 1.5;
        }

        .footer-column h4 {
            color: var(--text-light);
            font-size: 1.2rem;
            font-weight: 700;
            margin: 0 0 25px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .footer-text {
            line-height: 1.7;
            color: #a0aec0;
            margin: 0 0 20px 0;
        }

        .footer-hours-block {
            background: rgba(255, 255, 255, 0.02);
            border-left: 3px solid var(--accent-gold);
            padding: 12px 15px;
            margin-top: 15px;
        }

        .footer-hours-block p {
            margin: 0;
            font-size: 0.85rem;
        }

        .footer-hours-block .label-gold {
            color: var(--accent-gold);
            font-weight: 700;
            display: block;
            margin-bottom: 4px;
        }

        /* Enlaces Limpios */
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #a0aec0;
            text-decoration: none;
            transition: var(--transition);
            display: inline-block;
        }

        .footer-links a:hover {
            color: var(--accent-gold);
            transform: translateX(5px);
        }

        .footer-links a::before {
            content: '› ';
            color: var(--accent-gold);
            font-weight: bold;
            margin-right: 6px;
        }

        /* Barra Operativa Intermedia */
        .contact-meta-row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            padding: 25px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            margin-bottom: 25px;
        }

        .contact-meta-cell {
            color: #e2e8f0;
            font-weight: 500;
        }

        .contact-meta-cell span {
            color: var(--accent-gold);
            margin-right: 6px;
        }

        /* Barra Inferior Final */
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            padding-top: 10px;
        }

        .footer-copyright {
            font-size: 0.85rem;
            color: #718096;
        }

        .footer-socials {
            display: flex;
            gap: 15px;
        }

        .social-icon {
            color: #a0aec0;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 6px 14px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.01);
        }

        .social-icon:hover {
            color: var(--primary-dark);
            background-color: var(--accent-gold);
            border-color: var(--accent-gold);
        }

        /* RESPONSIVE DESIGN FOR SMARTPHONES */
        @media (max-width: 992px) {
            .hero { flex-direction: column; text-align: center; padding: 50px 5%; }
            .hero-text h1 { font-size: 2.3rem; }
            .hero-image { display: none; }
            .card { width: 100%; max-width: 100%; }
            .navbar { padding: 1rem 5%; flex-direction: column; gap: 15px; }
            .nav-links { justify-content: center; width: 100%; }
            .footer-container { flex-direction: column; gap: 30px; }
            .contact-meta-row { flex-direction: column; gap: 12px; }
            .footer-bottom { flex-direction: column; text-align: center; }
        }

        /* ANIMACIONES */
        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); opacity: 0.8; }
        }
    </style>
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">🛡️ ARMERÍA TOTAL</div> 
            <ul class="nav-links">
                <li><a href="#productos">Catálogo</a></li>
                <li><a href="login.php" class="btn-login">Acceso Sistema</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-text">
            <h1>Equipamiento Táctico de Alto Calibre</h1>
            <p>Explora nuestro catálogo digital automatizado. Cada artículo de seguridad, armamento o supervivencia que registres en el panel administrativo aparecerá aquí al instante para el público.</p>
            <a href="#productos" class="btn-main">Explorar Catálogo Táctico</a>
        </div>
        <div class="hero-image">
            <div class="tactical-shield">
                <span>🛡️</span>
            </div>
        </div>
    </section>

    <section id="productos" class="services">
        <div class="section-tag">Arsenal de Seguridad Disponible</div>
        <h2>Suministros Registrados</h2>
        <p class="subtitle">Selecciona el equipo requerido y gestiona tu solicitud de adquisición bajo las normativas vigentes.</p>

        <div class="grid-planes">
            <?php if (!empty($productos) && is_array($productos)): ?>
                <?php foreach ($productos as $p): ?>
                    <?php 
                        // Filtro de texto para asignar icono por defecto a falta de foto real
                        $categoria = mb_strtolower($p['nombre_categoria'] ?? '');
                        $icono = '📦'; 

                        if (str_contains($categoria, 'arma') || str_contains($categoria, 'pistola') || str_contains($categoria, 'rifle')) {
                            $icono = '🔫';
                        } elseif (str_contains($categoria, 'supervivencia') || str_contains($categoria, 'cuchillo') || str_contains($categoria, 'tactico')) {
                            $icono = '🔪';
                        } elseif (str_contains($categoria, 'proteccion') || str_contains($categoria, 'chaleco') || str_contains($categoria, 'casco')) {
                            $icono = '🛡️';
                        } elseif (str_contains($categoria, 'municion') || str_contains($categoria, 'bala')) {
                            $icono = '💥';
                        }
                    ?>
                    <div class="card">
                        <div>
                            <div class="card-header-tactical">
                                <span class="card-dynamic-icon"><?php echo $icono; ?></span>
                                <span class="badge-categoria"><?php echo htmlspecialchars($p['nombre_categoria'] ?? 'Suministro'); ?></span>
                            </div>
                            
                            <h3><?php echo htmlspecialchars($p['nombre_producto'] ?? 'Producto General'); ?></h3>
                            <p class="product-meta"><strong>Marca:</strong> <?php echo htmlspecialchars($p['marca'] ?? 'Importado'); ?></p>
                        </div>
                        
                        <div>
                            <div class="price">S/ <?php echo number_format($p['precio_venta'] ?? 0, 2); ?></div>
                            
                            <div class="stock-indicator">
                                <span class="stock-dot"></span>
                                Stock Disponible: <?php echo isset($p['stock_actual']) ? (int)$p['stock_actual'] : 0; ?> u.
                            </div>

            <a class="btn-card" href="hacer_pedido.php?id=<?php echo urlencode($p['id_producto'] ?? ''); ?>">
                                Solicitar Pedido
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-products">
                    <p>No se encontraron armas ni equipamientos registrados en la base de datos operativa.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <div class="footer-container">
            <div class="footer-column about-col">
                <h4>⚡ ARMERÍA TOTAL</h4>
                <p class="footer-text">Líderes autorizados en distribución de equipamiento táctico, herramientas de supervivencia y logística de alta seguridad para profesionales y civiles certificados.</p>
                <div class="footer-hours-block">
                    <span class="label-gold">HORARIO OPERATIVO OFICIAL</span>
                    <p>Lunes a Sábado: 8:00 AM - 6:00 PM (Sujeto a regulaciones)</p>
                </div>
            </div>

            <div class="footer-column">
                <h4>Navegación</h4>
                <ul class="footer-links">
                    <li><a href="#productos">Ver Catálogo</a></li>
                    <li><a href="login.php">Acceso al Sistema</a></li>
                    <li><a href="faq.php">Preguntas Frecuentes</a></li>
                    <li><a href="soporte.php">Soporte Técnico</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>Regulaciones</h4>
                <ul class="footer-links">
                    <li><a href="terminos.php">Términos y Condiciones</a></li>
                    <li><a href="privacidad.php">Política de Privacidad</a></li>
                    <li><a href="sucamec.php">Normativa SUCAMEC</a></li>
                    <li><a href="leyes.php">Leyes de Adquisición</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>Sede Central</h4>
                <p class="footer-text">Nuestra oficina física cuenta con todos los protocolos exigidos por ley para la verificación presencial de licencias y entrega de insumos.</p>
                <p class="footer-text" style="color: #ffffff; font-weight: 600;">📍 Av. Centenario, Pucallpa, Perú</p>
            </div>
        </div>

        <div class="contact-meta-row">
            <div class="contact-meta-cell">
                <span>📞 Teléfono:</span> +51 987 654 321
            </div>
            <div class="contact-meta-cell">
                <span>✉️ Correo:</span> soporte@armeriatotal.com
            </div>
            <div class="contact-meta-cell">
                <span>🔒 Seguridad:</span> Conexión Cifrada SSL 256-bit
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-copyright">
                <p>&copy; 2026 ARMERÍA TOTAL. Todos los derechos reservados. Sistema de Gestión y Suministros Homologados.</p>
            </div>
            <div class="footer-socials">
                <a href="#" class="social-icon">Facebook</a>
                <a href="#" class="social-icon">Instagram</a>
                <a href="#" class="social-icon">LinkedIn</a>
            </div>
        </div>
    </footer>

</body>
</html>