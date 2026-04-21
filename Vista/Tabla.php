<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de datos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Publico/css/app.css">
</head>
<body class="app-page">
    <main class="page-shell page-shell--wide">
        <div class="topbar">
            <a class="back-link" href="../Vista/buscar.php">Nueva busqueda</a>
            <span class="topbar-label">Resultado de consulta</span>
        </div>

        <section class="page-card reveal">
            <div class="page-header">
                <div>
                    <span class="eyebrow" style="background: rgba(15, 118, 110, 0.12); color: var(--primary-dark);">Resultados</span>
                    <h1 class="page-title">Datos encontrados</h1>
                    <p class="page-subtitle">Personas asociadas a la actividad consultada.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Direccion</th>
                        </tr>
                    </thead>
                    <tbody>
