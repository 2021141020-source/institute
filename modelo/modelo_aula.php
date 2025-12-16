<?php
    // ============================================================
    //   MODELO: Aula
    // ============================================================
    // Este modelo administra:
    // - Registro de aulas
    // - Actualización de datos
    // - Eliminación
    // - Listado general
    // - Listado para combos (solo aulas LIBRES)
    // ============================================================
    class Aula{
        private $conexion; // conexión activa a MySQL
        function __construct(){
            require_once 'modelo_conexion.php'; // Importa la clase de conexión general
            $this->conexion = new conexion(); // Crea instancia de conexión
            $this->conexion->conectar(); // Abre la conexión a la BD
        }

/* ============================================================        
muestra aulas en combo de registrar grado ESTADO LIBRE 
============================================================ */     
function listar_combo_aulas(){
 // Selecciona aulas cuyo estado sea LIBRE
  $sql = "SELECT idaula, nombreaula,aforro,seccion FROM aula WHERE status='LIBRE'";
      $arreglo = array();
      if ($consulta = $this->conexion->conexion->query($sql)) {
        // Guarda cada registro del SELECT
        while ($consulta_VU = mysqli_fetch_array($consulta)) {
                        $arreglo[] = $consulta_VU;
        }
        return $arreglo; // Retorna arreglo final
        $this->conexion->cerrar(); // Cierra conexión (nunca se ejecuta por return previo)
      }

}


/* ============================================================
         REGISTRAR UNA NUEVA AULA
============================================================ */
   function Registrar_Aula($nombre,$piso,$numero,$aforro,$seccion,$estado){ 
     $sql = "INSERT INTO aula(nombreaula, piso, numero, aforro, seccion, status) VALUES ('$nombre','$piso','$numero','$aforro','$seccion','$estado')";
      // Ejecuta el insert
            if ($consulta = $this->conexion->conexion->query($sql)) {
           return 1;  // registrado correctamente
            }else{
                return 0;  // error
            }
         }  



 /* ============================================================
            LISTAR TODAS LAS AULAS (tabla completa)
 ============================================================ */
function listar_Aulas(){
    $sql=  "select idaula, nombreaula, piso, numero, aforro,seccion,status from aula ";
            $arreglo = array();
            if ($consulta = $this->conexion->conexion->query($sql)) {
                 // Cada fila va al arreglo "data"
                while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
                    $arreglo["data"][]=$consulta_VU;
                }
                return $arreglo;
                $this->conexion->cerrar();
            }
        }


/* ============================================================
          ACTUALIZAR DATOS DE UN AULA
============================================================ */
 function Actualizar_Aula($idAula,$nombre,$piso,$numero,$aforro,$seccion,$estado){
  
         $sql = "update aula set nombreaula = '$nombre',piso='$piso',numero='$numero',aforro='$aforro',seccion='$seccion',status='$estado' WHERE idaula= '$idAula'";
            if ($consulta = $this->conexion->conexion->query($sql)) {
                return 1; // actualizado con éxito
                
            }else{
                return 0; //ERROR
            }

 }


  /* ============================================================
            ELIMINAR AULA (por ID)
  ============================================================ */
function Eliminar_aula($idAula){

 $sql=   "DELETE FROM aula WHERE idaula = '$idAula'";

      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1; // ELIMINADO
        
      }else{
        return 0;
      }

}



     }
?>