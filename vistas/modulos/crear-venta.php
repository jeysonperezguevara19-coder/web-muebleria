<?php
// ventas_catalogo.php  (archivo completo para pegar)
// Inicia sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/* SEGURIDAD: Si el perfil es "Especial" redirige */
if (isset($_SESSION["perfil"]) && $_SESSION["perfil"] == "Especial") {
    echo '<script>window.location = "inicio";</script>';
    return;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Crear Ventas - Catálogo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Puedes mover estos estilos a tu CSS principal -->
  <style>
    
:root{
  --accent:#ff6200;
  --card-bg:#ffffff;
  --muted:#888;
  --radius:10px;
}

/* QUITAR LÍMITES */
html, body{
  width:100%;
  height:100%;
  margin:0;
  padding:0;
  background:#f4f6f9;
  font-family:"Helvetica Neue", Arial, sans-serif;
  color:#333;
}

/* ANTES tenía max-width:1200px → esto causaba el espacio negro */
.content-wrapper{
  width:100%;
  padding:20px;
  box-sizing:border-box;
}

.content-header h1{
  margin:0 0 10px 0;
  font-size:26px;
}

.breadcrumb{
  padding:0;
  margin:0 0 20px 0;
  list-style:none;
  color:var(--muted);
  font-size:14px;
}

.venta-container{
  display:flex;
  gap:20px;
  align-items:flex-start;
  width:100%;
}

/* Ajuste proporcional sin dejar espacio negro */
.col-left{
  flex:1;
  min-width:320px;
}

.col-right{
  flex:2;
}

/* Tarjetas */
.venta-card{
  background:var(--card-bg);
  border-radius:var(--radius);
  padding:18px;
  box-shadow:0 6px 18px rgba(0,0,0,0.06);
  width:100%;
  box-sizing:border-box;
}

.venta-titulo{
  font-size:20px;
  font-weight:600;
  margin-bottom:14px;
  color:#222;
}

/* Inputs */
.input-group{
  display:flex;
  align-items:center;
  gap:8px;
}

.input-group .input-group-addon{
  background:var(--accent);
  color:#fff;
  padding:10px 12px;
  border-radius:8px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
}

.form-control{
  padding:10px 12px;
  border-radius:8px;
  border:1px solid #ddd;
  flex:1;
  font-size:14px;
}

.btn{
  display:inline-block;
  padding:8px 12px;
  border:none;
  border-radius:8px;
  cursor:pointer;
}

.btn-info{
  background:#3c8dbc;
  color:#fff;
}

.btn-primary{
  background:var(--accent);
  color:#fff;
}

.btn-danger{
  background:#d9534f;
  color:#fff;
}

hr{
  border:none;
  border-top:1px solid #eee;
  margin:12px 0;
}

/* GRID DE PRODUCTOS */
.productos-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill, minmax(220px, 1fr));
  gap:18px;
  width:100%;
}

.producto-card{
  background:white;
  border-radius:10px;
  padding:12px;
  box-shadow:0 6px 16px rgba(0,0,0,0.05);
  display:flex;
  flex-direction:column;
  min-height:260px;
  transition:.2s;
}

.producto-card:hover{
  transform:scale(1.02);
}

.producto-card img{
  width:100%;
  height:140px;
  object-fit:cover;
  border-radius:6px;
  margin-bottom:10px;
  background:#f5f5f5;
}

.producto-title{
  font-size:14px;
  font-weight:600;
  color:#333;
  height:36px;
  overflow:hidden;
  margin-bottom:6px;
}

.producto-code{
  font-size:12px;
  color:var(--muted);
  margin-bottom:6px;
}

.producto-price{
  font-size:18px;
  color:var(--accent);
  font-weight:700;
  margin-bottom:8px;
}

.producto-stock{
  font-size:12px;
  color:#666;
  margin-bottom:8px;
}

.btn-agregar{
  margin-top:auto;
  background:var(--accent);
  color:white;
  padding:10px;
  border-radius:8px;
  border:none;
  cursor:pointer;
}

