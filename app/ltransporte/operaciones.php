<?
	if(!isset($_SESSION))
  	{
    	session_start();
  	}

	include_once $_SESSION['base_url'].'/class/system.php';
	$system = new System;


	switch ($_REQUEST['action']) {

		case 'buscar_persona':
            
            $nac = $_GET['naci'];
            $ced = $_GET['ced'];
            

            
            $system->sql = "SELECT
                            users.nombre,
                            users.apellido,
                            Count(*) AS count,
                            estados.estado as edo,
                            CONCAT(nacionalidad,'-',cedula) as ced,
                            CONCAT('Propietario: ',nombre,' ',apellido) as nom,
                            CONCAT('ENTE: ',nombre_linea) as ent,
                            municipios.municipio as mun,
                            parroquias.parroquia as parr
                            FROM 
                            users
                            INNER JOIN estados ON estados.id = users.estado
                            INNER JOIN municipios ON municipios.id_municipio = users.municipio AND municipios.id_estado = users.estado
                            INNER JOIN parroquias ON parroquias.id_estado = users.estado AND parroquias.id_municipio = users.municipio AND parroquias.id_parroquia = users.parroquia
                            WHERE perfil = 5  AND nacionalidad = '".$nac."' and cedula =".$ced;
            
            $data = $system->sql();
            
            if($data[0]->count > 0){
            
			echo json_encode($data);
                
            }
            else if($nac == "V"){
            
            $system->sql = "SELECT nombre,apellido from rep_sucre where cedula =".$ced;
                
			echo json_encode($system->sql());
                     
            }
                              
                else if($nac == "E")
            {
                
            $system->sql = "SELECT * from rep_ex where cedula = ".$ced;
			echo json_encode($system->sql());

            }                

		break;
     
		case 'buscar_placa':
            

            $system->sql = "SELECT
                            Count(*) AS count,
                            parroquias.parroquia AS parr,
                            CONCAT(nacionalidad,'-',cedula) as ced,
                            CONCAT('Propietario: ',nombre,' ',apellido) as nom,
                            CONCAT('ENTE: ',nombre_linea) as ent
                            FROM
                            unidades
                            INNER JOIN parroquias ON parroquias.id_parroquia = unidades.parroquia AND parroquias.id_municipio = unidades.municipio AND parroquias.id_estado = unidades.estado
                            INNER JOIN users ON unidades.cod_afiliado = users.usuario
                            WHERE
                            unidades.placa = '".$_GET['placa']."'";
            
            $data = $system->sql();
            
            if($data[0]->count > 0)
            {
            
			echo json_encode($data);
                
            }
              

		break;
            
		case 'modelo':
			$system->sql = "SELECT * from modelos_vehiculos where id_marca = ".$_GET['m'];
			echo json_encode($system->sql());
		break;
            
		case 'change_password_default':
			
			$system->table = "users";
			$arreglo = ['nacionalidad' => $_POST['nac_clp'],
                        'cedula' => $_POST['ced_clp'],
                        'nombre' => $_POST['nom_usuario'],
                        'apellido' => $_POST['ape_usuario'],
                        'password_activo' => 1,
                        'password' => password_hash( $_POST['password'], PASSWORD_DEFAULT )
                       ];
			$system->where = "id = $_SESSION[user_id]";
			$res = $system->modificar($arreglo);

			if($res['r'] === true)
			{	
				$_SESSION['pass_activo'] = '1';
                $_SESSION['nom'] = $_POST['nom_usuario'];
                $_SESSION['ape'] = $_POST['ape_usuario'];
				
			}

			echo json_encode($res);

		break;
            
        case 'update_datos_usuario':
				$system->table = 'users';
				$system->where = "id = ".$_POST['id_modificar'];
				unset($_POST['action']);
				unset($_POST['id_modificar']);
				$respuesta = $system->modificar($_POST);
				$respuesta['modificar'] = 1;

			if($respuesta['r'] === true)
			{	
                $_SESSION['nom'] = $_POST['nombre'];
                $_SESSION['ape'] = $_POST['apellido'];
				
			}            
            $_SESSION['flash'] = 1;
				echo json_encode($respuesta);   
                header('location: ./perfil.php');
		break;
            
         case 'update_datos_usuario2':
                $idm = $_POST['id_modificar'];
                $idm2 = $idm;
                $system->table = 'users';
				$system->where = "id = ".$_POST['id_modificar'];
				unset($_POST['action']);
				unset($_POST['id_modificar']);
				$respuesta = $system->modificar($_POST);
                $_SESSION['flash'] = 1;
				$respuesta['modificar'] = 1;            
				echo json_encode($respuesta);   
                header('location: ./perfil2.php?u='.base64_encode($idm2));
		break;
            

        
        case 'change_password':
			
			$system->table = "users";
			$arreglo = ['password_activo' => 1,
                        'password' => password_hash( $_POST['password'], PASSWORD_DEFAULT )
                       ];
			$system->where = "id = $_SESSION[user_id]";
			$res = $system->modificar($arreglo);

			if($res['r'] === true)
			{	
				$_SESSION['pass_activo'] = '1';

				
			}

			echo json_encode($res);

		break;
            
        case 'grabar':
        $system->table ='users';
        $system->where = "nacionalidad = '$_POST[nacionalidad]' AND cedula = '$_POST[cedula]' AND cod_linea = '$_POST[cod_linea]'";
        if($system->count() > 0)
        {
            $data = ["r" => false];
            echo json_encode($data);
        }
        else
        {	
            unset($_POST['action']);				
            unset($_POST['id_modificar']);
            $system->table ="users";
            $_SESSION['flash'] = 1;
            $res=$system->guardar($_POST);
            if ($res) {
                include_once($_SESSION['base_url'].'lib/phpqrcode/phpqrcode.php');
                $contenido = $_SESSION['base_url1']."app/check/index.php?id=".base64_encode($_REQUEST['usuario']);
            $ruta = $_SESSION['base_url']."assets/images/qr/afiliados/".$_REQUEST['usuario'].".png"; 
                QRcode::png($contenido,$ruta,QR_ECLEVEL_L,10,2);
                $data = ["r" => true];
                echo json_encode(array('r' => true));
            }
        }
		break;
  
        case 'grabar_unidad':
        $placa = trim($_POST['placa']," ");
        $system->table ='unidades';
        $system->where = "placa ='".$placa."'";
        if($system->count() > 0)
        {
            $data = ["r" => false];
            echo json_encode($data);
        }
        else
        {	

            unset($_POST['action']);				
            unset($_POST['id_modificar']);
            
            $_POST['qr'] = "assets/images/qr/unidades/".$_POST["placa"].".png";
            $system->table ="unidades";
            $_SESSION['flash'] = 1;
            //echo json_encode($system->guardar($_POST));
            $res=$system->guardar($_POST);
            if ($res) {
              include_once($_SESSION['base_url'].'lib/phpqrcode/phpqrcode.php');
                $contenido = $_SESSION['base_url1']."app/check_unds/index.php?id=".$placa;
                $ruta = $_SESSION['base_url']."assets/images/qr/unidades/".$placa.".png"; 
                QRcode::png($contenido,$ruta,QR_ECLEVEL_L,10,2);
                $data = ["r" => true];
                echo json_encode(array('r' => true));
            }            
        }
		break;
  
     	        case 'grabar_ruta':
        $system->table ='rutas';
        $ruta = trim($_POST[ruta]," ");    
        $system->where = "ruta like '$ruta'";
        if($system->count() > 0)
        {
            $data = ["r" => false];
            echo json_encode($data);
        }
        else
        {	
            unset($_POST['action']);				
            unset($_POST['id_modificar']);
            $system->table ="rutas";
            echo json_encode($system->guardar($_POST));
        }
		break;

		case 'remover_ruta':
  	            
            $system->table = "rutas";
			$system->eliminar(base64_decode($_GET['eliminar']));
			header('location: ./vista_rutas.php');
        
		break;
            
        case 'modificar':
				$system->table = 'users';
				$system->where = "id = ".$_POST['id_modificar'];
				unset($_POST['action']);
				unset($_POST['id_modificar']);
				unset($_POST['password_activo']);
				unset($_POST['password']);
				unset($_POST['foto']);

				$respuesta = $system->modificar($_POST);
				$respuesta['modificar'] = 1;
				echo json_encode($respuesta);
		break;
            
        case 'modificar_unidad':
				$system->table = 'unidades';
				$system->where = "id = ".$_POST['id_modificar'];
				unset($_POST['action']);
				unset($_POST['id_modificar']);

				$respuesta = $system->modificar($_POST);
				$respuesta['modificar_unidad'] = 1;
				echo json_encode($respuesta);
		break;
        
		case 'remover_linea':
  	            
            $system->table = "users";
			$system->eliminar(base64_decode($_GET['eliminar']));
			header('location: ./vista.php');
        
		break; 
        
		case 'remover_unidad':
  	            
            $system->table = "unidades";
			$system->eliminar(base64_decode($_GET['eliminar']));
			header('location: ./vista_unidades.php');
        
		break; 
        
        case 'remover_afiliado':
  	            
        $system->table ='unidades';
        $system->where = "cod_afiliado =".(base64_decode($_GET['usuario']));
        if($system->count() > 0)
        {
            $data = ["r" => false];
            $_SESSION['flash'] = 6;
            echo json_encode($data);
			header('location: ./vista.php');
        }
        else
        {
            $system->table = "users";
			$system->eliminar(base64_decode($_GET['eliminar']));
			header('location: ./vista.php');
        
		break; 
        }
		default:
			# code...
			break;
	}

?>