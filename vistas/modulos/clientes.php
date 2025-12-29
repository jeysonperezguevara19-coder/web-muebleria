<style>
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

if($_SESSION["perfil"] == "Especial"){

  echo '<script>

    window.location = "inicio";

  </script>';

  return;

}

?>

<div class="content-wrapper">

  <section class="content-header">
    
    <h1>
      
     ADMINISTRAR CLIENTES
    
    </h1>

    <ol class="breadcrumb">
      
      <li><a href="inicio"><i class="fa fa-dashboard"></i> INICIO</a></li>
      
      <li class="active">ADMINISTRAR CLIENTES</li>
    
    </ol>

  </section>

  <section class="content">

    <div class="box">

      <div class="box-header with-border">
  
        <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarCliente">
          
          AGREGAR CLIENTE

        </button>

      </div>

      <div class="box-body">
        
       <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
         
        <thead>
         
         <tr>
           
           <th style="width:10px">#</th>
           <th>NOMBRE</th>
           <th>DNI</th>
           <th>EMAIL</th>
           <th>TELEFONO</th>
           <th>DIRECCION</th>
           <th>FECHA NACIMIENTO</th> 
           <th>TOTAL COMPRAS</th>
           <th>ULTIMA COMPRA</th>
           <th>INGRESO AL SISTEMA</th>
           <th>ACCIONES</th>

         </tr> 

        </thead>

        <tbody>

        <?php

          $item = null;
          $valor = null;

          $clientes = ControladorClientes::ctrMostrarClientes($item, $valor);

          foreach ($clientes as $key => $value) {
            

            echo '<tr>

                    <td>'.($key+1).'</td>

                    <td>'.$value["nombre"].'</td>

                    <td>'.$value["documento"].'</td>

                    <td>'.$value["email"].'</td>

                    <td>'.$value["telefono"].'</td>

                    <td>'.$value["direccion"].'</td>

                    <td>'.$value["fecha_nacimiento"].'</td>             

                    <td>'.$value["compras"].'</td>

                    <td>'.$value["ultima_compra"].'</td>

                    <td>'.$value["fecha"].'</td>

                    <td>

                      <div class="btn-group">
                          
                        <button class="btn btn-success btnEditarCliente" data-toggle="modal" data-target="#modalEditarCliente" idCliente="'.$value["id"].'"><i class="fa fa-edit"></i></button>';

                      if($_SESSION["perfil"] == "Administrador"){

                          echo '<button class="btn btn-danger btnEliminarCliente" idCliente="'.$value["id"].'"><i class="fa fa-trash-o"></i></button>';

                      }

                      echo '</div>  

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

<!--=====================================
MODAL AGREGAR CLIENTE
======================================-->

<div id="modalAgregarCliente" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">AGREGAR CLIENTE</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">
  <div class="box-body">

<!-- ENTRADA PARA EL DOCUMENTO ID -->
<div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-key"></i></span>
        <input type="number" min="0" class="form-control input-lg" id="nuevoDocumentoId" name="nuevoDocumentoId" placeholder="Ingresar documento" required onclick="startRecognition('nuevoDocumentoId')">
      
    <button type="button" class="btn btn-info" onclick="buscarDNI()">Buscar</button>
  </div>
</div>

<!-- ENTRADA PARA EL NOMBRE -->
<div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-user"></i></span>
        <input type="text" class="form-control input-lg" id="nuevoCliente" name="nuevoCliente" placeholder="Ingresar nombre" required onclick="startRecognition('nuevoCliente')">
      </div>
    </div>

<script>
function buscarDNI() {
    const dni = document.getElementById("nuevoDocumentoId").value;
    
    if(dni) {
        // Realizar la solicitud AJAX
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "buscar_dni.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        
        // Enviar el DNI al servidor
        xhr.send("dni=" + dni);
        
        // Manejar la respuesta del servidor
        xhr.onload = function() {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                
                if (response.error) {
                    alert("Error: " + response.error);
                } else {
                    // Si la respuesta es exitosa, completar el nombre en el campo
                    const nombreCompleto = response.nombres + " " + response.apellidoPaterno + " " + response.apellidoMaterno;
                    document.getElementById("nuevoCliente").value = nombreCompleto;
                }
            }
        };
    } else {
        alert("Por favor ingresa un DNI válido.");
    }
}
</script>




    

    <!-- ENTRADA PARA EL EMAIL -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
        <input type="email" class="form-control input-lg" id="nuevoEmail" name="nuevoEmail" placeholder="Ingresar email" required onclick="startRecognition('nuevoEmail')">
      </div>
    </div>

    <!-- ENTRADA PARA EL TELÉFONO -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-phone"></i></span>
        <input type="text" class="form-control input-lg" id="nuevoTelefono" name="nuevoTelefono" placeholder="Ingresar teléfono" data-inputmask="'mask':'999-999-999'" data-mask required onclick="startRecognition('nuevoTelefono')">
      </div>
    </div>

    <!-- ENTRADA PARA LA DIRECCIÓN -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-map-marker"></i></span>
        <input type="text" class="form-control input-lg" id="nuevaDireccion" name="nuevaDireccion" placeholder="Ingresar dirección" required onclick="startRecognition('nuevaDireccion')">
      </div>
    </div>

    <!-- ENTRADA PARA LA FECHA DE NACIMIENTO -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
        <input type="text" class="form-control input-lg" id="nuevaFechaNacimiento" name="nuevaFechaNacimiento" placeholder="Ingresar fecha nacimiento" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required onclick="startRecognition('nuevaFechaNacimiento')">
      </div>
    </div>
  </div>
