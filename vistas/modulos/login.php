<style>
    /* Imagen arriba a la izquierda */
    .marca-superior {
        position: fixed;
        top: 40px;
        left: 40px;     /* ← Aquí el cambio */
        width: 300px;
        opacity: 0.9;
        z-index: 9999;
    }

    .marca-superior:hover {
        opacity: 1;
    }
</style>
<style>
#back {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url("vistas/img/plantilla/nuevologin.jpg"); /* tu imagen */
    background-size: cover;   /* 🔥 La imagen cubre toda la pantalla */
    background-repeat: no-repeat; /* 🔥 No se repite */
    background-position: center; /* 🔥 Centrada */
    z-index: -1; /* Lo deja detrás del login */
}

</style>

<div id="back"></div>
<img src="vistas/img/plantilla/marca.jpg" class="marca-superior">


<div class="login-box">
  
  <div class="login-logo">

     <!--<img src="vistas/img/plantilla/logo-blanco-bloque.png" class="img-responsive" style="padding:10px 120px 0px 120px">-->

  </div>

 <div class="login-box-body" style="max-width: 400px; margin: auto; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); background-color: #f9f9f9;">

  <h3 class="login-box-msg" style="font-weight: bold; text-align: center; margin-bottom: 20px; color: #333;">MUEBLERIA RODRIGUEZ</h3> 
  <p style="text-align: center; color: #555;">Ingrese sus datos de usuario para acceder al sistema</p>

  <form method="post">

    <div class="form-group has-feedback" style="margin-bottom: 20px;">

      <input type="text" class="form-control" placeholder="Usuario" name="ingUsuario" required 
        style="padding: 10px 15px; font-size: 14px; border: 1px solid #ccc; border-radius: 5px; width: 100%;">
      <span class="glyphicon glyphicon-user form-control-feedback" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #888;"></span>

    </div>

    <div class="form-group has-feedback" style="margin-bottom: 20px;">

      <input type="password" class="form-control" placeholder="Contraseña" name="ingPassword" required 
        style="padding: 10px 15px; font-size: 14px; border: 1px solid #ccc; border-radius: 5px; width: 100%;">
      <span class="glyphicon glyphicon-lock form-control-feedback" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #888;"></span>
    
    </div>

    <div class="row">
      <div class="col-xs-12" style="text-align: center;">
        <button type="submit" class="btn btn-primary btn-block btn-flat" 
          style="background-color: #007bff; border: none; padding: 10px 20px; font-size: 16px; border-radius: 5px; cursor: pointer; width: 100%;">
          INGRESAR AL SISTEMA
        </button>
      </div>
    </div>

    <?php
      $login = new ControladorUsuarios();
      $login -> ctrIngresoUsuario();
    ?>

  </form>
</div>


</div>
