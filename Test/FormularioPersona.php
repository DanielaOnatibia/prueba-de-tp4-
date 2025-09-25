<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Persona</title>
</head>
<body>
    <h1>Registro de una Nueva Persona</h1>
    <form action="ProcesarPersona.php" method="POST">
        <label for="nroDni">Nro. de DNI:</label><br>
        <input type="text" id="nroDni" name="nroDni" required><br><br>

        <label for="apellido">Apellido:</label><br>
        <input type="text" id="apellido" name="apellido" required><br><br>

        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="fechaNac">Fecha de Nacimiento:</label><br>
        <input type="date" id="fechaNac" name="fechaNac" required><br><br>

        <label for="telefono">Teléfono:</label><br>
        <input type="text" id="telefono" name="telefono" required><br><br>

        <label for="domicilio">Domicilio:</label><br>
        <input type="text" id="domicilio" name="domicilio" required><br><br>

        <input type="submit" value="Guardar Persona">
    </form>
</body>
</html>