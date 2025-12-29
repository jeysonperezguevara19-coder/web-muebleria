<?php

$item = null;
$valor = null;
$orden = "ventas";

$productos = ControladorProductos::ctrMostrarProductos($item, $valor, $orden);

$colores = array("#FFB6C1", "#87CEFA", "#FFD700", "#98FB98", "#DA70D6", "#AFEEEE", "#FF7F50", "#BA55D3", "#F08080", "#40E0D0");

$totalVentas = ControladorProductos::ctrMostrarSumaVentas();

?>

<!--=====================================
PRODUCTOS MÁS VENDIDOS
======================================-->
<div class="box box-primary">
	
	<div class="box-header with-border text-center">
		<h3 class="box-title"><strong>Productos Más Vendidos</strong></h3>
	</div>

	<div class="box-body">
		<div class="row">
			<!-- Gráfico de Pastel -->
			<div class="col-md-7">
				<div class="chart-responsive">
					<canvas id="pieChart" height="150"></canvas>
				</div>
			</div>

			<!-- Leyenda -->
			<div class="col-md-5">
				<ul class="chart-legend clearfix">
					<?php for ($i = 0; $i < 10; $i++): ?>
						<li>
							<i class="fa fa-circle" style="color: <?= $colores[$i] ?>;"></i>
							<?= $productos[$i]["descripcion"] ?>
						</li>
					<?php endfor; ?>
				</ul>
			</div>
		</div>
	</div>

	<!-- Lista de Productos -->
	<div class="box-footer no-padding">
		<ul class="nav nav-pills nav-stacked">
			<?php for ($i = 0; $i < 5; $i++): ?>
				<li>
					<a href="#">
						<img src="<?= $productos[$i]["imagen"] ?>" class="img-thumbnail" width="60px" style="margin-right:10px">
						<?= $productos[$i]["descripcion"] ?>
						<span class="pull-right text-bold" style="color: <?= $colores[$i] ?>;">
							<?= ceil($productos[$i]["ventas"] * 100 / $totalVentas["total"]) ?>%
						</span>
					</a>
				</li>
			<?php endfor; ?>
		</ul>
	</div>

</div>

<script>
  // Datos del gráfico de pastel
  var pieData = [
    <?php for ($i = 0; $i < 10; $i++): ?>
      {
        value: <?= $productos[$i]["ventas"] ?>,
        color: "<?= $colores[$i] ?>",
        highlight: "<?= $colores[$i] ?>",
        label: "<?= $productos[$i]["descripcion"] ?>"
      },
    <?php endfor; ?>
  ];

  // Opciones del gráfico
  var pieOptions = {
    segmentShowStroke: true,
    segmentStrokeColor: "#fff",
    segmentStrokeWidth: 1,
    percentageInnerCutout: 40, // Ajuste para tipo dona
    animationSteps: 100,
    animationEasing: "easeOutBounce",
    animateRotate: true,
    animateScale: false,
    responsive: true,
    maintainAspectRatio: false,
    tooltipTemplate: "<%=label%>: <%=value%> ventas",
  };

  // Inicializar gráfico
  var pieChartCanvas = $("#pieChart").get(0).getContext("2d");
  var pieChart = new Chart(pieChartCanvas);
  pieChart.Doughnut(pieData, pieOptions);
</script>
