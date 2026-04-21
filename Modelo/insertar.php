<?php
 include("../Config/conexion.php");
   echo "error";
$id_persona =$_POST['id_persona'];
$nombres =$_POST['nombres'];
$apellidos =$_POST['apellidos'];
$direccion =$_POST['direccion'];
$email =$_POST['email'];
$sql="INSERT into persona(id_persona,nombres,apellidos,direccion,email) values('$id_persona','$nombres','$apellidos','$direccion','$email')";
mysqli_query($conexion,$sql);
?>