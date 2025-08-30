<?php
    if(!isset($_SESSION)){session_start();}

    $mod = 0;
    if(isset($_GET['modificar'])){
        $mod = base64_decode($_GET['modificar']);
    }

    include_once $_SESSION['base_url'].'partials/header.php';

    $init_select_table = "SELECT
    unidades.placa,
    unidades.estatus_gasolina,
    unidades.historico_gasolina,
    unidades.ultima_fecha,
    concat(users.nacionalidad,'-',users.cedula) as cedu,
    users.usuario,
    users.cod_linea,
    concat(users.nombre,' ',users.apellido) as nombre_completo
    FROM
    unidades
    INNER JOIN users ON users.usuario = unidades.cod_afiliado
    WHERE
    unidades.estado = ".$_SESSION['edo']." AND
    unidades.municipio = ".$_SESSION['mun']." AND
    users.perfil = 5";

    
?>
<div id="cover-spin"></div>
<section class="panel">
    <header class="panel-heading">
        <div class="panel-actions">
            <a href="#" class="fa fa-caret-down"></a>
            <a href="#" class="fa fa-times"></a>
        </div>

        <h2 class="panel-title">Planificación</h2>

        <p class="panel-subtitle">
            Seleccione una gasolinera y establezca una fecha y hora sobre esta planificación.
        </p>
    </header>
        <div class="panel-body">
            <input id="modificar_plan" type="hidden" value="<?= $mod;?>">
            <form action="./operaciones.php" class="form-horizontal" id="form_reg_planificacion" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="action" name="action" value="grabar_planificacion">
                <input id="estado" type="hidden" name="estado" value="<?= $_SESSION['edo'] ?>">
				<input id="municipio" type="hidden" name="municipio" value="<?= $_SESSION['mun'] ?>">
                <input type="hidden" class="propsgas" id="id_gasolinera" name="id_gasolinera" value="">
                <input type="hidden" class="propsgas" id="id_almacen" name="id_almacen" value="">
                <input type="hidden" class="propsgas" id="tipo_gasolina" name="tipo_gasolina" value="">
                <input type="hidden" class="propsgas" id="litros_disponibles" name="litros_disponibles" value="">

                <div class="row" id="btns-gas">
                    <div class="col-md-12">
                        <span> <strong>Agregar gasolinera:</strong></span>
                        <div class="btn-group" role="group" aria-label="...">
                            <button type="button" onclick="show_list(1)" class="btn btn-default"><i class="fa  fa-plus-circle" aria-hidden="true"></i> 91</button>
                            <button type="button" onclick="show_list(2)" class="btn btn-default"><i class="fa  fa-plus-circle" aria-hidden="true"></i> 95</button>
                            <button type="button" onclick="show_list(3)" class="btn btn-default"><i class="fa  fa-plus-circle" aria-hidden="true"></i> Diesel</button>
                        </div>
                    
                    </div>
                         
                </div>

                <div class="row">
                    <div class="from-group">
                        <div class="col-md-3">
                            <label for="" class="control-label">Fecha*</label>
                            <input id="fecha" name="fecha" type="date" class="form-control" value="<?= $register ? $register->item : '' ?>" >
                        </div>
                        <div class="col-md-3">
                            <label for="" class="control-label">Codigo o Descripcion de seguimiento</label>
                            <input id="codigo" name="codigo" type="text" onKeyUp="this.value=this.value.toUpperCase();" class="form-control"  value="" >
                        </div>
                    </div>
                </div>
        
                <hr>
                <h4> <i class="fa  fa-map-marker" aria-hidden="true"></i> <strong>Gasolinera:</strong> <span class="badge ver" id="ver_nombre"></span></h4>
                <h4> <i class="fa  fa-tint" aria-hidden="true"></i> <strong>Tipo de Gasolina:</strong> <span class="badge ver" id="ver_tipo"></span></h4>
                <h4> <i class="fa  fa-signal" aria-hidden="true"></i> <strong>Litros Disponibles:</strong> <span class="badge ver" id="ver_disponible"></span></h4>
                <h4> <i class="fa  fa-phone" aria-hidden="true"></i> <strong>Telefono:</strong> <span class="badge ver" id="ver_telefono"></span></h4>
            </form>
            <br><footer class="panel-footer">
            <p><strong>una vez aperturada una planificación podra pausarla y luego modificarla, en el caso de cerrarla, solo podra eliminarla mas no modificarla.</strong></p>
                <button type="button" id="aperturar_planificacion" class="btn btn-primary"> <i class="fa fa-paper-plane"></i> Aperturar Planificación</button>
                <button style="display:none" type="button" id="guardar_planificacion" class="btn btn-success"> <i class="fa fa-pause"></i> Pausar Planificación</button>
                <button style="display:none" type="button" id="modificar_planificacion" class="btn btn-warning"> <i class="fa fa-edit"></i> Modificar Planificación</button>
                <button style="display:none" type="button" id="cerrar_planificacion" class="btn btn-info"> <i class="fa fa-save"></i> Cerrar Planificación</button>
                <button style="display:none" type="button" id="cancelar_planificacion" class="btn btn-danger"> <i class="fa fa-minus-circle"></i> Cancelar</button>
            </footer>
