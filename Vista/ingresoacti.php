<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingreso de actividad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Publico/css/app.css">
    <script src="../Publico/ext/bootstrap/js/jquery-3.2.1.min.js"></script>
    <script src="../Publico/js/Ajax2.js"></script>
</head>

<body class="app-page">
    <main class="page-shell">
        <div class="topbar">
            <a class="back-link" href="../index.html">Inicio</a>
        </div>
        <section class="page-card reveal">
            <div class="page-header">
                <div>
                    <span class="eyebrow" style="background: rgba(217, 119, 69, 0.12); color: #8d4b20;">Actividad</span>
                    <h1 class="page-title">Ingresar actividad</h1>
                </div>
            </div>

            <form action="" id="frmAjax" method="POST">
                <div class="form-grid">
                    <div class="field">
                        <label for="id_persona">ID persona</label>
                        <input type="number" name="id_persona" id="id_persona" placeholder="Ej. 2">
                    </div>
                    <div class="field">
                        <label for="id_actividad">ID actividad</label>
                        <input type="text" name="id_actividad" id="id_actividad" placeholder="Ej. 10">
                    </div>
                    <div class="field">
                        <label for="fecha">Fecha</label>
                        <input type="date" name="fecha" id="fecha" placeholder="Fecha">
                    </div>
                    <div class="field">
                        <label for="hora">Hora</label>
                        <input type="time" name="hora" id="hora" placeholder="Hora">
                    </div>
                    <div class="field field--full">
                        <label for="descricpion">Descripcion</label>
                        <input type="text" name="descripcion" id="descricpion" placeholder="Describe la actividad">
                    </div>
                </div>

                <div class="actions">
                    <input class="btn-primary" type="button" id="btnguardar" value="Guardar actividad" onclick="miFuncion()">
                    <a class="btn-secondary" href="../index.html">Cancelar</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>