<?php
	if(!isset($_SESSION))
  	{
    	session_start();
  	}
    
	include_once $_SESSION['base_url'].'partials/header.php';
 
$system->sql = "select * from users where estado = $_SESSION[edo] AND municipio = $_SESSION[mun] AND perfil = 4";
    
                foreach ($system->sql() as $row) 
					{	
                            $id = $row->id;

                            
                        }
    $system->sql = "SELECT
    almacenes_gasolineras.cantidad,
    almacenes_gasolineras.disponible,
    almacenes_gasolineras.comprometida,
    almacenes_gasolineras.id,
    tipo_gasolina.nombre
    FROM
    almacenes_gasolineras
    INNER JOIN tipo_gasolina ON almacenes_gasolineras.tipo_gasolina = tipo_gasolina.id
    WHERE
    almacenes_gasolineras.id_gasolinera=".base64_decode($_GET['id']);
  
	$title ="Lista de Almacenes";
                        
	$th = ['ID','LITROS','LITROS DISPONIBLES','LITROS COMPROMETIDOS','TIPO DE GASOLINA'];
	$key_body = ['id','cantidad','disponible','comprometida','nombre'];
    $data = $system->sql();

    ?>

    <ol class="breadcrumb">
    <li><a href="<?= $_SESSION['base_url1'].'app/municipio/combustible/lista_gasolinera.php';?>">Lista gasolineras</a></li>
    <li class="active">Lista almacenes</li>
    </ol>

    <?php

	echo make_table_lista_almacenes_gasolina($title,$th,$key_body,$data);

?>
	
<?
	include_once $_SESSION['base_url'].'partials/footer.php';
    include_once $_SESSION['base_url'].'partials/modal_change_password.php';
?>

<script>
    var table = $('#datatable-planificacion').DataTable();
    function eliminar_plan(fila,key){
        let r = confirm("¿Seguro quiere eliminar esta gasolinera?");
        if(!r)return;
        event.preventDefault();
        $.getJSON('./operaciones.php',{
        action: 'eliminar_gasolinera',
        key:key
    }, function(data){
        if(data.msg){
            toastr.success(data.msj);
            $("#fila-" + fila).remove();
        }else{
            toastr.warning(data.msj);
        }
    })
    }
</script>