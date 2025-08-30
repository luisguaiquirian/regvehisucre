<?php
    if(!isset($_SESSION)){session_start();}

    include_once $_SESSION['base_url'].'partials/header.php';

    $register = null;
    if(isset($_GET['modificar'])){
        // si existe el where de modificar buscamos el registrp
        $system->table = "gasolineras";
        $register = $system->find(base64_decode($_GET['modificar']));
	}
?>
<section class="panel">
    <header class="panel-heading">
        <div class="panel-actions">
            <a href="#" class="fa fa-caret-down"></a>
            <a href="#" class="fa fa-times"></a>
        </div>

        <h2 class="panel-title">Gasolineras</h2>

        <p class="panel-subtitle">
            Administra las estacion de servicio de gasolina.
        </p>
    </header>
        <div class="panel-body">
            <form action="./operaciones.php" class="form-horizontal" id="form_reg_asolinera" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id_modificar" value="<?= $register ? $register->id : '' ?>">
				<input id="estado" type="hidden" name="estado" value="<?= $_SESSION['edo'] ?>">
				<input id="municipio" type="hidden" name="municipio" value="<?= $_SESSION['mun'] ?>">
				<input type="hidden" id="action" name="action" value="<?= $register ? 'modificar_gasolinera' : 'grabar_gasolinera' ?>">

                <fieldset>
                    <legend>Datos Principales:</legend>

                        <div class="form-group">
                            <div class="col-md-3 col-sm-6">
                                <label for="" class="control-label">Rif*</label>
                                <input name="referencia" id="referencia" onKeyUp="this.value=this.value.toUpperCase();"  type="text" class="form-control" value="<?= $register ? $register->referencia : '' ?>" >
                            </div>
                            <div class="col-md-5 col-sm-6">
                                <label for="" class="control-label">Nombre*</label>
                                <input name="nombre" id="nombre" onKeyUp="this.value=this.value.toUpperCase();" type="text" class="form-control"  value="<?= $register ? $register->nombre : '' ?>">
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <label for="" class="control-label">Telefono*</label>
                                <input name="telefono" id="telefono" type="tel" class="form-control"  value="<?= $register ? $register->telefono : '' ?>">
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <label for="" class="control-label">Parroquia*</label>
                                <select class="form-control" name="parroquia" id="parroquia">
                                    <option value="">Selecciona la parroquia</option>
                                    <?php 
                                            $system->sql="SELECT * FROM parroquias WHERE id_estado=".$_SESSION['edo']." AND id_municipio =".$_SESSION['mun']." order by (parroquia) ASC";  
                                            foreach ($system->sql() as $rs){

                                                if($register->parroquia == $rs->id_parroquia)
                                                {

                                                    echo '<option value="'.$rs->id_parroquia.'" selected>'.$rs->parroquia.'</option>';	
                                                }
                                                else
                                                {
                                                    echo '<option value="'.$rs->id_parroquia.'">'.$rs->parroquia.'</option>';	
                                                }

                                                
                                            }
                                        ?>
                                </select> 
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12 col-sm-6">
                                <label for="" class="control-label">Dirección*</label>
                                <input name="direccion" id="direccion" onKeyUp="this.value=this.value.toUpperCase();" type="text" class="form-control"  value="<?= $register ? $register->direccion : '' ?>">
                            </div>

                        </div>


                    </br><legend>Encargado:</legend>

                        <div class="form-group">
                            <div class="col-md-2 col-sm-12">
                                <label for="" class="control-label">Cedula*</label>
                                <input name="cedula_en" id="cedula_en" type="text" class="form-control"  value="<?= $register ? $register->cedula_en : '' ?>" >
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <label for="" class="control-label">Nombre*</label>
                                <input name="nombre_en" id="nombre_en" onKeyUp="this.value=this.value.toUpperCase();" type="text" class="form-control"  value="<?= $register ? $register->nombre_en : '' ?>">
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <label for="" class="control-label">Apellido*</label>
                                <input name="apellido_en" id="apellido_en" onKeyUp="this.value=this.value.toUpperCase();" type="text" class="form-control"  value="<?= $register ? $register->apellido_en : '' ?>">
                            </div>
                            <div class="col-sm-12 col-md-2">
                                <label for="" class="control-label">Telefono Movil*</label>
                                <input name="movil_en" id="movil_en" type="tel" class="form-control" value="<?= $register ? $register->movil_en : '' ?>">
                            </div>
                        </div>

                        </br><legend>Combustible:</legend>
                        <p>Ingrese la cantidad de Litro inicial para cada tipo que posea esta gasolinera. Si lo dejas en blanco automaticamente el valor cera cero (0)</p>

                        <div class="form-group">
                            <div class="col-md-4 col-sm-6">
                                <label for="" class="control-label">91</label>
                                <input name="g91" id="g91" type="number" class="form-control"  value="" <?= $register ? 'readonly' : ''   ?> >
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <label for="" class="control-label">95</label>
                                <input name="g95" id="g95" type="number" class="form-control"  value="" <?= $register ? 'readonly' : ''   ?> >
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <label for="" class="control-label">Diesel</label>
                                <input name="gdiesel" id="gdiesel" type="number" class="form-control"  value="" <?= $register ? 'readonly' : ''   ?> >
                            </div>
                        </div>

                </fieldset>
            </form>
        </div>
        <footer class="panel-footer">
            <button type="button" id="submit_gasolinera" class="btn btn-primary">Guardar</button>
        </footer>
