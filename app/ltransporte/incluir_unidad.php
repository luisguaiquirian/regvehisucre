<?
	if(!isset($_SESSION))
  	{
    	session_start();
  	}
	include_once $_SESSION['base_url'].'partials/header.php';

	$register = null;

	$options_voc = "<option></option>";
	$options_fuente = "<option></option>";
	$options_sex = "";
	$options_jefe = "";
	$options_carnet = "";
    $options_pico = "";

if(isset($_GET['agregar']))
	{
/*        $system->table = "rutas";
        $system->where = "estado =$_SESSION[edo] AND municipio =$_SESSION[mun] AND rutas.cod_linea=$_SESSION[user]";
        $rut = $system->count();
        if($rut < 0)
        {
            header('location: ../index.php');
        }*/
    
    // si existe el where de modificar buscamos el registro
		$system->table = "users";
		$regist = $system->find(base64_decode($_GET['agregar']));
    
	
	}

    if(isset($_GET['modificar_unidad']))
	{
		// si existe el where de modificar buscamos el registrp
		$system->table = "unidades";

		$register = $system->find(base64_decode($_GET['modificar_unidad']));
		
        $system->table = "users";
		$regist = $system->find(base64_decode($_GET['id_usuario']));		
	}
/*        $system->table = "rutas";
        $system->where = "estado =$_SESSION[edo] AND municipio =$_SESSION[mun] AND rutas.cod_linea=$_SESSION[user]";
        $rut = $system->count();
        if($rut == 0)
        {
            			header('location: ../index.php');
        }*/
    $pico = ['','0','1','2','3','4','5','6','7','8','9'];
	foreach ($pico as $row) 
	{
		// llenado del combo de parroquias
		$selected = $register && $register->pico === $row ? 'selected=""' : '';

		$options_pico .= "<option value='{$row}' {$selected}>{$row}</option>";
	}
