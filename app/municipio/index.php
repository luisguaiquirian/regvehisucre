<?
	if(!isset($_SESSION))
  	{
    	session_start();
  	}
    
	include_once $_SESSION['base_url'].'partials/header.php';

        $system->sql = "SELECT * from municipios WHERE id_estado =".$_SESSION['edo']." AND id_municipio=".$_SESSION['mun'];
		$est = $system->sql();    
 
    //Totales Unidades de Transporte en el Municipio
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun']." AND tipo_unidad  BETWEEN 1 AND 6";
	$tuniact = $system->count();
    
    //Total Vehículos Particulares
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun']." AND tipo_unidad  = 8";
	$tpart = $system->count();
    
    //Total Motos
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun']." AND tipo_unidad  = 14";
	$t14 = $system->count();
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun']." AND tipo_unidad  = 7";
	$t7 = $system->count();
    $tmotos = $t7 + $t14;
    //Total Fuera de Borda
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun']." AND tipo_unidad  = 13 ";
	$tfb = $system->count();
    
    //Total Gobierno
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun']." AND tipo_unidad = 9";
	$tgob = $system->count();
    
    //Total Empresas
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun']." AND tipo_unidad  BETWEEN 10 AND 11";
	$temp = $system->count();
    
    
    //Total Sector Salud
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun']." AND tipo_unidad = 12";
	$tsalud = $system->count();
    
    
    //Total Vehículos
    $system->table = "unidades";
    $system->where = "estado = ".$_SESSION['edo']." and municipio=".$_SESSION['mun']."";
	$tvehi = $system->count();
    


?>

							<div class="row">
								<div class="col-md-3 col-lg-3 col-xl-3 animated bounceInRight slow">
									<section class="panel panel-featured-left panel-featured-info">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-info">
														<i class="fas fa-trophy"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h3 class="title"><strong>TOTAL</strong></h3>
														<div class="info">
															<strong class="amount"><?= $tvehi ?></strong>
														</div>
													</div>
													<div class="summary-footer">
                                                        <a href="#modalTotal" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>													
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-3 col-lg-3 col-xl-3 animated bounceInRight slow">
									<section class="panel panel-featured-left panel-featured-warning">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-warning">
														<i class="fas fa-bus-alt"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h3 class="title"><strong>TRANSPORTE</strong></h3>
														<div class="info">
															<strong class="amount"><?= $tuniact ?></strong>
														</div>
													</div>
													<div class="summary-footer">
														<a href="#modalDetTransporte" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-3 col-lg-3 col-xl-3 animated bounceInRight slow">
									<section class="panel panel-featured-left panel-featured-tertiary">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-tertiary">
														<i class="fas fa-car-side"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h3 class="title"><strong>PARTICULAR</strong></h3>
														<div class="info">
															<strong class="amount"><?= $tpart ?></strong>
														</div>
													</div>
													<div class="summary-footer">
														<a href="#modalParticulares" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-3 col-lg-3 col-xl-3 animated bounceInRight slow">
									<section class="panel panel-featured-left panel-featured-danger">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-danger">
														<i class="fas fa-motorcycle"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h3 class="title"><strong>MOTOS</strong></h3>
														<div class="info">
															<strong class="amount"><?=$tmotos ?></strong>
														</div>
													</div>
													<div class="summary-footer">
                                                        <a href="#modalMotos" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>
                                                    </div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-3 col-lg-3 col-xl-3 animated bounceInRight slow">
									<section class="panel panel-featured-left panel-featured-primary">
										<div class="panel-body">
											<div class="widget-summary">
												<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-primary">
														<i class="fas fa-ship"></i>
													</div>
												</div>
												<div class="widget-summary-col">
														<div class="summary">
														<h3 class="title"><strong>F. DE BORDA</strong></h3>
														<div class="info">
															<strong class="amount"><?= $tfb ?></strong>
														</div>
													</div>
													<div class="summary-footer">
														<a href="#modalFb" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-3 col-lg-3 col-xl-3 animated bounceInRight slow">
									<section class="panel panel-featured-left panel-featured-success">
										<div class="panel-body">
											<div class="widget-summary">
											<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-success">
														<i class="far fa-building"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h3 class="title"><strong>GOBIERNO</strong></h3>
														<div class="info">
															<strong class="amount"><?= $tgob ?></strong>
														</div>
													</div>
													<div class="summary-footer">
                                                        <a href="#modalGobierno" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>													
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-3 col-lg-3 col-xl-3 animated bounceInRight slow">
									<section class="panel panel-featured-left panel-featured-info">
										<div class="panel-body">
											<div class="widget-summary">
											<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-info">
														<i class="fas fa-store-alt"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h3 class="title"><strong>EMPRESAS</strong></h3>
														<div class="info">
															<strong class="amount"><?= $temp ?></strong>
														</div>
													</div>
													<div class="summary-footer">
                                                        <a href="#modalEmpresas" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>													
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
								<div class="col-md-3 col-lg-3 col-xl-3 animated bounceInRight slow">
									<section class="panel panel-featured-left panel-featured-warning">
										<div class="panel-body">
											<div class="widget-summary">
											<div class="widget-summary-col widget-summary-col-icon">
													<div class="summary-icon bg-warning">
														<i class="fas fa-user-md"></i>
													</div>
												</div>
												<div class="widget-summary-col">
													<div class="summary">
														<h3 class="title"><strong>SALUD</strong></h3>
														<div class="info">
															<strong class="amount"><?= $tsalud ?></strong>
														</div>
													</div>
													<div class="summary-footer">
                                                        <a href="#modalSalud" data-toggle="modal" class="text-muted text-uppercase">(Ver todas)</a>													
													</div>
												</div>
											</div>
										</div>
									</section>
								</div>
							</div>


<?
/*
include $_SESSION['base_url'].'app/municipio/modales/modal_transporte.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_rutas.php';
include $_SESSION['base_url'].'app/municipio/modales/moda_unidades_activas.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_unidades_inactivas.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_det_transporte.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_particular.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_motos.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_fuera_de_borda.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_gobierno.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_empresas.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_salud.php';
include $_SESSION['base_url'].'app/municipio/modales/modal_total.php';
*/    
	$system->sql = "SELECT
                    Count(*) as tunidades,
                    tipo_unidad.tipo_unidad
                    FROM
                    tipo_unidad
                    INNER JOIN unidades ON tipo_unidad.id = unidades.tipo_unidad
                    WHERE
                    unidades.estado = ".$_SESSION['edo']." AND
                    unidades.municipio = ".$_SESSION['mun']."
                    GROUP BY
                    tipo_unidad.tipo_unidad"; 

                                                            

    $users = $system->sql();
                                                                
	$title ="Totales de Vehiculos Registrados";
                        
	$th = ['Tipo de Ente/Vehículo','Total Vehículos'];
	$key_body = ['tipo_unidad','tunidades'];
	$data = $system->sql();
	echo make_tableuf($title,$th,$key_body,$data);


	include_once $_SESSION['base_url'].'partials/footer.php';
	include_once $_SESSION['base_url'].'partials/modal_change_password.php';
?>