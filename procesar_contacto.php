<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $mensaje = $_POST['mensaje'];

    $sql = "INSERT INTO contactos (nombre, correo, mensaje) VALUES ('$nombre', '$correo', '$mensaje')";
    if ($conn->query($sql) === TRUE) {
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Confirmación</title>
            <link rel='stylesheet' href='style.css'>
        </head>
        <body class='mensaje'>
            <div class='mensaje-exito'>
                Mensaje enviado correctamente. ¡Gracias por contactarme!<br><br>
                <a href='index.php' class='btn-volver'>Volver al inicio</a>
            </div>
        </body>
        </html>";
    } else {
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <title>Error</title>
            <link rel='stylesheet' href='style.css'>
        </head>
        <body class='mensaje'>
            <div class='mensaje-error'>
                Error: " . $conn->error . "
            </div>
        </body>
        </html>";
    }
}
?>