<?php
$v1 = $_GET['var1'];
if ($v1 == 1)
    include("../Vista/ingreso.php");
else {
    if ($v1 == 2)
        include("../Vista/ingresoacti.php");
    else
    if ($v1 == 3)
        include("../Vista/buscar.php");
    else
    if ($v1 == 4)
        include("../Modelo/reporte.php");
    else
    if ($v1 == 5)
        include("../Vista/mostrar.php");
    else
        echo "no se selecciono nada";
}
