<?php

error_reporting(0);

if (isset($_GET["fechaInicial"])) {
    $fechaInicial = $_GET["fechaInicial"];
    $fechaFinal = $_GET["fechaFinal"];
} else {
    $fechaInicial = null;
    $fechaFinal = null;
}

$respuesta = ControladorVentas::ctrRangoFechasVentas($fechaInicial, $fechaFinal);

$arrayFechas = array();
$arrayVentas = array();
$sumaPagosMes = array();

foreach ($respuesta as $key => $value) {

    # Capturamos sólo el año y el mes
    $fecha = substr($value["fecha"], 0, 7);

    # Introducir las fechas en arrayFechas
    array_push($arrayFechas, $fecha);

    # Capturamos las ventas
    if (!isset($sumaPagosMes[$fecha])) {
        $sumaPagosMes[$fecha] = 0;
    }
    $sumaPagosMes[$fecha] += $value["total"];
}

$noRepetirFechas = array_unique($arrayFechas);

?>

<!--=====================================
GRÁFICO DE VENTAS - BARRAS MEJORADO
======================================-->

<div class="box box-solid" style="background:rgb(41, 81, 119); border-radius: 1  px; box-shadow: 0px 4px 10px rgba(227, 17, 17, 0.1);">
    <div class="box-header" style="text-align: center; padding: 20px 0;">
        <i class="fa fa-bar-chart" style="color: #ECF0F1; font-size: 30px;"></i>
        <h3 class="box-title" style="color: #ECF0F1; font-size: 24px;">Gráfico de Ventas (Barras) - Ventas Mensuales</h3>
    </div>
    <div class="box-body" style="padding: 30px 20px;">
        <div class="chart" id="bar-chart-ventas" style="height: 350px;"></div>
    </div>
</div>

<script>
var bar = new Morris.Bar({
    element          : 'bar-chart-ventas',
    resize           : true,
    data             : [
    <?php
    if ($noRepetirFechas != null) {
        $lastKey = end($noRepetirFechas); // Último elemento para manejar la coma
        foreach ($noRepetirFechas as $key) {
            echo "{ y: '".$key."', ventas: ".$sumaPagosMes[$key]." }";
            if ($key !== $lastKey) {
                echo ","; // Agregar coma solo si no es el último elemento
            }
        }
    } else {
        echo "{ y: '0', ventas: 0 }";
    }
    ?>
    ],
    xkey             : 'y',
    ykeys            : ['ventas'],
    labels           : ['Ventas'],
    barColors        : ['#1ABC9C'], // Color vibrante para las barras
    hideHover        : 'auto',
    gridTextColor    : '#ECF0F1', // Texto claro
    gridStrokeWidth  : 0.5,
    gridLineColor    : '#BDC3C7', // Líneas en gris suave
    gridTextFamily   : 'Roboto, sans-serif',
    preUnits         : 'S/',
    gridTextSize     : 14,
    hoverCallback    : function (index, options, content, row) {
        return "<div style='font-size: 16px; color:rgb(236, 248, 106);'>" + content + "</div>";
    },
    barSizeRatio     : 0.5, // Barras más anchas
    animate          : true, // Animación al cargar
    animationEasing  : 'easeInOutBounce' // Efecto de animación más dinámico
});
</script>
