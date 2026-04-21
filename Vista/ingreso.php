<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingreso de persona</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Publico/css/app.css">
    <script src="../Publico/ext/bootstrap/js/jquery-3.2.1.min.js"></script>
    <script src="../Publico/js/Ajax.js"></script>
</head>

<body class="app-page">
    <main class="page-shell">
        <div class="topbar">
            <a class="back-link" href="../index.html">Inicio</a>
        </div>

        <section class="page-card reveal">
            <div class="page-header">
                <div>
                    <span class="eyebrow" style="background: rgba(15, 118, 110, 0.12); color: var(--primary-dark);">Registro</span>
                    <h1 class="page-title">Ingresar persona</h1>
                </div>
            </div>

            <form action="" id="frmAjax" method="POST">
                <div class="form-grid">
                    <div class="field">
                        <label for="id_persona">ID persona</label>
                        <input type="number" name="id_persona" id="id_persona" placeholder="Ej. 12">
                    </div>
                    <div class="field">
                        <label for="nombres">Nombres</label>
                        <input type="text" name="nombres" id="nombres" placeholder="Nombre">
                    </div>
                    <div class="field">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" name="apellidos" id="apellidos" placeholder="Apellido">
                    </div>
                    <div class="field field--full">
                        <label for="direccion">Direccion</label>
                        <input type="text" name="direccion" id="direccion" placeholder="Direccion">
                    </div>
                    <div class="field field--full">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="correo@ejemplo.com">
                    </div>
                </div>

                <div class="actions">
                    <input class="btn-primary" type="button" id="btnguardar" value="Guardar persona" onclick="miFuncion()">
                    <a class="btn-secondary" href="../index.html">Cancelar</a>
                </div>
            </form>
        </section>
    </main>
    <script>
        function validarEmail(email) {
            if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3,4})+$/.test(email)) {
                alert("La dirección de email " + email + " es correcta.");
            } else {
                alert("La dirección de email es incorrecta.");
            }
        }
    </script>
</body>

</html>