?>
	
	<section class="panel">
		<header class="panel-heading">
			<div class="panel-actions">
				<a href="#" class="fa fa-caret-down"></a>
				<a href="#" class="fa fa-times"></a>
			</div>
	
            <h4 class="panel-title text-center">Datos del Vehículo</h4>
		</header>
		<div class="panel-body">
			<form name="form_registrar"  id="form_registrar" action="./operaciones.php" class="form-horizontal" method="POST">
		
				<input type="hidden" name="id_modificar" value="<?= $register ? $register->id : '' ?>">
				<input id="estado" type="hidden" name="estado" value="<?= $_SESSION['edo'] ?>">
				<input id="municipio" type="hidden" name="municipio" value="<?= $_SESSION['mun'] ?>">
				<input id="parroquia" type="hidden" name="parroquia" value="<?= $regist->parroquia ?>">
				<input id="cod_linea" type="hidden" name="cod_linea" value="<?= $_SESSION['cod_linea'] ?>">
				<input id="cod_afiliado" type="hidden" name="cod_afiliado" value="<?= $regist->usuario ?>">
				<input type="hidden" id="action" name="action" value="<?= $register ? 'modificar_unidad' : 'grabar_unidad' ?>">

				<fieldset>
					<div class="form-group">            
                       <label class="col-md-2 col-sm-2 control-label" for="placa">Placa:</label>
                      <div class="col-md-2">                     
                        <input class="form-control" id="placa" placeholder="Placa del Vehículo" minlength="6" maxlength="7" name="placa" onKeyUp="this.value=this.value.toUpperCase();" onkeypress="return valida2(event)" value="<?= $register ? $register->placa : '' ?>">
                      </div>
 						<label for="pico" class="control-label col-md-1 col-sm-1">Pico:</label>
                   <div class="col-md-1">                     
                        <select class="form-control" data-tool="tooltip" title="Primer número de derecha a izquierda de la placa del vehículo" name="pico" id="pico" required="">
                            <?=$options_pico ?>
                        </select>
                      </div>  
						<label for="tipo_unidad" class="control-label col-md-2 col-sm-2">Tipo de Unidad:</label>
						<div class="col-md-4 col-sm-4">
					<select name="tipo_unidad" id="tipo_unidad" required="" class="form-control">
						<option value=""></option>
						<?
							$system->sql = "SELECT * from tipo_unidad";
							foreach ($system->sql() as $rs) 
							{

								if($register->tipo_unidad == $rs->id)
								{

									echo '<option value="'.$rs->id.'" selected>'.$rs->tipo_unidad.'</option>';	
								}
								else
								{
									echo '<option value="'.$rs->id.'">'.$rs->tipo_unidad.'</option>';	
								}

							}
						?>
					</select>
						</div>                                        
                    </div>
					<div class="form-group">              
 						<label for="marca" class="control-label col-md-2 col-sm-2">Marca:</label>
						<div class="col-md-4 col-sm-4">
					<select name="marca" id="marca" required="" class="form-control">
						<option value=""></option>
						<?
							$system->sql = "SELECT * from marcas_vehiculos";
							foreach ($system->sql() as $rs) 
							{

								if($register->marca == $rs->id)
								{

									echo '<option value="'.$rs->id.'" selected>'.$rs->marca.'</option>';	
								}
								else
								{
									echo '<option value="'.$rs->id.'">'.$rs->marca.'</option>';	
								}

							}
						?>
					</select>
						</div>                       
 						<label for="modelo" class="control-label col-md-2 col-sm-2">Modelo:</label>
						<div class="col-md-4 col-sm-4">
					<select name="modelo" id="modelo" required="" class="form-control">
						<option value=""></option>
						<?
							$system->sql = "SELECT * from modelos_vehiculos";
							foreach ($system->sql() as $rs) 
							{

								if($register->modelo == $rs->id)
								{

									echo '<option value="'.$rs->id.'" selected>'.$rs->modelo.'</option>';	
								}
								else
								{
									echo '<option value="'.$rs->id.'">'.$rs->modelo.'</option>';	
								}

							}
						?>
					</select>
						</div>                       
                    </div>    
 					<div class="form-group">
                      <label class="col-md-2 col-sm-2 control-label" for="ano">Año:</label>
                      <div class="col-md-4">                     
                        <input class="form-control" type="text" id="ano" placeholder="Año de fabricación del Vehículo" name="ano" onkeypress="return valida(event)" value="<?= $register ? $register->ano : '' ?>">
                      </div>
                      <label class="col-md-2 col-sm-2 control-label" for="cap">Capacidad:</label>
                      <div class="col-md-4">                     
                        <input class="form-control" type="text" id="cap" placeholder="Cantidad de Puestos" maxlength="3" name="cap" onkeypress="return valida(event)" value="<?= $register ? $register->cap : '' ?>">
                      </div>   
                   </div> 					
 					<div class="form-group">
                      <label class="col-md-2 col-sm-2 control-label" for="color">Color:</label>
                      <div class="col-md-4">                     
                        <input class="form-control" onKeyUp="this.value=this.value.toUpperCase();" type="text" id="color" placeholder="Color del Vehículo" name="color" value="<?= $register ? $register->color : '' ?>">
                      </div>