</section>

<div id="section-lista" style="display:none;">
<section class="panel">
    <header class="panel-heading">
        <div class="panel-actions">
            <a href="#" class="fa fa-caret-down"></a>
            <a href="#" class="fa fa-times"></a>
        </div>

        <p class="panel-subtitle">
            Seleccione de vehiculos para esta planificación.
        </p>
    </header>
        <div class="panel-body">
            <form action="./operaciones.php" class="form-horizontal" id="form_props_lista" method="POST" enctype="multipart/form-data">
            <input type="hidden" id="id_planificacion" name="id_planificacion" value="">
            <input id="cod" name="cod" type="hidden" class="form-control" value="" >  
                <div class="row">
                    <div class="from-group">
                        <div class="col-md-2">
                            <label for="" class="control-label">Cantidad de combustible*</label>
                            <input id="cant_default" name="cant_default" type="number" class="form-control" value="<?= $register ? $register->item : '' ?>" >
                            <p class="help-block">Puede indicar una cantidad general para todos con este campo.</p>
                        </div>
                        <div class="col-md-3">
                            <label for="" class="control-label">Hora*</label>
                            <input id="hora" name="hora" type="time" class="form-control"  value="" >
                            <p class="help-block">Colaca una hora para organizar por bloque.</p>
                        </div>
                        <div class="col-md-2">
                            <label for="" class="control-label">Cantidad maxima disponible*</label>
                            <input id="cant_disponible" name="cant_disponible" type="number" class="form-control" value="" readonly>
                        </div>
                        <div class="col-md-2">
                            <label for="" class="control-label">Cantidad asignada*</label>
                            <input id="cant_asignada" name="cant_asignada" type="number" class="form-control" value="0" readonly>
                        </div>
                    </div>
                </div> 

            </form>
            
            <hr>
             
            <div class="row">

                <div class="col-md-12">
                    <section class="panel-featured panel-featured-warning" id="sec-ente">
                        <header class="panel-heading text-warning">Entes</header>
                        <div class="panel-body"> 
                        <div class="row"><button  class="btn btn-default" onclick="listar_unidades('ALL')" type="button"><i class="fa fa-search-plus" aria-hidden="true"></i> Filtrar Todos</button></div><br>
                        <div class="col-xs-12" id="cont_tabla_grupo"></div>
                        </div>
                    </section>
                </div>
                                
                <div class="col-md-12">
                    <section class="panel-featured panel-featured-warning" id="sec-grupo" style="display:none">
                        <header class="panel-heading text-warning">Unidades</header>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <button id="atras_ente" class="btn btn-info" type="button"><i class="fa fa-history" aria-hidden="true"></i> Volver</button>
                                </div>
                            </div>  

                            <hr>
                            <div id="cont_tabla_por_seleccionar"></div>      
                        </div>
                    </section>
                </div>
                
                <div class="col-md-12">
                    <section class="panel-featured panel-featured-success">
                        <header class="panel-heading text-success">Unidades Seleccionadas</header>
                        <div class="panel-body" id="cont_tabla_seleccion"> 
                        </div>
                    </section>
                </div>

            </div>
