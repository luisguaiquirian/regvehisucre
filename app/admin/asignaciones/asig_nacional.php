<?
  if(!isset($_SESSION))
    {
      session_start();
    }
  include_once $_SESSION['base_url'].'partials/header.php';

  if (isset($_GET['r']) and isset($_GET['i']) and isset($_GET['d'])) {
    $tipo=base64_decode(trim($_GET['r']));
    $subtipo=base64_decode(trim($_GET['i']));
    $descripcion=base64_decode(trim($_GET['d']));

    unset($_GET['r'],$_GET['i'],$_GET['d']);

    switch ($tipo) {
      case '1'://neumatico
        $system->sql="SELECT e.estado,e.id_estado,c.neumatico as subtipo,
          sum(b.cantidad) as cantidad,
          COUNT(*) as solicitudes
          FROM solicitudes as a
          inner join detalles_solicitudes as b on (a.id=b.id_solicitud)
          inner join estados as e on (a.estado=e.id_estado)
          inner join unidades as u on (b.id_unidad=u.id)
          inner join cauchos as c on (u.num_neu=c.id) 
          where b.id_rubro=".$tipo." and c.neumatico='".$subtipo."' and (a.estatus=1 and b.estatus=1)
          GROUP BY a.estado";
      break;
      case '2'://Lubricante
        $system->sql="SELECT e.estado,e.id_estado,l.lubricante as subtipo,
          SUM(b.cantidad) as cantidad,COUNT(*) as solicitudes
          FROM solicitudes as a
          inner join detalles_solicitudes as b on (a.id=b.id_solicitud)
          inner join estados as e on (a.estado=e.id_estado)
          inner join unidades as u on (b.id_unidad=u.id)
          inner join lubricantes as l on (u.tipo_lub=l.id) 
          where b.id_rubro=".$tipo." and l.lubricante='".$subtipo."' and (a.estatus=1 and b.estatus=1)
          GROUP BY(a.estado)";
      break;
      case '3'://Acumulador
        $system->sql="SELECT e.estado,e.id_estado,u.acumulador as subtipo,
          SUM(b.cantidad) as cantidad,COUNT(*) as solicitudes
          FROM solicitudes as a
          inner join detalles_solicitudes as b on (a.id=b.id_solicitud)
          inner join estados as e on (a.estado=e.id_estado)
          inner join unidades as u on (b.id_unidad=u.id)
          where b.id_rubro=".$tipo." and u.acumulador='".$subtipo."' and (a.estatus=1 and b.estatus=1)
          GROUP BY(a.estado)";
      break;
      default:
        echo "Opcion no valida";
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
      <h1 class="panel-title">Asignaciones <span class="text-danger">Nacionales</span> Pendientes</h1>
    </header>
      <div class="panel-body">
        <div class="col-xs-12">
          <div class="btn-group btn-group-sm" role="group" aria-label="...">

            <a class="btn btn-default btn-sm btn-primary" href="<?= $_SESSION['base_url1'].'app/admin/asignaciones/asig_items.php'?>" role="button"><span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span> Volver Selección.</a>

            <a class="btn btn-default btn-sm btn-primary" href="javascript:void(0)" role="button" disabled="disabled"><span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span> Nacional.</a>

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
        
        <div class="col-xs-12">
        <hr>
          <table class="table table-bordered table-striped mb-none table-condensed" id="datatable-editable">
            <thead><tr>
              <th>Estado</th>
              <th><? echo utf8_encode($descripcion);?></th>
              <th>Solicitudes pendientes</th>
              <th>Cantidad</th>
              <th>Acción</th>
            </tr></thead>

            <tbody id="cont_tabla_entrada">
              <?php
                foreach ($system->sql() as $rs) {
                  echo '<tr>
                        <td><a data-tool="tooltip" title="Listar asignacion por municipio del estado '.$rs->estado.'" href="'.$_SESSION['base_url1'].'app/admin/asignaciones/asig_estadal.php?e='.base64_encode($rs->estado).'&ide='.base64_encode($rs->id_estado).'&d='.base64_encode($descripcion).'&r='.base64_encode($tipo).'&i='.base64_encode($subtipo).'">'.$rs->estado.'<a></td>
                        <td>'.$rs->subtipo.'</td>
                        <td>'.$rs->solicitudes.'</td>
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
  unset($tipo,$subtipo,$descripcion);
?>
<script>
  $(document).ready(function(){
    $("#datatable-editable").DataTable();
  });
</script>