<!--                      <label class="col-md-2 col-sm-2 control-label" for="foto">Foto:</label>
                      <div class="col-md-4">                     
                        <input class="form-control" type="file" name="foto" required>
                      </div> -->
 						<label for="ruta" class="control-label col-md-2 col-sm-2">Ruta:</label>
						<div class="col-md-4 col-sm-4">
			    		<select name="ruta" id="ruta" required="" class="form-control">
						<option value=""></option>
						<?
							$system->sql = "SELECT * from rutas where estado =".$_SESSION['edo']." AND municipio =".$_SESSION['mun'];
							foreach ($system->sql() as $rs) 
							{

								if($register->ruta == $rs->id)
								{

									echo '<option value="'.$rs->id.'" selected>'.$rs->ruta.'</option>';	
								}
								else
								{
									echo '<option value="'.$rs->id.'">'.$rs->ruta.'</option>';	
								}

							}
						?>
					    </select>
						</div> 
                      </div>					
                     <div class="form-group">
 						<label for="tipo_lub" class="control-label col-md-2 col-sm-2">Tipo de Lubricante:</label>
						<div class="col-md-4 col-sm-4">
					<select name="tipo_lub" id="tipo_lub" required="" class="form-control">
						<option value=""></option>
						<?
							$system->sql = "SELECT * from lubricantes";
							foreach ($system->sql() as $rs) 
							{

								if($register->tipo_lub == $rs->id)
								{

									echo '<option value="'.$rs->id.'" selected>'.$rs->lubricante.'</option>';	
								}
								else
								{
									echo '<option value="'.$rs->id.'">'.$rs->lubricante.'</option>';	
								}

							}
						?>
					</select>
						</div>
                      <label class="col-md-2 col-sm-2 control-label" for="cant_lubri">Cantidad de Lubricante:</label>
                      <div class="col-md-4">                     
                        <input class="form-control" type="text" id="cant_lubri" placeholder="Litros de Lubricante que usa" maxlength="12" name="cant_lubri" onkeypress="return valida(event)" value="<?= $register ? $register->cant_lubri : '' ?>">
                      </div> 
                   </div>                      
                   <div class="form-group">
                      <label class="col-md-2 col-sm-2 control-label" for="num_neu">Número de neumático:</label>
                      <div class="col-md-4">                     
					<select name="num_neu" id="num_neu" required="" class="form-control">
						<option value=""></option>
						<?
							$system->sql = "SELECT * from cauchos";
							foreach ($system->sql() as $rs) 
							{

								if($register->num_neu == $rs->id)
								{

									echo '<option value="'.$rs->id.'" selected>'.$rs->neumatico.'</option>';	
								}
								else
								{
									echo '<option value="'.$rs->id.'">'.$rs->neumatico.'</option>';	
								}

							}
						?>
					</select>
                      </div>
                      <label class="col-md-2 col-sm-2 control-label" for="cant_neu">Cantidad de Neumáticos:</label>
                      <div class="col-md-4">                     
                        <input class="form-control" type="text" id="cant_neu" placeholder="Total de Neumáticos que usa la unidad" maxlength="2" name="cant_neu" onkeypress="return valida(event)" value="<?= $register ? $register->cant_neu : '' ?>">
                      </div> 
                   </div> 
                     <div class="form-group">
                      <label class="col-md-2 col-sm-2 control-label" for="acumulador">Acumulador:</label>
						<div class="col-md-4 col-sm-4">
					<select name="acumulador" id="acumulador" required="" class="form-control">
						<option value=""></option>
						<?
							$system->sql = "SELECT * from acumuladores";
							foreach ($system->sql() as $rs) 
							{

								if($register->acumulador == $rs->id)
								{

									echo '<option value="'.$rs->id.'" selected>'.$rs->acumulador.'</option>';	
								}
								else
								{
									echo '<option value="'.$rs->id.'">'.$rs->acumulador.'</option>';	
								}

							}
						?>
					</select>
						</div> 
                      <label class="col-md-2 control-label" for="radios">¿Se encuentra operativa?:</label>
                      <div class="col-md-4"> 
                        <label class="radio-inline" for="radios-0">
                          <input type="radio" name="activo" id="radios-0" value="1" required="required" <? if($register){ if($register->activo == 1){ echo 'checked'; }} ?>>
                          Si
                        </label> 
                        <label class="radio-inline" for="radios-1">
                          <input type="radio" name="activo" id="radios-1" value="0" required="required" <? if($register){ if($register->activo == 0){ echo 'checked'; }} ?>>
                          No
                        </label>
                      </div>
                   </div>                    
                   <div class="form-group">                 
                     <label class="col-md-2 col-sm-2 control-label" for="obser">Observaciones:</label>
                      <div class="col-md-10">                     
                        <textarea class="form-control" id="obser" placeholder="Observaciones" name="obser" onKeyUp="this.value=this.value.toUpperCase();"><?= $register ? $register->obser : '' ?></textarea>
                      </div>
                   </div>                   
                   <div class="form-group">
						<div class="col-md-4 col-sm-4 col-sm-offset-3 col-md-offset-3">
							<button id="submit" type="submit" class="btn btn-danger btn-block">Guardar&nbsp;<i class="fa fa-send"></i></button>
						</div>
						<div class="col-md-4 col-sm-4">
							<button type="reset" class="btn btn-info btn-block">Limpiar&nbsp;<i class="fa fa-send"></i></button>
						</div>
					</div>
				</fieldset>
			</form>
		</div>
	</section>