</section>
</div>




<?
    include_once $_SESSION['base_url'].'app/municipio/combustible/modal/modal_listagas.php';
    include_once $_SESSION['base_url'].'partials/footer.php';
?>

<script>
$(document).ready(function(){
    load_modificar();
    mostrar_entes_grupos();
});
/**buscar personas por ente */
$("#atras_ente").click(function(){
    $("#sec-grupo").hide();
    $("#sec-ente").show();
    $("#cod").val('');
});

function loaderOn(){$('#cover-spin').show();}
function loaderOff(){$('#cover-spin').hide();}

const tfoot = '</tbody></table>';
/**cabeceras para lita unidades */
var titleLu = ['Cedula','Nombre y Apellido','Placa','Sector','Ente','Historico (L)','Ultima Carga','-'];
var theadLu = '<table class="table table-bordered table-striped mb-none table-condensed" id="tb-list-uni"><thead><tr>';
let tamLu = titleLu.length;
for(let x = 0 ; x < tamLu; x++){theadLu += '<th>'+titleLu[x]+'</th>';}
theadLu += '</tr></thead><tbody>';

/**cabecera tabla gasolineras */
var title = ['Rif','Nombre','Telefono','Tipo de Gasolina','Cantidad (L)','Disponible (L)','Comprometida (L)','-'];
var thead = '<table class="table table-bordered table-striped mb-none table-condensed" id="tb-gas"><thead><tr>';
let tam = title.length;
for(let x = 0 ; x < tam; x++){
    thead += '<th>'+title[x]+'</th>';
}
thead += '</tr></thead><tbody>';

/**cabecera para lista de agregados */
var titleA = ['Placa','Cedula','Nombre y Apellido','Sector','Ente','Hora','Telefono','Cantidad (L)','-'];
var theadA = '<table class="table table-bordered table-striped mb-none table-condensed" id="tb-list-sel"><thead><tr>';
let tamA = titleA.length;
for(let x = 0 ; x < tamA; x++){
    theadA += '<th>'+titleA[x]+'</th>';
}
theadA += '</tr></thead><tbody>';

/**cabecera para lista de de grupos */
var titleG = ['Sector','Ente','Gremio','Total De Unidades','Unidades Activas','Unidades Inactivas','Cant. Socios','-'];
var theadG = '<table class="table table-bordered table-striped mb-none table-condensed" id="tb-list-grupo"><thead><tr>';
let tamG = titleG.length;
for(let x = 0 ; x < tamG; x++){
    theadG += '<th>'+titleG[x]+'</th>';
}
theadG += '</tr></thead><tbody>';


