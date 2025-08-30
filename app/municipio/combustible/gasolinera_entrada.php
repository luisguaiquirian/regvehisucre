<?php
    if(!isset($_SESSION)){session_start();}

    include_once $_SESSION['base_url'].'partials/header.php';

    $register = null;
    if(isset($_GET['modificar'])){
        // si existe el where de modificar buscamos el registrp
        $system->table = "almacenes_gasolineras";
        $register = $system->find(base64_decode($_GET['modificar']));
	}
?>

<ol class="breadcrumb">
    <li><a href="<?= $_SESSION['base_url1'].'app/municipio/combustible/lista_almacenes.php?id='.base64_encode($register->id_gasolinera);?>">Lista de almacenes</a></li>
    <li class="active">Registrar Entrada</li>
</ol>

<section class="panel">
    <header class="panel-heading">
        <div class="panel-actions">
            <a href="#" class="fa fa-caret-down"></a>
            <a href="#" class="fa fa-times"></a>
        </div>

        <h2 class="panel-title">Almacenes - Entrada de gasolina</h2>

        <p class="panel-subtitle">
            Ingresa entrada de gasolina.
        </p>
    </header>
        <div class="panel-body">
            <form action="./operaciones.php" class="form-horizontal" id="form_reg_asolinera" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id_almacen" value="<?= $register ? $register->id : '' ?>">
				<input type="hidden" id="action" name="action" value="add_gasolina">

                        <div class="form-group">
                            <div class="col-md-3 col-sm-3">
                                <label for="" class="control-label">Nº Guia*</label>
                                <input name="nro_guia" id="nro_guia" onKeyUp="this.value=this.value.toUpperCase();"  type="text" class="form-control" value="" >
                            </div>
                            <div class="col-md-3 col-sm-3">
                                <label for="" class="control-label">Cantidad*</label>
                                <input name="cantidad" id="cantidad" type="number" class="form-control"  value="">
                            </div>
                            <div class="col-md-3 col-sm-3">
                                <label for="" class="control-label">Fecha*</label>
                                <input name="fecha" id="fecha" type="date" class="form-control"  value="">
                            </div>
                        </div>
            </form>
        </div>
        <footer class="panel-footer">
            <button type="button" id="submit_gasolinera" class="btn btn-primary">Guardar</button>
        </footer>
</section>

<?php

$system->sql = "SELECT
gasolineras_guia.id,
gasolineras_guia.nro_guia,
gasolineras_guia.cantidad,
gasolineras_guia.fecha,
gasolineras_guia.id_almacen
FROM
almacenes_gasolineras
INNER JOIN gasolineras_guia ON almacenes_gasolineras.id = gasolineras_guia.id_almacen
WHERE
almacenes_gasolineras.id=".base64_decode($_GET['modificar']);

$title ="Registro de Entradas";
                    
$th = ['ID','Nº GUIA','CANTIDAD','FECHA'];
$key_body = ['id','nro_guia','cantidad','fecha'];
$data = $system->sql();

echo make_table_lista_almacenes_guia($title,$th,$key_body,$data);
?>

<?php
include_once $_SESSION['base_url'].'partials/footer.php';
include_once $_SESSION['base_url'].'partials/footer.php';
?>

<script>

    $("#submit_gasolinera").click(function(){
        if(!validacion())return;
        $.ajax({
			url: './operaciones.php',
			type: 'POST',
			dataType: 'JSON',
			data: $('#form_reg_asolinera').serialize(),
		})
		.done(function(data) {
            if(data.msg){
                toastr.success(data.msj);
                $('#form_reg_asolinera')[0].reset();
                let enlace = '<?= $_SESSION['base_url1'].'app/municipio/combustible/lista_almacenes.php?id='.base64_encode($register->id_gasolinera);?>';
                $(location).attr('href',enlace);
            }else{
                $('#form_reg_asolinera')[0].reset();
                toastr.warning(data.msj);
            }
        })
    });

    function validacion(){
        let nro = $("#nro_guia").val();
        let can = $("#cantidad").val();
        let fec = $("#fecha").val();
        if( nro == null || nro.length == 0 || /^\s+$/.test(nro) ) {toastr.warning('ingrese una Nº de guia');return false;}
        if( can == null || can.length == 0 || /^\s+$/.test(can) ) {toastr.warning('ingrese una cantidad');return false;}
        if( isNaN(can) || can <= 0 ) {toastr.warning('ingrese un numero valido');return false;}
        if( fec == null || fec.length == 0 || /^\s+$/.test(fec) ) {toastr.warning('ingrese una fecha');return false;}
        return true;
    }


    function eliminar_guia(fila,key){
        let r = confirm("¿Seguro quiere eliminar este registro?");
        if(!r)return;
        event.preventDefault();
        $.getJSON('./operaciones.php',{
        action: 'eliminar_guia',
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