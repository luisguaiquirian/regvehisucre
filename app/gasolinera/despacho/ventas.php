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
            <input id="fecha" type="hidden" name="fecha" value="">
            <input id="id_gasolina" type="hidden" name="id_gasolina" value="">
            <input id="id_almacen" type="hidden" name="id_almacen" value="">
            <div class="row">
                <div class="col-xs-12">
                    <button type="button" id="buscar_plan" class="btn btn-info"> <i class="fa fa-search"></i> Buscar Planificación</button>
                    <button type="button" style="display:none;" onclick="limpiar_plan();" id="clean_plan" class="btn btn-warning"> <i class="fa fa-trash"></i> Limpiar Planificación</button>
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
        <h2 class="panel-title">Agregar Unidad.</h2>
    </header>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-3">
                <label for="" class="control-label">Placa *</label>
                <div class="input-group mb-md">
                    <input type="text" id="placa" onKeyUp="this.value=this.value.toUpperCase();" class="form-control">
                    <div class="input-group-btn">
                        <button type="button" id="buscar_placa" class="btn btn-primary" tabindex="-1">Buscar</button>
                        <button type="button" id="cancelar_placa" onclick="clean_despacho();" style="display:none;" class="btn btn-warning" tabindex="-1">Cancelar</button>
                    </div>
                </div>
                <p class="help-block">Ingrese la placa de la unidad porfavor.</p>
            </div>

            <div class="col-xl-3 col-lg-6">
                <section class="panel panel-transparent" id="card-despacho" style="display:none;">
                    <div class="panel-body">
                        <section class="panel panel-group">
                            <header class="panel-heading bg-primary">

                                <div class="widget-profile-info">
                                    <div class="profile-picture" style="padding-right:20px;">
                                    <h1 id="icon_estado"></h1>&nbsp; &nbsp; 
                                    </div>
                                    <div class="profile-info">
                                        <h4 class="name text-semibold" id="propietario"></h4>
                                        <h5 class="role" id="identificacion"></h5>
                                        <h5 class="role" id="litros_asignados"></h5>
                                        <div class="profile-footer">
                                            <p id="estado_unidad"></p>
                                        </div>
                                    </div>
                                </div>

                            </header>
                            <div id="accordion">
                                <div class="panel panel-accordion panel-accordion-first">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapse1One">
                                                <i class="fa fa-automobile"></i> <span id="placa_unidad"></span>
                                            </a>
                                        </h4>
                                    </div>
                                    <div id="collapse1One" class="accordion-body collapse in">
                                        <div class="panel-body">
                                            <form action="./operaciones.php" class="form-horizontal" id="form_registrar" method="POST">
                                                <input id="estado_envio" type="hidden">
                                                <input id="id_placa" type="hidden">
                                                <div class="form-group" id="cont-form" style="display:none;">
                                                    <div class="col-md-3">
                                                        <select name="propietario_nac" id="propietario_nac" required="" class="form-control">
                                                            <option value="V">V</option>
                                                            <option value="E">E</option>
                                                            <option value="P">P</option>
                                                        </select>
                                                    <br>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <input placeholder="Ingrese cedula de propietario" id="propietario_cedula" name="propietario_cedula" onKeyUp="this.value=this.value.toUpperCase();" type="text" class="form-control" ><br>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <input placeholder="Ingrese nombre de propietario" id="propietario_nombre" name="propietario_nombre" onKeyUp="this.value=this.value.toUpperCase();" type="text" class="form-control" readonly ><br>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <input placeholder="Ingrese apellido de propietario" id="propietario_apellido" name="propietario_apellido" onKeyUp="this.value=this.value.toUpperCase();" type="text" class="form-control" readonly ><br>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <input placeholder="Ingrese telefono del propietario" id="propietario_telefono" name="propietario_telefono" type="number" class="form-control" ><br>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <input placeholder="Ingrese dirección de propietario" id="propietario_direccion" name="propietario_direccion" onKeyUp="this.value=this.value.toUpperCase();" type="text" class="form-control"  ><br>
                                                    </div>
                                                </div>
                                            <hr class="solid mt-sm mb-lg">
                                                <div class="form-group">
                                                    <div class="col-sm-12">
                                                        <div class="input-group mb-md">
                                                            <input type="text" id="cantidad_despachada" placeholder="Ingrese cantidad despachada" class="form-control">
                                                            <div class="input-group-btn">
                                                                <button type="button" class="btn btn-primary" id="despachar" tabindex="-1">Confirmar</button>
                                                            </div>
                                                        </div>
                                                        <p class="help-block">Encaso de pertenecer a la planificación obvie este campo si la cantidad despachada es igual a la asignada.</p>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </section>
		    </div>
        </div>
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
                tab += '<tr><td>'+data.r[x].codigo+'</td><td>'+data.r[x].fecha+'</td><td>'+data.r[x].nombre+'</td><td><span class="badge badge-success">'+data.r[x].litros_asignados+'</span></td><td><a data-toggle="tooltip" title="Seleccionar." class="btn btn-sm btn-default" href="javaScript:void(0)" onclick="add_planificacion('+data.r[x].id+',\''+data.r[x].codigo+'\',\''+data.r[x].nombre+'\',\''+data.r[x].fecha+'\','+data.r[x].id_tipo_gasolina+','+data.r[x].id_almacen+')" role="button"><i class="text-success fa  fa-check-square" aria-hidden="true"></a></td></tr>';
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

