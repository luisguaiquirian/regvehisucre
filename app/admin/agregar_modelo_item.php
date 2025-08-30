<?
 if(!isset($_SESSION)){session_start();}
 include_once $_SESSION['base_url'].'partials/header.php';

if (!isset($_GET['ti']) && !isset($_GET['nt'])):
  echo '<strong>Algo salio mal...</strong>';
else:

 /*$register = null;

 $options_voc = "<option></option>";
 $options_fuente = "<option></option>";
 $options_sex = "";
 $options_jefe = "";
 $options_carnet = "";*/

 if(isset($_GET['modificar'])){
   // si existe el where de modificar buscamos el registrp
   /*$system->table = "marcas vehiculos";
   $register = $system->find(base64_decode($_GET['modificar']));*/
 }
?>

<section class="panel">
  <header class="panel-heading">
    <div class="panel-actions">
      <a href="#" class="fa fa-caret-down"></a>
			<a href="#" class="fa fa-times"></a>
		</div>
    <h4 class="panel-title text-center">Agregar modelos de <?php echo base64_decode($_GET['nt']);?></h4>
	</header>
	<div class="panel-body">
    <a class="btn btn-default" href="<?= $_SESSION['base_url1'].'app/admin/vista_modelos_items.php?key='.$_GET['ti'].'&name='.$_GET['nt'];?>" role="button">Ver Listado de los Modelos</a><br><br>

	   <form action="./operaciones.php" class="form-horizontal" id="form_registrar" method="POST">
       <input type="hidden" id="action" name="action" value="grabar_modelo_item">
       <input type="hidden" id="type_rubro" name="type_rubro" value="<?= base64_decode($_GET['ti']); ?>" />
       <fieldset>
         <div class="form-group">
           <label class="col-md-2 col-sm-2 control-label" for="nombre">Tipo Unidad:</label>
           <div class="col-md-10">
             <select class="form-control" id="type_unidad" name="type_unidad">
               <option value="">Selecciona el tipo de unidad</option>
               <?php
                 $system->sql="select * from tipos_automoviles";
                 foreach ($system->sql() as $rs){
                   echo '<option value="'.$rs->id.'">'.$rs->descripcion.'</option>';
                 }
               ?>
             </select>
           </div>
         </div>

         <div class="form-group">
           <label class="col-md-2 col-sm-2 control-label" for="nombre">Modelo:</label>
           <div class="col-md-10">
             <input class="form-control" id="modelo" placeholder="Modelo del Item" name="modelo" onKeyUp="this.value=this.value.toUpperCase();" value="">
           </div>
         </div>
         <div class="form-group">
						<div class="col-md-4 col-sm-4 col-sm-offset-3 col-md-offset-3">
							<button type="submit" class="btn btn-danger btn-block">Guardar&nbsp;<i class="fa fa-send"></i></button>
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
endif;
	include_once $_SESSION['base_url'].'partials/footer.php';
?>

<script>
  $(function(){
    $('#form_registrar').submit(function(e) {
      e.preventDefault()
      if($("#type_rubro").val()=='' || $("#modelo").val()=='' || $("#type_unidad").val()==''){
        toastr.error('Porfavor complete todos los campos.', 'Error!')
        return;
      }
      $.ajax({
			     url: './operaciones.php',
			     type: 'POST',
			     dataType: 'JSON',
			     data: $(this).serialize(),
      })
		  .done(function(data) {
        if(data.status == 400){
          toastr.error(data.msg, 'Error!');
        }
        if(data.status==200){
          $('#form_registrar')[0].reset();
          toastr.success(data.msg, 'Exito!');
        }



			    /* if(data.r){
				         let action = $('#action').val()

				if(action === "grabar_modelo_item")
				{
					$('#form_registrar')[0].reset()
	                //$('#fields_ocultos').hide()
	                //toastr.success('Decreto guardado con éxito!', 'Éxito!')
                    window.location.replace('./agregar_marcas.php')
				}
				if(action === "modificar")
				{
	                //toastr.success('Decreto guardado con éxito!', 'Éxito!')
                    window.location.replace('./vista_marcas.php')
				}

			}
			else
			{
                $('#form_registrar')[0].reset()
                toastr.error('La marca de vehículo ya se encuentra registrada', 'Error!')
			}*/
		})

	})

    });
</script>
