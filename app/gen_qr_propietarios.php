<?


    $_SESSION['base_url'] = $_SERVER['DOCUMENT_ROOT'].'/'.explode('/',$_SERVER['REQUEST_URI'])[1].'/';
	$_SESSION['base_url1'] = 'http://'.$_SERVER['HTTP_HOST'].'/'.explode('/',$_SERVER['REQUEST_URI'])[1].'/';

    include_once $_SESSION['base_url'].'/class/system.php';
    System::validar_logueo();

	$system = new System;


	$system->sql = "SELECT usuario from users where perfil = 5";

	foreach ($system->sql() as $row) 
	{

		//$row->municipio = str_replace(' ', '_', trim($row->municipio));

/*		$arreglo = [
					'usuario' => $row->usuario,
					'password'=> password_hash('123456789',PASSWORD_DEFAULT),
					'perfil'  => 2,
                    'activo'  => true,
					'password_activo' => false
				];
*/
            //$_POST['qr'] = "assets/images/qr/unidades/".$_POST["placa"].".png";
            //$system->table ="unidades";
            //$_SESSION['flash'] = 1;
            //echo json_encode($system->guardar($_POST));
            //$res=$system->guardar($_POST);
            //if ($res) {
                include_once($_SESSION['base_url'].'lib/phpqrcode/phpqrcode.php');
                $contenido = $_SESSION['base_url1']."app/check/index.php?id=".base64_encode($row->usuario);
                $ruta = $_SESSION['base_url']."assets/images/qr/afiliados/".$row->usuario.".png"; 
                QRcode::png($contenido,$ruta,QR_ECLEVEL_L,10,2);
		//$system->table = "users";
		//$system->guardar($arreglo);
	//}
	
    }
?>