<?php
final class RegistroUsuario {
    
    // Propiedades (variables) para guardar los datos del usuario
    private $id;
    private $Nombre;
    private $Apellido;
    private $Usuario;
    private $Correo;
    private $contrasena;
    private $sexo;
    private $hastGenerado;
    
    // Propiedad para la conexión a la base de datos
    private $pdo;

    // El constructor se ejecuta al crear un nuevo objeto.
    // Recoge los datos del formulario y los asigna a las propiedades.
    public function __construct($datos, $pdo, &$arrMensaje) {
        $this->pdo = $pdo;

        // Validamos y asignamos cada campo del formulario
        if (isset($datos["nombre"]) && !empty($datos["nombre"])) {
            $this->Nombre = SanitizarEntrada::limpiarCadena($datos["nombre"]);
        } else {
            $arrMensaje[] = "El nombre es obligatorio.";
        }

        if (isset($datos["apellido"]) && !empty($datos["apellido"])) {
            $this->Apellido = SanitizarEntrada::limpiarCadena($datos["apellido"]);
        } else {
            $arrMensaje[] = "El apellido es obligatorio.";
        }
        
        // En tu DB, Correo y Usuario son campos distintos. Usamos Correo para ambos.
        if (isset($datos["correo"]) && !empty($datos["correo"])) {
            $this->Correo = SanitizarEntrada::limpiarCadena($datos["correo"]);
            $this->Usuario = SanitizarEntrada::limpiarCadena($datos["correo"]); // Usamos el correo como usuario
        } else {
            $arrMensaje[] = "El correo es obligatorio.";
        }

        if (isset($datos["contrasena"]) && !empty($datos["contrasena"])) {
            $this->contrasena = $datos["contrasena"];
        } else {
            $arrMensaje[] = "La contraseña es obligatoria.";
        }

        if (isset($datos["sexo"]) && !empty($datos["sexo"])) {
            $this->sexo = $datos["sexo"];
        } else {
            $arrMensaje[] = "Debe seleccionar un sexo.";
        }
    }

    // Método privado para encriptar la contraseña
    private function encriptarClave() {
        $this->hastGenerado = password_hash($this->contrasena, PASSWORD_BCRYPT);
    }

    // Método principal para guardar el usuario en la BD
    public function Guardar_RegistroUsuario() {
        // 1. Encriptamos la contraseña
        $this->encriptarClave();

        // 2. Preparamos los datos para la inserción
        $data = array(
            "Nombre" => $this->Nombre,
            "Apellido" => $this->Apellido,
            "Usuario" => $this->Usuario,
            "Correo" => $this->Correo,
            "Sexo" => $this->sexo,
            "HashMagic" => $this->hastGenerado,
            "FechaSistema" => date("Y-m-d H:i:s") // Fecha actual
        );
        
        // 3. Usamos el método de tu clase de BD para insertar
        $this->pdo->insertSeguro("usuarios", $data);
        
        // 4. Guardamos el ID del usuario recién creado para usarlo después
        $this->id = $this->pdo->getConexion()->lastInsertId();
    }
    
    // Método para guardar el secreto 2FA para el usuario actual
    public function GuardarMySecreto($secreto) {
        $datoSecreto = array("secret_2fa" => $secreto);
        $condicion = array("id" => $this->id);
        
        // Usamos un método de actualización de tu clase de BD
        // Si no tienes `updateSeguro`, tendríamos que adaptarlo.
        return $this->pdo->updateSeguro("usuarios", $datoSecreto, $condicion);
    }

    // Método "getter" para obtener el nombre de usuario
    public function getUsuario() {
        return $this->Usuario;
    }
}
?>