<?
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
    gasolineras.referencia,
    gasolineras.nombre,
    cod_afiliado as usuario,
    gasolineras.telefono,
    gasolineras.cedula_en,
    CONCAT(gasolineras.nombre_en,' ',gasolineras.apellido_en) AS responsable,
    gasolineras.movil_en,
    gasolineras.direccion,
    gasolineras.cod_afiliado,
    gasolineras.id
    FROM
    gasolineras
    WHERE
    gasolineras.estatus = 1 AND
    gasolineras.estado = ". $_SESSION['edo']." AND
    gasolineras.municipio = ".$_SESSION['mun']."
    ORDER BY
    gasolineras.nombre ASC";
  
	$title ="Lista de Gasolineras";
                        
	$th = ['USUARIO','RIF','NOMBRE','TELEFONO','DIRECCION','RESPONSABLE','CEDULA','MOVIL'];
	$key_body = ['usuario','referencia','nombre','telefono','direccion','responsable','cedula_en','movil_en'];
	$data = $system->sql();
	echo make_table_lista_gasolineras($title,$th,$key_body,$data);

?>
	
<?
	include_once $_SESSION['base_url'].'partials/footer.php';
    include_once $_SESSION['base_url'].'partials/modal_change_password.php';
?>

<script>
    var table = $('#datatable-planificacion').DataTable();
    function eliminar_gasolinera(fila,key){
        let r = confirm("¿Seguro quiere eliminar esta planificación?");
        if(!r)return;
        event.preventDefault();
        $.getJSON('./operaciones.php',{
        action: 'eliminar_gasolinera',
        key:key
    }, function(data){
        if(data.msg){
            toastr.success(data.msj);
            $("#fila-" + fila).remove();
            /*$("#cont_tabla_seleccion").html(tab);
            $("#tb-list-sel").DataTable({"order":[]});*/
        }else{
            toastr.warning(data.msj);
            /*$("#cont_tabla_seleccion").html('');
            $("#tb-list-sel").DataTable({"order":[]});*/
        }
    })
    }
</script>