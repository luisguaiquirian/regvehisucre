<?php
    if(!isset($_SESSION)){session_start();}

  include_once $_SESSION['base_url'].'/class/system.php';
  $system = new System;

  switch ($_REQUEST['action']) {
    /**Despacho */
    case 'traer_planificaciones':
        //DATE_FORMAT(planificacion.fecha, '%d %M %Y') AS fecha,
        unset($_GET['action']);
        $system->sql="SELECT
        planificacion.codigo,
        planificacion.fecha,
        tipo_gasolina.nombre,
        planificacion.litros_asignados,
        planificacion.tipo_gasolina AS id_tipo_gasolina,
        planificacion.id_almacen,
        planificacion.id
        FROM
        gasolineras
        INNER JOIN planificacion ON gasolineras.id = planificacion.id_gasolinera
        INNER JOIN tipo_gasolina ON planificacion.tipo_gasolina = tipo_gasolina.id
        WHERE
        planificacion.fecha <= '".date('Y-m-d')."' AND
        gasolineras.estado=".$_GET['estado']." AND
        gasolineras.municipio=".$_GET['municipio']." AND
        gasolineras.cod_afiliado='".$_GET['key']."' AND
        planificacion.estatus=0
        ORDER BY fecha ASC
        ";
        $con = $system->sql();
        if(count($con)>0){
            echo json_encode(array('msg'=>true,'msj'=>'planificaciones cargadas...','r'=>$con));
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Planificaciones no disponibles.'));
        }

    break; 
    
    case 'traer_planificacion':
        unset($_GET['action']);

        $system->sql="SELECT
        concat(users.nacionalidad,'-',users.cedula) AS cedu,
        concat(users.nombre,' ',users.apellido) AS nombre_completo,
        planificacion_unidades.id,
        planificacion_unidades.id_planificacion,
        planificacion_unidades.telefono,
        planificacion_unidades.estatus,
        planificacion_unidades.placa,
        planificacion_unidades.hora,
        planificacion_unidades.cantidad_asignada
        FROM
        planificacion_unidades
        INNER JOIN users ON planificacion_unidades.usuario = users.usuario
        WHERE
        planificacion_unidades.id_planificacion=".$_GET['key']."
        ORDER BY
        planificacion_unidades.hora ASC,
        planificacion_unidades.estatus ASC";
        $con = $system->sql();
        if(count($con)>0){
            echo json_encode(array('msg'=>true,'msj'=>'planificación Cargada','r'=>$con));
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Planificaciones no disponibles.'));
        }
    break;
    
    case 'buscar_placa':
        unset($_GET['action']);

        $system->sql="SELECT
        unidades.placa,
        concat(users.nacionalidad,'-',users.cedula) AS cedu,
        concat(users.nombre,' ',users.apellido) AS nombre_completo
        FROM
        unidades
        LEFT JOIN users ON unidades.cod_afiliado = users.usuario
        WHERE
        unidades.placa = '".$_GET['key']."'";
        $uni = $system->sql();
        if(count($uni)>0){

            $system->sql="SELECT * FROM planificacion_unidades WHERE id_planificacion = ".$_GET['idplan']." AND  placa='".$_GET['key']."'";
            $plan = $system->sql();

            if(count($plan)>0){
                
                if($plan[0]->estatus == 1){
                    echo json_encode(array('msg'=>0,'msj'=>'esta unidad ya fue despachada para esta planificación.'));
                }else{
                    echo json_encode(array('msg'=>1,'litros'=>$plan[0]->cantidad_asignada,'msj'=>'Unidad registrada en la planificación.','r'=>$uni));
                }

            }else{
                $system->sql="SELECT * FROM gasolineras_despacho WHERE id_planificacion = ".$_GET['idplan']." AND  placa='".$_GET['key']."'";
                $con = $system->sql();
                if(count($con)>0){
                    echo json_encode(array('msg'=>0,'msj'=>'esta unidad ya fue despachada para esta planificación.'));
                }else{
                    echo json_encode(array('msg'=>2,'msj'=>'No esta planificado.','r'=>$uni));
                }
            }

        }else{//la unidad no esta registrada
            unset($uni);

            $system->sql="SELECT * FROM gasolineras_despacho WHERE placa='".$_GET['key']."' AND id_planificacion = ".$_GET['idplan'];

            $con = $system->sql();
            if(count($con)>0){
                echo json_encode(array('msg'=>0,'msj'=>'esta unidad ya fue despachada para esta planificación.'));
            }else{
                $system->sql="SELECT 
                concat(nacionalidad,'-',cedula) AS cedu,
                concat(nombre,' ',apellido) AS nombre_completo,
                nombre,cedula,apellido,nacionalidad,telefono,direccion
                FROM no_censados
                WHERE placa = '".$_GET['key']."'";
                
                $con = $system->sql();
                
                if(count($con)>0){
                    echo json_encode(array('msg'=>3,'op'=>1,'msj'=>'Esta unidas posee un historial, pero no esta censada.','r'=>$con));
                }else{
                    echo json_encode(array('msg'=>3,'op'=>2,'msj'=>'Unidad sin historial.'));
                } 
            }
        }
    break;

    case 'buscar_persona':
        $system->sql = "SELECT * from rep_sucre where cedula = ".trim($_GET['ced']);
        $con = $system->sql();
        if(count($con)>0){
            echo json_encode(array('msg'=>true,'msj'=>'Persona cargada.','r'=>$con));
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'No hay registros en el sistema de esta persona.'));
        }
    break;

    case 'despachar':
        unset($_POST['action']);

        switch($_POST['estado_envio']){

            case '1'://si esta en la planificacion y censado

                $system->sql="SELECT
                planificacion_unidades.id AS id_plan_uni,
                planificacion_unidades.estatus,
                almacenes_gasolineras.historico_despacho,
                unidades.historico_gasolina,
                planificacion.id_almacen,
                planificacion_unidades.placa,
                planificacion_unidades.cantidad_asignada,
                planificacion.fecha
                FROM
                planificacion_unidades
                INNER JOIN planificacion ON planificacion_unidades.id_planificacion = planificacion.id
                INNER JOIN almacenes_gasolineras ON planificacion.id_almacen = almacenes_gasolineras.id
                INNER JOIN unidades ON planificacion_unidades.placa = unidades.placa
                WHERE
                planificacion_unidades.estatus = 0 AND
                planificacion_unidades.placa ='".$_POST['placa']."' AND
                planificacion.id=".$_POST['id_plan'];
                $con = $system->sql();
                if(count($con)>0){

                    $cantidad = ($_POST['cantidad'] == '') ? $con[0]->cantidad_asignada : $_POST['cantidad'];//capturamos si le surtieron la cantidad asignada u otra

                    $system->table = 'almacenes_gasolineras';
                    $system->where = "id = ".$con[0]->id_almacen;
                    $res = $system->modificar(array(
                        'historico_despacho'=>$con[0]->historico_despacho + $cantidad
                    ));
                    if($res){
                        
                        $system->table = 'unidades';
                        $system->where = "placa = '".$_POST['placa']."'";
                        $res = $system->modificar(array(
                            'historico_gasolina'=>$con[0]->historico_gasolina + $cantidad,
                            'ultima_fecha'=>$con[0]->fecha
                        ));
                        if($res){

                            $system->table = 'planificacion_unidades';
                            $system->where = "id = ".$con[0]->id_plan_uni;
                            $res = $system->modificar(array(
                                'estatus'=>1
                            ));
                            if($res){
                                $despacho = array(
                                    'id_planificacion'=>$_POST['id_plan'],
                                    'fecha'=>$_POST['fecha'],
                                    'placa'=>$_POST['placa'],
                                    'litros_despachados'=>$cantidad,
                                    'estado_plan'=>$_POST['estado_envio'],
                                    'cod_afiliado'=>$_POST['cod_afiliado'],
                                    'tipo_gasolina'=>$_POST['tipo_gasolina'],
                                );
                                $system->table = 'gasolineras_despacho';
                                $res=$system->guardar($despacho);
                                if($res){
                                    echo json_encode(array('msg'=>true,'msj'=>'Unidad atendida con exito'));
                                }else{
                                    echo json_encode(array('msg'=>false,'msj'=>'Error, imposible realizar el despacho.'));  
                                }

                            }else{
                                echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar la unidad en la planificación.')); 
                            }

                        }else{
                            echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar la unidad.')); 
                        }

                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar el almacen.')); 
                    }

                }else{
                    echo json_encode(array('msg'=>false,'msj'=>'Unidad no disponible.'));
                }

            break;

            case '2'://no planificado pero si censado

                $system->sql="SELECT * FROM gasolineras_despacho WHERE placa='".$_POST['placa']."' AND id_planificacion=".$_POST['id_plan'];
                $con = $system->sql();
                if(count($con)>0){
                    echo json_encode(array('msg'=>false,'msj'=>'Unidad despachada para esta planificación.'));
                }else{
                    $cantidad = $_POST['cantidad'];//capturamos si le surtieron la cantidad asignada u otra
                    $system->sql="SELECT * FROM almacenes_gasolineras WHERE id =".$_POST['id_almacen'];
                    $con = $system->sql();
                    $system->table = 'almacenes_gasolineras';
                    $system->where = "id = ".$_POST['id_almacen'];
                    $res = $system->modificar(array(
                        'historico_despacho'=>$con[0]->historico_despacho + $cantidad
                    ));
                    if($res){
                        $system->sql="SELECT * FROM unidades WHERE placa ='".$_POST['placa']."'";
                        $con = $system->sql();
                        $system->table = 'unidades';
                        $system->where = "placa = '".$_POST['placa']."'";
                        $res = $system->modificar(array(
                            'historico_gasolina'=>$con[0]->historico_gasolina + $cantidad,
                            'ultima_fecha'=>$_POST['fecha']
                        ));

                        if($res){
                            $despacho = array(
                                'id_planificacion'=>$_POST['id_plan'],
                                'fecha'=>$_POST['fecha'],
                                'placa'=>$_POST['placa'],
                                'litros_despachados'=>$cantidad,
                                'estado_plan'=>$_POST['estado_envio'],
                                'cod_afiliado'=>$_POST['cod_afiliado'],
                                'tipo_gasolina'=>$_POST['tipo_gasolina'],
                            );
                            $system->table = 'gasolineras_despacho';
                            $res=$system->guardar($despacho);
                            if($res){
                                echo json_encode(array('msg'=>true,'msj'=>'Unidad atendida con exito'));
                            }else{
                                echo json_encode(array('msg'=>false,'msj'=>'Error, imposible realizar el despacho.'));  
                            }

                        }else{
                            echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar la unidad.')); 
                        }

                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar el almacen.')); 
                    }

                }

            break;

            case '3'://no censado
                $system->sql="SELECT * FROM gasolineras_despacho WHERE placa='".$_POST['placa']."' id_planificacion=".$_POST['id_plan'];
                $con=$system->sql();
                if(count($con)>0){
                    echo json_encode(array('msg'=>false,'msj'=>'Esta unidad ya fue despachada para esta planificación.')); 
                }else{
                    $cantidad = $_POST['cantidad'];//capturamos si le surtieron la cantidad asignada u otra
                    $system->sql="SELECT * FROM almacenes_gasolineras WHERE id =".$_POST['id_almacen'];
                    $con = $system->sql();
                    $system->table = 'almacenes_gasolineras';
                    $system->where = "id = ".$_POST['id_almacen'];
                    $res = $system->modificar(array(
                        'historico_despacho'=>$con[0]->historico_despacho + $cantidad
                    ));
                    if($res){

                        $despacho = array(
                            'id_planificacion'=>$_POST['id_plan'],
                            'fecha'=>$_POST['fecha'],
                            'placa'=>$_POST['placa'],
                            'litros_despachados'=>$_POST['cantidad'],
                            'estado_plan'=>$_POST['estado_envio'],
                            'cod_afiliado'=>$_POST['cod_afiliado'],
                            'tipo_gasolina'=>$_POST['tipo_gasolina'],
                        );
                        $system->sql="SELECT * FROM no_censados WHERE placa='".$_POST['placa']."'";
                        $con = $system->sql();
                        if(count($con)>0){
                            $system->table = 'no_censados';
                            $system->where = "placa = '".$_POST['placa']."'";
                            $res = $system->modificar(array(
                                'nacionalidad'=>$_POST['nacionalidad'],
                                'cedula'=>$_POST['cedula'],
                                'nombre'=>$_POST['nombre'],
                                'apellido'=>$_POST['apellido'],
                                'telefono'=>$_POST['telefono'],
                                'direccion'=>$_POST['direccion']
                            ));
                            if($res){
                                $system->table = 'gasolineras_despacho';
                                $res = $system->guardar($despacho);
                                if($res){
                                    echo json_encode(array('msg'=>true,'msj'=>'Unidad atendida con exito'));
                                }else{
                                    echo json_encode(array('msg'=>false,'msj'=>'Error, imposible actualizar el pre-registro.')); 
                                }
                            }else{
                                echo json_encode(array('msg'=>false,'msj'=>'Error, imposible registrar este despacho.')); 
                            }
                        }else{
                            $system->table = 'no_censados';
                            $res = $system->guardar(array(
                                'nacionalidad'=>$_POST['nacionalidad'],
                                'cedula'=>$_POST['cedula'],
                                'nombre'=>$_POST['nombre'],
                                'apellido'=>$_POST['apellido'],
                                'telefono'=>$_POST['telefono'],
                                'direccion'=>$_POST['direccion'],
                                'placa'=>$_POST['placa']
                            ));
                            if($res){
                                $system->table = 'gasolineras_despacho';
                                $res = $system->guardar($despacho);
                                if($res){
                                    echo json_encode(array('msg'=>true,'msj'=>'Unidad atendida con exito'));
                                }else{
                                    echo json_encode(array('msg'=>false,'msj'=>'Error, imposible registrar este despacho.')); 
                                }
                            }else{
                                echo json_encode(array('msg'=>false,'msj'=>'Error, imposible guardar el registro.')); 
                            }
                        }

                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar el almacen.')); 
                    }
                }
            break;

            default:
                echo 'Opción al despachar invalida...';
            break;

        }

    break;
    
    default:
        echo 'No es valido ....';
    break;
  }

?>