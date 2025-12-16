<?php
session_start();
if(isset($_SESSION['S_IDUSUARIO'])){
	header('Location: ../vista/index.php');
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>login</title>
    <!--llamanos estilos de css pantalla.css -->
    <link rel="stylesheet" href="css/plantilla.css?v=2">
    <!--llamanos estilos de css pantalla.css -->
</style>
</head>
<body>
<!-- Contenedor principal del login. -->    
<div class="contenido">
     <center>
      <fieldset>
        <div class="user-wrapper">
           <center>
                    <!-- Logo/imagen superior del login. -->
                    <img src="vendor/imagen-1.png" width="80px" height="80px" alt=""></center> 
                    <div><br>

             <!-- Título del formulario / Sesi&oacute;n es una sintaxis o tecnica del html o en una tildacion-->
             <legend>Iniciar Sesi&oacute;n</legend>
             <!-- Título del formulario -->

             <!-- Subtítulo -->
             <p>sistema de gesti&oacute;n académico</p>
             <!-- Subtítulo -->
         
                                    <div class="loader" hidden>
                                    <img src="vendor/abc.gif" alt="" style="width: 50px;height:50px;">
                                    </div>
                                    <!-- Alerta si usuario/contraseña no coinciden (oculta por defecto) -->
                                    <div id="incorecto" class="alert alert-danger sm" role="alert" hidden>
                                    contraseña/usurio no coisiden!
                                     </div>
                                    <!-- Alerta si la cuenta está inactiva en la BD -->
                                    <div id="notif" class="alert alert-danger " role="alert" hidden>
                                    su cuenta esta inactivo!
                                     </div>

                                    <div id="llenecamp" class="alert alert-danger" role="alert" hidden>
                                      Llene los campos vacios!
                                    </div>
                                    <!-- Alerta si el usuario excede intentos de login -->
                                    <div id="conteoincorecto" class="alert alert-info" role="alert" hidden>
                                      Contantarse con el administrador!
                                    </div>
            <!-- Campo Usuario. -->
            <input type="text" name="email" placeholder="Usuario" autofocus id="txt_usu" autocomplete="null">
            <!-- Campo contraseña -->    
            <input type="password" name="contra" placeholder="password" id="txt_con">

            <!-- Combo para seleccionar el rol del usuario -->
            <select class="js-example-basic-single" name="state" id="cbm_rol" >

                        <option value="" style="background-color:#81DAF5;">
                        <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;seleccione</b>
                        </option>
                        <option value="ADMINISTRADOR">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ADMINISTRADOR</option>
                        <option value="DOCENTE">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;DOCENTE</option>
                        <option value="ALUMNO">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ALUMNO</option>
                    </select>
              <br>
              <!-- Botón de envío.-->
              <input type="submit" name="login"  id="idbotonloging" value="INGRESAR" onclick="VerificarUsuario()" >

     
      </fieldset>
      </center>
</div> 

 

	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="../Plantilla/plugins/select2/select2.min.js"></script>
<!--=================================================================-->
	<script src="../js/usuario.js"></script>



   <script>
txt_usu.focus();
// $('.js-example-basic-single').select2();
</script>

</body>

</html>