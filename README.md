# CRUD Basico en PHP

Proyecto CRUD basico desarrollado con PHP, MySQL, jQuery y FPDF. Permite registrar personas, registrar actividades, realizar busquedas, generar un reporte en PDF y consultar la cantidad de personas por hora dentro de un rango entre las 7:00 AM y las 10:00 PM.

## Caracteristicas

- Registro de personas.
- Registro de actividades.
- Busqueda por ID de actividad.
- Conteo de personas por hora seleccionable.
- Generacion de reporte en PDF.
- Interfaz visual mejorada para una experiencia mas clara y ordenada.

## Tecnologias usadas

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- jQuery
- FPDF

## Estructura del proyecto

```text
basic_crud/
|-- Config/
|-- Controlador/
|-- Modelo/
|-- Publico/
|   |-- css/
|   |-- ext/
|   `-- js/
|-- Vista/
|-- fpdf182/
|-- database.sql
`-- index.html
```

## Requisitos

- XAMPP, WAMP o Laragon.
- PHP 8 o superior.
- MySQL o MariaDB.
- Navegador web.

## Instalacion

1. Copia la carpeta del proyecto dentro de tu servidor local, por ejemplo:

```text
C:\xampp\htdocs\basic_crud
```

2. Inicia `Apache` y `MySQL`.

3. Crea una base de datos llamada `datos`.

4. Importa el archivo [database.sql](./database.sql) desde phpMyAdmin o desde tu cliente SQL preferido.

5. Verifica la conexion en [Config/conexion.php](./Config/conexion.php):

```php
<?php
   $conexion = mysqli_connect('localhost','root','','nombre_de_la_base_de_datos');
?>
```

6. Abre el proyecto en tu navegador:

```text
http://localhost/basic_crud/index.html
```

## Uso

Desde la pantalla principal puedes acceder a estas opciones:

- `Ingreso persona`: registra personas en la base de datos.
- `Ingreso actividad`: registra actividades asociadas a una persona.
- `Buscar`: consulta personas relacionadas a una actividad.
- `Reporte`: genera un PDF con los datos de actividades.
- `Mostrar`: permite consultar la cantidad de personas por hora usando un listbox desde las 7:00 AM hasta las 10:00 PM.

## Nota importante

Para que el proyecto funcione correctamente, debes ejecutarlo desde `localhost` o con un servidor PHP. No abras `index.html` directamente con doble clic ni con un servidor estatico que no procese PHP.

## Posibles mejoras futuras

- Validaciones de formulario mas robustas.
- Mensajes visuales mas amigables en lugar de `alert()`.
- Edicion y eliminacion de registros.
- Seguridad en consultas SQL usando sentencias preparadas.
- Mejoras adicionales en reportes y filtros.

## Autor

Arturo Badillo  
Avalon Labs

## Invitame un cafe

Si quieres apoyar el proyecto:

<a href="https://www.paypal.com/paypalme/arararcadabra?locale.x=es_XC&country.x=EC" target="_blank">
  <img src="https://img.shields.io/badge/Invitame%20un%20cafe-PayPal-00457C?style=for-the-badge&logo=paypal&logoColor=white" alt="Invitame un cafe">
</a>
