<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Auto</title>
</head>
<body>
    <h1>Registro de un Nuevo Auto</h1>
    <form action="ProcesarAuto.php" method="POST">
        <label for="patente">Patente:</label><br>
        <input type="text" id="patente" name="patente" required><br><br>

        <label for="marca">Marca:</label><br>
        <input type="text" id="marca" name="marca" required><br><br>

        <label for="modelo">Modelo:</label><br>
        <input type="number" id="modelo" name="modelo" required><br><br>

        <label for="dniDuenio">DNI del Dueño:</label><br>
        <input type="text" id="dniDuenio" name="dniDuenio" required><br><br>

        <input type="submit" value="Guardar Auto">
    </form>
</body>
</html>