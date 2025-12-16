<?php
    // ============================================================
    //   MODELO: Curso
    // ============================================================
    // Este modelo administra:
    // - Listado de cursos
    // - Registro de cursos
    // - Eliminación
    // - Actualización
    // - Listado para combos (solo cursos LIBRES)
    // ============================================================
    class Curso{
        private $conexion; // conexión activa a MySQL
        function __construct(){
            require_once 'modelo_conexion.php'; // Importa los parámetros de conexión
            $this->conexion = new conexion(); // Crea instancia de conexión
            $this->conexion->conectar(); // Abre conexión con la base de datos
        }

        
/* ============================================================
     LISTAR CURSOS "LIBRES" EN COMBO
      Usado normalmente en:
     - Asignación de curso a grado
     - Asignación de curso a docente
=========================================================== */
function combo_cursos_libre(){

 $sql = "SELECT idcurso, nonbrecurso FROM curso WHERE statuscurso='LIBRE'";
      $arreglo = array();
      if ($consulta = $this->conexion->conexion->query($sql)) {
        // Cada fila se almacena en el arreglo
        while ($consulta_VU = mysqli_fetch_array($consulta)) {
                        $arreglo[] = $consulta_VU;
        }
        return $arreglo; // (Nunca se ejecuta por el return)
        $this->conexion->cerrar();
      }

}

/* ============================================================
           ELIMINAR CURSO
============================================================ */
function Eliminar_Curso($idcurso){

    $sql=   "DELETE FROM curso WHERE idcurso = '$idcurso'";
    
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1; // eliminado correctamente
      }else{
        return 0; // ERROR
      }
}

/* ============================================================
           LISTAR CURSOS EN TABLA COMPLETA
============================================================ */
function Listar_Curso(){
 $sql=  "SELECT idcurso, cursoCodigo, nonbrecurso, credito, statuscurso, stadodocent FROM curso";
            $arreglo = array();
            if ($consulta = $this->conexion->conexion->query($sql)) {
              // Cada curso va dentro de "data" (estándar DataTables)
                while ($consulta_VU = mysqli_fetch_assoc($consulta)) {

                    $arreglo["data"][]=$consulta_VU;

                }
                return $arreglo;
                $this->conexion->cerrar();
            }

}


/* ============================================================
           REGISTRAR CURSO NUEVO
============================================================ */
function Registrar_Curso($codigocur,$nombre,$credito,$tipo){
  
 $sql = "insert into curso(cursoCodigo, nonbrecurso, credito, fechaRegistro,fechaActualizacion, tipo) 
                 values ('$codigocur','$nombre','$credito',NOW(),NOW(),'$tipo')";
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1; // registrado
               }else{
                return 0;
              }

}


/* ============================================================
           ACTUALIZAR DATOS DEL CURSO
============================================================ */
function Update_Curso($idcurso,$codigcurso,$nombre,$credito,$tipo){
$sql = "update curso set cursoCodigo = '$codigcurso',nonbrecurso='$nombre',credito='$credito',fechaActualizacion = NOW(),tipo='$tipo' WHERE idcurso= '$idcurso'";
            if ($consulta = $this->conexion->conexion->query($sql)) {
                return 1; // actualizado
                
            }else{
                return 0; //ERROR 
            }



}


    }
?>
