<?

    $system->sql = "SELECT * from municipios WHERE id_estado =".$_SESSION['edo']." AND id_municipio=".$_SESSION['mun'];
    $est = $system->sql();    
 
    
    $system->table = "users";
    $system->where = "perfil = 4 AND estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun'];
	$tlineas = $system->count();
    
    $system->table = "rutas";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun'];
	$trutas = $system->count();
    
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun'];
	$tuniact = $system->count();
    
    $system->table = "unidades";
    $system->where = "activo = 0 AND estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun'];
	$tunides = $system->count(); 

	$system->sql = "SELECT SUM(unidades.cap) as puestos from unidades WHERE estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun'];
	$tpuestos = $system->sql();
    
	$system->sql = "SELECT SUM(unidades.cap) as puestos from unidades where activo=1 and estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun'];
	$tpuestos_activos = $system->sql();
    
    if ($tpuestos_activos[0]->puestos > 0){
        
    $tpa = $tpuestos_activos[0]->puestos;   
    
    }
    else
    {
        
         $tpa = 0;       
    }
    
     if ($tpuestos[0]->puestos > 0){

         $tp = $tpuestos[0]->puestos;
         
    }
    else{
        
        $tp = 0;
        
    }
    
    $tunidades = $tuniact + $tunides;

    if ($tpuestos[0]->puestos > 0){  
        
        $porcen = ($tpuestos_activos[0]->puestos * 100) / $tpuestos[0]->puestos;
        
        }
        else
        {
            $porcen = 0;
        }
        
        if ($tuniact > 0){  
        
$porcen2 = ($tunides * 100) / $tuniact;        
            
        }
        else
        {
            $porcen2 = 0;
        }
    

?>

<div id="modalDetTransporte" class="modal fade" role="dialog" style="z-index: 1400;">
    <div class="modal-dialog" style="width: 80%">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header login-header" style="background-color: black; color: white;">
                <button type="button" class="close" data-dismiss="modal" data-toggle="modal">×</button>
                <h4 class="modal-title"><i class="fas fa-bus-alt"></i> Transporte Municipio <?= $sql[0]->municipio_nombre ?></h4>
            </div>
            <div class="modal-body">
                <div class="row">
								<div class="col-md-4 col-lg-4 col-xl-4  slow">
									<section class="panel panel-featured-left panel-featured-primary">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-primary">
														<i class="fas fa-road"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h4 class="title">Total líneas del municipio <strong><?= $est[0]->municipio ?></strong></h4>
														<div class="info">
															<strong class="amount"><?= $tlineas ?></strong>
														</div>
													</div>
													<div class="summary-footer">
														<a href="#modalTransporte" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-4 col-lg-4 col-xl-4  slow">
									<section class="panel panel-featured-left panel-featured-tertiary">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-tertiary">
														<i class="fas fa-bus-alt"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h4 class="title">Total unidades municipio <strong><?= $est[0]->municipio ?></strong></h4>
														<div class="info">
															<strong class="amount"><?= $tuniact ?></strong>
														</div>
													</div>
													<div class="summary-footer">
														<a href="#modalUnidadActiva" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-4 col-lg-4 col-xl-4  slow">
									<section class="panel panel-featured-left panel-featured-tertiary">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-tertiary">
														<i class="fas fa-bus-alt"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h4 class="title">Total Capacidad de transporte</h4>
														<div class="info">
															<strong class="amount"><?= $tpuestos[0]->puestos ?></strong>
														</div>
													</div>
													<div class="summary-footer">
                                                        <span class="text-muted text-uppercase">Puestos</span>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-4 col-lg-4 col-xl-4  slow">
									<section class="panel panel-featured-left panel-featured-secondary">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-warning">
														<i class="fas fa-route"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h4 class="title">Total Rutas del municipio <strong><?= $est[0]->municipio ?></strong></h4>
														<div class="info">
															<strong class="amount"><?= $trutas ?></strong>
														</div>
													</div>
													<div class="summary-footer">
														<a href="#modalRutas" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-4 col-lg-4 col-xl-4  slow">
									<section class="panel panel-featured-left panel-featured-quartenary">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
															<canvas id="gaugeBasic3" width="90" height="55" data-plugin-options='{ "value": <?= $tunides ?>, "maxValue": <?= $tunidades ?> }'></canvas>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h4 class="title">Total unidades inactivas</h4>
														<div class="info">
															<strong class="amount" id="gaugeBasicTextfield3"></strong>
														</div>
													</div>
													<div class="summary-footer">
														<a href="#modalUnidadInactiva" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a> <?= round($porcen2)."%" ?>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-4 col-lg-4 col-xl-4  slow">
									<section class="panel panel-featured-left panel-featured-quartenary">
										<div class="panel-body">
											<div class="widget-summary">
												<canvas id="gaugeBasic" width="90" height="55" data-plugin-options='{ "value": <?= $tpa ?>, "maxValue": <?= $tp ?> }'></canvas>
												<div class="widget-summary-col">
													<div class="summary">
														<h4 class="title">Capacidad Operativa</h4>
														<div class="info">
															<strong class="amount" id="gaugeBasicTextfield"></strong>
														</div>
													</div>
													<div class="summary-footer">
														<span class="text-muted text-uppercase"><?= round($porcen)."%" ?></span>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
                </div>
            </div><!-- fin modal-body -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div><!-- fin modal-content -->
    </div><!-- fin modal-dialog -->
</div> <!-- fin modal -->
<script>

	/*
	Gauge: Basic
	*/
	(function() {
		var target = $('#gaugeBasic3'),
			opts = $.extend(true, {}, {
				lines: 12, // The number of lines to draw
				angle: 0.12, // The length of each line
				lineWidth: 0.5, // The line thickness
				pointer: {
					length: 0.7, // The radius of the inner circle
					strokeWidth: 0.05, // The rotation offset
					color: '#444' // Fill color
				},
				limitMax: 'true', // If true, the pointer will not go past the end of the gauge
				colorStart: 'RED', // Colors
				colorStop: 'RED', // just experiment with them
				strokeColor: '#F1F1F1', // to see which ones work best for you
				generateGradient: true
			}, target.data('plugin-options'));

			var gauge = new Gauge(target.get(0)).setOptions(opts);

		gauge.maxValue = opts.maxValue; // set max gauge value
		gauge.animationSpeed = 32; // set animation speed (32 is default value)
		gauge.set(opts.value); // set actual value
		gauge.setTextField(document.getElementById("gaugeBasicTextfield3"));
	})();
	
	Gauge: Basic
	*/
	(function() {
		var target = $('#gaugeBasic'),
			opts = $.extend(true, {}, {
				lines: 12, // The number of lines to draw
				angle: 0.12, // The length of each line
				lineWidth: 0.5, // The line thickness
				pointer: {
					length: 0.7, // The radius of the inner circle
					strokeWidth: 0.05, // The rotation offset
					color: '#444' // Fill color
				},
				limitMax: 'true', // If true, the pointer will not go past the end of the gauge
				colorStart: 'RED', // Colors
				colorStop: 'RED', // just experiment with them
				strokeColor: '#F1F1F1', // to see which ones work best for you
				generateGradient: true
			}, target.data('plugin-options'));

			var gauge = new Gauge(target.get(0)).setOptions(opts);

		gauge.maxValue = opts.maxValue; // set max gauge value
		gauge.animationSpeed = 32; // set animation speed (32 is default value)
		gauge.set(opts.value); // set actual value
		gauge.setTextField(document.getElementById("gaugeBasicTextfield"));
	})();


</script>
