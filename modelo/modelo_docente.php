<?php
    // ============================================================
    //   MODELO: Docente
    // ============================================================
    // Este modelo controla TODO lo relacionado al docente:
    // - Login y verificación de contraseña
    // - Cambio de contraseña y foto
    // - CRUD de docentes
    // - Asignación de cursos y grados a docentes
    // - Gestión del estado del curso (DICTANDO / PENDIENTE)
    // - Listado de alumnos por grado
    // - Registro y edición de notas
    // - Reportes y filtros
    // ============================================================

    class Docente{
        private $conexion;
        function __construct(){
            require_once 'modelo_conexion.php';
            $this->conexion = new conexion();
            $this->conexion->conectar();
        }

 /* ============================================================
            VERIFICAR LOGIN DE DOCENTE
  ============================================================ */
    function VerificarDocente($usuario,$contra){
       $sql = "select iddocente,nombre,contra,roldocente,status from docente
                where nombre ='$usuario'";

            $arreglo = array();
            if ($consulta = $this->conexion->conexion->query($sql)) {
                while ($consulta_VU = mysqli_fetch_array($consulta)) {
                  // Verifica contraseña encriptada
                    if(password_verify($contra, $consulta_VU["contra"]))
                    {
                        $arreglo[] = $consulta_VU;
                    }
                }
                return $arreglo;
                $this->conexion->cerrar();
            }


    }


/* ============================================================
            CAMBIAR CONTRASEÑA + FOTO NUEVA
============================================================ */
function CambiarContra_Docente($usuid,$contranew,$newfoto){
             $sql = "UPDATE docente SET contra = '$contranew',docen_foto='$newfoto' WHERE iddocente = '$usuid'";
            if ($consulta = $this->conexion->conexion->query($sql)) {      
              return 1;
              
            }else{
              return 0;
            }
      }

/* ============================================================
           CAMBIAR CONTRASEÑA SIN CAMBIAR FOTO
============================================================ */
      function CambiarContra_Docente_sinfoto($usuid,$contranew,$fotoActual){
             $sql = "UPDATE docente SET contra = '$contranew',docen_foto='$fotoActual' WHERE iddocente = '$usuid'";
            if ($consulta = $this->conexion->conexion->query($sql)) {      
              return 1;
              
            }else{
              return 0;
            }
      }
/* ============================================================
           LISTAR TODOS LOS DOCENTES (tabla principal)
============================================================ */
   function listar_docente(){
        $sql=  "select iddocente, nombre, apellido, sexo,tipo, status from docente";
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
           ASIGNAR CURSO A DOCENTE
============================================================ */
      function Docente_Asignado($iddocente,$arreglo,$vectoC,$Semest){

             $sql = "insert into docenteasignado(docenteid, grado_id, curso_id ,semestre) values ('$iddocente','$arreglo','$vectoC','$Semest')";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }

           }

 /* ============================================================
           VERIFICAR SI EL CURSO YA ESTÁ ASIGNADO AL DOCENTE
  ============================================================ */
function Verificar_YaAsignado($iddocente,$arreglo,$vectoC){
$sql=  "select docenteid, grado_id, curso_id from docenteasignado where docenteid='$iddocente' and  curso_id='$vectoC' and grado_id='$arreglo' ";
            $arreglo = array();
            if ($consulta = $this->conexion->conexion->query($sql)) {
                while ($consulta_VU = mysqli_fetch_assoc($consulta)) {

                    $arreglo[]=$consulta_VU;

                }
                return count($arreglo); // Retorna cantidad encontrada
                $this->conexion->cerrar();
            }

}

/* ============================================================
           QUITAR CURSO A DOCENTE + RECONSTRUIR ESTADO DEL CURSO
============================================================ */
      function Quitar_cursoDocente($idcurso){
        $sql=   "DELETE FROM docenteasignado  WHERE curso_id = '$idcurso'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        // Devuelve curso a estado "PENDIENTE"
         $this->Recontruir_stado_curso($idcurso);

        return 1;
        
      }else{
        return 0;
      }

      }   