</div>

<script>
// Función para activar el Speech Recognition
function startRecognition(fieldId) {
  // Verificar si el navegador soporta Speech Recognition
  const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
  
  // Configuración de idioma para el reconocimiento de voz
  recognition.lang = "es-PE"; // Español (Perú)
  recognition.start();

  // Al recibir resultados del reconocimiento de voz
  recognition.onresult = function(event) {
    const speechResult = event.results[0][0].transcript; // Transcripción de la voz
    document.getElementById(fieldId).value = speechResult; // Asignamos el valor al campo correspondiente
  };

  // Manejo de errores del reconocimiento de voz
  recognition.onerror = function(event) {
    console.error("Speech recognition error: ", event.error);
  };
}
</script>


        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">SALIR</button>

          <button type="submit" class="btn btn-primary">GUARDAR CLIENTE</button>

        </div>

      </form>

      <?php

        $crearCliente = new ControladorClientes();
        $crearCliente -> ctrCrearCliente();

      ?>

    </div>

  </div>

</div>

<!--=====================================
MODAL EDITAR CLIENTE
======================================-->

<div id="modalEditarCliente" class="modal fade" role="dialog">
  
  <div class="modal-dialog">

    <div class="modal-content">

      <form role="form" method="post">

        <!--=====================================
        CABEZA DEL MODAL
        ======================================-->

        <div class="modal-header" style="background:#3c8dbc; color:white">

          <button type="button" class="close" data-dismiss="modal">&times;</button>

          <h4 class="modal-title">EDITAR CLIENTE</h4>

        </div>

        <!--=====================================
        CUERPO DEL MODAL
        ======================================-->

        <div class="modal-body">
  <div class="box-body">
    <!-- ENTRADA PARA EL NOMBRE -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-user"></i></span>
        <input type="text" class="form-control input-lg" name="editarCliente" id="editarCliente" required onclick="startRecognition('editarCliente')">
        <input type="hidden" id="idCliente" name="idCliente">
      </div>
    </div>

    <!-- ENTRADA PARA EL DOCUMENTO ID -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-key"></i></span>
        <input type="number" min="0" class="form-control input-lg" name="editarDocumentoId" id="editarDocumentoId" required onclick="startRecognition('editarDocumentoId')">
      </div>
    </div>

    <!-- ENTRADA PARA EL EMAIL -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
        <input type="email" class="form-control input-lg" name="editarEmail" id="editarEmail" required onclick="startRecognition('editarEmail')">
      </div>
    </div>

    <!-- ENTRADA PARA EL TELÉFONO -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-phone"></i></span>
        <input type="text" class="form-control input-lg" name="editarTelefono" id="editarTelefono" data-inputmask="'mask':'999-999-999'" data-mask required onclick="startRecognition('editarTelefono')">
      </div>
    </div>

    <!-- ENTRADA PARA LA DIRECCIÓN -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-map-marker"></i></span>
        <input type="text" class="form-control input-lg" name="editarDireccion" id="editarDireccion" required onclick="startRecognition('editarDireccion')">
      </div>
    </div>

    <!-- ENTRADA PARA LA FECHA DE NACIMIENTO -->
    <div class="form-group">
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
        <input type="text" class="form-control input-lg" name="editarFechaNacimiento" id="editarFechaNacimiento" data-inputmask="'alias': 'yyyy/mm/dd'" data-mask required onclick="startRecognition('editarFechaNacimiento')">
      </div>
    </div>
  </div>
</div>

<script>
// Función para activar el Speech Recognition
function startRecognition(fieldId) {
  // Verificar si el navegador soporta Speech Recognition
  const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
  
  // Configuración de idioma para el reconocimiento de voz
  recognition.lang = "es-PE"; // Español (Perú)
  recognition.start();

  // Al recibir resultados del reconocimiento de voz
  recognition.onresult = function(event) {
    const speechResult = event.results[0][0].transcript; // Transcripción de la voz
    document.getElementById(fieldId).value = speechResult; // Asignamos el valor al campo correspondiente
  };

  // Manejo de errores del reconocimiento de voz
  recognition.onerror = function(event) {
    console.error("Speech recognition error: ", event.error);
  };
}
</script>


        <!--=====================================
        PIE DEL MODAL
        ======================================-->

        <div class="modal-footer">

          <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">SALIR</button>

          <button type="submit" class="btn btn-primary">ACTUALIZAR CAMBIOS</button>

        </div>

      </form>

      <?php

        $editarCliente = new ControladorClientes();
        $editarCliente -> ctrEditarCliente();

      ?>

    

    </div>

  </div>

</div>

<?php

  $eliminarCliente = new ControladorClientes();
  $eliminarCliente -> ctrEliminarCliente();

?>


