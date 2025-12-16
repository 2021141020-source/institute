<?php
    // ============================================================
    //   MODELO: Asistensia (gestión de asistencia de alumnos)
    // ============================================================
    // Este modelo controla:
    // - Cursos dictados por un docente
    // - Alumnos matriculados por grado
    // - Registros de asistencia (insertar, editar, eliminar)
    // - Filtros por fecha
    // - Reportes de asistencia
    // ===========================================================
    class Asistensia{
        private $conexion; // variable para manejar la conexión MySQL
        function __construct(){
            require_once 'modelo_conexion.php'; // Importa la clase de conexión
            $this->conexion = new conexion(); // Crea instancia de conexión
            $this->conexion->conectar(); // Abre la conexión a la BD
        }

/* ============================================================
           LISTAR GRADOS Y CURSOS ASIGNADOS AL DOCENTE
============================================================ */
 function listar_gradosCursosdocente($idprofe){
 $sql  = "select curso_id,grado_id,nonbrecurso,gradonombre from docenteasignado
            inner join  curso on curso.idcurso = curso_id
              inner join grado on grado.idgrado = docenteasignado.grado_id
            where docenteid ='$idprofe'"; 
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
            LISTAR ALUMNOS MATRICULADOS EN UN GRADO
============================================================ */ 
function listar_Alumnos_Matriculados($idcurso, $idgrado){
 $sql  = "select idalumno, apellidop, alumnonombre  from alumno
            where grado ='$idgrado'";     
 $arreglo = array();
    if ($consulta = $this->conexion->conexion->query($sql)) {
      while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
            $arreglo[] = $consulta_VU;
    }
     return $arreglo;
     $this->conexion->cerrar();

    }
}

 /* ============================================================
            FILTRAR ASISTENCIAS POR RANGO DE FECHAS Y CURSO
  ============================================================ */
function Filtrar_asistencias($fechainicio,$fechafin,$idgrado,$id_couse){
$sql=" select apellidop,alumnonombre,Fechas,stadoalumno,Est_Asis from asistencia
  inner join  alumno on alumno.idalumno= asistencia.idalumno_asi
 WHERE (Fechas >= '$fechainicio' AND Fechas <= '$fechafin') and idgrado='$idgrado' and idcurses='$id_couse'  ";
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
            ELIMINAR ASISTENCIAS EN UN RANGO DE FECHAS
============================================================ */
function Eliminar_asistencias($fechainicio,$fechafin,$idgrado,$couseId){

$sql=   "DELETE FROM asistencia WHERE (Fechas >= '$fechainicio' AND Fechas <= '$fechafin') and idgrado='$idgrado' and idcurses='$couseId' ";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1;
      }else{
        return 0;
      }


}

/* ============================================================
            LISTAR ALUMNOS PARA TOMAR ASISTENCIA
============================================================ */
function Listar_AsistenciasPersonl($id_couses,$id_grade){
 $sql="select idalumno,apellidop,alumnonombre,gradonombre from alumno
 
 inner join  grado on grado.idgrado = alumno.grado

 where alumno.grado='$id_grade' ";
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
         BUSCAR ASISTENCIA DE UN DÍA ESPECÍFICO
============================================================ */
function Buscar_Asistencias($fechaEntrada, $couse_id,$degre_id){
 $sql="select idalumno,apellidop,alumnonombre,gradonombre,Est_Asis from asistencia
 inner join  alumno on alumno.idalumno = asistencia.idalumno_asi
 inner join  grado on grado.idgrado = asistencia.idgrado

 where alumno.grado='$degre_id' AND asistencia.Fechas ='$fechaEntrada' and idcurses= '$couse_id' ";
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
           VERIFICAR SI YA EXISTE REGISTRO DE ASISTENCIA
============================================================ */
function verificar_Asistencia($fechas,$idcurso,$idgrado){
 $sql = "SELECT Fechas FROM asistencia where Fechas='$fechas' and idcurses ='$idcurso' and idgrado='$idgrado' ";
    $arreglo = array();

    if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_array($consulta)) {
            $arreglo[] = $consulta_VU;
        }
        return count($arreglo);
        $this->conexion->cerrar();
    }

}

/* ============================================================
            INSERTAR ASISTENCIA NUEVA
============================================================ */
function Registro_Asistencia($IdPersona,$fechas,$vectorEstado,$idgrado,$user,$date,$idcurso){
  $sql="INSERT INTO asistencia(idalumno_asi, Fechas, Est_Asis, idgrado, yearid, userSesion,idcurses) VALUES 
                            ('$IdPersona','$fechas','$vectorEstado','$idgrado','$date','$user','$idcurso')";
  if ($consulta = $this->conexion->conexion->query($sql)) {
   return 1;

 }else{
  return 0;
}


}

/* ============================================================
            OBTENER ASISTENCIA ESPECÍFICA POR FECHA
============================================================ */
function GetAsistensiDate($idcurso,$idgrado,$fecha){
  $sql="select idalumno,apellidop,alumnonombre, Est_Asis from asistencia
 inner join  alumno on alumno.idalumno = asistencia.idalumno_asi
  where Fechas='$fecha' and asistencia.idgrado='$idgrado' and idcurses='$idcurso'  ";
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
          EXTRAER TODA LA ASISTENCIA ENTRE FECHAS
============================================================ */
function Extraer_asistencias($fechainicio,$fechafin){

  $sql=" select idalumno,apellidop,alumnonombre,Fechas,stadoalumno,Est_Asis,gradonombre from asistencia
  inner join  alumno on alumno.idalumno= asistencia.idalumno_asi

  inner join  grado on grado.idgrado = asistencia.idgrado

 WHERE (Fechas >= '$fechainicio' AND Fechas <= '$fechafin')";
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
            ACTUALIZAR ASISTENCIA DE UN ALUMNO (POR CURSO)
============================================================ */
function Actualizar_Asistencia($IdPersona,$fecha,$vectorEstado,$idgrado,$idcurso){
$sql = "UPDATE  asistencia SET Est_Asis='$vectorEstado' WHERE Fechas='$fecha' AND idalumno_asi = '$IdPersona' and idgrado='$idgrado' and idcurses='$idcurso'  ";
           if ($consulta = $this->conexion->conexion->query($sql)) {      
              return 1;
              
            }else{
              return 0;
            }

}

/* ============================================================
            ACTUALIZAR ASISTENCIA SIN GRADO/ CURSO (GENÉRICO)
============================================================ */
function update_attendance($IdPersona,$vectorEstado,$fecha){
$sql = "UPDATE  asistencia SET Est_Asis='$vectorEstado' WHERE Fechas='$fecha' AND idalumno_asi = '$IdPersona'   ";
           if ($consulta = $this->conexion->conexion->query($sql)) {      
              return 1;
              
            }else{
              return 0;
            }

}


  /* ============================================================
           LISTAR ASISTENCIA DE UN ALUMNO EN TODO EL GRADO
  ============================================================ */
function listar_Asistencias_Grado($idgrado, $alumno){

 $sql  = "select gradonombre, Fechas,Est_Asis,yearid from asistencia
            inner join  grado on grado.idgrado = asistencia.idgrado
            where idalumno_asi ='$alumno'";     
            $arreglo = array();
                if ($consulta = $this->conexion->conexion->query($sql)) {
                 while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
                         $arreglo['data'][]=$consulta_VU;
                }
                return $arreglo;
                $this->conexion->cerrar();

               }
  
}


    }
?>
