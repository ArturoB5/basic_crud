function miFuncion() {
    var datos = $('#frmAjax').serialize();

    $.ajax({
        type: "POST",
        url: "../Modelo/insertaracti.php",
        data: datos,
        success: function(r) {
            if (r != 1) {
                alert('Ingresado correctamente');
            } else {
                alert("fallo al ingresar");
            }
        }
    });

    return false;
}
