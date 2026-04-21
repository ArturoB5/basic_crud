<?php
 include("../Config/conexion.php");
   echo "error";
$id_actividad =$_POST['id_actividad'];
$id_persona =$_POST['id_persona'];
$fecha =$_POST['fecha'];
$hora =$_POST['hora'];
$descricpion =$_POST['descripcion'];
$sql="INSERT into actividades(id_actividad,id_persona,fecha,hora,descripcion) values('$id_actividad','$id_persona','$fecha','$hora','$descripcion')";
mysqli_query($conexion,$sql);
?>