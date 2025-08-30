<?php
	if(!isset($_SESSION)){
		session_start();
	}	

    $_SESSION['base_url'] = $_SERVER['DOCUMENT_ROOT'].'/'.explode('/',$_SERVER['REQUEST_URI'])[1].'/';
	$_SESSION['base_url1'] = 'http://'.$_SERVER['HTTP_HOST'].'/'.explode('/',$_SERVER['REQUEST_URI'])[1].'/';

    include_once $_SESSION['base_url'].'/class/system.php';

	$system = new System;
	$db = new Conexion();


    $u = trim($_GET['id']);

		$system->sql = "SELECT
                    unidades.*,
                    users.*,
                    marcas_vehiculos.marca as marv,
                    modelos_vehiculos.modelo as modv
                    FROM
                    users
                    INNER JOIN unidades ON users.usuario = unidades.cod_afiliado
                    INNER JOIN marcas_vehiculos ON marcas_vehiculos.id = unidades.marca
                    INNER JOIN modelos_vehiculos ON modelos_vehiculos.id = unidades.modelo AND modelos_vehiculos.id_marca = unidades.marca
                    WHERE
                    unidades.placa ='".$u."'";

        $res = $system->sql();
?>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>RegVehiSucre</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <!-- Bootstrap 3.3.5 -->
        <link rel="stylesheet" href="<?= $_SESSION['base_url1']?>/assets/css/bootstrap.min.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="<?= $_SESSION['base_url1']?>/assets/css/font-awesome.css">
        <link rel="stylesheet" href="<?= $_SESSION['base_url1'].'/assets/vendor/font-awesome5/css/all.min.css' ?>" />
    </head>
	<div class="img-responsive"><img src="<?= $_SESSION['base_url1']?>assets/images/banner.png" width="100%"></div>
    <body class="hold-transition">
    	<hr>
    	<div class="container">
    		<div class="panel panel-default" style="box-shadow: 3px 3px 3px rgb(127, 140, 141)">
			  <div class="panel-body">
<!--				<div class=" col-xs-12 col-md-4 text-center">
					<img src="<?//= $_SESSION['base_url1'].'assets/images/fotos/'.$res[0]->foto ?>" class="rounded img-responsive text-center" height="100%" width="100%" alt="Foto"><br>
					<strong class="text-center"><i class="fas fa-camera"></i> Foto Personal</strong>
				</div>
-->
				<div class="col-xs-12 col-md-12">
					<div class="page-header">
					  <h1>Datos del Vehículo <small class="text-danger">RegVehiSucre <span class="glyphicon glyphicon-star" style="color: yellow" aria-hidden="true"></span><span class="glyphicon glyphicon-star-empty text-primary" aria-hidden="true"></span><span class="glyphicon glyphicon-star text-danger" aria-hidden="true"></span></small></h1>
					</div>

					<div class="col-xs-12"><strong><i class="fas fa-warehouse"></i> Uso del vehículo:</strong> <?= $res[0]->nombre_linea?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-address-card"></i> Cédula:</strong> <?= $res[0]->nacionalidad."-".$res[0]->cedula ?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-user-tie"></i> Nombre:</strong> <?= $res[0]->nombre." ".$res[0]->apellido ?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-bookmark"></i> Marca:</strong> <?= $res[0]->marv ?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-thumbtack"></i> Modelo:</strong> <?= $res[0]->modv ?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-user-tag"></i> Placa del vehículo:</strong> <? foreach ($system->sql() as $row)  {echo $row->placa." ";} ?>.</div>
				</div>
			  </div>
<!--Table-->
<table id="tablePreview" class="table table-striped table-hover table-bordered">
<!--Table head-->
 					<div class="page-header text-center">
					  <h1>Histórico de suministros <small class="text-danger"><span class="glyphicon glyphicon-star" style="color: yellow" aria-hidden="true"></span><span class="glyphicon glyphicon-star-empty text-primary" aria-hidden="true"></span><span class="glyphicon glyphicon-star text-danger" aria-hidden="true"></span></small></h1>
					</div> <thead>
    <tr>
      <th>#</th>
      <th>Insumo</th>
      <th>Cantidad</th>
      <th>Fecha</th>
    </tr>
  </thead>
  <!--Table head-->
  <!--Table body-->
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Gasolina</td>
      <td>12</td>
      <td>29-04-2020</td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Gasolina</td>
      <td>7</td>
      <td>27-04-2020</td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>Gasolina</td>
      <td>6</td>
      <td>24-04-2020</td>
    </tr>
    <tr>
      <th scope="row">4</th>
      <td>Gasolina</td>
      <td>10</td>
      <td>21-04-2020</td>
    </tr>
  </tbody>
  <!--Table body-->
</table>
<!--Table-->
       			</div>
        </div>
        </div>
        <script src="<?= $_SESSION['base_url1']?>assets/js/jQuery-2.1.4.min.js"></script>
        <!-- Bootstrap 3.3.5 -->
        <script src="<?= $_SESSION['base_url1']?>assets/js/bootstrap.min.js"></script>
    </body>
</html>