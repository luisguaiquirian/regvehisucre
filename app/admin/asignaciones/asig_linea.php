<?
  if(!isset($_SESSION))
    {
      session_start();
    }
  include_once $_SESSION['base_url'].'partials/header.php';

  if (isset($_GET['e']) and isset($_GET['ide']) and isset($_GET['r']) and isset($_GET['i']) and isset($_GET['d'])) {
    
    $estado=base64_decode(trim($_GET['e']));
    $id_estado=base64_decode(trim($_GET['ide']));
    $municipio=base64_decode(trim($_GET['m']));
    $id_municipio=base64_decode(trim($_GET['idm']));
    $tipo=base64_decode(trim($_GET['r']));
    $subtipo=base64_decode(trim($_GET['i']));
    $descripcion=base64_decode(trim($_GET['d']));
    $cod_linea=base64_decode(trim($_GET['cod']));
    $linea=base64_decode(trim($_GET['nom']));

    unset($_GET['e'],$_GET['r'],$_GET['i'],$_GET['d'],$_GET['m'],$_GET['idm'],$_GET['ide'],$_GET['cod'],$_GET['nom']);

    switch ($tipo) {
      case '1'://Neumatico
        $system->sql="SELECT e.estado,e.id_estado,m.municipio,m.id_municipio,c.neumatico as subtipo,us.nombre_linea,us.cod_linea,concat(us.nombre,' ',us.apellido) as nombre,us.cedula,us.telefono,
    u.placa,
          b.cantidad
          FROM solicitudes as a
          inner join detalles_solicitudes as b on (a.id=b.id_solicitud)
          inner join estados as e on (a.estado=e.id_estado)
          inner join municipios as m on (a.estado=m.id_estado and a.municipio=m.id_municipio)
          inner join unidades as u on (b.id_unidad=u.id)
          inner join cauchos as c on (u.num_neu=c.id) 
          inner join users as us on (a.id_user=us.id)
          where b.id_rubro=".$tipo." and c.neumatico='".$subtipo."' and a.estado=".$id_estado." and a.municipio=".$id_municipio." and us.cod_linea='".$cod_linea."' and (a.estatus=1 and b.estatus=1)";
      break;

      case '2'://Lubricante
        $system->sql="SELECT e.estado,e.id_estado,m.municipio,m.id_municipio,l.lubricante as subtipo,us.nombre_linea,us.cod_linea,concat(us.nombre,' ',us.apellido) as nombre,us.cedula,us.telefono,
    u.placa,
          b.cantidad
          FROM solicitudes as a
          inner join detalles_solicitudes as b on (a.id=b.id_solicitud)
          inner join estados as e on (a.estado=e.id_estado)
          inner join municipios as m on (a.estado=m.id_estado and a.municipio=m.id_municipio)
          inner join unidades as u on (b.id_unidad=u.id)
          inner join lubricantes as l on (u.tipo_lub=l.id) 
          inner join users as us on (a.id_user=us.id)
          where b.id_rubro=".$tipo." and l.lubricante='".$subtipo."' and e.id_estado=".$id_estado." and a.municipio=".$id_municipio." and us.cod_linea='".$cod_linea."' and (a.estatus=1 and b.estatus=1)";
      break;

      case '3'://acumulador
        $system->sql="SELECT e.estado,e.id_estado,m.municipio,m.id_municipio,u.acumulador as subtipo,us.nombre_linea,us.cod_linea,concat(us.nombre,' ',us.apellido) as nombre,us.cedula,us.telefono,
    u.placa,
          b.cantidad as cantidad
          FROM solicitudes as a
          inner join detalles_solicitudes as b on (a.id=b.id_solicitud)
          inner join estados as e on (a.estado=e.id_estado)
          inner join municipios as m on (a.estado=m.id_estado and a.municipio=m.id_municipio)
          inner join unidades as u on (b.id_unidad=u.id)
           inner join users as us on (a.id_user=us.id)
          where b.id_rubro=".$tipo." and u.acumulador='".$subtipo."' and e.id_estado=".$id_estado."  and a.municipio=".$id_municipio." and us.cod_linea='".$cod_linea."' and (a.estatus=1 and b.estatus=1)";
      break;
      default:
        echo 'Opción invalida...';
      break;
    }
  }
