

<div class="col-md-12">
  <?php  
// -------------------------------------------------------------
// INICIO DE SESIÓN — Necesario para obtener el grado del alumno
// -------------------------------------------------------------
  session_start();
  // Guardar el grado del alumno desde la sesión
  $idgrado = $_SESSION['S_GRADO'] ;
  // Modelo Alumno para obtener horas y cursos asignados
   include_once '../../modelo/modelo_alumno.php';
           $alumno  = new  Alumno(); $horas  =  $alumno-> ListarHoras_Alumno();
 ?>
    <!-- ====================================================================================================================
         PANTALLA PRINCIPAL EN LA PESTAÑA ALUMNO SE ENCUENTRA EN LA “HORARIO DE CLASES” CONTENEDOR PRINCIPAL DEL HORARIO
    ====================================================================================================================== -->
    <div class="box box-primary">
        <div class="box-header with-border">
              <h3 class="box-title"><b>HORARIOS DE CLASES </b></h3>

            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
            </div>
              <!-- /.box-tools -->
        </div>
            <!-- /.box-header -->
            <div class="box-body">
            <div class="form-group">
               
    <!-- ============================================================
                     CONTENIDO DEL HORARIO
     =============================================================== -->
            </div>
            <div class="box-body no-padding  table-responsive">

                <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>hora</th>
                                <th>Lunes</th>
                                <th>Martes</th>
                                <th>Miercoles</th>
                                <th>Jueves</th>
                                <th>Viernes</th>
                            </tr>
                   <!-- ============================================
                         RECORRER TODAS LAS HORAS DEL DÍA
                    =============================================== -->
                            <?php foreach ($horas as $hora) { ?>
                                <tr>
                                    <!-- Hora: inicio - fin -->
                                    <td><?php echo $hora['inicio'] . ' - ' . $hora['fin']; ?></td>
                                    <?php
                                    for ($c = 1; $c <= 5; $c++) {
                                         // Obtener cursos asignados a este día y hora
                                        $datoscursos = $alumno->mostratarHorario_Alumno($c, $hora['idhora'],$idgrado );
                                        // Si hay cursos en esa celda
                                        if (count($datoscursos)> 0) {
                                            foreach ($datoscursos as $value) {
                                                ?>
                                                <td id="td<?php echo $hora['idhora'] . $c; ?>" class="dropzone" idhora="<?php echo $hora['idhora']; ?>" iddia="<?php echo $c ?>" idhorario="<?php echo $value['idhorariocurso'] ?>"><?php echo $value['nonbrecurso'] ?></td>
                                                <?php
                                            }
                                            // Si NO hay curso programado en ese horario
                                        } else {
                                            ?>
                                            <td id="td<?php echo $hora['idhora'] . $c; ?>" class="dropzone" idhora="<?php echo $hora['idhora']; ?>" iddia="<?php echo $c ?>" idhorario=""></td>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tr>
                            <?php } ?>

                        </thead>
                    </table>

                </div>
               </div>
                 </div>
            </div>
            </div>
            <!-- /.box-body -->
    </div>
          <!-- /.box -->
</div>

<script>
$(document).ready(function() {
  
 
} );
</script>