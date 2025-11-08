<?PHP
session_start();  
include ("clases/mysql.inc.php");	
$db = new mod_db();

include("clases/SanitizarEntrada.php");
include("comunes/loginfunciones.php");
include("clases/objLoginAdmin.php");
	
$tokenizado = false;
 
$token_enviado = $_POST['tolog'] ?? '';
$token_almacenado = $_SESSION['csrf_token'] ?? '';

if ($token_enviado !== '' && $token_almacenado !== '' && hash_equals($token_almacenado, $token_enviado)) {
    $tokenizado = true;
} else {
	$tokenizado = false;
	error_log("[CSRF] mismatch.");
}
	
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenizado) {
             
    $Usuario = $_POST['usuario'];
    $ClaveKey = $_POST['contrasena'];
    $ipRemoto = $_SERVER['REMOTE_ADDR'];

    $Logearme = new ValidacionLogin($Usuario, $ClaveKey, $ipRemoto, $db);
    
    if ($Logearme->logger()){
        
        // --- ESTA ES LA LÍNEA QUE FALTABA ---
        // 1. AHORA SÍ, AUTENTICAMOS LA CONTRASEÑA
        $Logearme->autenticar();
        // -----------------------------------

        // 2. AHORA SÍ, PREGUNTAMOS SI EL LOGIN FUE EXITOSO
        if ($Logearme->getIntentoLogin()){
            
            // --- ¡ÉXITO! USUARIO Y CONTRASEÑA CORRECTOS ---
            // AQUÍ VA NUESTRA LÓGICA DE 2FA

            $sql = "SELECT id, secret_2fa, Nombre, Apellido, Usuario FROM usuarios WHERE Usuario = :usuario LIMIT 1";
            $stmt = $db->getConexion()->prepare($sql);
            $stmt->bindParam(':usuario', $Usuario);
            $stmt->execute();
            $userData = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($userData && !empty($userData['secret_2fa'])) {
                // CASO 1: TIENE 2FA ACTIVADO
                $_SESSION['2fa_user_id'] = $userData['id'];
                redireccionar("formularios/ingresar_codigo_2fa.php");
            } else {
                // CASO 2: NO TIENE 2FA (LOGIN NORMAL)
                $_SESSION['autenticado'] = "SI";
                $_SESSION['Usuario'] = $Logearme->getUsuario();
                $_SESSION['id_usuario'] = $userData['id'];
                $_SESSION['NombreA'] = $userData['Nombre'] . ' ' . $userData['Apellido'];
                
                if (!$Logearme->registrarIntentos()) {
                    error_log("Fallo al registrar intento de login para usuario: " . $Usuario);
                }
                
                $tokenizado = false;
                redireccionar("formularios/PanelControl.php");
            }

        } else {
            // FALLO: Contraseña incorrecta
            if (!$Logearme->registrarIntentos()) {
                error_log("Fallo al registrar intento de login para usuario: " . $Usuario);
            }
            $_SESSION["emsg"] = 1;
            session_write_close();
            redireccionar("login.php");		
        }

    } else {
        // FALLO: Usuario no existe
        if (!$Logearme->registrarIntentos()) {
            error_log("Fallo al registrar intento de login para usuario: " . $Usuario);
        }
        $_SESSION["emsg"] = 1;
        session_write_close();
        redireccionar("login.php");
    }
    
} else {
    // FALLO: No es POST o el token CSRF es inválido
    $_SESSION["emsg"] = 1;
    redireccionar("login.php");
}

?>