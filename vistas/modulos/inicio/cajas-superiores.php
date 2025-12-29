<?php

$item = null;
$valor = null;
$orden = "id";

// Controladores con manejo de excepciones
try {
    $ventas = ControladorVentas::ctrSumaTotalVentas();
    $categorias = ControladorCategorias::ctrMostrarCategorias($item, $valor);
    $clientes = ControladorClientes::ctrMostrarClientes($item, $valor);
    $productos = ControladorProductos::ctrMostrarProductos($item, $valor, $orden);
    $usuarios = ControladorUsuarios::ctrMostrarUsuarios($item, $valor, $orden);

    $totalCategorias = count($categorias);
    $totalClientes = count($clientes);
    $totalProductos = count($productos);
    $totalUsuarios = count($usuarios);
} catch (Exception $e) {
    // Manejo de excepciones, en caso de que falten datos
    $ventas = ['total' => 0];
    $totalCategorias = 0;
    $totalClientes = 0;
    $totalProductos = 0;
    $totalUsuarios = 0;
}
?>

<div class="col-lg-3 col-xs-6">
  <div class="small-box bg-green">
    <div class="inner">
      <h3>S/<?php echo number_format($ventas["total"], 2); ?></h3>
      <p>VENTAS</p>
    </div>
    <div class="icon">
      <i class="ion ion-social-usd"></i>
    </div>
    <a href="ventas" class="small-box-footer">
      Más info <i class="fa fa-arrow-circle-right"></i>
    </a>
  </div>
</div>

<div class="col-lg-3 col-xs-6">
  <div class="small-box bg-orange">
    <div class="inner">
      <h3><?php echo number_format($totalCategorias); ?></h3>
      <p>CATEGORÍAS</p>
    </div>
    <div class="icon">
      <i class="ion ion-clipboard"></i>
    </div>
    <a href="categorias" class="small-box-footer">
      Más info <i class="fa fa-arrow-circle-right"></i>
    </a>
  </div>
</div>

<div class="col-lg-3 col-xs-6">
  <div class="small-box bg-red">
    <div class="inner">
      <h3><?php echo number_format($totalClientes); ?></h3>
      <p>CLIENTES</p>
    </div>
    <div class="icon">
      <i class="ion ion-person-add"></i>
    </div>
    <a href="clientes" class="small-box-footer">
      Más info <i class="fa fa-arrow-circle-right"></i>
    </a>
  </div>
</div>

<div class="col-lg-3 col-xs-6">
  <div class="small-box bg-blue">
    <div class="inner">
      <h3><?php echo number_format($totalProductos); ?></h3>
      <p>PRODUCTOS</p>
    </div>
    <div class="icon">
      <i class="ion ion-ios-cart"></i>
    </div>
    <a href="productos" class="small-box-footer">
      Más info <i class="fa fa-arrow-circle-right"></i>
    </a>
  </div>
</div>

<div class="col-lg-3 col-xs-6">
  <div class="small-box bg-red">
    <div class="inner">
      <h3><?php echo number_format($totalUsuarios); ?></h3>
      <p>USUARIOS</p>
    </div>
    <div class="icon">
      <i class="ion ion-person"></i> <!-- Icono de usuario de Ionicons -->
    </div>
    <a href="usuarios" class="small-box-footer">
      Más info <i class="fa fa-arrow-circle-right"></i>
    </a>
  </div>
</div>




<!-- Estilo adicional para que se vean bien los cuadros en dispositivos móviles -->
<style>
  .small-box {
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
  }

  .small-box:hover {
    transform: translateY(-5px);
  }

  .small-box .inner h3 {
    font-size: 32px;
    font-weight: 600;
  }

  .small-box .inner p {
    font-size: 18px;
    font-weight: 500;
  }

  .small-box-footer {
    background: rgba(0, 0, 0, 0.05);
    border-radius: 0 0 10px 10px;
  }

  @media (max-width: 768px) {
    .small-box .inner h3 {
      font-size: 28px;
    }
    .small-box .inner p {
      font-size: 16px;
    }
  }
</style>