/* ============================================================
           DEVOLVER CURSO A ESTADO "PENDIENTE"
============================================================ */
  function Recontruir_stado_curso($idcurso){//VOLVER EL ESTADO A PENDIENTE

     $sql = "UPDATE curso SET stadodocent = 'PENDIENTE' WHERE idcurso = '$idcurso'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1; 
      }else{
        return 0;
      }


  }


  /* ============================================================
            MARCAR CURSO COMO "DICTANDO"
  =========================================================== */
		function Cambiar_estado_curso($vectoC){
     $sql = "UPDATE curso SET stadodocent = 'DICTANDO' WHERE idcurso = '$vectoC'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1;
        
      }else{
        return 0;
      }

    }

/* ============================================================
          ACTUALIZAR DATOS DEL DOCENTE
============================================================ */
function Update_Docente($iddocente,$nomdoce,$doctapell,$statusdoct,$sexodocet,$tipodocet){

$sql = "UPDATE docente SET nombre = '$nomdoce',apellido='$doctapell',sexo='$sexodocet',status='$statusdoct',tipo='$tipodocet' WHERE iddocente = '$iddocente'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1; 
      }else{
        return 0;
      }


}

/* ============================================================
            LISTAR NIVELES EN COMBO
============================================================ */
function listar_combo_niveles(){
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
            TRAER CURSOS DE UN GRADO
============================================================ */
function Traer_curso($idnivel){
           $sql = "select idcurso,nonbrecurso from grado_curso 
                inner join  curso on curso.idcurso = grado_curso.curso_id  where grado_id='$idnivel' ";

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
       CURSOS EN ESTADO "PENDIENTE" + MERGE CON ARRAY EXISTENTE
============================================================ */
  function Extraer_Cursos_Estado_Pendiente($cursos, $idcurso){

   $sql=  "SELECT idcurso,nonbrecurso FROM curso where stadodocent ='PENDIENTE';";
  
   if ($consulta = $this->conexion->conexion->query($sql)) {
    while ($consulta_VU = mysqli_fetch_assoc($consulta)) {

       array_push($cursos,$consulta_VU);

    }
    return $cursos;
    $this->conexion->cerrar();
  }

}


/* ============================================================
          LISTAR TODOS LOS CURSOS (GENERAL)
============================================================ */
function Curso_general(){
  $sql = "SELECT idcurso,nonbrecurso FROM curso";
      $arreglo = array();
      if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_array($consulta)) {
                        $arreglo[] = $consulta_VU;
        }
        return $arreglo;
        $this->conexion->cerrar();
      }
    
}

/*
function listar_grados(){
        $sql=  "SELECT idgrado, gradonombre, gradostatus FROM grado";
            $arreglo = array();
            if ($consulta = $this->conexion->conexion->query($sql)) {
                while ($consulta_VU = mysqli_fetch_assoc($consulta)) {

                    $arreglo["data"][]=$consulta_VU;

                }
                return $arreglo;
                $this->conexion->cerrar();
            }
        }*/


/* ============================================================
           REGISTRAR DOCENTE NUEVO
============================================================ */
function Curso_grado($idgrado,$semestre,$arreglo){
 $sql = "insert into grado_curso( grado_id, semestre,curso_id) values ('$idgrado','$semestre','$arreglo')";
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1; 
               }else{
                return 0;
              }
}


/* ============================================================
           REGISTRAR DOCENTE
============================================================ */
 function Registrar_Docente($nom,$usuapell,$contra,$sexo,$tipo,$dni){
$sql = "INSERT INTO docente(nombre, apellido,contra, sexo, tipo,dni,docen_foto) VALUES ('$nom','$usuapell','$contra','$sexo','$tipo','$dni','imagenes/images.png')";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {

           return 1;
                
            }else{
                return 0;
            }

 }

/* ============================================================
          EXTRAER CONTRASEÑA ACTUAL DEL DOCENTE
=========================================================== */
   function Extraer_contracenaDocent($idprofe){
               $sql = "SELECT iddocente,contra,docen_foto FROM docente WHERE iddocente='$idprofe'";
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
           ELIMINAR DOCENTE
============================================================ */      
 function Eliminar_Docente($idprofe){
  $sql=   "DELETE FROM docente WHERE iddocente = '$idprofe'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1;
      }else{
        return 0;
      }
 }

