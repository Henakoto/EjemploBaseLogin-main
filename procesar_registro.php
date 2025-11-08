<?php
session_start();

// 1. INCLUIR ARCHIVOS NECESARIOS
include("clases/mysql.inc.php");
include("clases/SanitizarEntrada.php");
include("clases/ClaseRegistrese.php"); // La nueva clase que creamos
require 'vendor/autoload.php'; // Composer para la librería 2FA

use Sonata\GoogleAuthenticator\GoogleAuthenticator;
use Sonata\GoogleAuthenticator\GoogleQrUrl;

// 2. PREPARAR LA CONEXIÓN Y VARIABLES
$pdo = new mod_db();
$arrMensaje = array(); // Array para guardar posibles errores

// 3. CREAR EL OBJETO REGISTRO
// Le pasamos los datos del formulario ($_POST), la conexión ($pdo), y el array de mensajes.
// La clase se encargará de validar los datos.
$MyRegistro = new RegistroUsuario($_POST, $pdo, $arrMensaje);

// 4. VERIFICAR SI HUBO ERRORES DE VALIDACIÓN
if (count($arrMensaje) == 0) {
    
    // --- SI NO HAY ERRORES, PROCEDEMOS ---
    try {
        // a. Guardar los datos personales del usuario
        $MyRegistro->Guardar_RegistroUsuario();

        // b. Generar el secreto 2FA
        $g = new GoogleAuthenticator();
        $secret = $g->generateSecret();

        // c. Guardar el secreto en la base de datos para este nuevo usuario
        if ($MyRegistro->GuardarMySecreto($secret)) {
            
            // d. Generar la URL para el Código QR
            $nombre_usuario = $MyRegistro->getUsuario();
            $nombre_aplicacion = 'MiSistemaLogin';
            $qrCodeUrl = GoogleQrUrl::generate($nombre_usuario, $secret, $nombre_aplicacion);

            // e. Mostrar la página con el QR (HTML copiado de la guía)
            echo '
            <!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <title>Código QR - Active su 2FA</title>
                <style>
                    body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f0f0f0; margin: 0; }
                    .qr-container { text-align: center; padding: 40px; background-color: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
                    .qr-container h1 { margin-bottom: 20px; }
                    .qr-container p { margin-bottom: 25px; }
                    .qr-container a { padding: 10px 20px; background: #007BFF; color: white; text-decoration: none; border-radius: 5px; }
                </style>
            </head>
            <body>
                <div class="qr-container">
                    <h1>¡Registro Casi Completo!</h1>
                    <p>Escanee este código QR con Google Authenticator para activar la seguridad de dos factores.</p>
                    <img src="' . $qrCodeUrl . '" alt="Escanea este QR">
                    <p>Una vez escaneado, podrá iniciar sesión.</p>
                    <a href="login.php">Ir a Iniciar Sesión</a>
                </div>
            </body>
            </html>';

        } else {
            echo "Hubo un error al guardar el secreto de 2FA.";
        }

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Error de entrada duplicada (correo ya existe)
            echo "<h1>Error: El correo electrónico ya está registrado.</h1>";
            echo '<a href="registro.php">Volver a intentarlo</a>';
        } else {
            echo "<h1>Error en la base de datos:</h1> " . $e->getMessage();
        }
    }

} else {
    // --- SI HUBO ERRORES, MOSTRARLOS ---
    echo "<h1>Error en el formulario:</h1>";
    echo "<ul>";
    foreach ($arrMensaje as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo '<a href="registro.php">Volver a intentarlo</a>';
}
?>