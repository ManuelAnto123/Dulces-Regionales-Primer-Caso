<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas Frecuentes (FAQ) - Armería Total</title>
    <style>
        :root {
            --primary-dark: #0b1115;
            --bg-body: #101920;
            --card-bg: #16222f;
            --accent-gold: #d4af37;
            --text-light: #ffffff;
            --text-muted: #a0aec0;
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-light);
            margin: 0;
            padding: 40px 20px;
        }
        .content-page {
            max-width: 800px;
            margin: 0 auto;
            background: var(--card-bg);
            padding: 40px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        h1 { color: var(--accent-gold); border-bottom: 2px solid var(--accent-gold); padding-bottom: 15px; margin-bottom: 30px; }
        
        details {
            background: rgba(255, 255, 255, 0.02);
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }
        summary {
            padding: 15px;
            cursor: pointer;
            font-weight: 600;
            color: var(--accent-gold);
            outline: none;
        }
        summary:hover { background: rgba(214, 175, 55, 0.1); }
        .faq-content { padding: 15px 20px; color: var(--text-muted); line-height: 1.6; border-top: 1px solid rgba(255, 255, 255, 0.05); }
        
        .btn-back {
            display: inline-block;
            margin-top: 30px;
            color: var(--primary-dark);
            background: var(--accent-gold);
            text-decoration: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-back:hover { opacity: 0.9; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="content-page">
        <h1>Preguntas Frecuentes (FAQ)</h1>
        
        <details>
            <summary>¿Cómo realizo un pedido de armamento?</summary>
            <div class="faq-content">Debe seleccionar el producto en el catálogo y completar el formulario de solicitud. Nuestro equipo verificará su documentación legal antes de proceder.</div>
        </details>

        <details>
            <summary>¿Qué documentos necesito para comprar?</summary>
            <div class="faq-content">Es obligatorio contar con DNI vigente y la licencia emitida por SUCAMEC correspondiente al tipo de arma solicitada.</div>
        </details>

        <a href="Pagina.php" class="btn-back">← Volver al Catálogo</a>
    </div>
</body>
</html>