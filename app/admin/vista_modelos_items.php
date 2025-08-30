<?
	if(!isset($_SESSION))
  	{
    	session_start();
  	}

	include_once $_SESSION['base_url'].'partials/header.php';

  switch (base64_decode($_GET['key'])) {//verificamos a cual tabla guardara
    case '1'://neu
      $tabla = 'cauchos';
      $campo = 'neumatico';
    break;
    case '2'://lub
      $tabla = 'lubricantes';
      $campo = 'lubricante';
    break;
    case '3'://bat
      $tabla = 'acumuladores';
      $campo = 'acumulador';
    break;
    default:
      echo 'Algo va mal....';
    break;
  }


$system->sql = "SELECT
".$tabla.".id,
".$tabla.".".$campo." AS descripcion,
tipos_automoviles.descripcion AS tipo_unidad
FROM
".$tabla."
LEFT JOIN tipos_automoviles ON ".$tabla.".tipo_unidad = tipos_automoviles.id
ORDER BY
tipos_automoviles.descripcion DESC";

?>
<a class="btn btn-default" href="<?= $_SESSION['base_url1'].'app/admin/agregar_modelo_item.php?nt='.$_GET['name'].'&ti='.$_GET['key'];?>" role="button">Volver</a><br><br>
<?
	$title ="Listado de modelos para ".base64_decode($_GET['name']);
	$th = ['Cod','Descripcion','Tipo de Unidad'];
	$key_body = ['id','descripcion','tipo_unidad'];
	$data = $system->sql();
	echo make_table_modelos_items($title,$th,$key_body,$data,$kd=$_GET['key'],$nk=$_GET['name']);



	include_once $_SESSION['base_url'].'partials/footer.php';
	include_once $_SESSION['base_url'].'partials/modal_change_password.php';
  ?><script>$('.table').dataTable( {"ordering": false});</script><?
?>
