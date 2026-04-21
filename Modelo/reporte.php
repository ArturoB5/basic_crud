<?php
include("../Vista/Plantilla.php");
include("../Config/conexion.php");
$sql = "SELECT A.id_persona, id_actividad, fecha, hora, descripcion from persona as A inner join actividades as B on A.id_persona = B.id_persona";
$resultado=mysqli_query($conexion,$sql);
$pdf=new PDF();
$pdf-> AliasNbPages();
$pdf->AddPage();
$pdf -> Cell(40,6,'ID persona',1,0,'C');
$pdf -> Cell(40,6,'ID actividad',1,0,'C');
$pdf -> Cell(30,6,'Fecha',1,0,'C');
$pdf -> Cell(30,6,'Hora',1,0,'C');
$pdf -> Cell(40,6,'Descripcion',1,1,'C');
$pdf -> SetFont('Arial', 'B', 10);
while($mostrar = mysqli_fetch_array($resultado))
 {
    $pdf->Cell(40,6,$mostrar['id_persona'],1,0,'C');
    $pdf->Cell(40,6,$mostrar['id_actividad'],1,0,'C');
    $pdf->Cell(30,6,$mostrar['fecha'],1,0,'C');
    $pdf->Cell(30,6,$mostrar['hora'],1,0,'C');
    $pdf->Cell(40,6,$mostrar['descripcion'],1,1,'C');
 }
$pdf->Output();
?>