/* ============================================================
          TRAER CURSOS ASIGNADOS A UN DOCENTE
============================================================ */
 function Ver_CargosAsignados($iddocente){
     $sql  = "select idcurso, nonbrecurso,idgrado,gradonombre from docenteasignado
            inner join  curso on curso.idcurso = docenteasignado.curso_id
            inner join  grado on grado.idgrado = docenteasignado.grado_id
            where docenteid ='$iddocente'";     
            $arreglo = array();
                if ($consulta = $this->conexion->conexion->query($sql)) {
                 while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
                         $arreglo['data'][]=$consulta_VU;
                }
                return $arreglo;
                $this->conexion->cerrar();

               }

 }

//NETAMENTE DE DOCENTES

/* ============================================================
         LISTAR GRADOS ASIGNADOS AL DOCENTE (únicos)
============================================================ */
 function listar_gradosdocent($idprofe){
 $sql  = "select DISTINCT idgrado,gradonombre,cantidad_alum from docenteasignado
            inner join  grado on grado.idgrado = docenteasignado.grado_id
            where docenteid ='$idprofe'"; 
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
        LISTAR CURSOS ASIGNADOS A UN DOCENTE EN UN GRADO
   ============================================================ */
 function listar_gradoscursosdocent($idgrado,$iddoce ){

    $sql  = "select idcurso, nonbrecurso  from docenteasignado
            inner join  curso on curso.idcurso = docenteasignado.curso_id
            where grado_id ='$idgrado' and docenteid='$iddoce' ";     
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
         LISTAR ALUMNOS DE UN GRADO
   ============================================================ */
function listar_Alumnos_de_grado($idgrado){

       $sql  = "select idalumno, apellidop, alumnonombre  from alumno
            where grado ='$idgrado'";     
            $arreglo = array();
                if ($consulta = $this->conexion->conexion->query($sql)) {
                 while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
                       //  agregando un campo adicional
                    //$consulta_VU['grado'] = $idgrado;
                     $arreglo['data'][] = $consulta_VU;
                }
                return $arreglo;
                $this->conexion->cerrar();

               }
}

/* ============================================================
         VERIFICAR SI ALUMNO YA TIENE NOTAS REGISTRADAS
============================================================ */
function Verificar_Notas_Alumnos($idalumno,$idgrado,$icurso) {
    $sql = "SELECT alumnoid FROM notas WHERE alumnoid='$idalumno' and notasGrado ='$idgrado' and curso = '$icurso'";
    $resultado = 0;  // Variable para almacenar el resultado

    if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
            $resultado = $consulta_VU['alumnoid'];
            // Si ya se encontró el resultado, salir del ciclo
        }
         return $resultado;
        $this->conexion->cerrar();
    }
   
}



/* ============================================================
          VERIFICAR NOTAS CARTA
============================================================ */
function letter_notes($idalumno,$idgrado,$icurso) {
    $sql = "SELECT alumnoid FROM letter_notes WHERE alumnoid='$idalumno' and notasGrado ='$idgrado' and curso = '$icurso'";
    $resultado = 0;  // Variable para almacenar el resultado

    if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
            $resultado = $consulta_VU['alumnoid'];
            // Si ya se encontró el resultado, salir del ciclo
        }
         return $resultado;
        $this->conexion->cerrar();
    }
   
}




