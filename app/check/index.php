<?php
	if(!isset($_SESSION)){
		session_start();
	}	

    $_SESSION['base_url'] = $_SERVER['DOCUMENT_ROOT'].'/'.explode('/',$_SERVER['REQUEST_URI'])[1].'/';
	$_SESSION['base_url1'] = 'http://'.$_SERVER['HTTP_HOST'].'/'.explode('/',$_SERVER['REQUEST_URI'])[1].'/';

    include_once $_SESSION['base_url'].'/class/system.php';

	$system = new System;
	$db = new Conexion();


    $u = base64_decode(trim($_GET['id']));
		
    $system->sql = "SELECT users.*, 
                    profesiones.profesion
                    FROM
                    users
                    LEFT JOIN profesiones ON profesiones.id = users.profesion
                    WHERE
                    users.usuario = $u and (perfil>3 or perfil <5)";
    $res = $system->sql();

        $usu = $obj[0]->usuario;

        $system->sql = "SELECT
                        Count(*) AS num,
                        unidades.tipo_unidad,
                        rutas.ruta,
                        rutas.tipo_ruta,
                        tipo_ruta_ente.tipo_ruta as uso
                        FROM
                        unidades
                        INNER JOIN rutas ON rutas.id = unidades.ruta
                        INNER JOIN tipo_ruta_ente ON tipo_ruta_ente.id_ruta = rutas.tipo_ruta
                        WHERE
                        unidades.cod_afiliado ='".$u."'";
		$res2 = $system->sql();

        $system->sql = "SELECT * FROM unidades WHERE unidades.cod_afiliado ='".$u."'";	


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
				<div class=" col-xs-12 col-md-4 text-center">
					<img src="<?= $_SESSION['base_url1'].'assets/images/fotos/'.$res[0]->foto ?>" class="rounded img-responsive text-center" height="100%" width="100%" alt="Foto"><br>
					<strong class="text-center"><i class="fas fa-camera"></i> Foto Personal</strong>
				</div>
				<div class="col-xs-12 col-md-8">
					<div class="page-header">
					  <h1>Datos Personales <small class="text-danger">RegVehiSucre <span class="glyphicon glyphicon-star" style="color: yellow" aria-hidden="true"></span><span class="glyphicon glyphicon-star-empty text-primary" aria-hidden="true"></span><span class="glyphicon glyphicon-star text-danger" aria-hidden="true"></span></small></h1>
					</div>

					<div class="col-xs-12"><strong><i class="fas fa-warehouse"></i> Uso del vehículo:</strong> <?= $res[0]->nombre_linea?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-address-card"></i> Cédula:</strong> <?= $res[0]->nacionalidad." - ".$res[0]->cedula ?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-user-tie"></i> Nombre:</strong> <?= $res[0]->nombre." ".$res[0]->apellido ?>.</div>
					<br><br>
<? if($res[0]->profesion) { ?>					
					<div class="col-xs-12"><strong><i class="fas fa-user-tie"></i> Profesión:</strong> <?= $res[0]->profesion ?>.</div>
					<br><br>
<? } ?>
					<div class="col-xs-12"><strong><i class="fas fa-mobile-alt"></i> Teléfono:</strong> <?= $res[0]->telefono ?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-envelope"></i> Correo:</strong> <?= $res[0]->email ?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-car"></i> Cantidad de vehículos:</strong> <?= $res2[0]->num ?>.</div>
					<br><br>

					<div class="col-xs-12"><strong><i class="fas fa-user-tag"></i> Placas de vehículos:</strong> <? foreach ($system->sql() as $row)  {echo $row->placa." ";} ?>.</div>
				</div>
			  </div>
			</div>
        </div>
        </div>
        <script src="<?= $_SESSION['base_url1']?>assets/js/jQuery-2.1.4.min.js"></script>
        <!-- Bootstrap 3.3.5 -->
        <script src="<?= $_SESSION['base_url1']?>assets/js/bootstrap.min.js"></script>
    </body>
</html>