function listar_unidades(cod){
    let te = $("#tipo_ente").val();
    if(te === '') {toastr.warning('Seleccione un tipo de ente');return;}
    loaderOn();
    $("#cont_tabla_por_seleccionar").hide();
    $.getJSON('./operaciones.php',{
        action: 'filtrar_vehi_x_ente',
        edo:$("#estado").val(),
        mun:$("#municipio").val(),
        cod:cod
    }, function(data){
        if(data.msg){
            let tam = data.r.length;	
            let tab=theadLu;
            let accion = '';
            for(let x = 0 ; x < tam; x++){
                if(data.r[x].estatus_gasolina == 0){accion='<td><a data-toggle="tooltip" title="Agregar vehiculo a la lista." class="btn btn-sm btn-default" href="javaScript:void(0)" onclick="add_vehi(\''+data.r[x].placa+'\')" role="button"><i class="text-success fa   fa-plus-circle" aria-hidden="true"></a></td>'}
                else{accion='<td><a data-toggle="tooltip" title="Unidad agregada a la lista." class="btn btn-sm btn-default" href="javaScript:void(0)" role="button"><i class="text-warning fa fa-minus-circle" aria-hidden="true"></a></td>';}
                tab += '<tr><td>'+data.r[x].cedu+'</td><td>'+data.r[x].nombre_completo+'</td><td>'+data.r[x].placa+'</td><td>'+data.r[x].tipo_ruta+'</td><td>'+data.r[x].nombre_linea+'</td><td>'+data.r[x].historico_gasolina+'</td><td>'+data.r[x].ultima_fecha+'</td>'+accion+'</tr>';
            }
            tab += tfoot;
            $("#cont_tabla_por_seleccionar").html(tab);
            $("#tb-list-uni").DataTable({"order":[]});
            $("#sec-grupo").show();
            $("#sec-ente").hide();
            $("#cod").val(cod);
            $(".loader").hide();
            $("#cont_tabla_por_seleccionar").show();
            loaderOff();
        }else{
            toastr.warning('No hay datos disponibles');
            $("#cont_tabla_por_seleccionar").html('');
            $("#tb-list-uni").DataTable({"order":[]});
            $("#sec-grupo").hide();
            $("#sec-ente").show();
            $("#cod").val('');
            $(".loader").hide();
            $("#cont_tabla_por_seleccionar").show();
            loaderOff();
        }
        loaderOff();
    })
}

function listar_unidades_sel(){
    loaderOn();
    $.getJSON('./operaciones.php',{
        action: 'listar_unidades_seleccionadas',
        id_planificacion:$("#id_planificacion").val(),
    }, function(data){
        if(data.msg){
            let tam = data.r.length;	
            let tab=theadA;
            let accion = '';
            for(let x = 0 ; x < tam; x++){
                accion = '<td><a data-toggle="tooltip" title="Agregar vehiculo a la lista." class="btn btn-sm btn-default" href="javaScript:void(0)" onclick="del_vehi('+data.r[x].id+',\''+data.r[x].placa+'\','+data.r[x].cantidad+')" role="button"><i class="text-danger fa fa-times-circle" aria-hidden="true"></a></td>';
                tab += '<tr><td>'+data.r[x].placa+'</td><td>'+data.r[x].cedula+'</td><td>'+data.r[x].nombres+'</td><td>'+data.r[x].tipo_ruta+'</td><td>'+data.r[x].ente+'</td><td>'+data.r[x].hora+'</td><td>'+data.r[x].telefono+'</td><td>'+data.r[x].cantidad+'</td>'+accion+'</tr>';
            }
            tab += tfoot;
            $("#cont_tabla_seleccion").html(tab);
            $("#tb-list-sel").DataTable({"order":[]});
            loaderOff();
        }else{
            toastr.warning('No hay datos disponibles');
            $("#cont_tabla_seleccion").html('');
            $("#tb-list-sel").DataTable({"order":[]});
            loaderOff();
        }
        loaderOff();
    })
}

function del_vehi(key,placa,cantidad){
    var opcion = confirm("desea eliminar de la lista esta unidad?");
    if(opcion){
        loaderOn();
        $.ajax({
			url: './operaciones.php',
			type: 'POST',
			dataType: 'JSON',
			data: {
                action:'eliminar_unidad_lista',
                placa:placa,
                key:key,
                id_planificacion:$("#id_planificacion").val(),
                cantidad:cantidad
            },
		})
		.done(function(data) {
            if(data.msg){
                toastr.success(data.msj);
                let cant = parseInt($("#cant_asignada").val())-parseInt(cantidad);
                $("#cant_asignada").val(cant);
                if($("#cod").val()==''){listar_unidades(data.cod);}
                else{listar_unidades($("#cod").val());}
                listar_unidades_sel();
                loaderOff();
            }else{
                toastr.warning(data.msj);
                loaderOff();
            }
            loaderOff();
        })
    }
}

