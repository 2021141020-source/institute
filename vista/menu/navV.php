
<header class="main-header">
  <style type="text/css">
   /* @media (max-width: 768px) {
    a img{ margin-left: -250px !important;}}*/
    #logonew{
    margin-top: 1px;
    height: 50px;

    }

    
    /*--Efecto hover sobre la imagen del logo  */
    #logonew:hover {
  background-color: #c4dad3ff;
}
.skin-blue .main-header .logo:hover {
    background-color: #b5cbc4;
}

  </style>
    <!-- LOGO: enlace que vuelve al inicio del sistema -->
    <a href="../index.php" class="logo" >
      <!-- Imagen del logo (ruta, tamaños y posicionamiento dados en el style inline) -->
      <img src="../imagenes/logo-academia.png" id="logonew" style="margin-left: -42px;  max-width: 282px ;max-height: 125px;padding: 0px 25px; position: relative;
" > </a>
    <!-- Barra superior fija (Navbar) -->
    <nav class="navbar navbar-static-top">



<!-- Botón hamburguesa del menú (tres rayitas) para mostrar/ocultar el menú lateral (sidebar) -->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      

<!-- Botón Home corregido: ahora sí navega correctamente --> 
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- Enlace directo a Home (pestaña de usuario con dropdown desactivado) -->
          <li class="dropdown user user-menu">
            <a href="../index.php" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-home"></i>Home
            </a>
        </li>




<!-- Menú de Tareas/Indicadores (muestra avance de semestre) -->
        <li class="dropdown tasks-menu">
            <!-- Botón que abre el dropdown de tareas -->
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" id ="semestAct"><i class="fa fa-flag-o"></i>
              <span class="label label-danger"></span>
            </a>
            <!-- Contenido del dropdown 2025 de tareas -->
            <ul class="dropdown-menu">
              <li class="header">Abance semestral</li>
              <li>
                <!-- Lista interna de tareas/indicadores -->
                <ul class="menu">
                  <li> <!-- Ítem de tarea -->
                    <a href="#">
                      <h3>
                        <b>indicador</b>
                        <small class="pull-right"><b>20% </b></small>
                      </h3>
                      <!-- Barra de progreso del indicador -->
                      <div class="progress xs">
                        <div class="progress-bar progress-bar-aqua" style="width: 20%" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                          <span class="sr-only">20% Complete</span>
                        </div>
                      </div>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- Pie del dropdown: botón para cambiar semestre (abre modal) -->
              <li class="footer">
                <button id="btnSelectSemester" style="width: 100%;background: #4154e4ff;border: none;" onclick="ModalSeleccSemstre()">
            <i class="fa fa-refresh fa-fw" ></i>Cambiar Semestre
        </button>
              </li>
            </ul>
          </li>
        


       

<!-- MENÚ DE NOTIFICACIONES (campana) -->
          <li class="dropdown notifications-menu">
            <!-- Botón que abre el dropdown de notificaciones -->
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-bell-o"></i>
              <span class="label label-"></span>
            </a>
            <!-- Contenido del dropdown de notificaciones -->
            <ul class="dropdown-menu" style="border-radius: 5px">
              <li>
                <!-- Lista de notificaciones (vacía por defecto) -->
                <ul class="menu">
                  <li>
                    <a href="#">
                       <center><li class="header">No tienes Notificaciones</li></center>
                    </a>
                  </li>
                </ul>
              </li>
              <!-- Enlace de pie del dropdown -->
              <li class="footer"><a href="#">...</a>
              </li>
            </ul>
          </li>
          



<!-- MENÚ DE USUARIO (perfil, ajustes, logout) -->
           <li class="dropdown user user-menu"><a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Open Profile Menu"><i class="fa fa-user fa-lg"></i>
           </a>
          <ul class="dropdown-menu settings-menu dropdown-menu-right"  style="width: 150px;height:250px; border-radius: 5px;"><br>
            <center>
            <!-- Foto de usuario que se carga por JS (id=veticalfotouser) -->  
            <img  class="img-circle" alt="User Image"style="width: 50px;height:50px;" id="veticalfotouser"><br>
                 <p>
                  <?php echo $_SESSION['S_ROL']; ?>      <!-- Muestra el rol del usuario en sesión -->
                </p>
            </center>
            <div class="container">
                 <!-- Opción: abrir modal para cambiar contraseña llamado configuración-->
                 <li class="dropdown-item" style="width:100%;cursor: pointer;" onclick="AbrirModalCambCont()"><i class="fa fa-cog fa-lg">&nbsp;&nbsp;Configuracion</i>
            </li>
            </div><br>
            <div class="container">
                 <!-- Opción: ir al perfil (sin acción asignada actualmente) -->
                 <li class="dropdown-item" onclick="" style="cursor: pointer;"><i class="fa fa-user fa-lg" >&nbsp;&nbsp; Perfil</i> 
            </li>
            </div><br>
            <div class="container">
              <div class="col-lg-12">
                 <!-- Opción: cerrar sesión (logout) -->
                 <li class="dropdown-item">
                  <a class="text-danger btn btn-block btn-sm" style="border-radius: 5px;background:#05ccc4;width: 100px;cursor: pointer" href="../controlador/usuario/controlador_cerrar_session.php"><i class="fa fa-sign-out"></i>&nbsp;&nbspcerrar sesion</a>
                

            </li>
            </div>
            </div><br>

          </ul>
        </li>

          <!-- Botón para abrir/ocultar el panel lateral de configuración (control sidebar) -->
          <li>
            <a href="#" data-toggle="control-sidebar"></a>
          </li>
        </ul>
      </div>
    </nav>
  </header>


  