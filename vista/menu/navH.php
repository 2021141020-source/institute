<aside class="main-sidebar" >
    <!-- sidebar: el estilo se puede encontrar en sidebar.less -->
    <section class="sidebar" ><br>
       <!-- Panel del usuario (foto + nombre + estado) -->
      <div class="user-panel">
        <div class="pull-left image">
          <img class="img-circle" alt="User Image" id="fotouserhorz"style="width: 50px;height:50px;" >
        </div>
        <div class="pull-left info">
          <!-- Nombre de usuario desde la sesión -->
          <p><?php echo $_SESSION['S_USER']; ?></p>
          <!-- Indicador de estado (verde = Activo) -->
          <a href="#"><i class="fa fa-circle text-success"></i> Activo</a>
        </div>
      </div>
      <!-- ========================== -->
      <!-- Formulario de búsqueda lateral -->
      <!-- Este formulario permite al usuario realizar búsquedas dentro del sistema. -->
      <!-- Utiliza el método GET, por lo que el texto ingresado se enviará en la URL -->
      <!-- ========================== -->
      <form action="#" method="get" class="sidebar-form" >
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
          <span class="input-group-btn">
                 <!-- Ícono de lupa (de Font Awesome) que representa la acción de buscar -->
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
        </div>
      </form>
      <!-- ========================== -->
      <!-- MENÚ LATERAL (SIDEBAR MENU) -->
      <!-- Aquí se define el menú principal que aparece en el panel lateral del sistema web. -->
      <!-- Los estilos de este menú se pueden encontrar en el archivo sidebar.less -->
      <!-- ========================== -->
      <!-- sidebar menu: los estilos se encuentran en sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <!-- Encabezado del menú lateral (se encuentra comentado, por eso no se muestra en la vista) -->
        <!-- <li class="header">NAVEGACIÓN PRINCIPAL</li> -->

        
