<?php 
// =======================================
// CLASE DE CONEXIÓN A BASE DE DATOS (MVC)
// =======================================
class Conexion{	
// ------------------------
// MÉTODO ESTÁTICO CONECTAR
// ------------------------  
    public static function Conectar() {   
    // define() crea una constante llamada 'servidor'.
    // 'localhost' indica que la base de datos está en tu PC local.     
        define('servidor', 'localhost');
        define('nombre_bd', 'sistemacurso');  // Constante con el nombre de tu base de datos.
        define('usuario', 'root'); // Usuario de MySQL. En XAMPP por defecto siempre es "root".
        define('password', 'oracle'); // Contraseña del usuario MySQL. Puede estar vacía "" si no usa password.					        
        $opciones = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');			
        try{ // BLOQUE DE CONTROL DE ERRORES
            $conexion = new PDO("mysql:host=".servidor."; dbname=".nombre_bd, usuario, password, $opciones); // CREACIÓN DE LA CONEXIÓN USANDO PDO		
            return $conexion;
        }catch (Exception $e){
            die("El error de Conexión es: ". $e->getMessage());
        }
    }
}