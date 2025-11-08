<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Nuevo Usuario</title>
    <!-- Puedes incluir tus archivos CSS aquí si lo deseas -->
    <link rel="stylesheet" href="Estilos/Techmania.css" type="text/css" />
    <link rel="stylesheet" href="Estilos/general.css" type="text/css">
    <style>
        .registration-form {
            width: 100%;
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        .registration-form h1 {
            text-align: center;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box; /* Asegura que el padding no afecte el ancho total */
        }
        .form-submit {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div id="wrap">
    <div id="headerlogin"></div>

    <div class="registration-form">
        <h1>Formulario de Registro de Usuario</h1>
        
        <!-- El formulario enviará los datos a un archivo PHP que crearemos después -->
        <form action="procesar_registro.php" method="post">
            
            <!-- Campo: Nombre -->
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <!-- Campo: Apellido -->
            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" required>
            </div>

            <!-- Campo: Correo electrónico -->
            <div class="form-group">
                <label for="correo">Correo electrónico (será tu usuario):</label>
                <input type="email" id="correo" name="correo" required>
            </div>

            <!-- Campo: Contraseña (esto se convertirá en HashMagic en el servidor) -->
            <div class="form-group">
                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" required>
            </div>

            <!-- Campo: Sexo (M/F) -->
            <div class="form-group">
                <label for="sexo">Sexo:</label>
                <select id="sexo" name="sexo" required>
                    <option value="">-- Seleccione --</option>
                    <option value="M">Masculino</option>
                    <option value="F">Femenino</option>
                </select>
            </div>

            <div class="form-submit">
                <input type="submit" value="Registrar Usuario">
            </div>

        </form>
    </div>

    <?php include("comunes/footer.php"); ?>
</div>

</body>
</html>