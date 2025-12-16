<?php
// MODELO DEL ADMINISTRADOR
// Este modelo contiene todas las funciones relacionadas a:
// alumnos, pagos, matrículas, semestres, estados y listados.
    class Modelo_Administrador{
        private $conexion; // variable donde se guardará la conexión a la BD
        function __construct(){
          // Importa el archivo responsable de conectar a MySQL
            require_once 'modelo_conexion.php';
            $this->conexion = new conexion(); // Crea un objeto de conexión
            $this->conexion->conectar(); // Abre la conexión hacia la BD
        }

        /* ============================================================
              EXTRAER CONTRASEÑA DE UN USUARIO
        ============================================================ */ 

          function Extraer_contracena($usu_id){
               $sql = "SELECT usu_id,usu_contrasena FROM usuarios WHERE usu_id='$usu_id'";
            $arreglo = array();
            if ($consulta = $this->conexion->conexion->query($sql)) {
                while ($consulta_VU = mysqli_fetch_array($consulta)) {
                   
                        $arreglo[] = $consulta_VU; // agrega registro encontrado
                    
                }
                return $arreglo; // retorna arreglo con los datos
                $this->conexion->cerrar();
            }
        }

/* ============================================================
            LISTAR NIVELES / GRADOS PARA COMBOS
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
           OBTENER SEMESTRES REGISTRADOS
============================================================ */
function SemestreActual(){
 $sql = "SELECT idsemestres, semestresnombre FROM semestres";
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
            CAMBIAR SEMESTRE ACTUAL
============================================================ */
function Cambiar_semetre($idesemtnew,$nombsemtnew,$semtA){
 $sql = "UPDATE semestres SET idsemestres='$idesemtnew',semestresnombre = '$nombsemtnew' WHERE idsemestres = '$semtA'";

            if ($consulta = $this->conexion->conexion->query($sql)) {
                return 1;  // actualización correcta
                
            }else{
                return 0; // fallo en la consulta
            }
}

/* ============================================================
            ELIMINAR ALUMNO POR ID
============================================================ */
function Eliminar_Alumnos($idusuario){
$sql=   "DELETE FROM alumno WHERE idalumno = '$idusuario'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1; // eliminado correctamente
      }else{
        return 0;
      }

}

/* ============================================================
            LISTAR ALUMNOS (PARA DATATABLE)
============================================================ */
function listar_alumnos(){
 $sql=  " select idalumno, apellidop, alumnonombre,gradonombre, sexo,codigo,stadoalumno  from alumno

   inner join  grado on grado.idgrado = alumno.grado";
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
            REGISTRAR NUEVA MATRÍCULA (ALUMNO + FOTO + PAGO)
============================================================ */
function Registrar_Matricula($apellp,$nombre,$fechaN, $dni,$telf,$pago, $codi,$grado,$sexo,$fechaR, $fechmas,$direccion,$contra){

$sql = "insert into alumno (apellidop, alumnonombre, fnacimiento, dni, telefono, codigo, grado, sexo,fechaRegisto,fechaUpdate,direccion,contrasena,alumno_foto)

  values ('$apellp','$nombre','$fechaN', '$dni','$telf', '$codi','$grado','$sexo','$fechaR','$fechmas','$direccion','$contra','imagenes/images.png')";

    if ($consulta = $this->conexion->conexion->query($sql)) {
              // Registrar pago inicial de matrícula
              $this->Registrar_Pago($apellp,$pago,$fechaR); 
             return 1;
                
               }else{
                return 0;
              }

}

/* ============================================================
            REGISTRAR PAGO INICIAL DE MATRÍCULA
============================================================ */
 function Registrar_Pago($apellp,$pago,$fechaR){

     $sql="insert into registropago (alumnonombre, montopago,description, fechasPagados, fechaUpdate) values ('$apellp','$pago','MATRICULA','$fechaR', '$fechaR')";

         if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }

         }

 /* ============================================================
            ACTUALIZAR FECHAS DE PAGO (LÍMITE Y REGISTRO)
 ============================================================ */         
 function Camb_ultimo_fech_pagp($idalum,$fechmay,$fechmas){
   $sql = "UPDATE alumno SET fechaRegisto ='$fechmay' ,fechaUpdate = '$fechmas',stadoPago ='PROCESANDO..' where idalumno ='$idalum'";
          if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }

    }

/* ============================================================
            LISTAR PAGOS DE TODOS LOS ALUMNOS
============================================================ */

  function Listar_Pagos_Alumnos(){

     $sql =  "select idalumno, apellidop, gradonombre,fechaRegisto,fechaUpdate,stadoPago  from alumno
                   inner join  grado on grado.idgrado = alumno.grado";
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
            LISTAR PAGOS DE TODOS LOS ALUMNOS
============================================================ */
  function Cambiar_Estado_Pago($fecha_actual){
     // UPDATE alumno   SET stadoPago = 'PAGADO'  WHERE fechaUpdate >= '2021-02-14 00:00:00';
     // Desactivar restricciones de MySQL
      $acceder ="SET SQL_SAFE_UPDATES = '0'";
        $consulta = $this->conexion->conexion->query($acceder);
      // Cambia estado según la fecha de último pago
       $sql = "UPDATE alumno SET stadoPago = IF(MONTH(fechaUpdate)<= MONTH('$fecha_actual'),'DEUDA','PAGADO') where stadoPago ='PAGADO'";

           if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
            
                
               }else{
                return 0;
              }
               $this->conexion->cerrar();

  }

/* ============================================================
            LISTAR ALUMNOS (PARA PROCESAR PAGOS MENSUALMENTE)
============================================================ */
function ExtraerAlumnosQueRealizanPagos(){
$sql=  "select idalumno, fechaRegisto, fechaUpdate from alumno";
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
            ACTUALIZAR ESTADO DE PAGO (DEUDA / PAGADO)
============================================================ */
function ActualizarEstadoPago($idalumno,$stado){

 $sql = "UPDATE alumno SET stadoPago ='$stado' where idalumno ='$idalumno' ";
          if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }

}


/* ============================================================
            REGISTRAR PAGOS MENSUALES DE PENSIÓN
============================================================ */ 
function Pagos_mensuales_Alumnos($idalum,$alumnombre,$pagovect,$vecFech){

 $sql="insert into registropago (alumnonombre, montopago,description, fechasPagados, fechaUpdate,alumno_id) values ('$alumnombre','$pagovect','PENCION','$vecFech', NOW(),'$idalum')";

         if ($consulta = $this->conexion->conexion->query($sql)) {
             return 1;
                
               }else{
                return 0;
              }


}

/* ============================================================
            LISTAR MESES PAGADOS DE UN ALUMNO
============================================================ */
function listar_meses_pagados($nombAlum){

   $sql  = "select montopago, description, fechasPagados, registropago.fechaUpdate, stado from registropago
 inner join  alumno on alumno.idalumno = registropago.alumno_id
      where alumno_id='$nombAlum'";     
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
            CAMBIAR ESTADO (ACTIVO / INACTIVO) DE UN ALUMNO
============================================================ */
function Modificar_Estatus_Alumno($idusuario,$estatus){
       $sql = "UPDATE alumno SET stadoalumno = '$estatus' WHERE idalumno = '$idusuario'";
      if ($consulta = $this->conexion->conexion->query($sql)) {
        return 1;
        
      }else{
        return 0;
      }
        }


     }
?>