/* ============================================================
       REGISTRAR NOTAS NUMÉRICAS
============================================================ */
function Registrar_Notas($gradoID,$curso,$alumnoid,$practica1,$practica2,$practica3,$practica4,$trabajo1,$trabajo2,$trabajo3,$trabajo4,$parcial1,$parcial2,$parcial3,$parcial4,$exsamen1,$exsamen2){

$practica1= (isset($practica1) && is_numeric($practica1)) ? $practica1 : 0;
$practica2= (isset($practica2) && is_numeric($practica2)) ? $practica2 : 0;
$practica3= (isset($practica3) && is_numeric($practica3)) ? $practica3 : 0;
$practica4= (isset($practica4) && is_numeric($practica4)) ? $practica4 : 0;

$trabajo1= (isset($trabajo1) && is_numeric($trabajo1)) ? $trabajo1 : 0;
$trabajo2= (isset($trabajo2) && is_numeric($trabajo2)) ? $trabajo2 : 0;
$trabajo3= (isset($trabajo3) && is_numeric($trabajo3)) ? $trabajo3 : 0;
$trabajo4= (isset($trabajo4) && is_numeric($trabajo4)) ? $trabajo4 : 0;

$parcial1= (isset($parcial1) && is_numeric($parcial1)) ? $parcial1 : 0;
$parcial2= (isset($parcial2) && is_numeric($parcial2)) ? $parcial2 : 0;
$parcial3= (isset($parcial3) && is_numeric($parcial3)) ? $parcial3 : 0;
$parcial4= (isset($parcial4) && is_numeric($parcial4)) ? $parcial4 : 0;

$exsamen1= (isset($exsamen1) && is_numeric($exsamen1)) ? $exsamen1 : 0;
$exsamen2= (isset($exsamen2) && is_numeric($exsamen2)) ? $exsamen2 : 0;

  $sql = "insert into notas(notasGrado,curso,alumnoid,practica1,practica2,practica3,practica4,trabajo1,trabajo2,trabajo3,trabajo4,parcial1,parcial2,parcial3,parcial4,exsamen1,exsamen2)

   values ('$gradoID','$curso','$alumnoid','$practica1','$practica2','$practica3','$practica4','$trabajo1','$trabajo2','$trabajo3','$trabajo4','$parcial1','$parcial2','$parcial3','$parcial4','$exsamen1','$exsamen2')";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }
}

/* ============================================================
          REGISTRAR NOTAS "LETTER"
============================================================ */
function register_notes_letter($gradoID,$curso,$alumnoid,$practica1,$practica2,$practica3,$practica4,$trabajo1,$trabajo2,$trabajo3,$trabajo4,$parcial1,$parcial2,$parcial3,$parcial4,$exsamen1,$exsamen2){

    $practica1 = (isset($practica1) && !empty($practica1)) ? $practica1 : '';
    $practica2 = (isset($practica2) && !empty($practica2)) ? $practica2 : '';
    $practica3 = (isset($practica3) && !empty($practica3)) ? $practica3 : '';
    $practica4 = (isset($practica4) && !empty($practica4)) ? $practica4 : '';

    $trabajo1 = (isset($trabajo1) && !empty($trabajo1)) ? $trabajo1 : '';
    $trabajo2 = (isset($trabajo2) && !empty($trabajo2)) ? $trabajo2 : '';
    $trabajo3 = (isset($trabajo3) && !empty($trabajo3)) ? $trabajo3 : '';
    $trabajo4 = (isset($trabajo4) && !empty($trabajo4)) ? $trabajo4 : '';

    $parcial1 = (isset($parcial1) && !empty($parcial1)) ? $parcial1 : '';
    $parcial2 = (isset($parcial2) && !empty($parcial2)) ? $parcial2 : '';
    $parcial3 = (isset($parcial3) && !empty($parcial3)) ? $parcial3 : '';
    $parcial4 = (isset($parcial4) && !empty($parcial4)) ? $parcial4 : '';

    $exsamen1 = (isset($exsamen1) && !empty($exsamen1)) ? $exsamen1 : '';
    $exsamen2 = (isset($exsamen2) && !empty($exsamen2)) ? $exsamen2 : '';


  $sql = "insert into letter_notes(notasGrado,curso,alumnoid,practica1,practica2,practica3,practica4,trabajo1,trabajo2,trabajo3,trabajo4,parcial1,parcial2,parcial3,parcial4,exsamen1,exsamen2)

   values ('$gradoID','$curso','$alumnoid','$practica1','$practica2','$practica3','$practica4','$trabajo1','$trabajo2','$trabajo3','$trabajo4','$parcial1','$parcial2','$parcial3','$parcial4','$exsamen1','$exsamen2')";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }
}

