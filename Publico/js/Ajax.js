function miFuncion() {
    var datos = $('#frmAjax').serialize();

    $.ajax({
        type: "POST",
        url: "../Modelo/insertar.php",
        data: datos,
        success: function(r) {
            if (r != 1) {
                alert('Ingresado correctamente');
            } else {
                alert("fallo al ingresar");

                mail = document.getElementById("email").value;
                if (!(/\w+([-+.']\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)/.test(mail))) {
                    return false;
                }
            }
        }
    });

    return false;
}
