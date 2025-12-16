<?php
    // ============================================================
    //   MODELO: conexion
    // ============================================================
    // Esta clase administra:
    // - Conexión al servidor MySQL
    // - Configuración de credenciales
    // - Apertura y cierre de conexión
    // - Puerto personalizado (3310)
    // ============================================================
	class conexion{
		// Datos necesarios para conectarse a MySQL
		private $servidor;
		private $usuario;
		private $contrasena;
		private $basedatos;
		private $puerto;
		public $conexion;

		
		public function __construct(){
		    $this->servidor   = "localhost";
			$this->usuario    = "root";
			$this->contrasena = "";
			$this->basedatos  = "sistema_institute";
			$this->puerto     = 3310; //Aquí defines tu puerto
		}

		function conectar(){
			// Crea la conexión MySQL usando mysqli
			$this->conexion = new mysqli(
				$this->servidor,
				$this->usuario,
				$this->contrasena,
				$this->basedatos,
				$this->puerto
			);
			// Establece UTF-8 para evitar problemas con tildes
			$this->conexion->set_charset("utf8");
		}

		function cerrar(){
			$this->conexion->close();	
		}
	}
?> 
