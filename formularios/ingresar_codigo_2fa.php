<?php
session_start();
// Incluimos los archivos necesarios. Usamos ../ para subir un nivel desde la carpeta 'formularios'
require '../vendor/autoload.php';
include("../clases/mysql.inc.php");

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

// SEGURIDAD: Si un usuario llega aquí sin haber pasado por el login, lo echamos.
if (!isset($_SESSION['2fa_user_id'])) {
    header('Location: ../login.php');
    exit();
}

// LÓGICA CUANDO EL USUARIO ENVÍA EL FORMULARIO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['2fa_user_id'];
    $codigoIngresado = $_POST['codigo_2fa'];

    // 1. Conectar a la base de datos para obtener el secreto del usuario.
    $db = new mod_db();
    $conn = $db->getConexion();
    
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = :id");
    $stmt->bindParam(':id', $userId);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Verificar el código ingresado contra el secreto guardado.
    $g = new GoogleAuthenticator();
    if ($user && $g->checkCode($user['secret_2fa'], $codigoIngresado)) {
        // ¡CÓDIGO CORRECTO!
        
        // a. Limpiamos la sesión temporal.
        unset($_SESSION['2fa_user_id']);
        
        // b. Regeneramos la sesión por seguridad.
        session_regenerate_id(true);

        // c. Creamos las sesiones de login definitivas (como en index.php).
        $_SESSION['autenticado'] = "SI";
        $_SESSION['Usuario'] = $user['Usuario'];
        $_SESSION['id_usuario'] = $user['id'];
        $_SESSION['NombreA'] = $user['Nombre'] . ' ' . $user['Apellido'];

        // d. Redirigimos al Panel de Control. ¡Login completado!
        header('Location: PanelControl.php');
        exit();

    } else {
        // CÓDIGO INCORRECTO
        $_SESSION['2fa_error'] = "El código de verificación es incorrecto. Inténtalo de nuevo.";
        // Recargamos la misma página para que el usuario vuelva a intentarlo.
        header('Location: ingresar_codigo_2fa.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación de Dos Factores</title>
    <!-- Usamos las rutas relativas correctas para los CSS -->
    <link rel="stylesheet" href="../Estilos/Techmania.css" type="text/css" />
    <link rel="stylesheet" href="../Estilos/general.css" type="text/css">
    <style>
        .container-2fa {
            width: 100%; max-width: 450px; margin: 50px auto; padding: 30px;
            border: 1px solid #ddd; border-radius: 8px; text-align: center; background-color: #f9f9f9;
        }
        .container-2fa input[type="text"] {
            padding: 10px; font-size: 1.5em; letter-spacing: 8px; text-align: center;
            width: 80%; margin-bottom: 20px; border: 1px solid #ccc;
        }
        .error-message { color: #d32f2f; margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <div id="wrap">
        <div id="headerlogin"></div>
        <div class="container-2fa">
            <h2>Verificación de Seguridad Requerida</h2>
            <p>Abre tu aplicación de autenticación (ej. Google Authenticator) e ingresa el código de 6 dígitos.</p>
            
            <form action="ingresar_codigo_2fa.php" method="post">
                <input type="text" name="codigo_2fa" maxlength="6" pattern="\d{6}" required autocomplete="off" autofocus>
                <br>
                <input name="Submit" type="submit" value="Verificar e Ingresar" />
            </form>

            <?php
            // Mostramos el mensaje de error si existe
            if (isset($_SESSION['2fa_error'])) {
                echo '<p class="error-message">' . $_SESSION['2fa_error'] . '</p>';
                unset($_SESSION['2fa_error']); // Limpiar el error para que no se muestre de nuevo
            }
            ?>
        </div>
        <?php include("../comunes/footer.php"); ?>
    </div>
</body>
</html>