<?
	if(!isset($_SESSION))
  	{
    	session_start();
  	}

	include_once $_SESSION['base_url'].'/class/system.php';
	$system = new System;


	switch ($_REQUEST['action']) {
		case 'traer_sol_x_item':
      $item=trim($_GET['item']);
      unset($_GET['action'],$_GET['item']);
      switch ($item) {
        case '1'://neumatico
          $system->sql="select b.descripcion,b.id as rubro,c.neumatico as item,count(*) as solicitudes,SUM(a.cantidad) as cantidad  
            from detalles_solicitudes as a
            inner join rubros as b on (a.id_rubro=b.id)
            inner join unidades as u on (a.id_unidad=u.id)
            inner join cauchos as c on (u.num_neu=c.id)
            where b.id=".$item." and a.estatus=1
            group by(c.neumatico)";
            $con = $system->sql();
            if ($con>0) {
              echo json_encode(array('msj' => true,'msg'=>'Mostrando solicitudes de Neumaticos', 'con'=>$con));
              unset($con,$item);
            }else{
              echo json_encode(array('msj' => false, 'msg'=>'No hay solicitudes de Neumaticos disponibles'));  
              unset($con,$item);
            }
        break;

        case '2'://lubricante
          $system->sql="select b.descripcion,b.id as rubro,l.lubricante as item,count(*) as solicitudes,SUM(a.cantidad) as cantidad 
            from detalles_solicitudes as a
            inner join rubros as b on (a.id_rubro=b.id)
            inner join unidades as u on (a.id_unidad=u.id)
            inner join lubricantes as l on (u.tipo_lub=l.id)
            where b.id=".$item." and a.estatus=1
            group by (l.lubricante)";
            $con = $system->sql();
            if ($con>0) {
              echo json_encode(array('msj' => true,'msg'=>'Mostrando solicitudes de Lubricantes', 'con'=>$con));
              unset($con,$item);
            }else{
              echo json_encode(array('msj' => false, 'msg'=>'No hay solicitudes de Lubricantes disponibles'));  
              unset($con,$item);
            }
        break;
        
        case '3'://Acumulador(Bateria)
          $system->sql="select b.descripcion,b.id as rubro,u.acumulador as item,count(*) as solicitudes,SUM(a.cantidad) as cantidad 
            from detalles_solicitudes as a
            inner join rubros as b on (a.id_rubro=b.id)
            inner join unidades as u on (a.id_unidad=u.id)
            where b.id=".$item." and a.estatus=1
            group by(u.acumulador)";
            $con = $system->sql();
            if ($con>0) {
              echo json_encode(array('msj' => true,'msg'=>'Mostrando solicitudes de Acumuladores', 'con'=>$con));
              unset($con,$item);
            }else{
              echo json_encode(array('msj' => false, 'msg'=>'No hay solicitudes de Acumuladores disponibles'));  
              unset($con,$item);
            }
        break;

        default:
          echo json_encode(array('msj' => false, 'msg'=>'Accion invalida....'));
        break;
      }

    break;
	}

?>