function add_planificacion(idplan,codigo,nombre,fecha,id_gasolina,idalmacen){
    loaderOn();
    $.getJSON('./operaciones.php',{
        action: 'traer_planificacion',
        key:idplan,
    }, function(data){
        if(data.msg){
            loaderOff();
            toastr.success(data.msj);
            $("#ver_codigo").html(codigo);
            $("#ver_fecha").html(fecha);
            $("#ver_tipo").html(nombre);
            $("#id_plan").val(idplan);
            $("#fecha").val(fecha);
            $("#id_gasolina").val(id_gasolina);
            $("#id_almacen").val(idalmacen);
            $("#modal-planificaciones").modal('hide');
            $("#clean_plan").show();
            $("#buscar_plan").hide();
        }else{
            toastr.warning(data.msj);
            loaderOff();
            clean_plan();
        }
        loaderOff();
    })
}

$("#buscar_placa").click(function(){
    if($("#id_plan").val() == ''){toastr.warning('Debe seleccionar una planificación.');return;}
    if($("#placa").val() == ''){toastr.warning('Ingrese una placa valida.');return;}
    loaderOn();
    $.getJSON('./operaciones.php',{
        action: 'buscar_placa',
        key:$("#placa").val(),
        idplan:$("#id_plan").val(),
    }, function(data){
        loaderOff();
        $("#buscar_placa").hide();
        $("#cancelar_placa").show();
        $("#placa").prop('readonly',true);
        toastr.info(data.msj);
        if(data.msg == 0){
            clean_despacho();
            return;
        }
        $("#card-despacho").show();
        if(data.msg == 1){
            $("#propietario").html(data.r[0].nombre_completo);
            $("#identificacion").html(data.r[0].cedu);
            $("#estado_unidad").html('<span class="label label-success"><strong>Planificado</strong></span>');
            $("#placa_unidad").html($("#placa").val());
            $("#icon_estado").html('<i class="text-success fa fa-check-circle"></i>');
            $("#litros_asignados").html(data.litros+' Litros Asignados.');
            $("#estado_envio").val(1);
            $('#form_registrar')[0].reset();
        }
        if(data.msg == 2){
            $("#propietario").html(data.r[0].nombre_completo);
            $("#identificacion").html(data.r[0].cedu);
            $("#estado_unidad").html('<span class="label label-warning"><strong>No Planificado</strong></span>');
            $("#placa_unidad").html($("#placa").val());
            $("#icon_estado").html('<i class="text-warning fa fa-exclamation-circle"></i>');
            $("#litros_asignados").html('');
            $("#estado_envio").val(2);
            $('#form_registrar')[0].reset();
        }
        if(data.msg == 3){
            $("#propietario").html('Sin Nombre');
            $("#identificacion").html('Sin identificación');
            $("#estado_unidad").html('<span class="label label-danger"><strong>No Censado</strong></span>');
            $("#placa_unidad").html($("#placa").val());
            $("#icon_estado").html('<i class="text-danger fa fa-exclamation-triangle"></i>');
            $("#litros_asignados").html('');
            $("#estado_envio").val(3);
            $('#form_registrar')[0].reset();

            if(data.op == 1){
                $("#propietario").html(data.r[0].nombre_completo);
                $("#identificacion").html(data.r[0].cedu);
                $("#propietario_nac").val(data.r[0].nacionalidad);
                $("#propietario_cedula").val(data.r[0].cedula);
                $("#propietario_nombre").val(data.r[0].nombre);
                $("#propietario_apellido").val(data.r[0].apellido);
                $("#propietario_telefono").val(data.r[0].telefono);
                $("#propietario_direccion").val(data.r[0].direccion);
                $("#cont-form").show();
            }else{
                $("#cont-form").show();
            }
        }
            
    })
});

