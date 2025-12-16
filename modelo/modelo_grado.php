
<?php
    // ============================================================
    //   MODELO: Grado
    // ============================================================
    // Este modelo administra:
    // - Listado de grados para combos
    // - Registro de grados + asignación de aula
    // - Actualización de grado
    // - Eliminación de grado
    // - Listado general (con aula incluida)
    // - Asignación de cursos para un grado
    // - Eliminación de cursos del grado
    // - Cambio de estado de aulas y cursos
    // ============================================================
    class Grado{
        private $conexion; // conexión activa MySQL
        function __construct(){
            require_once 'modelo_conexion.php';
            $this->conexion = new conexion();
            $this->conexion->conectar();
        }

  /* ============================================================
           LISTAR GRADOS PARA COMBO (solo id + nombre)
 ============================================================ */
        function listar_combo_grados(){
         $sql = "SELECT idgrado, gradonombre FROM grado";
          $arreglo = array();
           if ($consulta = $this->conexion->conexion->query($sql)) {
           while ($consulta_VU = mysqli_fetch_array($consulta)) {
                        $arreglo[] = $consulta_VU;
           }
          return $arreglo;
           $this->conexion->cerrar();
      }
}

 /* ============================================================
           REGISTRAR NUEVO GRADO + CAMBIAR ESTADO DE AULA
   ============================================================ */
function Registrar_Grado($nombre,$sem,$aula,$vacat){
 $sql = "insert into grado( gradonombre,gradostatus,aula_id,fechaRegistro,fechaActualizacion,cantidad_alum,semestre) values ( '$nombre', 'ACTIVO','$aula',NOW(),NOW(),'$vacat','$sem' )";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {
              // Cambia estado de aula a OCUPADO
                $this->cambiarestadoAula($aula);
             return 1;  
               }else{
                return 0;
           }
    }


 /* ============================================================
           CAMBIAR ESTADO DE AULA -> OCUPADO AL ASIGNAR A GRADO
  ============================================================ */
function cambiarestadoAula($aula){
     $sql = "update aula set status = 'OCUPADO' where idaula = '$aula'";
            if ($consulta = $this->conexion->conexion->query($sql)) {
                return 1;
            }else{
                return 0;
            }


}

/* ============================================================
           ACTUALIZAR INFORMACIÓN DE UN GRADO
 ============================================================ */
function Update_Grado($idgrado,$nombregrad,$numvaca,$estadograd){
    $sql = "update grado set gradonombre = '$nombregrad',gradostatus='$estadograd',cantidad_alum='$numvaca'  where idgrado = '$idgrado'";
            if ($consulta = $this->conexion->conexion->query($sql)) {
                return 1;
            }else{
                return 0;
            }
}

/* ============================================================
           LISTADO COMPLETO DE GRADOS (JOIN CON AULA)
  ============================================================ */
   function listar_grados(){ 
          $sql = "select idgrado, gradonombre, gradostatus,cantidad_alum,nombreaula,seccion from grado
                      inner join  aula on aula.idaula = grado.aula_id";
            $arreglo = array();
            if ($consulta = $this->conexion->conexion->query($sql)) {
                while ($consulta_VU = mysqli_fetch_assoc($consulta)) {

                    $arreglo["data"][]=$consulta_VU;

                }
                return $arreglo;
                $this->conexion->cerrar();
            }
        }

/* ============================================================
           ELIMINAR GRADO POR ID
 ============================================================ */
function Eliminar_Grado($idgrado){

  $sql=   "DELETE FROM grado WHERE idgrado = '$idgrado'";

      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1;
        
      }else{
        return 0;
      }


}

/* ============================================================
           REGISTRAR CURSO EN UN GRADO
============================================================ */
function Registro_Curso_Grado($idgrado,$semestre,$arreglo){
 $sql = "insert into grado_curso( grado_id, semestre,curso_id) values ('$idgrado','$semestre','$arreglo')";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }
}


/* ============================================================
           VER CURSOS ASIGNADOS A UN GRADO
 ============================================================ */
function Ver_Grado_Curso($id){
   $sql  = "select idcurso, cursoCodigo, nonbrecurso from grado_curso
            inner join  curso on curso.idcurso = grado_curso.curso_id
          where grado_id='$id'";     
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
           QUITAR CURSO DE UN GRADO + RECONSTRUIR ESTADO DEL CURSO
============================================================ */
function Quitar_curso($idcurso){//eliminar solo si estado de curso esta PENDIENTE
 /*$sql =   "delete grado_curso from  grado_curso 
 inner join  curso on   grado_curso.curso_id = curso.idcurso
 WHERE curso_id = '$idcurso' and stadodocent='PENDIENTE'";*/

 $sql=   "DELETE FROM grado_curso  WHERE curso_id = '$idcurso'";

      if ($consulta = $this->conexion->conexion->query($sql)) {
         $this->Recontruit_stado_curso($idcurso);

        return 1;
        
      }else{
        return 0;
      }

}

/* ============================================================
           EXTRAER ESTADO ACTUAL DEL CURSO
 ============================================================ */

function extrae_Curso($idcurso){
 $sql = "SELECT stadodocent FROM curso where idcurso ='$idcurso'";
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
           CAMBIAR ESTADO DE UN CURSO → ASIGNADO
  ============================================================ */
function Cambiar_estado_curso($arreglo){

 $sql = "UPDATE curso SET statuscurso = 'ASIGNADO' WHERE idcurso = '$arreglo'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1;
        
      }else{
        return 0;
      }

}

/* ============================================================
           RECONSTRUIR ESTADO DEL CURSO → LIBRE
============================================================ */
function Recontruit_stado_curso($idcurso){

 $sql = "UPDATE curso SET statuscurso = 'LIBRE' WHERE idcurso = '$idcurso'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1; 
      }else{
        return 0;
      }

}


    }
?>