?>
  
  <section class="panel panel-featured panel-featured-info">
    <header class="panel-heading">
      <div class="panel-actions">
        <a href="#" class="fa fa-caret-down"></a>
        <a href="#" class="fa fa-times"></a>
      </div>
      <h1 class="panel-title">Asignaciones de la linea <span class="text-danger"><?= $linea?></span> del municipio <span class="text-danger"><?= $municipio?></span> estado <span class="text-danger"><?php echo $estado;?></span> pendientes.</h1>
    </header>
      <div class="panel-body">
        <div class="col-xs-12">

          <div class="btn-group btn-group-sm" role="group" aria-label="...">

            <a class="btn btn-default btn-sm btn-primary" href="<?= $_SESSION['base_url1'].'app/admin/asignaciones/asig_items.php'?>" role="button"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Volver Selección.</a>

            <a class="btn btn-default btn-sm btn-primary" href="<?= $_SESSION['base_url1'].'app/admin/asignaciones/asig_nacional.php?r='.base64_encode($tipo).'&i='.base64_encode($subtipo).'&d='.base64_encode($descripcion); ?>" role="button"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Nacional.</a>

            <a class="btn btn-default btn-sm btn-primary" href="<?= $_SESSION['base_url1'].'app/admin/asignaciones/asig_estadal.php?r='.base64_encode($tipo).'&i='.base64_encode($subtipo).'&d='.base64_encode($descripcion).'&e='.base64_encode($estado).'&ide='.base64_encode($id_estado); ?>" role="button"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Estado <?= $estado;?>.</a>

            <a class="btn btn-default btn-sm btn-primary" href="<?= $_SESSION['base_url1'].'app/admin/asignaciones/asig_municipal.php?r='.base64_encode($tipo).'&i='.base64_encode($subtipo).'&d='.base64_encode($descripcion).'&e='.base64_encode($estado).'&ide='.base64_encode($id_estado).'&m='.base64_encode($municipio).'&idm='.base64_encode($id_municipio); ?>" role="button"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Municipio <?= $municipio;?>.</a>

            <a class="btn btn-default btn-sm btn-primary" href="javascript:void(0)" role="button" disabled="disabled"><span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span> Linea <?= $linea;?>.</a>

          </div>
        </div>
        <div class="col-xs-12">
          <hr>
          <ul class="list-group" style="float: right !important;">
            <li class="list-group-item">
              <span class="badge bg-danger"><?php echo utf8_encode($descripcion);?></span>
              <strong>Tipo:::</strong>&nbsp;
            </li>
            <li class="list-group-item">
              <span class="badge bg-danger"><?php echo utf8_encode($subtipo);?></span>
              <strong>Subtipo:::</strong>&nbsp;
            </li>
          </ul>
        </div>

        <div class="col-md-12">
          <div class="panel-body">
                <!-- Table -->
                <table class="table table-bordered table-striped mb-none table-condensed" id="datatable-editable">
                  <thead><tr>
                    <th>Estado</th>
                    <th>Municipio</th>
                    <th>Linea</th>
                    <th><? echo utf8_encode($descripcion); ?></th>
                    <th>Placa</th>
                    <th>Cedula</th>
                    <th>Nombre</th>
                    <th>Telf.</th>
                    <th>Cantidad</th>
                    <th>Asignacion</th>
                  </tr></thead>

                  <tbody id="cont_tabla_entrada">
                    <?php
                      foreach ($system->sql() as $rs) {
                        echo '<tr>
                              <td>'.$rs->estado.'</td>
                              <td>'.$rs->municipio.'</td>
                              <td class="text-primary">'.$rs->nombre_linea.'</td>
                              <td>'.$rs->subtipo.'</td>
                              <td><span class="label label-warning">'.$rs->placa.'</span></td>
                              <td>'.$rs->cedula.'</td>
                              <td>'.$rs->nombre.'</td>
                              <td>'.$rs->telefono.'</td>
                              <td>'.$rs->cantidad.'</td>
                              <td>&nbsp;<a data-tool="tooltip" title="Asignacion" onclick="asignar_estadal('.$rs->estado.')" class="btn btn-default" href="javascript:void(0)" role="button"><i role="button" class="fa fa-check" aria-hidden="true"></i></a>&nbsp;</td>
                              </tr>';
                      }
                    ?>
                  </tbody>
                </table>
        </div>
      </div>
  </section>
        
<?
  include_once $_SESSION['base_url'].'partials/footer.php';
  unset($tipo,$subtipo,$descripcion,$estado,$id_estado,$municipio,$id_municipio,$cod_linea,$linea);
?>
<script>
  $(document).ready(function(){
    $("#datatable-editable").DataTable();
  });
</script>