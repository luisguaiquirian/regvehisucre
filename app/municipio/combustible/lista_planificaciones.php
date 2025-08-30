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
    planificacion.codigo,
    planificacion.fecha,
    planificacion.id,
    planificacion.estatus,
    tipo_gasolina.nombre AS tipo,
    gasolineras.referencia,
    gasolineras.nombre AS nombre_gas,
    gasolineras.telefono,
    planificacion.litros_asignados,
    Count(planificacion_unidades.id) AS total_unidades
    FROM
    planificacion
    INNER JOIN gasolineras ON planificacion.id_gasolinera = gasolineras.id
    INNER JOIN tipo_gasolina ON planificacion.tipo_gasolina = tipo_gasolina.id
    INNER JOIN planificacion_unidades ON planificacion.id = planificacion_unidades.id_planificacion
    WHERE
    planificacion.estado = ". $_SESSION['edo']." AND
    planificacion.municipio = ".$_SESSION['mun']."
    GROUP BY
    planificacion.codigo,
    planificacion.fecha,
    planificacion.hora,
    planificacion.id,
    planificacion.estatus,
    tipo_gasolina.nombre,
    gasolineras.referencia,
    gasolineras.nombre,
    gasolineras.telefono
    ORDER BY
    planificacion.fecha DESC,
    planificacion.tipo_gasolina ASC";
  
	$title ="Lista de Planificaciones";
                        
	$th = ['id','codigo','gasolinera','telefono gasolinera','Tipo de Gasolina','fecha','Litros Asignados','Total de Unidades','estatus'];
	$key_body = ['id','codigo','nombre_gas','telefono','tipo','fecha','litros_asignados','total_unidades','estatus'];
	$data = $system->sql();
	echo make_table_lista_plan($title,$th,$key_body,$data);

?>
	
<?
	include_once $_SESSION['base_url'].'partials/footer.php';
    include_once $_SESSION['base_url'].'partials/modal_change_password.php';
?>

<script>
    var table = $('#datatable-planificacion').DataTable();
    function eliminar_plan(fila,key){
        let r = confirm("¿Seguro quiere eliminar esta planificación?");
        if(!r)return;
        event.preventDefault();
        $.getJSON('./operaciones.php',{
        action: 'eliminar_planificacion',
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