/* ============================================================
           BORRAR NOTAS DE UN ALUMNO
============================================================ */
function Recetear_Tabla_Notas($gradoID , $curso, $alumnoid){
 $sql=   "DELETE FROM notas  WHERE notasGrado = '$gradoID' and curso='$curso' and alumnoid='$alumnoid' ";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1;
        
      }else{
        return 0;
      }

}

/*
function Registrar_Notas($curso,$alumnoid,$practica1,$practica2,$trabajo1,$trabajo2,$parcial1,$parcial2,$exsamen1){

  $sql = "insert into notas(curso,alumnoid,practica1,practica2,trabajo1,trabajo2,parcial1,parcial2,exsamen1)

   values ('$curso','$alumnoid','$practica1','$practica2','$trabajo1','$trabajo2','$parcial1','$parcial2','$exsamen1')";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }
}

*/


//fuccion nuevo
/*
function Registrar_Notas($gradoID,$curso,$alumnoid,$practica1,$practica2,$trabajo1,$trabajo2,$parcial1,$parcial2,$exsamen1){

  $sql = "insert into notas(notasGrado,curso,alumnoid,practica1,practica2,practica3,practica4,trabajo1,trabajo2,trabajo3,trabajo4,parcial1,parcial2,parcial3,parcial4,exsamen1,exsamen2)

   values ('$gradoID','$curso','$alumnoid','$practica1','$practica2','0','0','$trabajo1','$trabajo2','0','0','$parcial1','$parcial2','0','0','$exsamen1','0')";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }
}
*/


/* ============================================================
          LISTAR NOTAS PARA REPORTES
============================================================ */
function listar_Notas_Reportes($gradoID,$cursoID){

 $sql = "select apellidop,alumnonombre,gradonombre,nonbrecurso,
 practica1, practica2, practica3,practica4,
 trabajo1, trabajo2, trabajo3, trabajo4,
 parcial1, parcial2,parcial3, parcial4, 
 exsamen1, exsamen2 
 from letter_notes
            inner join  alumno on alumno.idalumno = letter_notes.alumnoid
            inner join  grado on grado.idgrado = letter_notes.notasGrado
              inner join  curso on curso.idcurso = letter_notes.curso
            where notasGrado ='$gradoID' and curso = '$cursoID' ";
   $arreglo = array();
      if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_array($consulta)) {
                        $arreglo['data'][] = $consulta_VU;
        }
        return $arreglo;
        $this->conexion->cerrar();
      }
}


/* ============================================================
          OBTENER NOTAS PARA EDITAR (NUMÉRICAS)
============================================================ */
function Editar_notas($idalumno,$cursoid){
   $sql = "SELECT idnotas,practica1, practica2, practica3, practica4, trabajo1, trabajo2, trabajo3, trabajo4, parcial1, parcial2, parcial3, parcial4, exsamen1, exsamen2 FROM notas where alumnoid='$idalumno' and curso='$cursoid' ";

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
           OBTENER NOTAS PARA EDITAR (LETTER)
============================================================ */
function latter_editar_notas($idalumno,$cursoid){
   $sql = "SELECT idnotas,practica1, practica2, practica3, practica4, trabajo1, trabajo2, trabajo3, trabajo4, parcial1, parcial2, parcial3, parcial4, exsamen1, exsamen2 FROM letter_notes where alumnoid='$idalumno' and curso='$cursoid' ";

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
           VER NOTAS (FORMATO TABLA NUMÉRICA)
  ============================================================ */
function vernotas_notas($idalumno,$cursoid){
   $sql = "SELECT idnotas,practica1, practica2, practica3, practica4, trabajo1, trabajo2, trabajo3, trabajo4, parcial1, parcial2, parcial3, parcial4, exsamen1, exsamen2 FROM notas where alumnoid='$idalumno' and curso='$cursoid' ";

      $arreglo = array();
      if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_array($consulta)) {
                        $arreglo['data'][] = $consulta_VU;
        }
        return $arreglo;
        $this->conexion->cerrar();
      }
}

