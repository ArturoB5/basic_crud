<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busqueda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Publico/css/app.css">
</head>

<body class="app-page">
    <main class="page-shell">
        <div class="topbar">
            <a class="back-link" href="../index.html">Volver al Inicio</a>
        </div>

        <section class="page-card reveal">
            <div class="page-header">
                <div>
                    <span class="eyebrow" style="background: rgba(15, 118, 110, 0.12); color: var(--primary-dark);">Busqueda</span>
                    <h1 class="page-title">Buscar por ID de actividad</h1>
                </div>
            </div>

            <form action="../Modelo/buscar.php" method="POST">
                <div class="form-grid">
                    <div class="field field--full">
                        <label for="id_actividad">ID de la actividad</label>
                        <input type="text" name="id_actividad" id="id_actividad" placeholder="Escribe el ID que deseas consultar">
                    </div>
                </div>
                <div class="actions">
                    <input class="btn-primary" type="submit" value="Buscar">
                    <a class="btn-secondary" href="../index.html">Regresar</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>