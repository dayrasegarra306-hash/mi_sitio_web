<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Contacto</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Formulario de contacto</h2>
  <form action="procesar_contacto.php" method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" required><br>
    <label>Correo:</label>
    <input type="email" name="correo" required><br>
    <label>Mensaje:</label>
    <textarea name="mensaje" required></textarea><br>
    <button type="submit">Enviar</button>
  </form>
</body>
</html>