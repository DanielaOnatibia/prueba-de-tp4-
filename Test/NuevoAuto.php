<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Auto</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .formulario-container { background-color: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); width: 100%; max-width: 500px; box-sizing: border-box; }
        h1 { text-align: center; color: #333; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: #555; }
        input[type="text"], input[type="submit"] { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-size: 16px; }
        input[type="submit"] { background-color: #007BFF; color: white; border: none; cursor: pointer; font-weight: 600; transition: background-color 0.3s ease; }
        input[type="submit"]:hover { background-color: #0056b3; }
        .mensaje-error { color: #d9534f; margin-top: 5px; font-size: 14px; display: none; }
    </style>
</head>
<body>
    <div class="formulario-container">
        <h1>Registrar Nuevo Auto</h1>
        <form id="form-nuevo-auto" action="accionNuevoAuto.php" method="POST">
            <div class="form-group">
                <label for="patente">Patente:</label>
                <input type="text" id="patente" name="patente" required>
                <div id="error-patente" class="mensaje-error">La patente es obligatoria.</div>
            </div>
            
            <div class="form-group">
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" required>
                <div id="error-marca" class="mensaje-error">La marca es obligatoria.</div>
            </div>

            <div class="form-group">
                <label for="modelo">Modelo:</label>
                <input type="text" id="modelo" name="modelo" required>
                <div id="error-modelo" class="mensaje-error">El modelo es obligatorio.</div>
            </div>

            <div class="form-group">
                <label for="dni_duenio">DNI del Dueño:</label>
                <input type="text" id="dni_duenio" name="dni_duenio" required>
                <div id="error-dni-duenio" class="mensaje-error">El DNI del dueño es obligatorio.</div>
            </div>

            <input type="submit" value="Guardar Auto">
        </form>
    </div>

    <script>
        document.getElementById('form-nuevo-auto').addEventListener('submit', function(event) {
            let isValid = true;
            const campos = ['patente', 'marca', 'modelo', 'dni_duenio'];
            
            campos.forEach(campo => {
                const input = document.getElementById(campo);
                const errorDiv = document.getElementById('error-' + campo.replace('_', '-'));
                if (input.value.trim() === '') {
                    isValid = false;
                    errorDiv.style.display = 'block';
                } else {
                    errorDiv.style.display = 'none';
                }
            });

            if (!isValid) {
                event.preventDefault(); // Evita que el formulario se envíe si hay errores
            }
        });
    </script>
</body>
</html>