/* ============================================================
          MOSTRAR NOTAS LETTER
============================================================ */
function show_letter_notes($idalumno,$cursoid){
   $sql = "SELECT idnotas,practica1, practica2, practica3, practica4, trabajo1, trabajo2, trabajo3, trabajo4, parcial1, parcial2, parcial3, parcial4, exsamen1, exsamen2 FROM letter_notes where alumnoid='$idalumno' and curso='$cursoid' ";

      $arreglo = array();
      if ($consulta = $this->conexion->conexion->query($sql)) {
        while ($consulta_VU = mysqli_fetch_array($consulta)) {
                        $arreglo['data'][] = $consulta_VU;
        }
        return $arreglo;
        $this->conexion->cerrar();
      }
}

/* ============================================================
         ACTUALIZAR NOTAS NUMÉRICAS
============================================================ */
function Actualizar_Notas($idnotas,$curso,$alumnoid,$practica3,$practica4,$trabajo3,$trabajo4,$parcial3,$parcial4, $exsamen1,$exsamen2){
  $sql = "UPDATE notas set practica3='$practica3',practica4='$practica4',trabajo3='$trabajo3',trabajo4='$trabajo4',parcial3='$parcial3',parcial4='$parcial4',exsamen1='$exsamen1',exsamen2='$exsamen2' where idnotas='$idnotas' and alumnoid='$alumnoid' and curso='$curso' ";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }
}

 /* ============================================================
         ACTUALIZAR NOTAS LETTER
  ============================================================ */
function update_latter_notes($idnotas,$curso,$alumnoid,$practica3,$practica4,$trabajo3,$trabajo4,$parcial3,$parcial4, $exsamen1,$exsamen2){
  $sql = "UPDATE letter_notes set practica3='$practica3',practica4='$practica4',trabajo3='$trabajo3',trabajo4='$trabajo4',parcial3='$parcial3',parcial4='$parcial4',exsamen1='$exsamen1',exsamen2='$exsamen2' where idnotas='$idnotas' and alumnoid='$alumnoid' and curso='$curso' ";
     
            if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }
}

/* ============================================================
        LISTAR AULAS DE UN GRADO
============================================================ */
function listar_aulas($idgrado){
$sql  = "select idaula, nombreaula, piso, numero, aforro, seccion from grado
            inner join  aula on aula.idaula = grado.aula_id
            where idgrado ='$idgrado'";     
            $arreglo = array();
                if ($consulta = $this->conexion->conexion->query($sql)) {
                 while ($consulta_VU = mysqli_fetch_assoc($consulta)) {
                         $arreglo['data'][]=$consulta_VU;
                }
                return $arreglo;
                $this->conexion->cerrar();

               }


}


//FUNCION DE HORARIOS


/* ============================================================
         HORARIOS DEL DOCENTE
============================================================ */
 function ListarHoras_docent() {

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
    MOSTRAR HORARIO DEL DOCENTE
============================================================ */    
 function mostratarHorario_docent($dia,$hora,$idgrado ){

    $sql="select idhorariocurso,nonbrecurso from horario_curso 
             inner join curso  on curso.idcurso = horario_curso.idcurso
             WHERE idhora = '$hora' AND dia = '$dia' AND gradoid='$idgrado '";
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
           ELIMINAR NOTAS
============================================================ */
  function Quitar_Notas($idnotas){
    $sql=   "DELETE FROM notas  WHERE idnotas = '$idnotas'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1;
        
      }else{
        return 0;
      }

  }


/* ============================================================
       ELIMINAR NOTAS
============================================================ */
    function remove_latter($idnotas){
    $sql=   "DELETE FROM letter_notes  WHERE idnotas = '$idnotas'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1;
        
      }else{
        return 0;
      }

  }


/* ============================================================
       LISTAR TODOS LOS DOCENTES PARA REPORTE
============================================================ */
    
  function listar_docente_report(){
  
   $sql=  "select iddocente, nombre, apellido, sexo,tipo, dni,status from docente";
            $arreglo = array();
            if ($consulta = $this->conexion->conexion->query($sql)) {
                while ($consulta_VU = mysqli_fetch_assoc($consulta)) {

                    $arreglo["data"][]=$consulta_VU;

                }
                return $arreglo;
                $this->conexion->cerrar();
            }

  }


    }
?>
