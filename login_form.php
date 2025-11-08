<!DOCTYPE html>
<html lang="es">
<head>

<meta name="Description" content="Ejemplo de Login" />
<meta name="Keywords" content="your, keywords" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="Distribution" content="Global" />
<meta name="Author" content="Irina Fong - dreamsweb7@gmail.com" />
<meta name="Robots" content="index,follow" />

<script src="jquery/jquery-latest.js" type="text/javascript"></script> 
<script src="jquery/jquery.validate.js"  type="text/javascript"></script>
<link rel="shortcut icon"  href="patria/5564844.png">

<link rel="stylesheet" href="css/cmxform.css" type="text/css" />
<link rel="stylesheet" href="Estilos/Techmania.css" type="text/css" />
<link rel="stylesheet" href="Estilos/general.css"   type="text/css">
<title>Ejemplo de Prueba del Login</title>

<script type="text/javascript">
  $(document).ready(function(){
    $("#deteccionUser").validate({
 		 rules: {
    		usuario: "required",
			contrasena: "required",
		 }//fin de rules
	});//fin de validate	
 });
</script>
  
<style>
/* ... (Tu estilo de alerta de error se queda igual) ... */
.alerta-error{
    background-color: #fff9f9;
    color: #6a0e0e;
    border: 1px solid #eee;
    border-left: 5px solid #d32f2f;
    border-radius: 4px; 
    padding: 12px 18px; 
    margin: 10px auto; 
    display: flex;
    align-items: center;
    max-width: 450px;
    font-size: 15px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}
/* Estilo para el botón de registro */
.btn-registro {
    display: inline-block;
    padding: 8px 15px;
    background-color: #28a745; /* Un color verde */
    color: white;
    text-align: center;
    text-decoration: none;
    border-radius: 4px;
    margin-top: 10px;
}
</style>

</head>

<body>
<!-- wrap starts here -->	
<div id="wrap">
  <div id="headerlogin"></div>
  <p>
    <a href=""><img src="img/regresar.gif" alt="Atr&aacute;s" width="90" height="30" longdesc="login.php" /></a>
  </p>

    <?php
    // Generar y almacenar token CSRF
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $csrf_token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $csrf_token;
    ?>

   <div align="center">
    <form  class="cmxform" id="deteccionUser"  name="deteccionUser" method="post" action="index.php">
           <br />
              
          <input type="hidden" name="tolog"  id="tolog"  value="<?php echo $csrf_token; ?>">
          <table width="89%" border="0" align="center">
            <tr>
              <td height="19" colspan="2"  align="center">Ing. Web | UTP</td>
            </tr>
            <tr>
              <td width="25%">Usuario:</td>
              <td width="42%"><input  id="usuario" name="usuario" type="text" minlength="4" /></td>
            </tr>
            <tr>
              <td>Contrase&ntilde;a:</td>
              <td>
                <div style="position: relative;">
                  <input id="contrasena" name="contrasena" type="password" />
                  <span id="toggleContrasena" style="position:absolute; right:8px; top:50%; transform: translateY(-50%); cursor:pointer; user-select:none;">👁️</span>
                </div>
              </td>
            </tr>
            
			<tr>
                <td colspan="2" align="center">                     
                    <div align="center"><input name="Submit" type="submit" class="clear" value="Buscar" />
                    (*Dos clic o enter para entrar)</div>
                </td>
            </tr>

            <!-- ============================================= -->
            <!-- ==       BOTÓN DE REGISTRO AÑADIDO AQUÍ      == -->
            <!-- ============================================= -->
            <tr>
                <td colspan="2" align="center">
                    <p>¿No tienes una cuenta?</p>
                    <a href="registro.php" class="btn-registro">Regístrate Aquí</a>
                </td>
            </tr>
            <!-- ============================================= -->
           
          </table>
          
          <div id="error"><font color="#FF0000">
          <?php
            if (!empty($_SESSION["emsg"]) && $_SESSION["emsg"] == 1) {
            echo '<div class="alerta-error">';
            echo '<strong>¡Error de Autenticación!</strong> Usuario o contraseña incorrectos. Por favor, vuelva a intentarlo.';
            echo '</div>';
            
            // Eliminar la variable de sesión para que no se muestre de nuevo
            unset($_SESSION["emsg"]);
            }
          ?>
          </font>
          <br />
          </div>
    </form>
    </div>
    <br />

  
  <?PHP include("comunes/footer.php");?>
  <!-- wrap ends here -->		
</div>

<script>
const toggle = document.getElementById('toggleContrasena');
const input = document.getElementById('contrasena');

toggle.addEventListener('click', () => {
  const isPassword = input.type === 'password';
  input.type = isPassword ? 'text' : 'password';
  toggle.textContent = isPassword ? '🙈' : '👁️'; // cambia el icono
});
</script>
</body>
</html>