<?php
	if(!isset($_SESSION)){session_start();}
    
	include_once $_SESSION['base_url'].'partials/header.php';   
?>

<div id="cover-spin"></div>

<section class="panel panel-transparent">
    <header class="panel-heading">
            <div class="panel-actions">
            <a href="#" class="fa fa-caret-down"></a>
            <a href="#" class="fa fa-times"></a>
        </div>

        <h2 class="panel-title">Despacho</h2>

        <p class="panel-subtitle">
            Selecciona una planificacion.
        </p>
    </header>
    <div class="panel-body">
        
        <form id="form_reg_planificacion" method="POST" enctype="multipart/form-data">
            <input type="hidden" id="id_plan" name="id_plan" value="">
            <input id="estado" type="hidden" name="estado" value="<?= $_SESSION['edo'] ?>">
			<input id="municipio" type="hidden" name="municipio" value="<?= $_SESSION['mun'] ?>">
            <input id="cod_afiliado" type="hidden" name="estado" value="<?= $_SESSION['cod_afiliado'] ?>">
            <input id="codigo" type="hidden" name="codigo" value="">
            <input id="nombre" type="hidden" name="nombre" value="">
            <input id="fecha" type="hidden" name="fecha" value="">
            <div class="row">
                <div class="col-xs-12">
                    <button type="button" id="buscar_plan" class="btn btn-info"> <i class="fa fa-search"></i> Buscar Planificación</button>
                    <button type="button" style="display:none;" onclick="clean_plan();" id="clean_plan" class="btn btn-warning"> <i class="fa fa-trash"></i> Limpiar Busqueda</button>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-3">
                    <section class="panel panel-featured-bottom panel-featured-primary">
                        <div class="panel-body">
                            <div class="widget-summary widget-summary-sm">
                                <div class="widget-summary-col widget-summary-col-icon">
                                    <div class="summary-icon bg-primary">
                                        <i class="fa fa-barcode"></i>
                                    </div>
                                </div>
                                <div class="widget-summary-col">
                                    <div class="summary">
                                        <h4 class="title">CODIGO</h4>
                                        <div class="info">
                                            <strong class="amount" id="ver_codigo"></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="col-md-3">
                    <section class="panel panel-featured-bottom panel-featured-tertiary">
                        <div class="panel-body">
                            <div class="widget-summary widget-summary-sm">
                                <div class="widget-summary-col widget-summary-col-icon">
                                    <div class="summary-icon bg-tertiary">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                                <div class="widget-summary-col">
                                    <div class="summary">
                                        <h4 class="title">FECHA</h4>
                                        <div class="info">
                                            <strong class="amount" id="ver_fecha"></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="col-md-3">
                    <section class="panel panel-featured-bottom panel-featured-quartenary">
                        <div class="panel-body">
                            <div class="widget-summary widget-summary-sm">
                                <div class="widget-summary-col widget-summary-col-icon">
                                    <div class="summary-icon bg-quartenary">
                                        <i class="fa fa-tag"></i>
                                    </div>
                                </div>
                                <div class="widget-summary-col">
                                    <div class="summary">
                                        <h4 class="title">GASOLINA</h4>
                                        <div class="info">
                                            <strong class="amount" id="ver_tipo"></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

            </div>
        </form>
    </div>
</section>

<section class="panel">
    <header class="panel-heading">
            <div class="panel-actions">
            <a href="#" class="fa fa-caret-down"></a>
            <a href="#" class="fa fa-times"></a>
        </div>
        <h2 class="panel-title">Lista de unidades planificadas.</h2>
    </header>
    <div class="panel-body">
        <div id="cont-list-unidades"></div>
    </div>
</section>

<?
    /**modales */
    include_once $_SESSION['base_url'].'app/gasolinera/despacho/modales/modal_planificaciones.php';
    /**extras */
	include_once $_SESSION['base_url'].'partials/footer.php';
	include_once $_SESSION['base_url'].'partials/modal_change_password.php';
?>

<script>
function loaderOn(){$('#cover-spin').show();}
function loaderOff(){$('#cover-spin').hide();}
const tfoot = '</tbody></table>';

/**CABECERA PARA LISTAR LAS PLANIFICACIONES */
var title = ['Codigo','Fecha','Tipo Gasolina','Litros Asignados','-'];
var thead = '<table class="table table-bordered table-striped mb-none table-condensed" id="tb-list-planificaciones"><thead><tr>';
let tam = title.length;
for(let x = 0 ; x < tam; x++){thead += '<th>'+title[x]+'</th>';}
thead += '</tr></thead><tbody>';

/**CABECERAS UNIDADES */
var titleU = ['Cedula','Nombre y Apellido','Placa','Hora','Cantidad Asignada','Atendido','-'];
var theadU = '<table class="table table-bordered table-striped mb-none table-condensed" id="tb-list-unidades"><thead><tr>';
let tamU = titleU.length;
for(let x = 0 ; x < tamU; x++){theadU += '<th>'+titleU[x]+'</th>';}
theadU += '</tr></thead><tbody>';

