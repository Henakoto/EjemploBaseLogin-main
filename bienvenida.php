<?php 
// Inicia la sesión para poder acceder a las variables de sesión
session_start();

// Incluimos un archivo que comprueba si el usuario realmente ha iniciado sesión
// Si no ha iniciado sesión, lo redirige a login.php
include("comunes/ComprobarLogin.php"); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Página de Bienvenida</title>
    <link href="Estilos/Techmania.css" rel="stylesheet" type="text/css" />
</head>

<body>
<div id="wrap">
    <div id="header">
        <?PHP include("comunes/cabecera.php");?>
    </div>
    
    <div id="main">
        <h1>¡Bienvenido al Sistema!</h1>
        
        <!-- Mostramos el nombre del usuario que está en la sesión -->
        <h2><?php echo isset($_SESSION["NombreA"]) ? $_SESSION["NombreA"] : "Usuario"; ?></h2>
        <p>&nbsp;</p>
      
        <!-- ESTE ES EL ENLACE IMPORTANTE QUE NECESITAMOS -->
        <p><a href="activar_2fa.php" style="font-size: 16px; color: blue;">Activar Autenticación de Dos Factores (2FA)</a></p>
      
        <p>&nbsp;</p>
        <p><a href="salir.php">Salir del Sistema</a></p>
    </div>
    
    <div id="footer">
        <?PHP include("comunes/footer.php");?>
    </div>
</div>
</body>
</html>