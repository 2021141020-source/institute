
<?php
    // ============================================================
    //   MODELO: Files
    // ============================================================
    // Este modelo administra:
    // - Listado de grados asignados al docente
    // - Registro de archivos por grado
    // - Registro de archivos dentro de carpetas
    // - Listado general de archivos
    // - Obtención del nombre del archivo
    // - Eliminación del archivo en BD
    // ============================================================
    class Files{
        private $conexion; // conexión a MySQL
        function __construct(){
            require_once 'modelo_conexion.php';
            $this->conexion = new conexion();
            $this->conexion->conectar();
        }

 /* ============================================================
     LISTAR GRADOS ASIGNADOS AL DOCENTE (EVITA DUPLICADOS)
 ============================================================ */
function listar_Grados_Docente($idprofe) {
    $sql = "SELECT idgrado, gradonombre, cantidad_alum FROM docenteasignado
            INNER JOIN grado ON grado.idgrado = docenteasignado.grado_id
            WHERE docenteid = '$idprofe'";

    $arreglo = array(); // Resultado final
    $grados = array(); // Control para evitar duplicados

    if ($consulta = $this->conexion->conexion->query($sql)) {
        // Recorre cada fila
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
    REGISTRAR ARCHIVO SEGÚN EL GRADO
 ============================================================ */
function Registra_Files_Grado($nombreArchivo,$extension,$fecha,$gradosId){
 $sql = "INSERT INTO files (nombrearchivo, extension, fechaCreate, gradoid_file) VALUES ('$nombreArchivo','$extension','$fecha','$gradosId')";
        // Inserta archivo sin carpeta
            if ($consulta = $this->conexion->conexion->query($sql)) {
           return 1;  // registro correcto  
            }else{
                return 0;
            }

}


/* ============================================================
         REGISTRAR ARCHIVO DENTRO DE UNA CARPETA
============================================================ */
function Registra_Files_Grado_Foders($nombreArchivo,$extension,$fecha,$gradosId,$idforder){
    // Inserta archivo indicando carpeta destino
 $sql = "INSERT INTO files (nombrearchivo, extension, fechaCreate, gradoid_file,idfolder) VALUES ('$nombreArchivo','$extension','$fecha','$gradosId','$idforder')";

            if ($consulta = $this->conexion->conexion->query($sql)) {
           return 1;    
            }else{
                return 0;
            }

}


 /* ============================================================
          LISTAR TODOS LOS ARCHIVOS (con nombre de grado)
============================================================ */
    function listar_Archivos(){
    $sql  = "select idfile, nombrearchivo, fechaCreate, gradonombre from files
            inner join  grado on grado.idgrado = files.gradoid_file ORDER BY fechaCreate DESC";     
            $arreglo = array();
           if ($consulta = $this->conexion->conexion->query($sql)) {
           while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
                   $arreglo['data'][]=$consulta_VU;
          }
          return $arreglo;
          $this->conexion->cerrar();
          }
    }

/* ============================================================
           EXTRAER NOMBRE DEL ARCHIVO (para eliminarlo del servidor)
============================================================ */    
  function Extraer_Nombre_file($idArchivo){
   
    $sql  = "select  nombrearchivo from files where idfile='$idArchivo' ";     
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
       ELIMINAR ARCHIVO DE LA BASE DE DATOS
       (ESTA FUNCIÓN ESTÁ FUERA DE LA CLASE, SE RESPETA TU DISEÑO)
============================================================ */ 
  function Quitar_file($idArchivo){
    // Elimina el registro del archivo por ID
     $sql=   "DELETE FROM files WHERE idfile = '$idArchivo'";

      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1; // eliminación correcta
        
      }else{
        return 0; // ERROR
      }
  } 


    }
?>


