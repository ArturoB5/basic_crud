<?php
$id = $_POST['id_actividad'];
include("../Config/conexion.php");
$sql = "SELECT nombres, direccion FROM persona AS A INNER JOIN actividades AS B ON A.id_persona = B.id_persona WHERE id_actividad = $id";
$resultado = mysqli_query($conexion, $sql);
include("../Vista/Tabla.php");

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($mostrar = mysqli_fetch_array($resultado)) {
?>
        <tr>
            <td><?php echo $mostrar['nombres']; ?></td>
            <td><?php echo $mostrar['direccion']; ?></td>
        </tr>
<?php
    }
} else {
?>
        <tr class="empty-row">
            <td colspan="2">No se encontraron resultados para ese ID de actividad.</td>
        </tr>
<?php
}
?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
