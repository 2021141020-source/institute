<?php
    // ============================================================
    //   MODELO: Horario
    // ============================================================
    // Este modelo administra:
    // - Registro de horarios para un grado
    // - Eliminación de horas registradas
    // - Verificación de existencia de horarios por grado
    // - Listado de cursos para combos
    // - Listado de horas disponibles
    // - Listado de horarios por grado (únicos)
    // - Consultas para mostrar horario por día/hora
    // ============================================================
    class  Horario{
        public  $codigo; // Código interno (opcional para lógica del sistema)

        private $conexion;  // conexión activa MySQL
        function __construct(){
            require_once 'modelo_conexion.php';
            $this->conexion = new conexion();
            $this->conexion->conectar();
            $this->codigo='';
        }

/* ============================================================
           LISTAR CURSOS PARA COMBO
============================================================ */
 function listar_combo_cursos(){
     $sql = "SELECT idcurso, nonbrecurso FROM curso";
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
           REGISTRAR NUEVO HORARIO PARA UN GRADO
============================================================ */
 function Registar_horario($xidhorario, $idhora, $idcurso, $dia,$idgradoH) {
            
         $sql ="INSERT INTO horario_curso (idhorariocurso, idhora, idcurso, dia,gradoid,FechRegistro,statushorario) VALUES ('$xidhorario', '$idhora', '$idcurso', '$dia','$idgradoH',NOW(),'ACTIVO') ";
            if ($consulta = $this->conexion->conexion->query($sql)) {
            return 1; // registrado correctamente
                
            }else{
                return 0;
                 $this->conexion->cerrar();
            } 
       
        }

/* ============================================================
           VERIFICAR SI EL GRADO YA TIENE HORARIOS
============================================================ */
function Verificar_Existe($idgrado){
    $sql = "SELECT gradoid FROM horario_curso where gradoid='$idgrado'";
      $arreglo = array();
      if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_array($consulta)) {
                        $arreglo[] = $consulta_VU;
        }
        return count($arreglo); // Retorna total encontrado
        $this->conexion->cerrar();
      } 

}

/* ============================================================
           CONSULTA VACÍA (sin uso actual)
 ============================================================ */
   function consultahorarioCurso($dia, $hora) {
     // Estructura preparada para futura lógica
            $arreglo = array();
            
                return $arreglo;
                $this->conexion->cerrar();
            }

/* ============================================================
           LISTAR TODAS LAS HORAS DISPONIBLES
============================================================ */
  function ListarHoras() {

              $sql = "SELECT * FROM hora";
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
           ELIMINAR UN REGISTRO POR ID (idhorariocurso)
 ============================================================ */          
         function eliminar($xidhorario){
          
             $sql=  "DELETE FROM horario_curso WHERE idhorariocurso = '$xidhorario' ";

            if ($consulta = $this->conexion->conexion->query($sql)) {
              return 1;
        
            }else{
                return 0;
             }



    } 
  
   /*function listar_Horario(){
      $sql=  "select DISTINCT  codigo ,gradonombre ,statushorario  from horario_curso
           inner join  grado on horario_curso.gradoid = grado.idgrado";
            $arreglo = array();
            if ($consulta = $this->conexion->conexion->query($sql)) {
                while ($consulta_VU = mysqli_fetch_assoc($consulta)) {

                    $arreglo["data"][]=$consulta_VU;

                }
                return $arreglo;
                $this->conexion->cerrar();
            }
           }
*/

/* ============================================================
           LISTADO DE HORARIOS ÚNICOS POR GRADO
============================================================ */
function listar_Horario() {
    $sql = "SELECT gradoid, gradonombre, statushorario FROM horario_curso
            INNER JOIN grado ON horario_curso.gradoid = grado.idgrado";
    $arreglo = array();
    $valoresUnicos = array();  // Array para realizar un seguimiento de los valores únicos

    if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
            $valorUnico = $consulta_VU['gradoid'];  // Columna que quieres que sea única
            
            // Verificar si el valor único ya existe en el array
            if (!in_array($valorUnico, $valoresUnicos)) {
                $arreglo["data"][] = $consulta_VU;
                $valoresUnicos[] = $valorUnico;  // Agregar el valor único al array
            }
        }
        
        $this->conexion->cerrar();  // Cerrar la conexión a la base de datos
    }

    return $arreglo;
}


/* ============================================================
           MOSTRAR HORARIO POR DÍA Y HORA (FILTRADO POR GRADO)
 ============================================================ */
 function mostratarHorario($dia,$hora,$miCodigo){

    $sql="select idhorariocurso,nonbrecurso from horario_curso 
             inner join curso  on curso.idcurso = horario_curso.idcurso
             WHERE idhora = '$hora' AND dia = '$dia' AND gradoid='$miCodigo'";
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
           CONSULTAR HORARIO SIN IMPORTAR GRADO
 ============================================================ */
   function ConsultarHorario($dia,$hora){

    $sql="select idhorariocurso,nonbrecurso from horario_curso 
             inner join curso  on curso.idcurso = horario_curso.idcurso
             WHERE idhora = '$hora' AND dia = '$dia' ";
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
           ELIMINAR TODOS LOS HORARIOS DE UN GRADO
============================================================ */          
   function delete_registro($codigo){

     $sql=  "DELETE FROM horario_curso WHERE gradoid = '$codigo' ";

            if ($consulta = $this->conexion->conexion->query($sql)) {
              return 1;
        
            }else{
                return 0;
             }
   }


    }
?>