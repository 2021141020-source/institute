
<?php
    // ============================================================
    //   MODELO: Folder
    // ============================================================
    // Este modelo administra:
    // - Listado de grados asignados al docente
    // - Registro de archivos en grados (sin carpeta)
    // - Listado de carpetas creadas
    // - Listado de archivos dentro de una carpeta
    // - Obtención de archivo específico
    // ============================================================
    class Folder{
        private $conexion; // conexión activa con MySQL
        function __construct(){
            require_once 'modelo_conexion.php';
            $this->conexion = new conexion();
            $this->conexion->conectar();
        }

/* ============================================================
           LISTAR GRADOS ASIGNADOS AL DOCENTE  (SIN DUPLICADOS)
============================================================ */
function listar_Grados_Docente($idprofe) {
    $sql = "SELECT idgrado, gradonombre, cantidad_alum FROM docenteasignado
            INNER JOIN grado ON grado.idgrado = docenteasignado.grado_id
            WHERE docenteid = '$idprofe'";

    $arreglo = array(); // resultado final
    $grados = array(); // control de repetidos

    if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
            $idgrado = $consulta_VU['idgrado'];

            // Verificar si el grado ya ha sido agregado al arreglo
            if (!in_array($idgrado, $grados)) {
                $grados[] = $idgrado;
                $arreglo[] = $consulta_VU;
            }
        }

        return $arreglo;
        $this->conexion->cerrar();
    }
}

/* ============================================================
           REGISTRAR ARCHIVO PARA UN GRADO (SIN CARPETA)
 ============================================================ */
function Registra_Files_Grado($nombreArchivo,$extension,$fecha,$gradosId){
    // Inserta archivo en tabla files
 $sql = "INSERT INTO files (nombrearchivo, extension, fechaCreate, gradoid_file) VALUES ('$nombreArchivo','$extension','$fecha','$gradosId')";

            if ($consulta = $this->conexion->conexion->query($sql)) {
           return 1; //EXITO   
            }else{
                return 0;//ERROR
            }

}

 /* ============================================================
           LISTAR TODAS LAS CARPETAS
============================================================ */
    function listar_folder(){
         // Consulta carpetas registradas
    $sql  = "SELECT idforder,nameforder FROM folders;";     
            $arreglo = array();
           if ($consulta = $this->conexion->conexion->query($sql)) {
            // Agrega cada carpeta al arreglo
           while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
                   $arreglo[]=$consulta_VU;
          }
          return $arreglo;
          $this->conexion->cerrar();
          }
    }

/* ============================================================
           LISTAR ARCHIVOS DENTRO DE UNA CARPETA
============================================================ */
  function listar_Files($idfolder){
  // Lista archivos por carpeta
   $sql  = "SELECT idfile, nombrearchivo, fechaCreate FROM files WHERE idfolder='$idfolder' ";     
            $arreglo = array();
           if ($consulta = $this->conexion->conexion->query($sql)) {
           while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
                   $arreglo[]=$consulta_VU;
          }
          return $arreglo;
          $this->conexion->cerrar();
          }

  }  

/* ============================================================
       OBTENER UN ARCHIVO ESPECÍFICO POR ID
       (FUNCION FUERA DE LA CLASE, SE RESPETA TU ESTRUCTURA)
 ============================================================ */
function Show_Files($idfile){
    
   $sql  = "SELECT idfile, nombrearchivo FROM files WHERE idfile='$idfile' ";     
            $arreglo = array();
           if ($consulta = $this->conexion->conexion->query($sql)) {
           while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
                   $arreglo[]=$consulta_VU;
          }
          return $arreglo;
          $this->conexion->cerrar();
          }
}




    }
?>