</section>

<?
	include_once $_SESSION['base_url'].'partials/footer.php';
?>

<script>
const title = ['Rif','Nombre','Telefono','Tipo de Gasolina','Cantidad','Disponible','Comprometida','-'];
var thead = '<table class="table table-bordered table-striped mb-none table-condensed" id="tb-gas"><thead><tr>';
let tam = title.length;
for(let x = 0 ; x < tam; x++){
    thead += '<th>'+title[x]+'</th>';
}
thead += '</tr></thead><tbody>';
const tfoot = '</tbody></table>'

$(document).ready(function(){
    //$("#tb-gas").DataTable({"order": []});
    cargar_gasolineras();
});

function cargar_gasolineras(){
    $.getJSON('./operaciones.php',{
        action: 'listar_gasolineras',
    }, function(data){
        if(data.msg){
            let tam = data.r.length;	
            let tab= thead;
            for(let x = 0 ; x < tam; x++){
                tab += '<tr><td>'+data.r[x].referencia+'</td><td>'+data.r[x].nombre+'</td><td>'+data.r[x].telefono+'</td><td>'+data.r[x].nombre_gas+'</td><td>'+data.r[x].cantidad+'</td><td>'+data.r[x].disponible+'</td><td>'+data.r[x].comprometida+'</td><td><a data-toggle="tooltip" title="Editar." class="btn btn-sm btn-default" href="javaScript:void(0)" onclick="edit_gasolinera('+data.r[x].id+')" role="button"><i class="text-success fa   fa-plus-circle" aria-hidden="true"></a></td></tr>';
            }
            tab += tfoot;
            $("#cont_tabla_gasolineras").html(tab);
            $("#tb-gas").DataTable({"order": []});
        }else{
            toastr.warning('No hay datos disponibles');
            //$("#tb-gas").destroy();
            $("#cont_tabla_gasolineras").html('');
            $("#tb-gas").DataTable({"order": []});
        }
    })
}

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
                if($("#modificar_gasolinera").val() == 'modificar_gasolinera'){$('#form_reg_asolinera')[0].reset();};
            }else{
                $('#form_reg_asolinera')[0].reset();
                toastr.warning(data.msj);
            }
        })
    });

    function validacion(){
        let ref = $("#referencia").val();
        let nom = $("#nombre").val();
        let parr = $("#parroquia").val();
        let dir = $("#direccion").val();
        if( ref == null || ref.length == 0 || /^\s+$/.test(ref) ) {toastr.warning('ingrese una referencia');return false;}
        if( ref == null || ref.length == 0 || /^\s+$/.test(ref) ) {toastr.warning('ingrese un nombre');return false;}
        if( ref == null || ref.length == 0 || /^\s+$/.test(ref) ) {toastr.warning('ingrese una parroquia');return false;}
        if( ref == null || ref.length == 0 || /^\s+$/.test(ref) ) {toastr.warning('ingrese una direccion');return false;}
        return true;
    }
</script>