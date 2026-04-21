<?php
include("../Config/conexion.php");

$hora = isset($_GET['hora']) ? $_GET['hora'] : '15:00:00';
$horasPermitidas = array();

for ($i = 7; $i <= 22; $i++) {
    $horasPermitidas[] = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00:00';
}

if (!in_array($hora, $horasPermitidas, true)) {
    $hora = '15:00:00';
}

$sql = "SELECT count(id_persona) AS total FROM actividades WHERE hora='$hora'";
$resultado = mysqli_query($conexion, $sql);

while ($mostrar = mysqli_fetch_array($resultado)) {
?>
       <tr>
            <td><?php echo date('h:i A', strtotime($hora)); ?></td>
            <td><?php echo $mostrar['total']; ?></td>
       </tr>
<?php
}
?>
