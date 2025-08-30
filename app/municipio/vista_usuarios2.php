<?
	if(!isset($_SESSION))
  	{
    	session_start();
  	}
    
	include_once $_SESSION['base_url'].'partials/header.php';
    

  
	$system->sql = "SELECT
users.usuario,
perfiles.nombre AS nomperfil,
concat(users.nacionalidad,'-',users.cedula) as ced,
concat(users.nombre,' ',users.apellido) as nombre,
users.telefono,
users.email,
estados.estado,
municipios.municipio,
users.id,
users.nombre_linea
FROM
users
INNER JOIN perfiles ON perfiles.id = users.perfil
INNER JOIN estados ON estados.id_estado = users.estado
INNER JOIN municipios ON municipios.id_estado = users.estado AND municipios.id_municipio = users.municipio
where users.perfil = 5 and users.estado = '".$_SESSION['edo']."' and users.municipio = '".$_SESSION['mun']."'";
  
	$title ="Propietarios";
                        
	$th = ['Municipio','ente','nombre de usuario','cédula','nombre','teléfono'];
	$key_body = ['municipio','nombre_linea','usuario','ced','nombre','telefono'];
	$data = $system->sql();
	echo make_table_usuarios($title,$th,$key_body,$data);


	include_once $_SESSION['base_url'].'partials/footer.php';
	include_once $_SESSION['base_url'].'partials/modal_change_password.php';
?>
