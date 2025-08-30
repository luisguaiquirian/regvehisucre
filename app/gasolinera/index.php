<?php
	if(!isset($_SESSION)){session_start();}
    
	include_once $_SESSION['base_url'].'partials/header.php';

	$system->sql="SELECT
	almacenes_gasolineras.cantidad,
	almacenes_gasolineras.disponible,
	almacenes_gasolineras.comprometida,
	almacenes_gasolineras.tipo_gasolina
	FROM
	gasolineras
	INNER JOIN almacenes_gasolineras ON gasolineras.id = almacenes_gasolineras.id_gasolinera
	WHERE
	gasolineras.cod_afiliado='".$_SESSION['cod_afiliado']."'";
	$g = $system->sql();    

?>

<div class="row">
	<div class="col-sm-4">
		<section class="panel panel-featured-left panel-featured-primary">
			<div class="panel-body">
				<div class="widget-summary">
					<div class="widget-summary-col widget-summary-col-icon">
						<div class="summary-icon bg-primary">
							<i class="fa  fa-tint"></i>
						</div>
					</div>
					<div class="widget-summary-col">
						<div class="summary">
							<h4 class="title">Gasolina 91</h4>
							<div class="info">
								<strong class="amount"><?= $g[0]->disponible;?></strong>
								<span class="text-primary">(Litros Disponibles).</span>
							</div>
							<p><?= $g[0]->comprometida;?> Litros comprometidos.</p>
						</div>
						<div class="summary-footer">
							<p> <strong><?= $g[0]->cantidad;?> Litros en Total</strong> </p> 
							<!--<a class="text-muted text-uppercase">(view all)</a>-->
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
	<!--95-->
	<div class="col-sm-4">
		<section class="panel panel-featured-left panel-featured-tertiary">
			<div class="panel-body">
				<div class="widget-summary">
					<div class="widget-summary-col widget-summary-col-icon">
						<div class="summary-icon bg-tertiary">
							<i class="fa  fa-tint"></i>
						</div>
					</div>
					<div class="widget-summary-col">
						<div class="summary">
							<h4 class="title">Gasolina 95</h4>
							<div class="info">
								<strong class="amount"><?= $g[1]->disponible;?></strong>
								<span class="text-tertiary">(Litros Disponibles).</span>
							</div>
							<p><?= $g[1]->comprometida;?> Litros comprometidos.</p>
						</div>
						<div class="summary-footer">
							<p> <strong><?= $g[1]->cantidad;?> Litros en Total</strong> </p> 
							<!--<a class="text-muted text-uppercase">(view all)</a>-->
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>		
	<!--diesel-->
	<div class="col-sm-4">
		<section class="panel panel-featured-left panel-featured-quartenary">
			<div class="panel-body">
				<div class="widget-summary">
					<div class="widget-summary-col widget-summary-col-icon">
						<div class="summary-icon bg-quartenary">
							<i class="fa  fa-tint"></i>
						</div>
					</div>
					<div class="widget-summary-col">
						<div class="summary">
							<h4 class="title">Gasolina Diesel</h4>
							<div class="info">
								<strong class="amount"><?= $g[2]->disponible;?></strong>
								<span class="text-quartenary">(Litros Disponibles).</span>
							</div>
							<p><?= $g[2]->comprometida;?> Litros comprometidos.</p>
						</div>
						<div class="summary-footer">
							<p> <strong><?= $g[2]->cantidad;?> Litros en Total</strong> </p> 
							<!--<a class="text-muted text-uppercase">(view all)</a>-->
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>				
</div>


<?    
	$system->sql = "SELECT
	planificacion.codigo,
	planificacion.fecha,
	planificacion.litros_asignados,
	planificacion.estatus,
	tipo_gasolina.nombre
	FROM
	planificacion
	INNER JOIN gasolineras ON planificacion.id_gasolinera = gasolineras.id
	INNER JOIN tipo_gasolina ON planificacion.tipo_gasolina = tipo_gasolina.id
	WHERE
	gasolineras.cod_afiliado='".$_SESSION['cod_afiliado']."' AND
	planificacion.estatus = 0
	ORDER BY
	planificacion.fecha ASC"; 
                                                            

    $users = $system->sql();
                                                                
	$title ="Planificaciones";
                        
	$th = ['Codigo','Tipo de Gasolina','Fecha','Litros Asignados','Estatus'];
	$key_body = ['codigo','nombre','fecha','litros_asignados','estatus'];
	$data = $system->sql();
	echo make_tableuf($title,$th,$key_body,$data);


	include_once $_SESSION['base_url'].'partials/footer.php';
	include_once $_SESSION['base_url'].'partials/modal_change_password.php';
?>