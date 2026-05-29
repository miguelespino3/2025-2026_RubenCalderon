<?php http_response_code(404); ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Página no encontrada | Calderón Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <main style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:2rem;">
        <div style="text-align:center;max-width:500px;">
            <p style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.4em;color:var(--dorado);font-weight:700;margin-bottom:1.5rem;">Error 404</p>
            <h1 style="font-family:'Playfair Display',serif;font-style:italic;font-size:clamp(2rem,5vw,3.5rem);color:rgba(255,255,255,0.85);line-height:1.2;margin-bottom:1.5rem;">Página no <em style="color:var(--dorado);">encontrada</em></h1>
            <p style="color:rgba(255,255,255,0.5);font-size:0.875rem;line-height:1.8;margin-bottom:2.5rem;">La página que buscas no existe o ha sido movida.<br>Vuelve al inicio y sigue explorando nuestra colección.</p>
            <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
                <a href="/proyectoFinalGrado/calderonDrive/app/views/inicio.php" 
                style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.85rem 2rem;background:linear-gradient(45deg,#b8880f,#d4a017);color:#121212;border-radius:9999px;text-decoration:none;font-weight:700;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.2em;">
                    Volver al inicio
                </a>
                <a href="/proyectoFinalGrado/calderonDrive/app/views/vehiculos.php"
                style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.85rem 2rem;border:1px solid rgba(212,160,23,0.4);color:rgba(255,255,255,0.7);border-radius:9999px;text-decoration:none;font-weight:700;font-size:0.75rem;text-transform:uppercase;letter-spacing:0.2em;">
                    Ver vehículos
                </a>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>
    <script src="../../public/js/nav.js"></script>
    <script src="../../public/js/bocadilloUsuario.js"></script>
</body>
</html>