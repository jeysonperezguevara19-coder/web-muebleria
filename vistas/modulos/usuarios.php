<style>

/* CONTENEDOR */
.content-header h1 {
    font-weight: 600;
    color: #2c3e50;
}

/* CARD MODERNA */
.box {
    background: #fff;
    border-radius: 12px !important;
    padding: 20px;
    border: 1px solid #e6e6e6;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

/* BOTÓN PRINCIPAL */
.btn-primary {
    background: #4a90e2;
    border-color: #4a90e2;
    border-radius: 6px;
}
.btn-primary:hover {
    background: #357ab7;
}

/* TABLA MODERNA */
.table-modern thead {
    background: #f3f5f7;
    color: #2c3e50;
}
.table-modern thead th {
    padding: 12px;
    font-weight: 600;
}
.table-modern tbody tr {
    background: #ffffff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
.table-modern td {
    padding: 14px;
    vertical-align: middle !important;
}

/* BOTONES DE ACCIÓN */
.btn-group .btn {
    margin-right: 3px;
    border-radius: 6px;
}

/* MODALES */
.modal-header {
    background: #4a90e2 !important;
    color: white !important;
    border-top-left-radius: 6px;
    border-top-right-radius: 6px;
}
.input-group-addon {
    background: #4a90e2 !important;
    color: white;
    border: none;
}

/* FOTO PREVIEW */
.img-thumbnail {
    border-radius: 8px;
}

.panel {
    font-weight: 600;
    color: #34495e;
}


  .content {
    min-height: calc(100vh - 150px); /* Ajusta esta altura si lo necesitas */
    background: #fff; /* Mantiene fondo blanco */
    padding-bottom: 30px;
}

.content-wrapper {
    background: #fff;
}

</style>
<?php

if($_SESSION["perfil"] == "Especial" || $_SESSION["perfil"] == "Vendedor"){
  echo '<script>window.location = "inicio";</script>';
  return;
}

?>

<div class="content-wrapper">

  <section class="content-header">
    
    <h1>ADMINISTRAR USUARIOS</h1>

    <ol class="breadcrumb">
      <li><a href="inicio"><i class="fa fa-dashboard"></i> INICIO</a></li>
      <li class="active">ADMINISTRAR USUARIOS</li>
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <div class="box-header">
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarUsuario">
          <i class="fa fa-user-plus"></i> AGREGAR USUARIO
        </button>
      </div>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive table-modern tablas" width="100%">
         
        <thead>
         <tr>
           <th>#</th>
           <th>NOMBRE</th>
           <th>USUARIO</th>
           <th>FOTO</th>
           <th>PERFIL</th>
           <th>ESTADO</th>
           <th>ÚLTIMO LOGIN</th>
           <th>ACCIONES</th>
         </tr> 
        </thead>

        <tbody>

        <?php

        $item = null;
        $valor = null;

        $usuarios = ControladorUsuarios::ctrMostrarUsuarios($item, $valor);

        foreach ($usuarios as $key => $value){

          echo '<tr>
                  <td>'.($key+1).'</td>
                  <td>'.$value["nombre"].'</td>
                  <td>'.$value["usuario"].'</td>';

                  if($value["foto"] != ""){
                    echo '<td><img src="'.$value["foto"].'" class="img-thumbnail" width="45px"></td>';
                  }else{
                    echo '<td><img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail" width="45px"></td>';
                  }

                  echo '<td>'.$value["perfil"].'</td>';

                  if($value["estado"] != 0){
                    echo '<td><button class="btn btn-success btn-sm btnActivar" idUsuario="'.$value["id"].'" estadoUsuario="0">ACTIVADO</button></td>';
                  }else{
                    echo '<td><button class="btn btn-danger btn-sm btnActivar" idUsuario="'.$value["id"].'" estadoUsuario="1">DESACTIVADO</button></td>';
                  }

                  echo '<td>'.$value["ultimo_login"].'</td>

                  <td>
                    <div class="btn-group">
                        
                      <button class="btn btn-warning btnEditarUsuario" idUsuario="'.$value["id"].'" data-toggle="modal" data-target="#modalEditarUsuario">
                        <i class="fa fa-edit"></i>
                      </button>

                      <button class="btn btn-danger btnEliminarUsuario" idUsuario="'.$value["id"].'" fotoUsuario="'.$value["foto"].'" usuario="'.$value["usuario"].'">
                        <i class="fa fa-trash-o"></i>
                      </button>

                    </div>
                  </td>

                </tr>';
        }

        ?> 

        </tbody>

       </table>

      </div>

    </div>

  </section>

</div>
<div id="modalAgregarUsuario" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">

      <form role="form" method="post" enctype="multipart/form-data">

        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">AGREGAR USUARIO</h4>
        </div>

        <div class="modal-body">
          <div class="box-body">

            <!-- NOMBRE -->
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input type="text" class="form-control input-lg" name="nuevoNombre" placeholder="Ingresar nombre" required>
              </div>
            </div>

            <!-- USUARIO -->
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-key"></i></span>
                <input type="text" class="form-control input-lg" name="nuevoUsuario" id="nuevoUsuario" placeholder="Ingresar usuario" required>
              </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                <input type="password" class="form-control input-lg" name="nuevoPassword" placeholder="Ingresar contraseña" required>
              </div>
            </div>

            <!-- PERFIL -->
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-users"></i></span>
                <select class="form-control input-lg" name="nuevoPerfil">
                  <option value="">SELECCIONAR PERFIL</option>
                  <option value="Administrador">Administrador</option>
                  <option value="Especial">Especial</option>
                  <option value="Vendedor">Vendedor</option>
                </select>
              </div>
            </div>

            <!-- FOTO -->
            <div class="form-group">
              <div class="panel">SUBIR FOTO</div>
              <input type="file" class="nuevaFoto" name="nuevaFoto">
              <p class="help-block">Peso máximo 2MB</p>
              <img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail previsualizar" width="120px">
            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">SALIR</button>
          <button type="submit" class="btn btn-primary">GUARDAR USUARIO</button>
        </div>

        <?php
          $crearUsuario = new ControladorUsuarios();
          $crearUsuario -> ctrCrearUsuario();
        ?>

      </form>

    </div>
  </div>
</div>