/* CARRITO */
.nuevoProducto .producto-en-carrito{
  display:flex;
  gap:8px;
  align-items:center;
  margin-bottom:10px;
  padding:10px;
  border-radius:10px;
  border:1px solid #eaeaea;
  background:white;
  box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

.producto-en-carrito .desc{
  flex:1;
  font-size:14px;
}

.producto-en-carrito .cant{
  display:flex;
  gap:6px;
  align-items:center;
}

.producto-en-carrito button{
  padding:6px 8px;
  border-radius:6px;
  border:none;
  cursor:pointer;
  background:#eee;
}

/* RESPONSIVE */
@media (max-width:900px){
  .venta-container{
    flex-direction:column;
  }
  .col-left, .col-right{
    width:100%;
  }
}
/* Icono */
.icono-cliente {
  background: #f5f5f5;
  font-size: 18px;
  padding: 10px 14px;
  height: 45px;
}

/* Select grande y legible */
.combobox-cliente {
  height: 45px !important;
  font-size: 15px;
  padding-left: 12px;
}

/* Botón debajo con estilo moderno */
.btn-agregar-cliente {
  margin-top: 8px;
  background: #ff6a00;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 10px 16px;
  font-size: 14px;
  transition: 0.2s ease;
}

.btn-agregar-cliente:hover {
  background: #e65c00;
}


</style>

</head>
<body>

<div class="content-wrapper">

  <section class="content-header">
    <h1>CREAR VENTAS</h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> INICIO</a></li>
      <li class="active">CREAR VENTA</li>
    </ol>
  </section>

  <section class="content">

    <div class="venta-container">

      <!-- ========== FORMULARIO (IZQUIERDA) ========== -->
      <div class="col-left">
        <div class="venta-card">

          <h3 class="venta-titulo">Datos de la venta</h3>

          <form role="form" method="post" class="formularioVenta" id="formVenta">

            <!-- VENDEDOR -->
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input type="text" class="form-control" id="nuevoVendedor" value="<?php echo htmlspecialchars($_SESSION['nombre'] ?? ''); ?>" readonly>
                <input type="hidden" name="idVendedor" value="<?php echo htmlspecialchars($_SESSION['id'] ?? ''); ?>">
              </div>
            </div>

            <!-- CÓDIGO -->
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-key"></i></span>
                <?php
                  $item = null;
                  $valor = null;
                  $ventas = ControladorVentas::ctrMostrarVentas($item, $valor);
                  if(!$ventas){
                    echo '<input type="text" class="form-control" id="nuevaVenta" name="nuevaVenta" value="10001" readonly>';
                  } else {
                    // obtiene último registro
                    foreach ($ventas as $key => $value) {}
                    $codigo = intval($value["codigo"]) + 1;
                    echo '<input type="text" class="form-control" id="nuevaVenta" name="nuevaVenta" value="'.htmlspecialchars($codigo).'" readonly>';
                  }
                ?>
              </div>
            </div>

            <!-- CLIENTE -->
<div class="form-group">

  <label for="seleccionarCliente">Cliente</label>

  <div class="input-group cliente-box">

    <span class="input-group-addon icono-cliente">
      <i class="fa fa-users"></i>
    </span>

    <select class="form-control combobox-cliente" id="seleccionarCliente" name="seleccionarCliente" required>
      <option value="">SELECCIONAR CLIENTE</option>
      <?php
        $item = null;
        $valor = null;
        $clientes = ControladorClientes::ctrMostrarClientes($item, $valor);
        foreach ($clientes as $c) {
          echo '<option value="'.htmlspecialchars($c["id"]).'">'.htmlspecialchars($c["nombre"]).'</option>';
        }
      ?>
    </select>

  </div>

  <!-- BOTÓN DEBAJO DEL SELECT -->
  <button type="button" class="btn btn-agregar-cliente" data-toggle="modal" data-target="#modalAgregarCliente">
    <i class="fa fa-plus"></i> AGREGAR CLIENTE
  </button>

</div>


            <!-- AREA DONDE SE MUESTRAN LOS PRODUCTOS AGREGADOS -->
            <div class="form-group nuevoProducto">
              <!-- Se llenará desde JS al agregar productos -->
            </div>

            <input type="hidden" id="listaProductos" name="listaProductos">

            <hr>

<!-- TOTAL -->
<div class="row">
  <div style="width:100%;">
    <table class="table">
      <thead>
        <tr>
          <th>TOTAL</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>

            <!-- Inputs ocultos NECESARIOS para el cálculo -->
            <input type="hidden" id="nuevoImpuestoVenta" name="nuevoImpuestoVenta" value="0">
            <input type="hidden" id="nuevoPrecioImpuesto" name="nuevoPrecioImpuesto" value="0">
            <input type="hidden" id="nuevoPrecioNeto" name="nuevoPrecioNeto">

            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-cc-visa"></i></span>

              <input type="text" class="form-control" id="nuevoTotalVenta" name="nuevoTotalVenta" placeholder="0.00" readonly>
              <input type="hidden" id="totalVenta" name="totalVenta">
            </div>

          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

            <hr>

            <!-- MÉTODO DE PAGO -->
            <!-- MÉTODO DE PAGO (ELIMINADO) -->
<input type="hidden" id="nuevoMetodoPago" name="nuevoMetodoPago" value="Efectivo">
<input type="hidden" id="listaMetodoPago" name="listaMetodoPago" value="{}">

            <div class="cajasMetodoPago"></div>
            <input type="hidden" id="listaMetodoPago" name="listaMetodoPago">

            <div style="margin-top:14px;">
              <button type="submit" class="btn btn-primary" id="btnGuardarVenta">GUARDAR VENTA</button>
            </div>

          </form>

          <?php
            // Cuando el formulario se envíe, el controlador maneja la creación
            // Asegúrate de que ControladorVentas->ctrCrearVenta() esté preparado para recibir el formato de listaProductos JSON
            $guardarVenta = new ControladorVentas();
            $guardarVenta -> ctrCrearVenta();
          ?>

        </div>
      </div>

      <!-- ========== CATALOGO (DERECHA) ========== -->
      <div class="col-right">
        <div class="venta-card">
          <h3 class="venta-titulo">Catálogo de productos</h3>

          <!-- 🔎 BUSCADOR -->
<div style="margin-bottom:15px;">
  <input type="text" id="buscadorProductos" class="form-control" 
         placeholder="Buscar producto por nombre...">
</div>



          <div class="productos-grid" id="productosGrid">
            <?php
              // Trae productos para mostrar como tarjetas
              $item = null;
              $valor = null;
              $productos = ControladorProductos::ctrMostrarProductos(null, null, "id");



              // Si no hay productos (o para probar), puedes crear un fallback
              if(!$productos || count($productos) == 0){
                // Ejemplo de producto de prueba
                $productos = [
                  [
                    "id" => 1,
                    "codigo" => "PRD001",
                    "descripcion" => "Producto de prueba A",
                    "stock" => 12,
                    "precio_venta" => 129.99,
                    "imagen" => "/mnt/data/8cbb0e2f-276d-4621-ba7a-8df542a80f01.png"
                  ],
                  [
                    "id" => 2,
                    "codigo" => "PRD002",
                    "descripcion" => "Producto de prueba B",
                    "stock" => 8,
                    "precio_venta" => 89.50,
                    "imagen" => "/mnt/data/8cbb0e2f-276d-4621-ba7a-8df542a80f01.png"
                  ],
                  [
                    "id" => 3,
                    "codigo" => "PRD003",
                    "descripcion" => "Producto de prueba C",
                    "stock" => 5,
                    "precio_venta" => 249.00,
                    "imagen" => "/mnt/data/8cbb0e2f-276d-4621-ba7a-8df542a80f01.png"
                  ]
                ];
              }

              // Renderiza tarjetas desde PHP (si tu controlador trae imágenes, usa esa ruta)
              foreach($productos as $prod){
                // normaliza campos
                $pid = htmlspecialchars($prod["id"]);
                $pcodigo = htmlspecialchars($prod["codigo"] ?? '');
                $pdesc = htmlspecialchars($prod["descripcion"] ?? 'Sin descripción');
                $pstock = intval($prod["stock"] ?? 0);
                $pprecio = number_format(floatval($prod["precio_venta"] ?? 0), 2, '.', '');
                $pimg = !empty($prod["imagen"]) ? $prod["imagen"] : "/mnt/data/8cbb0e2f-276d-4621-ba7a-8df542a80f01.png";

                echo '<div class="producto-card" data-id="'. $pid .'" data-codigo="'. $pcodigo .'" data-desc="'. $pdesc .'" data-stock="'. $pstock .'" data-precio="'. $pprecio .'" data-img="'. $pimg .'">';
                echo '  <img src="'.htmlspecialchars($pimg).'" alt="'. $pdesc .'">';
                echo '  <div class="producto-title">'. $pdesc .'</div>';
                echo '  <div class="producto-code">Código: '. $pcodigo .'</div>';
                echo '  <div class="producto-price">S/. '. $pprecio .'</div>';
                echo '  <div class="producto-stock">Stock: '. $pstock .'</div>';
                echo '  <button class="btn-agregar" type="button">Agregar</button>';
                echo '</div>';
              }
            ?>
          </div>

        </div>
      </div>

    </div>

  </section>

</div>

<!-- MODAL AGREGAR CLIENTE (igual que el tuyo) -->
<div id="modalAgregarCliente" class="modal fade" role="dialog" style="display:none;">
  <div class="modal-dialog">
    <div class="modal-content">
      <form role="form" method="post">
        <div class="modal-header" style="background:#3c8dbc; color:white; padding:12px 16px; border-radius:8px 8px 0 0;">
          <button type="button" onclick="document.getElementById('modalAgregarCliente').style.display='none';" class="close" style="background:transparent;border:none;color:#fff;font-size:20px">×</button>
          <h4 class="modal-title">AGREGAR CLIENTE</h4>
        </div>
        <div class="modal-body" style="padding:12px 16px;">
          <div class="box-body">
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-user"></i></span>
                <input type="text" class="form-control input-lg" name="nuevoCliente" placeholder="Ingresar nombre" required>
              </div>
            </div>
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-key"></i></span>
                <input type="number" min="0" class="form-control input-lg" name="nuevoDocumentoId" placeholder="Ingresar documento" required>
              </div>
            </div>
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                <input type="email" class="form-control input-lg" name="nuevoEmail" placeholder="Ingresar email" required>
              </div>
            </div>
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-phone"></i></span>
                <input type="text" class="form-control input-lg" name="nuevoTelefono" placeholder="Ingresar teléfono" required>
              </div>
            </div>
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-map-marker"></i></span>
                <input type="text" class="form-control input-lg" name="nuevaDireccion" placeholder="Ingresar dirección" required>
              </div>
            </div>
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                <input type="text" class="form-control input-lg" name="nuevaFechaNacimiento" placeholder="yyyy/mm/dd" required>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="padding:12px 16px;">
          <button type="button" class="btn btn-danger pull-left" onclick="document.getElementById('modalAgregarCliente').style.display='none';">SALIR</button>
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

<!-- JS: Lógica de carrito y cálculos -->
<script>
(function(){
  // Estado local del carrito
  let carrito = []; // { id, codigo, descripcion, precio, cantidad, subtotal, stock }

  // Elementos
  const grid = document.getElementById('productosGrid');
  const nuevoProductoCont = document.querySelector('.nuevoProducto');
  const listaProductosInput = document.getElementById('listaProductos');
  const nuevoImpuestoVenta = document.getElementById('nuevoImpuestoVenta');
  const nuevoTotalVenta = document.getElementById('nuevoTotalVenta');
  const nuevoPrecioImpuesto = document.getElementById('nuevoPrecioImpuesto');
  const nuevoPrecioNeto = document.getElementById('nuevoPrecioNeto');
  const totalVentaHidden = document.getElementById('totalVenta');
  const formVenta = document.getElementById('formVenta');

  // Añadir producto desde tarjeta
  grid.addEventListener('click', function(e){
    const btn = e.target.closest('.btn-agregar');
    if(!btn) return;
    const card = btn.closest('.producto-card');
    if(!card) return;

    const id = card.getAttribute('data-id');
    const codigo = card.getAttribute('data-codigo');
    const desc = card.getAttribute('data-desc');
    const stock = parseInt(card.getAttribute('data-stock') || '0', 10);
    const precio = parseFloat(card.getAttribute('data-precio') || '0');

    agregarProductoCarrito({id, codigo, descripcion:desc, precio, stock});
  });

  function agregarProductoCarrito(prod){
    // Si ya existe, aumenta cantidad (hasta stock)
    const idx = carrito.findIndex(p => p.id === prod.id);
    if(idx >= 0){
      if(carrito[idx].cantidad < carrito[idx].stock){
        carrito[idx].cantidad += 1;
        carrito[idx].subtotal = parseFloat((carrito[idx].precio * carrito[idx].cantidad).toFixed(2));
      } else {
        alert('No hay suficiente stock.');
      }
    } else {
      if(prod.stock <= 0){ alert('Producto sin stock'); return; }
      carrito.push({
        id: prod.id,
        codigo: prod.codigo,
        descripcion: prod.descripcion,
        precio: parseFloat(prod.precio),
        cantidad: 1,
        subtotal: parseFloat(prod.precio),
        stock: prod.stock
      });
    }
    renderCarrito();
    calcularTotal();
  }

  // Renderiza el carrito en .nuevoProducto
  function renderCarrito(){
    nuevoProductoCont.innerHTML = '';
    carrito.forEach((p, index) => {
      const div = document.createElement('div');
      div.className = 'producto-en-carrito';
      div.setAttribute('data-id', p.id);
      div.innerHTML = `
        <div class="desc">
          <strong>${escapeHtml(p.descripcion)}</strong><br>
          <small class="text-muted">S/. ${p.precio.toFixed(2)} - Código: ${escapeHtml(p.codigo)}</small>
        </div>
        <div class="cant">
          <button type="button" class="btn-minus" data-id="${p.id}">-</button>
          <span class="cantidad">${p.cantidad}</span>
          <button type="button" class="btn-plus" data-id="${p.id}">+</button>
        </div>
        <div style="width:110px; text-align:right;">
          <div style="font-weight:700;">S/. <span class="sub">${p.subtotal.toFixed(2)}</span></div>
          <div><button type="button" class="btn btn-danger btn-sm btn-remove" data-id="${p.id}">Eliminar</button></div>
        </div>
        <input type="hidden" name="productoId[]" value="${p.id}">
        <input type="hidden" name="productoCantidad[]" value="${p.cantidad}">
        <input type="hidden" name="productoPrecio[]" value="${p.precio}">
      `;
      nuevoProductoCont.appendChild(div);
    });

    // Actualiza listaProductos (JSON)
    actualizarListaProductosInput();
  }

  // Delegación de eventos en el contenedor del carrito
  nuevoProductoCont.addEventListener('click', function(e){
    if(e.target.matches('.btn-plus')){
      const id = e.target.getAttribute('data-id');
      cambiarCantidad(id, 1);
    }
    if(e.target.matches('.btn-minus')){
      const id = e.target.getAttribute('data-id');
      cambiarCantidad(id, -1);
    }
    if(e.target.matches('.btn-remove')){
      const id = e.target.getAttribute('data-id');
      eliminarProducto(id);
    }
  });

  function cambiarCantidad(id, delta){
    const idx = carrito.findIndex(p => p.id === id);
    if(idx < 0) return;
    const nuevo = carrito[idx].cantidad + delta;
    if(nuevo <= 0){
      // eliminar
      eliminarProducto(id);
      return;
    }
    if(nuevo > carrito[idx].stock){
      alert('No hay suficiente stock.');
      return;
    }
    carrito[idx].cantidad = nuevo;
    carrito[idx].subtotal = parseFloat((carrito[idx].precio * carrito[idx].cantidad).toFixed(2));
    renderCarrito();
    calcularTotal();
  }

  function eliminarProducto(id){
    carrito = carrito.filter(p => p.id !== id);
    renderCarrito();
    calcularTotal();
  }

  // Calcula total e impuesto
  function calcularTotal(){
    const neto = carrito.reduce((acc, p) => acc + p.subtotal, 0);
    const impuestoPct = parseFloat(nuevoImpuestoVenta.value || 0);
    const impuesto = parseFloat(((neto * impuestoPct)/100).toFixed(2));
    const total = parseFloat((neto + impuesto).toFixed(2));

    nuevoPrecioNeto.value = neto.toFixed(2);
    nuevoPrecioImpuesto.value = impuesto.toFixed(2);
    nuevoTotalVenta.value = total.toFixed(2);
    totalVentaHidden.value = total.toFixed(2);

    actualizarListaProductosInput();
  }

  // Cuando cambia porcentaje de impuesto
  nuevoImpuestoVenta.addEventListener('input', function(){
    calcularTotal();
  });

  // Mantener listaProductos en JSON para enviar
  function actualizarListaProductosInput(){
    const lista = carrito.map(p => ({
      id: p.id,
      codigo: p.codigo,
      descripcion: p.descripcion,
      cantidad: p.cantidad,
      precio: p.precio,
      subtotal: p.subtotal
    }));
    listaProductosInput.value = JSON.stringify(lista);
  }

  // Maneja envío del formulario: validaciones simples
  formVenta.addEventListener('submit', function(evt){
    if(carrito.length === 0){
      evt.preventDefault();
      alert('Agrega al menos un producto a la venta.');
      return false;
    }

    // Aseguramos que listaProductos esté actualizada
    actualizarListaProductosInput();

    // Opcional: puedes mostrar un loader o deshabilitar botón
    // Permitir envío normal para que PHP procese en servidor
    return true;
  });

  // Escape básico para evitar inyección en innerHTML
  function escapeHtml(str) {
    return String(str).replace(/[&<>"'`=\/]/g, function (s) {
      return ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
        '/': '&#x2F;',
        '`': '&#x60;',
        '=': '&#x3D;'
      })[s];
    });
  }

})();

</script>
<script>
// ===============================
// 🔎 FILTRO DEL BUSCADOR EN VIVO
// ===============================
document.getElementById("buscadorProductos").addEventListener("input", function () {
    const texto = this.value.toLowerCase();
    const tarjetas = document.querySelectorAll("#productosGrid .producto-card");

    tarjetas.forEach(card => {
        const nombre = card.getAttribute("data-desc").toLowerCase();
        const codigo = card.getAttribute("data-codigo").toLowerCase();

        if (nombre.includes(texto) || codigo.includes(texto)) {
            card.style.display = "flex";
        } else {
            card.style.display = "none";
        }
    });
});
</script>

</body>

</html>
