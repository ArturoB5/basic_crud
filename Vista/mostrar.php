<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../Publico/css/app.css">
</head>

<?php
$horaSeleccionada = isset($_GET['hora']) ? $_GET['hora'] : '15:00:00';
$horaTimestamp = strtotime($horaSeleccionada);

if ($horaTimestamp === false) {
    $horaSeleccionada = '15:00:00';
    $horaTimestamp = strtotime($horaSeleccionada);
}
?>

<body class="app-page">
    <main class="page-shell page-shell--wide">
        <div class="topbar">
            <a class="back-link" href="../index.html">Inicio</a>
        </div>
        <section class="page-card reveal">
            <div class="page-header">
                <div>
                    <span class="eyebrow" style="background: rgba(217, 119, 69, 0.12); color: #8d4b20;">Resumen</span>
                    <h1 class="page-title">Cantidad de personas por horario</h1>
                    <p class="page-subtitle">Selecciona una hora entre las 7:00 AM y las 10:00 PM para consultar el conteo.</p>
                </div>
                <div class="kpi-strip">Hora de control: <?php echo date('h:i A', $horaTimestamp); ?></div>
            </div>

            <form action="" method="GET">
                <input type="hidden" name="var1" value="5">
                <div class="form-grid">
                    <div class="field">
                        <label for="hora">Hora a consultar</label>
                        <select name="hora" id="hora" class="select-field">
                            <?php for ($hora = 7; $hora <= 22; $hora++) {
                                $valor = str_pad($hora, 2, '0', STR_PAD_LEFT) . ':00:00';
                                $etiqueta = date('h:i A', strtotime($valor));
                                $selected = $horaSeleccionada === $valor ? 'selected' : '';
                            ?>
                                <option value="<?php echo $valor; ?>" <?php echo $selected; ?>><?php echo $etiqueta; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="actions">
                    <button class="btn-primary" type="submit">Mostrar cantidad</button>
                </div>
            </form>
            <br>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Hora</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php include("../Modelo/mostrar.php"); ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>

</html>