function add_vehi(placa){
    let candef = $("#cant_default").val();
    var can;
    if(candef == ''){can = prompt("Ingrese la cantidad de litros asignada");}else{can=candef;} 
    if(isNaN(can)){toastr.warning('Debe ingresar la cantidad en numeros');return;}
    if(can == '' || can == null){toastr.warning('Debe agregar una cantidad');return;}
    if($("#hora").val()==''){toastr.warning('Debe asignarle una hora.');return;}
    let can_asi = parseInt($("#cant_asignada").val()) + parseInt(can);
    if(can_asi > $("#cant_disponible").val()){toastr.warning('Excede la cantidad disponible de listros de gasolina');return;}
    if($("#id_planificacion").val()==''){toastr.warning('No esta aperturada una planificacion');return;}
    loaderOn();
    $.ajax({
			url: './operaciones.php',
			type: 'POST',
			dataType: 'JSON',
			data: {
                action:'agregar_vehi_lista_plan',
                placa:placa,
                id_planificacion:$("#id_planificacion").val(),
                cantidad_asignada:can,
                hora:$("#hora").val(),
                cantidad:can_asi
            },
		})
		.done(function(data) {
            if(data.msg){
                toastr.success(data.msj);
                $("#cant_asignada").val(can_asi);
                listar_unidades($("#cod").val());
                listar_unidades_sel();
                loaderOff();
            }else{
                toastr.warning(data.msj);
                loaderOff();
            }
            loaderOff();
        })
}

function run_tooltip(){
    $('[data-toggle="tooltip"]').tooltip(); 
}

function show_list(key){
    if(key == '')toastr.warning('Error, no key disponible');
    $("#modal-listagas").modal('show');
    loaderOn();
    $.getJSON('./operaciones.php',{
        action: 'traer_esp_gasolineras',
        key:key,
        estado:$("#estado").val(),
        municipio:$("#municipio").val()
    }, function(data){
        if(data.msg){
            let tam = data.r.length;	
            let tab= thead;
            for(let x = 0 ; x < tam; x++){
                tab += '<tr><td>'+data.r[x].referencia+'</td><td>'+data.r[x].nombre+'</td><td>'+data.r[x].telefono+'</td><td>'+data.r[x].nombre_gas+'</td><td>'+data.r[x].cantidad+'</td><td><span class="badge badge-success">'+data.r[x].disponible+'</span></td><td>'+data.r[x].comprometida+'</td><td><a data-toggle="tooltip" title="Seleccionar." class="btn btn-sm btn-default" href="javaScript:void(0)" onclick="add_gasolinera('+data.r[x].id+','+data.r[x].id_almacen+','+data.r[x].disponible+','+data.r[x].telefono+',\''+data.r[x].nombre+'\',\''+data.r[x].nombre_gas+'\','+data.r[x].id_tipogasolina+')" role="button"><i class="text-success fa  fa-check-square" aria-hidden="true"></a></td></tr>';
            }
            tab += tfoot;
            $("#cont-list-gasol").html(tab);
            $("#tb-gas").DataTable({"order": []});
            loaderOff();
        }else{
            toastr.warning('No hay datos disponibles');
            //$("#tb-gas").destroy();
            $("#cont-list-gasol").html('');
            $("#tb-gas").DataTable({"order": []});
            loaderOff();
        }
        loaderOff();
    })
}

