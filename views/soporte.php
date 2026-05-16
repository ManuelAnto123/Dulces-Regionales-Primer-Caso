<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soporte Técnico - Armería Total</title>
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
        }
        h1 { color: var(--accent-gold); border-bottom: 2px solid var(--accent-gold); padding-bottom: 15px; }
        
        .support-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .support-card {
            background: rgba(255,255,255,0.03);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .support-card h3 { color: var(--accent-gold); margin-top: 0; }
        .support-card p { color: var(--text-muted); font-size: 0.9rem; }

        .btn-back {
            display: inline-block;
            color: var(--primary-dark);
            background: var(--accent-gold);
            text-decoration: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="content-page">
        <h1>Soporte Técnico</h1>
        <p style="color: var(--text-muted)">Nuestro equipo operativo está disponible para asistirle en procesos técnicos y regulatorios.</p>
        
        <div class="support-grid">
            <div class="support-card">
                <h3>📞 Teléfono</h3>
                <p>Central Operativa:<br>+51 987 654 321</p>
            </div>
            <div class="support-card">
                <h3>✉️ Correo</h3>
                <p>Consultas Técnicas:<br>soporte@armeriatotal.com</p>
            </div>
        </div>

        <p style="color: var(--text-muted); font-size: 0.85rem; border-top: 1px solid rgba(255,255,255,0.1); pt: 20px;">Tiempo de respuesta estimado: 2 a 4 horas laborables.</p>

        <a href="Pagina.php" class="btn-back">← Volver al inicio</a>
    </div>
</body>
</html>