<!-- ROL DEL ADMINISTRADOR -->   
       <?php 

        // Verifica si el rol del usuario almacenado en sesión es "ADMINISTRADOR"
        if ($_SESSION['S_ROL'] =='ADMINISTRAOR') 
          {
          ?>
          <!-- Ítem de menú lateral que, al hacer clic, carga dinámicamente la vista de usuarios -->
          <li class=" treeview">
            <a onclick="cargar_contenido('contenido_principal','usuario/vista_usuario_listar.php')">
              <i class="glyphicon glyphicon-user"></i> <span style="cursor: pointer;">Usuario</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
          </li> 

          <!-- Módulo: Matrícula -->
          <li class="treeview">
            <a  onclick="cargar_contenido('contenido_principal','administrador/vista_matricula.php')">
              <i class="glyphicon glyphicon-tasks"></i>
              <span style="cursor: pointer;">Matr&iacute;cula</span>
              <span class="pull-right-container">
                <i class="fa fa-labtop"></i>
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
          </li>

          <!-- Módulo: Horarios -->
          <li class=" treeview">
            <a onclick="cargar_contenido('contenido_principal','horario/vista_listar_horario.php')">
              <i class=" glyphicon glyphicon-time"></i> <span style="cursor: pointer;">Horarios</span>
              <span class="pull-right-container">
                <i class="fa fa-labtop"></i>
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
          </li>

          <!-- Módulo: pagos -->
          <li class="treeview">
            <a >
              <span class="pull-right text-muted">
                <b class="badge bg-info pull-right"></b>
              </span>
                <i class="glyphicon glyphicon-calendar "></i> <span style="cursor: pointer;">Pagos</span><span class="pull-right-container">
                <i class="fa fa-labtop"></i>
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>

            <!-- Contenedor de pago submenú desplegable dentro del menú lateral -->
            <ul class="treeview-menu">
              <!-- Contenerdor: Caja -->
              <li class="treeview">
                <a  onclick="cargar_contenido('contenido_principal','administrador/vista_listar_pagos.php')">
                <i class="fa  fa-google-wallet"></i>
                <span style="cursor: pointer;" > Caja</span>
                <span class="pull-right-container"> <i class="fa fa-circle text-info"></i> </span>
                </a>
              </li>
      
                <!-- Contenedor: Online -->
              <li class="treeview">
                <a  onclick="cargar_contenido('contenido_principal','administrador/vista_pago_online.php')">
                <i class="fa fa-cc-visa"></i>
                <span style="cursor: pointer;" > Online</span>
                <span class="pull-right-container"> <i class="fa fa-circle text-success"></i> </span>
                </a>
              </li>
            </ul>
          </li>

        <!-- Módulo: Docente -->
        <li class="treeview">
          <a  onclick="cargar_contenido('contenido_principal','docente/vista_listar_docente.php')">
            <i class="glyphicon glyphicon-education"></i>
            <span style="cursor: pointer;">Docente</span>
            <span class="pull-right-container">
              <i class="fa fa-labtop"></i>
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

        <!-- Módulo: Cursos -->
        <li class=" treeview">
          <a onclick="cargar_contenido('contenido_principal','curso/vista_listar_curso.php')">
            <i class="glyphicon glyphicon-th-large"></i> <span style="cursor: pointer;">Cursos</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>
        <!-- Módulo: Grados -->
        <li class="treeview">
          <a onclick="cargar_contenido('contenido_principal','grado/vista_listar_grado.php')">
            <i class="fa fa-eraser"></i> 
            <span style="cursor: pointer;">Grados</span>
              <i class="fa fa-angle-left pull-right"></i>
          </a>
        </li>

        <!-- Módulo: Reportes (con submenús Alumnos y Docentes) -->
        <li class="treeview">
          <a >
            <span class="pull-right text-muted">
              <b class="badge bg-info pull-right"></b>
            </span>
             <i class="fa fa-file-pdf-o "></i> <span style="cursor: pointer;">Reportes</span><span class="pull-right-container">
             <i class="fa fa-angle-left pull-right"></i>
            </span>           
          </a>

          <!-- Contenedor de reportes submenú desplegable dentro del menú lateral -->
          <ul class="treeview-menu">

            <!-- Reporte: Alumnos -->
            <li class="treeview">
              <a  onclick="cargar_contenido('contenido_principal','reportes/vista_reportes_alumnos.php')">
                <i class="fa fa-circle-o text-aqua"></i>
                <span style="cursor: pointer;" >Alumnos</span>
                <span class="pull-right-container"><small class="label pull-right bg-yellow">Nuevo</small></span>
              </a>
              </li>
     
            <!-- Reporte: Alumnos -->
            <li class="treeview">
              <a  onclick="cargar_contenido('contenido_principal','reportes/vista_reportes_docentes.php')">
                <i class="fa fa-circle-o text-aqua"></i>
                <span style="cursor: pointer;" >Docentes</span>
                <span class="pull-right-container"><small class="label pull-right bg-yellow">Nuevo</small></span>
              </a>
              </li>   
           </ul>
        </li>

        <!--
          <li>
            <a onclick="cargar_contenido('contenido_principal','grafico/vista_estadistica.php')">
              <i class=" fa fa-area-chart"></i> <span style="cursor: pointer;">Estadistica</span>
              <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>

              </span>
            </a>
          </li>-->


        <!-- Módulo: Aulas -->
        <li class="treeview">
          <a onclick="cargar_contenido('contenido_principal','aula/vista_listar_aula.php')">
            <i class=" fa  fa-edit"></i> <span style="cursor: pointer;">Aulas</span>
            <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

   
        




<!-- ROL DEL DOCENTE -->    
      <?php
          }
         ?>

           <?php 
        // Menú visible cuando el rol es DOCENTE
        if ($_SESSION['S_ROL'] =='DOCENTE') {
          ?>
          <!-- Grados del docente -->
          <li>
            <a onclick="cargar_contenido('contenido_principal','docente/vista_cursosgrado_listar.php')">
              <i class=" fa  fa-edit"></i> <span style="cursor: pointer;">Grados</span>
              <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
             </span>
            </a>
          </li>

          <!-- Aulas del docente -->
          <li>
            <a onclick="cargar_contenido('contenido_principal','docente/vista_aulas_docente.php')">
              <i class=" fa fa-font"></i> <span style="cursor: pointer;">aula</span>
              <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
          </li>

          <!-- Notas alfabéticas -->        
          <li>
            <a onclick="cargar_contenido('contenido_principal','letter/vista_cursosgrado_listar.php')">
              <i class="fa fa-calendar"></i> <span style="cursor: pointer;">Notas alfabéticas</span>
              <span class="pull-right-container">
              <small class="label pull-right bg-blue">Nuevo</small>
            </span>
            </a>
          </li>

          <!-- Horario del docente -->
          <li>
            <a onclick="cargar_contenido('contenido_principal','docente/vista_horario_docente.php')">
              <i class="glyphicon glyphicon-time"></i> <span style="cursor: pointer;">Horario de Clase</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
          </li>

          <!--menú lateral llamado "Asistencia" que carga dinámicamente la vista de listar cursos de asistencia -->
          <li class="treeview">
            <a onclick="cargar_contenido('contenido_principal','Asistensia/vista_listar_cursos.php')">
              <i class=" fa  fa-users"></i> <span style="cursor: pointer;">Asistencia</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
          </li>

          <!-- Menú lateral agrupado llamado "Asistencias" con submenús para "Asistencia" y "Reportes" -->
          <li class="treeview">
           <a >
              <i class="fa fa-users"></i> <span style="cursor: pointer;">Asistencias</span><span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
              </span>

              <!-- Contenedor del submenú para "Asistencias" -->
              <ul class="treeview-menu">

                  <!-- Submenú: opción para cargar la vista de registrar o ver asistencia -->
                  <li class="">
                    <a  onclick="cargar_contenido('contenido_principal','asistencia/vista_asistencia.php')">
                      <em class="fa fa-circle-o"></em>
                      <span style="cursor: pointer;" >Asistencia</span>
                    </a>
                  </li>

                  <!-- Submenú: opción para cargar la vista de reportes de asistencia -->
                  <li class="treeview">
                    <a  onclick="cargar_contenido('contenido_principal','asistencia/asistencia_reportes.php')">
                      <i class="fa fa-circle-o "></i>
                      <span style="cursor: pointer;" >Reportes</span>
                    </a>
                  </li>
              </ul>
            </a>
          </li>

      <!-- Archivos del docente -->
      <li class="treeview">
        <a onclick="cargar_contenido('contenido_principal','Archivo/listar_archivos.php')">
          <i class=" fa  fa-file"></i> <span style="cursor: pointer;">Archivos</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
      </li>

      <!-- Carpetas (folder) del docente -->
        <li class="treeview">
          <a onclick="cargar_contenido('contenido_principal','folder/listar_Folder.php')">
            <i class="fa fa-folder" aria-hidden="true"></i> <span style="cursor: pointer;">Folder</span>
            <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>









<!-- ROL DEL ALUMNO -->
       <?php
          }
         ?>
          <?php 

        // Menú visible cuando el rol es ALUMNO
        if ($_SESSION['S_ROL'] =='ALUMNO') {
          ?>
         
        <!-- Calificaciones del alumno -->
        <li>
          <a onclick="cargar_contenido('contenido_principal','alumno/vista_calificaciones.php')">
            <i class=" fa  fa-edit"></i> <span style="cursor: pointer;">Calificaciones</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

        <!-- Notas alfabéticas del alumno -->
        <li>
          <a onclick="cargar_contenido('contenido_principal','alumno/vista_letter.php')">
            <i class=" fa  fa-edit"></i> <span style="cursor: pointer;">Notas alfabéticas</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

        <!-- Horario del alumno -->
        <li>
          <a onclick="cargar_contenido('contenido_principal','alumno/vista_horario.php')">
            <i class=" fa  fa-calendar-check-o"></i> <span style="cursor: pointer;">Horario de clases</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

        <!-- Aula virtual / clases -->
         <li>
          <a onclick="cargar_contenido('contenido_principal','alumno/vista_aula_clases.php')">
            <i class=" fa fa-font"></i> <span style="cursor: pointer;">Aula Clases</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

        <!-- Pagos realizados por el alumno -->
        <li>
          <a onclick="cargar_contenido('contenido_principal','alumno/vista_pagos_real.php')">
            <i class="fa fa-cc-visa"></i> <span style="cursor: pointer;">Pagos Realizados</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

        <!-- Archivos del alumno -->
        <li class="treeview">
          <a onclick="cargar_contenido('contenido_principal','alumno/listar_archivos.php')">
            <i class=" fa  fa-file"></i> <span style="cursor: pointer;">Archivos</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

        <!-- Carpetas o folder del alumno -->
        <li class="treeview">
          <a onclick="cargar_contenido('contenido_principal','alumno/listar_foders.php')">
            <i class="fa fa-folder" aria-hidden="true"></i> <span style="cursor: pointer;">Folder</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

        <!-- Asistencia del alumno -->
        <li class="treeview">
          <a onclick="cargar_contenido('contenido_principal','alumno/vista_listar_asistencia.php')">
            <i class=" fa  fa-users"></i> <span style="cursor: pointer;">Asistencia</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
        </li>

        <?php
          }
         ?>

      </ul>
     
    </section>
    <!-- /.sidebar -->
  </aside>