$("#propietario_cedula").blur(function(){
    var ced = $(this).val();
    loaderOn();
    $.getJSON('./operaciones.php',{
        action: 'buscar_persona',
        ced:ced,
    }, function(data){
        loaderOff();
        $("#propietario_nombre").val('');
        $("#propietario_apellido").val('');
        if(data.msg){
            toastr.success(data.msj);
            $("#propietario_nombre").val(data.r[0].nombre).prop('readonly',true);
            $("#propietario_apellido").val(data.r[0].apellido).prop('readonly',true);  
        }else{
            toastr.warning(data.msj);
            $("#propietario_nombre").prop('readonly',false)
			$("#propietario_apellido").prop('readonly',false)
        }
    })
    loaderOff();
});

$("#despachar").click(function(){

    if(!confirm("¿Seguro que esta unidad fue atendida?"))return;
    if($("#estado_envio").val()==2 || $("#estado_envio").val()==3){
        if($("#cantidad_despachada").val() == '' || $("#cantidad_despachada").val() == 0){
            toastr.warning('Debe ingresar una cantidad despachada');return;
        }
    }
    if($("#estado_envio").val()==3){
        if($("#propietario_cedula").val()==''){toastr.warning('Debe ingresar la cedula del propietario.');return;}
        if($("#propietario_nombre").val()==''){toastr.warning('Debe ingresar el nombre del propietario.');return;}
        if($("#propietario_apellido").val()==''){toastr.warning('Debe ingresar el apellido del propietario.');return;}
        if($("#propietario_telefono").val()==''){toastr.warning('Debe ingresar el numero de telefono del propietario.');return;}
        if(isNaN($("#propietario_telefono").val())){toastr.warning('Debe ingresar un numero de telefono valido.');return;}
        if(isNaN($("#propietario_cedula").val())){toastr.warning('Debe ingresar un numero de cedula valido.');return;}
    }
    if(isNaN($("#cantidad_despachada").val())){toastr.warning('Debe ingresar la cantidad en numeros');return;}
    loaderOn();
    $.ajax({
			url: './operaciones.php',
			type: 'POST',
			dataType: 'JSON',
			data: {
                action:'despachar',
                estado_envio:$("#estado_envio").val(),
                nacionalidad:$("#propietario_nac").val(),
                cedula:$("#propietario_cedula").val(),
                nombre:$("#propietario_nombre").val(),
                apellido:$("#propietario_apellido").val(),
                telefono:$("#propietario_telefono").val(),
                direccion:$("#propietario_direccion").val(),
                id_plan:$("#id_plan").val(),
                cod_afiliado:$("#").val(),
                fecha:$("#fecha").val(),
                estado:$("#estado").val(),
                municipio:$("#municipio").val(),
                cod_afiliado:$("#cod_afiliado").val(),
                tipo_gasolina:$("#id_gasolina").val(),
                placa:$("#placa").val(),
                id_almacen:$("#id_almacen").val(),
                cantidad:$("#cantidad_despachada").val()
            }
		})
		.done(function(data) {
            if(data.msg){
                toastr.success(data.msj);
                clean_despacho();
                loaderOff();
            }else{
                toastr.warning(data.msj);
                clean_despacho();
                loaderOff();
            }
            loaderOff();
		})
        loaderOff();
});

function clean_despacho(){
    $("#card-despacho").hide();
    $("#propietario").html('');
    $("#identificacion").html('');
    $("#estado_unidad").html('');
    $("#placa_unidad").html('');
    $("#placa").val('');
    $("#icon_estado").html('');
    $("#estado_envio").val('');
    $("#litros_asignados").html('');
    $("#cont-form").hide();
    $('#form_registrar')[0].reset();
    $("#estado_envio").val('');
    $("#propietario_nac").val('');
    $("#propietario_cedula").val('');
    $("#propietario_nombre").val('');
    $("#propietario_apellido").val('');
    $("#propietario_telefono").val('');
    $("#propietario_direccion").val('');
    $("#propietario_nombre").prop('readonly',true);
	$("#propietario_apellido").prop('readonly',true);
    $("#buscar_placa").show();
    $("#cancelar_placa").hide();
    $("#placa").prop('readonly',false);
}

function limpiar_plan(){
    $("#ver_codigo").html('');
    $("#ver_fecha").html('');
    $("#ver_tipo").html('');
    $("#id_plan").val('');
    $("#fecha").val('');
    $("#id_gasolina").val('');
    $("#id_almacen").val('');
    $("#modal-planificaciones").modal('hide');
    $("#clean_plan").hide();
    $("#buscar_plan").show();
    clean_despacho();
}

</script>