<?
	include_once $_SESSION['base_url'].'partials/footer.php';
?>
<script>
$(function(){

    $("#marca").select2();
    $("#modelo").select2();
    $("#ruta").select2();
    $("#num_neu").select2();
    
    
    $("#cedula").blur(function(){
        
      var usu = +$("#estado").val()+$("#municipio").val()+$("#cedula").val();
        $("#usuario").val(usu);      
        
    })

    
    $("#placa").blur(function(){
        
			var placa = $(this).val()
        $.getJSON('./operaciones.php',{placa: placa, action: 'buscar_placa'}, function(data)
			{	
            if(data[0].count > 0)
                {

                toastr.error('Vehículo registrado parroquia '+data[0].parr+'<br>'+data[0].nom+'<br>'+data[0].ced+'<br>'+data[0].ent,'Error!')

                }
			
            })
		})
     
    $("#placa").blur(function(){
        

            var nplaca = document.getElementById("placa").value;
            if (nplaca.length < 6 || /^\s+$/.test(placa)) {
                toastr.warning('La placa debe tener de 6 á 7 dígitos.', 'Verifique!')
                return false;		
            }			
		})
    
     $("#pico").blur(function(){
        

            var npico = document.getElementById("pico").value;
            if (npico.length == 0 || /^\s+$/.test(pico)) {
                toastr.warning('Escoja el pico de la placa.', 'Verifique!')
                return false;		
            }			
		})
    
 		$("#marca").change(function(event) {
			
			$("#modelo").empty()
			var marca = $(this).val()
            datos = {
					m: marca,
					action : 'modelo',
				}
			$.getJSON('./operaciones.php',datos, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.id+'">'+i.modelo+'</option>'
				})

				$("#modelo").html(filas)
			})
		});    
    
    $('#form_registrar').submit(function(e) {
        $("#submit").prop('disabled',true)
		e.preventDefault()
            var pico = document.getElementById("pico").value;
            if (pico.length == 0 || /^\s+$/.test(pico)) {
                toastr.error('Escoja el pico de la placa', 'Error!')
                return false;		
            };
            var nplaca = document.getElementById("placa").value;
            if (nplaca.length < 6 || /^\s+$/.test(placa)) {
                toastr.warning('La placa debe tener de 6 á 7 dígitos.', 'Verifique!')
                return false;		
            }
		$.ajax({
			url: './operaciones.php',
			type: 'POST',
			dataType: 'JSON',
			data: $(this).serialize(),
		})
		.done(function(data) {
			if(data.r)
			{
				let action = $('#action').val()

				if(action === "grabar_unidad")
				{
					$('#form_registrar')[0].reset()
	                //$('#fields_ocultos').hide()
	                //toastr.success('Vehículo guardado con éxito!', 'Éxito!')					
                    window.location.replace('./vista.php')        
				}
				if(action === "modificar_unidad")
				{
	                //toastr.success('Decreto guardado con éxito!', 'Éxito!')					
                    window.location.replace('./vista_unidades.php')        
				}
	                
			}
			else
			{    
                $('#form_registrar')[0].reset()
                toastr.error('La unidad ya se encuentra registrada', 'Error!')
                        $("#submit").prop('disabled',false)

			}
		})
		
	})
    
    });
</script>
