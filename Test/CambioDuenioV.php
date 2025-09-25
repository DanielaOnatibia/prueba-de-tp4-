<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambio de Dueño</title>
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
        <h1>Cambio de Dueño de Auto</h1>
        <form id="form-cambio-duenio" action="accionCambioDuenio.php" method="POST">
            <div class="form-group">
                <label for="patente">Patente del Auto:</label>
                <input type="text" id="patente" name="patente" required>
                <div id="error-patente" class="mensaje-error">La patente es obligatoria.</div>
            </div>
            
            <div class="form-group">
                <label for="dni_duenio_nuevo">DNI del Nuevo Dueño:</label>
                <input type="text" id="dni_duenio_nuevo" name="dni_duenio_nuevo" required>
                <div id="error-dni" class="mensaje-error">El DNI del nuevo dueño es obligatorio.</div>
            </div>

            <input type="submit" value="Realizar Cambio">
        </form>
    </div>

    <script>
        document.getElementById('form-cambio-duenio').addEventListener('submit', function(event) {
            let isValid = true;
            const patenteInput = document.getElementById('patente');
            const dniInput = document.getElementById('dni_duenio_nuevo');
            const patenteError = document.getElementById('error-patente');
            const dniError = document.getElementById('error-dni');

            if (patenteInput.value.trim() === '') {
                isValid = false;
                patenteError.style.display = 'block';
            } else {
                patenteError.style.display = 'none';
            }

            if (dniInput.value.trim() === '') {
                isValid = false;
                dniError.style.display = 'block';
            } else {
                dniError.style.display = 'none';
            }

            if (!isValid) {
                event.preventDefault(); // Evita que el formulario se envíe si hay errores
            }
        });
    </script>
</body>
</html>