function add_gasolinera(id,id_almacen,disponible,telefono,nombre,tipo,id_tipogasolina){
    if(disponible == 0){
        $(".ver").html('');
        $(".propsgas").val('');
        toastr.warning('Esta gasolinera no tiene disponibilidad, porfavor intente su planificación con otra gasolinera.');
        return;
    }
    $("#id_gasolinera").val(id);
    $("#id_almacen").val(id_almacen);
    $("#tipo_gasolina").val(id_tipogasolina);
    $("#litros_disponibles").val(disponible);
    $("#ver_nombre").html(nombre);
    $("#ver_tipo").html(tipo);
    $("#ver_disponible").html(disponible);
    $("#ver_telefono").html(telefono);
    $("#modal-listagas").modal('hide');
    $("#cant_disponible").val(disponible);
}

$("#aperturar_planificacion").click(function(){
        if(!validacion_apertura())return;
        loaderOn()
        $.ajax({
			url: './operaciones.php',
			type: 'POST',
			dataType: 'JSON',
			data: $('#form_reg_planificacion').serialize(),
		})
		.done(function(data) {
            if(data.msg){
                toastr.success(data.msj);
                $("#aperturar_planificacion").hide();
                $("#cerrar_planificacion").show();
                $("#guardar_planificacion").show();
                $("#section-lista").show();
                $("#btns-gas").hide();
                $("#id_planificacion").val(data.id);
                $( "#fecha" ).prop( "disabled", true );
                $( "#codigo" ).prop( "disabled", true );
                loaderOff();
            }else{
                toastr.warning(data.msj);
                loaderOff();
            }
            loaderOff();
        })
    });

    function validacion_apertura(){
        if($("#id_gasolinera").val() == ''){toastr.warning('Error no ha seleccionado una gasolinera');return false;}
        if($("#fecha").val() == ''){toastr.warning('Error no ha seleccionado una fecha para la planificacion');return false;}
        return true;
    }

    $("#cerrar_planificacion").click(function(){
        var opcion = confirm("Seguro quiere cerrar la planificación?");
        if(opcion){
            loaderOn();
        $.ajax({
			url: './operaciones.php',
			type: 'POST',
			dataType: 'JSON',
			data: {
                action:'cerrar_planificacion',
                id_planificacion:$("#id_planificacion").val()
            },
		})
		.done(function(data) {
            if(data.msg){
                toastr.success(data.msj);
                $("#aperturar_planificacion").show();
                $("#modificar_planificacion").hide();
                $("#guardar_planificacion").hide();
                $("#cancelar_planificacion").hide();
                $("#btns-gas").show();
                $("#cerrar_planificacion").hide();
                $("#section-lista").hide();
                $("#ver_telefono").html('');
                $("#ver_tipo").html('');
                $("#ver_nombre").html('');
                $("#ver_disponible").html('');
                $( "#fecha" ).prop( "disabled", false );
                $( "#codigo" ).prop( "disabled", false );
                $("#cont_tabla_seleccion").html('');
                $('#form_reg_planificacion')[0].reset();
                $('#form_props_lista')[0].reset();
                loaderOff();
            }else{
                toastr.warning(data.msj);
                loaderOff();
            }
            loaderOff();
        })
        }
    });

    function mostrar_entes_grupos(){
        loaderOn();
        $.getJSON('./operaciones.php',{
        action: 'mostrar_entes_grupos'
        }, function(data){
            if(data.msg){
                let tam = data.r.length;	
                let tab= theadG;
                for(let x = 0 ; x < tam; x++){
                    tab += '<tr><td>'+data.r[x].tipo_ruta+'</td><td>'+data.r[x].nombre_linea+'</td><td>'+data.r[x].gremio+'</td><td>'+data.r[x].total_unidades+'</td><td>'+data.r[x].tuniact+'</td><td>'+data.r[x].tunides+'</td><td>'+data.r[x].cant_socios+'</td><td><a data-toggle="tooltip" title="Seleccionar." class="btn btn-sm btn-default" href="javaScript:void(0)" onclick="listar_unidades(\''+data.r[x].usuario+'\')" role="button"><i class="text-info fa   fa-search" aria-hidden="true"></a></td></tr>';
                }
                tab += tfoot;
                $("#cont_tabla_grupo").html(tab);
                $("#tb-list-grupo").DataTable({"order": []});
                loaderOff();
            }else{
                toastr.warning('No hay datos disponibles');
                //$("#tb-gas").destroy();
                $("#cont_tabla_grupo").html('');
                $("#tb-list-grupo").DataTable({"order": []});
                loaderOff();
            }
            loaderOff();
        })
        loaderOff();
    }

    function load_modificar(){
        let key = $("#modificar_plan").val();
        if(key != 0){
            loaderOn();
            $.getJSON('./operaciones.php',{
            action: 'traer_planificacion',
            key:key
            }, function(data){
                if(data.msg){
                    toastr.success(data.msj);
                    $("#fecha").val(data.r[0].fecha);
                    $("#codigo").val(data.r[0].codigo);
                    $("#id_gasolinera").val(data.r[0].id_gasolinera);
                    $("#id_almacen").val(data.r[0].id_almacen);
                    $("#tipo_gasolina").val(data.r[0].tipo_gasolina);
                    $("#litros_disponibles").val(data.r[0].litros_disponibles);
                    $("#ver_nombre").html(data.r[0].nombre);
                    $("#ver_tipo").html(data.r[0].nombre_tipo);
                    $("#ver_disponible").html(data.r[0].litros_disponibles);
                    $("#ver_telefono").html(data.r[0].telefono);
                    $("#id_planificacion").val(data.r[0].id);
                    $("#cant_disponible").val(data.r[0].litros_disponibles);
                    $("#cant_asignada").val(data.r[0].litros_asignados);
                    $("#aperturar_planificacion").hide();
                    $("#cerrar_planificacion").show();
                    $("#modificar_planificacion").show();
                    $("#cancelar_planificacion").show();
                    $("#section-lista").show();
                    $("#btns-gas").hide();
                    listar_unidades_sel();
                    loaderOff();
                }else{
                    toastr.warning(data.msj);
                    loaderOff();
                }
                loaderOff();
            })
        }
    }

    $("#modificar_planificacion").click(function(){
        if(!validacion_apertura())return;
        loaderOn();
        $.ajax({
			url: './operaciones.php',
			type: 'POST',
			dataType: 'JSON',
			data: {
                action:'modificar_planificacion',
                fecha:$("#fecha").val(),
                codigo:$("#codigo").val(),
                id:$("#id_planificacion").val()
            },
		})
		.done(function(data) {
            if(data.msg){
                toastr.success(data.msj);
                clean_all();
                loaderOff();
            }else{
                toastr.warning(data.msj);
                loaderOff();
            }
            loaderOff();
        })
    })

    $("#guardar_planificacion").click(function(){
        clean_all();
        let enlace = '<?php echo $_SESSION['base_url1'].'app/municipio/combustible/lista_planificaciones.php';?>';
        $(location).attr('href',enlace);
    });
    $("#cancelar_planificacion").click(function(){
        clean_all();
        let enlace = '<?php echo $_SESSION['base_url1'].'app/municipio/combustible/lista_planificaciones.php';?>';
        $(location).attr('href',enlace);
    });

    function clean_all(){
        $("#aperturar_planificacion").show();
        $("#btns-gas").show();
        $("#cerrar_planificacion").hide();
        $("#modificar_planificacion").hide();
        $("#cancelar_planificacion").hide();
        $("#section-lista").hide();
        $("#ver_telefono").html('');
        $("#ver_tipo").html('');
        $("#ver_nombre").html('');
        $("#ver_disponible").html('');
        $( "#fecha" ).prop( "disabled", false );
        $( "#hora" ).prop( "disabled", false );
        $( "#codigo" ).prop( "disabled", false );
        $("#cont_tabla_seleccion").html('');
        $('#form_reg_planificacion')[0].reset();
        $('#form_props_lista')[0].reset();
    }
    
</script>