$("#buscar_plan").click(function(){
    loaderOn();
    $.getJSON('./operaciones.php',{
        action: 'traer_planificaciones',
        key:$("#cod_afiliado").val(),
        estado:$("#estado").val(),
        municipio:$("#municipio").val()
    }, function(data){
        if(data.msg){
            let tam = data.r.length;	
            let tab= thead;
            for(let x = 0 ; x < tam; x++){
                tab += '<tr><td>'+data.r[x].codigo+'</td><td>'+data.r[x].fecha+'</td><td>'+data.r[x].nombre+'</td><td><span class="badge badge-success">'+data.r[x].litros_asignados+'</span></td><td><a data-toggle="tooltip" title="Seleccionar." class="btn btn-sm btn-default" href="javaScript:void(0)" onclick="add_planificacion('+data.r[x].id+',\''+data.r[x].codigo+'\',\''+data.r[x].nombre+'\',\''+data.r[x].fecha+'\')" role="button"><i class="text-success fa  fa-check-square" aria-hidden="true"></a></td></tr>';
            }
            tab += tfoot;
            $("#cont-list-planificaciones").html(tab);
            $("#tb-list-planificaciones").DataTable({"order": []});
            loaderOff();
            toastr.success(data.msj);
            $("#modal-planificaciones").modal('show');
        }else{
            toastr.warning(data.msj);
            $("#cont-list-planificaciones").html('');
            $("#tb-list-planificaciones").DataTable({"order": false});
            loaderOff();
        }
        loaderOff();
    })

});

function add_planificacion(idplan,codigo,nombre,fecha){
    loaderOn();
    $.getJSON('./operaciones.php',{
        action: 'traer_planificacion',
        key:idplan,
    }, function(data){
        if(data.msg){
            let tam = data.r.length;	
            let tab= theadU;
            for(let x = 0 ; x < tam; x++){
                let ate = (data.r[x].estatus == 1) ? '<span class="label label-success">Si</span>' : '<span class="label label-danger">No</span>';
                let action = (data.r[x].estatus == 1) ? '<i class="text-success fa  fa-minus-square" aria-hidden="true">' : '<i class="text-danger fa fa-plus-square" aria-hidden="true">';
                tab += '<tr><td>'+data.r[x].cedu+'</td><td>'+data.r[x].nombre_completo+'</td><td>'+data.r[x].placa+'</td><td>'+data.r[x].hora+'</td><td>'+data.r[x].cantidad_asignada+'</td><td>'+ate+'</td><td><a data-toggle="tooltip" title="Seleccionar." class="btn btn-sm btn-default" href="javaScript:void(0)" onclick="despacho('+data.r[x].id+','+data.r[x].estatus+')" role="button">'+action+'</a></td></tr>';
            }
            tab += tfoot;
            $("#cont-list-unidades").html(tab);
            $("#tb-list-unidades").DataTable({"order": []});
            loaderOff();
            toastr.success(data.msj);
            $("#ver_codigo").html(codigo);
            $("#ver_fecha").html(fecha);
            $("#ver_tipo").html(nombre);
            $("#id_plan").val(data.r[0].id_planificacion);
            $("#modal-planificaciones").modal('hide');
            $("#clean_plan").show();
        }else{
            toastr.warning(data.msj);
            $("#cont-list-unidades").html('');
            $("#tb-list-unidades").DataTable({"order": []});
            loaderOff();
            clean_plan();
        }
        loaderOff();
    })
}

function despacho(key,estatus){
    if(estatus == 1){toastr.warning('Acción no disponible, en proceso...');return;}
    if(key == ''){toastr.warning('Key de la unidad no disponible.');return;}

    if(!confirm("¿Seguro que esta unidad fue atendida?"))return;
    let cantidad = prompt("Porfavor si la cantidad despachada para esta unidad es diferente a la cantidad asignada en la planificación, debe ingresar la cantidad correcta despachada. Si no existe ninguna alteracion porfavor cancelar esta opción.");
    if(isNaN(cantidad)){toastr.warning('Debe ingresar la cantidad en numeros');return;}
    loaderOn();

    

    /*$.getJSON('./operaciones.php',{
        action: 'despacho',
        key:key,
        cantidad:cantidad
    }, function(data){
        if(data.msg){
            let tam = data.r.length;	
            let tab= theadU;
            for(let x = 0 ; x < tam; x++){
                let ate = (data.r[x].estatus == 1) ? '<span class="label label-success">Si</span>' : '<span class="label label-danger">No</span>';
                let action = (data.r[x].estatus == 1) ? '<i class="text-success fa  fa-minus-square" aria-hidden="true">' : '<i class="text-danger fa fa-plus-square" aria-hidden="true">';
                tab += '<tr><td>'+data.r[x].cedu+'</td><td>'+data.r[x].nombre_completo+'</td><td>'+data.r[x].placa+'</td><td>'+data.r[x].hora+'</td><td>'+data.r[x].cantidad_asignada+'</td><td>'+ate+'</td><td><a data-toggle="tooltip" title="Seleccionar." class="btn btn-sm btn-default" href="javaScript:void(0)" onclick="despacho('+data.r[x].id+','+data.r[x].estatus+')" role="button">'+action+'</a></td></tr>';
            }
            tab += tfoot;
            $("#cont-list-unidades").html(tab);
            $("#tb-list-unidades").DataTable({"order": []});
            loaderOff();
        }else{
            toastr.warning(data.msj);
            $("#cont-list-unidades").html('');
            $("#tb-list-unidades").DataTable({"order": []});
            loaderOff();
            clean_plan();
        }
        loaderOff();
    })*/
}

/*function clean_plan(){
    $("#ver_codigo").html('');
    $("#ver_fecha").html('');
    $("#ver_tipo").html('');
    $("#clean_plan").hide();
    $("#id_plan").val('');
}*/

</script>