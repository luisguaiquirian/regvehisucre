<?php
    if(!isset($_SESSION)){session_start();}

  include_once $_SESSION['base_url'].'/class/system.php';
  $system = new System;

  switch ($_REQUEST['action']) {

          
          //Verificar vehiculo
          
		case 'buscar_placa':
          
          $system->sql = "SELECT
                            Count(*) AS count,
                            planificacion_unidades.placa,
planificacion_unidades.usuario,
planificacion_unidades.cantidad_asignada,
tipo_ruta_ente.tipo_ruta,
planificacion.codigo,
planificacion.fecha,
gasolineras.nombre AS es,
planificacion_unidades.hora,
users.nacionalidad,
users.cedula,
users.nombre,
users.apellido
FROM
planificacion_unidades
INNER JOIN planificacion ON planificacion_unidades.id_planificacion = planificacion.id
INNER JOIN tipo_ruta_ente ON tipo_ruta_ente.id_ruta = planificacion_unidades.tipo_ruta
INNER JOIN gasolineras ON gasolineras.id = planificacion.id_gasolinera
INNER JOIN users ON users.usuario = planificacion_unidades.usuario
                            planificacion_unidades.placa = '".$_GET['placa']."'";
            
            $data = $system->sql();
            
            if($data[0]->count > 0)
            {
            
			echo json_encode($data);
                
            }
              
		break;

          //Surtir gasolina
        case 'grabar_unidad':
        $placa = trim($_POST['placa']," ");
        $system->table ='unidades';
        $system->where = "placa ='".$placa."'";
        if($system->count() > 0)
        {
            $data = ["r" => false];
            echo json_encode($data);
        }
        else
        {	

            unset($_POST['action']);				
            unset($_POST['id_modificar']);
            
            $_POST['qr'] = "assets/images/qr/unidades/".$_POST["placa"].".png";
            $system->table ="unidades";
            $_SESSION['flash'] = 1;
            //echo json_encode($system->guardar($_POST));
            $res=$system->guardar($_POST);
            if ($res) {
              include_once($_SESSION['base_url'].'lib/phpqrcode/phpqrcode.php');
                $contenido = $_SESSION['base_url1']."app/check_unds/index.php?id=".$placa;
                $ruta = $_SESSION['base_url']."assets/images/qr/unidades/".$placa.".png"; 
                QRcode::png($contenido,$ruta,QR_ECLEVEL_L,10,2);
                $data = ["r" => true];
                echo json_encode(array('r' => true));
            }            
        }
		break;
          
          /**gasolinera */
    case 'grabar_planificacion':
        unset($_POST['action']);				
        unset($_POST['id_modificar']);
        $_POST['estatus']=1;
        $system->table ="planificacion";
        $res=$system->guardar($_POST);
        if($res){
            $system->sql="SELECT comprometida,disponible FROM almacenes_gasolineras WHERE id=".$_POST['id_almacen'];
            $r = $system->sql();
            $system->table = 'almacenes_gasolineras';
			$system->where = "id = ".$_POST['id_almacen'];
            $res2 = $system->modificar(array(
                "comprometida"=>$r[0]->comprometida + $_POST['litros_disponibles'],
                "disponible"=>0
            ));
            if($res2){
                echo json_encode(array('msg'=>true,'msj'=>'Planificacion aperturada','id'=>$res['id']));
            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Error para modificar el almacen.'));
            }           
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error para aperturar la planificacion.'));
        }

    break;

    case 'traer_planificacion':
        $system->sql="SELECT
        planificacion.codigo,
        planificacion.estatus,
        planificacion.fecha,
        planificacion.id,
        planificacion.litros_disponibles,
        planificacion.litros_asignados,
        tipo_gasolina.nombre AS nombre_tipo,
        gasolineras.referencia,
        gasolineras.nombre,
        gasolineras.telefono,
        almacenes_gasolineras.disponible,
        almacenes_gasolineras.id as almacen_gasolina,
        almacenes_gasolineras.disponible as almacen_disponible,
        almacenes_gasolineras.comprometida as almacen_comprometida,
        gasolineras.id AS id_gasolinera,
        almacenes_gasolineras.cantidad AS id_almacen,
        planificacion.tipo_gasolina
        FROM
        planificacion
        INNER JOIN almacenes_gasolineras ON planificacion.id_almacen = almacenes_gasolineras.id
        INNER JOIN tipo_gasolina ON planificacion.tipo_gasolina = tipo_gasolina.id
        INNER JOIN gasolineras ON planificacion.id_gasolinera = gasolineras.id WHERE planificacion.id=".trim($_GET['key']);
        $con = $system->sql();
        if(count($con)>0){
            if($con[0]->estatus == 1){
                if($con[0]->disponible > 0){

                    $system->table = 'almacenes_gasolineras';
                    $system->where = "id = ".$con[0]->almacen_gasolina;
                    $r = $system->modificar(array(
                        "comprometida"=>$con[0]->disponible + $con[0]->almacen_comprometida,
                        "disponible"=>0
                    ));
                    if($r){
                        $system->table = 'planificacion';
                        $system->where = "id = ".$con[0]->id;
                        $r = $system->modificar(array(
                            "litros_disponibles"=>$con[0]->litros_disponibles + $con[0]->almacen_disponible
                        ));
                        if($r){
                            $con[0]->litros_disponibles +=  $con[0]->almacen_disponible;
                            echo json_encode(array('msg'=>true,'msj'=>'Planificacion cargada con éxito','r'=>$con));
                        }else{
                            echo json_encode(array('msg'=>false,'msj'=>'Error,no se pudo actualizar la planificacion.'));
                        }
                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error,no se pudo actualizar el almacen.')); 
                    }

                }else{
                    echo json_encode(array('msg'=>true,'msj'=>'Planificacion cargada con éxito','r'=>$con));
                }
            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Planificación cerrada, no puede editar la planificación, debe optar por eliminarla si el caso es realizar alguna modificación. Recuerde guardar la planificación si no esta seguro que ya esta totalmente completa.'));
            }
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error,planificación no encontrada.')); 
        }
    break;

    case 'modificar_planificacion':
        $system->sql="SELECT * FROM planificacion WHERE id=".$_POST['id'];
        $con =$system->sql();
        if(count($con)>0){
            if($con[0]->estatus == 1){
                $system->table = 'planificacion';
                $system->where = "id = ".$_POST['id'];
                $con = $system->modificar(array(
                    "fecha"=>$_POST['fecha'],
                    "codigo"=>$_POST['codigo']
                ));
                if($con){
                    echo json_encode(array('msg'=>true,'msj'=>'Planificacion modificada con éxito'));
                }else{
                    echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar la planificación.'));
                }   
            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Planificación cerrada, no puede editar la planificación, debe optar por eliminarla si el caso es realizar alguna modificación. Recuerde guardar la planificación si no esta seguro que ya esta totalmente completa.'));
            }         
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error,planificación no encontrada.')); 
        }
    break;

    case 'eliminar_planificacion':
        unset($_POST['action']);
        $id = base64_decode(trim($_GET['key']));
        $system->sql="SELECT
        planificacion.id,
        planificacion.estatus,
        planificacion.id_almacen,
        planificacion.litros_asignados,
        almacenes_gasolineras.disponible,
        almacenes_gasolineras.comprometida
        FROM
        planificacion
        INNER JOIN almacenes_gasolineras ON planificacion.id_almacen = almacenes_gasolineras.id
        WHERE
        planificacion.id =".$id;
        $con = $system->sql();
        if(count($con)>0){
            if($con[0]->estatus == 0){
                //eliminar unidades
                $system->table = "planificacion_unidades";
                $system->where = "id_planificacion = ".$id;
                $r = $system->eliminar();
                if($r){
                    //modificar la cantidad de los almacenes
                    $system->table = 'almacenes_gasolineras';
                    $system->where = "id = ".$con[0]->id_almacen;
                    $r = $system->modificar(array(
                        "comprometida"=>$con[0]->comprometida - $con[0]->litros_asignados,
                        "disponible"=>$con[0]->disponible + $con[0]->litros_asignados
                    ));
                    if($r){
                        $system->table = "planificacion";
                        $r = $system->eliminar($id); 
                        if($r){
                            echo json_encode(array('msg'=>true,'msj'=>'La planificación fue eliminada con éxito.')); 
                        }else{
                            echo json_encode(array('msg'=>false,'msj'=>'Error, imposible eliminar la planificación.')); 
                        }
                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar el almacen.')); 
                    }
                }else{
                    echo json_encode(array('msg'=>false,'msj'=>'Error, imposible eliminar las unidades de la planificación.')); 
                }
            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Error, debe cerrar la planificación antes de eliminarla, porfavor seleccione la opción de modificar y cierre la planificación.'));
            }
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error, la planificación no se encuentra registrada.'));
        } 
    break;

    case 'agregar_vehi_lista_plan':
        unset($_POST['action']);
        $system->sql="SELECT
        users.cedula,
        users.telefono,
        unidades.cod_afiliado,
        users.tipo_ruta,
        unidades.historico_gasolina
        FROM
        unidades
        INNER JOIN users ON unidades.cod_afiliado = users.usuario
        WHERE
        unidades.placa = '".$_POST['placa']."' AND
        users.perfil = 5";
        $r = $system->sql();
        if(count($r) > 0){
            $_POST['cedula']=$r[0]->cedula;
            $_POST['usuario']=$r[0]->cod_afiliado;
            $_POST['telefono']=$r[0]->telefono;
            $_POST['tipo_ruta']=$r[0]->tipo_ruta;
            $litros_asignados = $_POST['cantidad'];
            unset($_POST['cantidad']);
            $system->table ="planificacion_unidades";
            $res=$system->guardar($_POST);
            if($res){
                //$historico = $_POST['cantidad_asignada'] + $r[0]->historico_gasolina;
                $system->table = 'unidades';
                $system->where = "placa = '".$_POST['placa']."'";
				$res = $system->modificar(array(
                    'estatus_gasolina'=>1,
                    //'historico_gasolina'=>$historico,
                    'id_planificacion'=>$_POST['id_planificacion']
                ));
                if($res){
                    $system->table = 'planificacion';
                    $system->where = "id = '".$_POST['id_planificacion']."'";
                    $res = $system->modificar(array(
                        'litros_asignados'=>$litros_asignados,
                    ));
                    if($res){
                        echo json_encode(array('msg'=>true,'msj'=>'Unidad agregada con exito.'));
                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error al modificar la planificacion.'));    
                    }
                }else{
                    echo json_encode(array('msg'=>false,'msj'=>'Error al modificar la unidad.'));
                }

            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Error al guardar la unidad.'));
            }
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error al buscar la unidad.'));
        }

    break;

    case 'eliminar_unidad_lista':
        unset($_POST['action']);
        $system->sql= "SELECT
        planificacion_unidades.id,
        unidades.cod_linea,
        planificacion_unidades.placa,
        unidades.historico_gasolina,
        planificacion.litros_asignados
        FROM
        planificacion_unidades
        INNER JOIN unidades ON planificacion_unidades.usuario = unidades.cod_afiliado AND planificacion_unidades.placa = unidades.placa
        INNER JOIN planificacion ON planificacion_unidades.id_planificacion = planificacion.id
        WHERE
        planificacion_unidades.id = ".trim($_POST['key'])
        ;
        $r = $system->sql();
        if(count($r)>0){
            $system->table = "planificacion_unidades";
            $res = $system->eliminar($_POST['key']);
            if($res){

                $system->table = 'unidades';
                $system->where = "placa = '".$_POST['placa']."'";
                $res = $system->modificar(array(
                    'estatus_gasolina'=>0,
                    'historico_gasolina'=>$_POST['cantidad']-$r[0]->historico_gasolina,
                    'ultima_fecha'=>'0000-00-00',
                    'id_planificacion'=>''
                ));

                if($res){

                    $system->table = 'planificacion';
                    $system->where = "id = '".$_POST['id_planificacion']."'";
                    $res = $system->modificar(array(
                        'litros_asignados'=>$r[0]->litros_asignados-$_POST['cantidad'],
                    ));
                    if($res){
                        echo json_encode(array('msg'=>true,'msj'=>'Unidad eliminada con exito.','cod'=>$r[0]->cod_linea));
                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error al modificar la planificacion.'));    
                    }

                }else{
                    echo json_encode(array('msg'=>false,'msj'=>'Error al modificar la unidad.'));    
                }

            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Error al eliminar la unidad.'));  
            }
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error al buscar id de seleccion.'));
        }

    break;

    case 'cerrar_planificacion':
        $system->sql="SELECT
        almacenes_gasolineras.comprometida,
        planificacion.id_almacen,
        planificacion.fecha,
        planificacion.litros_disponibles,
        planificacion.litros_asignados,
        planificacion.id
        FROM
        planificacion
        INNER JOIN almacenes_gasolineras ON planificacion.id_almacen = almacenes_gasolineras.id WHERE planificacion.id=".$_POST['id_planificacion'];
        $r = $system->sql();
        if(count($r)>0){
            $system->table = 'planificacion';
            $system->where = "id = '".$_POST['id_planificacion']."'";
            $res = $system->modificar(array(
                'estatus'=>0,
            ));
            if($res){ 
                $system->table = 'almacenes_gasolineras';
                $system->where = "id = '".$r[0]->id_almacen."'";
                $res = $system->modificar(array(
                    'disponible'=>$r[0]->litros_disponibles - $r[0]->litros_asignados,
                    'comprometida'=>($r[0]->comprometida - $r[0]->litros_disponibles) + $r[0]->litros_asignados,
                ));
                if($res){
                    $system->table = 'unidades';
                    $system->where = "id_planificacion = '".$r[0]->id."'";
                    $res = $system->modificar(array(
                        'estatus_gasolina'=>0,
                        'id_planificacion'=>0,
                        'ultima_fecha'=>$r[0]->fecha
                    ));
                    if($res){
                        echo json_encode(array('msg'=>true,'msj'=>'Planificación cerrada con exito.'));
                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error al modificar la unidad.'));    
                    }
                }else{
                    echo json_encode(array('msg'=>false,'msj'=>'Error al modificar el almacen.'));    
                }
            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Error al modificar la planificacion.'));    
            }
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error al encontrar la planificacion.'));  
        }
    break;

    case 'listar_gasolineras':
        $system->sql="SELECT
        gasolineras.id,
        gasolineras.referencia,
        gasolineras.nombre,
        gasolineras.telefono,
        almacenes_gasolineras.cantidad,
        almacenes_gasolineras.disponible,
        almacenes_gasolineras.comprometida,
        tipo_gasolina.nombre AS nombre_gas
        FROM
        gasolineras
        INNER JOIN almacenes_gasolineras ON gasolineras.id = almacenes_gasolineras.id_gasolinera
        INNER JOIN tipo_gasolina ON almacenes_gasolineras.tipo_gasolina = tipo_gasolina.id
        WHERE
        gasolineras.estatus = 1
        ORDER BY
        gasolineras.nombre ASC";
        $con = $system->sql();
        if(count($con)>0){
            echo json_encode(array('msg'=>true,'r'=>$system->sql()));
        }else{
            echo json_encode(array('msg'=>false));
        }
    break;

    case 'listar_unidades_seleccionadas':
        $system->sql="SELECT
        concat(users.nacionalidad,'-',users.cedula) as cedula,
        concat(users.nombre,' ',users.apellido) as nombres,
        users.nombre_linea as ente,
        planificacion_unidades.telefono,
        tipo_ruta_ente.tipo_ruta,
        planificacion_unidades.placa,
        planificacion_unidades.hora,
        planificacion_unidades.estatus,
        planificacion_unidades.id,
        planificacion_unidades.cantidad_asignada as cantidad
        FROM
        planificacion_unidades
        INNER JOIN users ON planificacion_unidades.usuario = users.usuario
        LEFT JOIN tipo_ruta_ente ON planificacion_unidades.tipo_ruta = tipo_ruta_ente.id_ruta
        WHERE
        planificacion_unidades.id_planificacion = ".$_GET['id_planificacion']."
        ORDER BY
        planificacion_unidades.hora DESC,tipo_ruta_ente.tipo_ruta ASC,users.nombre_linea ASC";
        $r = $system->sql();
        if(count($r)>0){
            echo json_encode(array('msg'=>true,'r'=>$system->sql()));
        }else{
            echo json_encode(array('msg'=>false));
        }
    break;
        
    case 'traer_esp_gasolineras':
        $system->sql="SELECT
        gasolineras.id,
        gasolineras.referencia,
        gasolineras.nombre,
        gasolineras.telefono,
        almacenes_gasolineras.id as id_almacen,
        almacenes_gasolineras.cantidad,
        almacenes_gasolineras.disponible,
        almacenes_gasolineras.comprometida,
        tipo_gasolina.id AS id_tipogasolina,
        tipo_gasolina.nombre AS nombre_gas
        FROM
        gasolineras
        INNER JOIN almacenes_gasolineras ON gasolineras.id = almacenes_gasolineras.id_gasolinera
        INNER JOIN tipo_gasolina ON almacenes_gasolineras.tipo_gasolina = tipo_gasolina.id
        WHERE
        gasolineras.estatus = 1 AND
        gasolineras.estado = ".$_GET['estado']." AND
        gasolineras.municipio = ".$_GET['municipio']." AND
        almacenes_gasolineras.tipo_gasolina=".trim($_GET['key'])."
        ORDER BY
        gasolineras.nombre ASC";
        $con = $system->sql();
        if(count($con)>0){
            echo json_encode(array('msg'=>true,'r'=>$system->sql()));
        }else{
            echo json_encode(array('msg'=>false));
        }
    break;
    case 'grabar_gasolinera':
        unset($_POST['action']);
        /**validamos que no exista la gasolinera */
        $system->sql="SELECT * FROM WHERE referencia = ".trim($_POST['referencia']);
        $con = $system->sql();
        if(count($con) == 0){

            /**creamos el usuario de la gasolinera */
            $usuario = 'GS-'.trim($_POST['referencia']);
            $array = array(
                'usuario'=>$usuario,
                'password'=>password_hash("123456789", PASSWORD_BCRYPT),
                'perfil'=>8,
                'estado'=>trim($_POST['estado']),
                'municipio'=>trim($_POST['municipio']),
                'parroquia'=>trim($_POST['parroquia']),
                'activo'=>1,
                'pass_activo'=>0,
                'cant_socios'=>0,
            );
            $system->table="users";
            $r = $system->guardar($array);
            
            if($r){
                
                $array = array(
                    'referencia'=>trim($_POST['referencia']),
                    'nombre'=>trim($_POST['nombre']),
                    'telefono'=>trim($_POST['telefono']),
                    'estado'=>trim($_POST['estado']),
                    'municipio'=>trim($_POST['municipio']),
                    'parroquia'=>trim($_POST['parroquia']),
                    'cedula_en'=>trim($_POST['cedula_en']),
                    'nombre_en'=>trim($_POST['nombre_en']),
                    'apellido_en'=>trim($_POST['apellido_en']),
                    'movil_en'=>trim($_POST['movil_en']),
                    'direccion'=>trim($_POST['direccion']),
                    'cod_afiliado'=>$usuario,
                );
                $system->table="gasolineras";
                $r = $system->guardar($array);
                if($r){
                    /*$system->sql="SELECT MAX(id) AS id FROM gasolineras";
                    $id = $system->sql();*/
                    /**guardamos los diferentes tipos de gaolina en los almacenes */
                    $array = array(
                        'id_gasolinera' => $r['id'],
                        'cantidad'=> trim($_POST['g91']),
                        'disponible'=>trim($_POST['g91']),
                        'comprometida'=>0,
                        'tipo_gasolina'=>1,
                        'historico_despacho'=>0
                    );
                    $system->table="almacenes_gasolineras";
                    $r = $system->guardar($array);
                    if($r){
                        $array['cantidad'] = trim($_POST['g95']);
                        $array['disponible'] = trim($_POST['g95']);
                        $array['tipo_gasolina'] = 2;
                        $system->table="almacenes_gasolineras";
                        $r = $system->guardar($array);
                        if($r){
                            $array['cantidad'] = trim($_POST['gdiesel']);
                            $array['disponible'] = trim($_POST['gdiesel']);
                            $array['tipo_gasolina'] = 3;
                            $system->table="almacenes_gasolineras";
                            $r = $system->guardar($array);
                            if($r){
                                echo json_encode(array('msg'=>true,'msj'=>'Exito al registrar la gasolinera'.$_POST['nombre'].'.'));
                            }else{
                                echo json_encode(array('msg'=>false,'msj'=>'Error al registrar el almacen de la gasolina tipo Diesel.'));
                            }
                        }else{
                            echo json_encode(array('msg'=>false,'msj'=>'Error al registrar el almacen de la gasolina tipo 95.'));
                        }
                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error al registrar el almacen de la gasolina tipo 91.'));
                    }
                }else{
                    echo json_encode(array('msg'=>false,'msj'=>'Error al registrar la gasolonira.'));    
                }
            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Error al registrar el usuario.'));
            }

        }else{
            echo json_encode(array('msg'=>false,'msj'=>'La referencia de la gasolinera ya se encuentra registrada.'));
        } 
    break;

    /**Planificacion */
    case 'filtrar_vehi_x_ente':

        $val = '';
        if($_GET['cod'] != 'ALL')$val = "users.cod_linea = '".$_GET['cod']."' AND";

        $system->sql = "SELECT
        unidades.placa,
        unidades.estatus_gasolina,
        unidades.historico_gasolina,
        unidades.ultima_fecha,
        concat(users.nacionalidad,'-',users.cedula) AS cedu,
        users.usuario,
        users.cod_linea,
        users.nombre_linea,
        concat(users.nombre,' ',users.apellido) AS nombre_completo,
        tipo_ruta_ente.tipo_ruta
        FROM
        unidades
        INNER JOIN users ON users.usuario = unidades.cod_afiliado
        LEFT JOIN tipo_ruta_ente ON users.tipo_ruta = tipo_ruta_ente.id_ruta
        WHERE
        unidades.estado = ".$_GET['edo']." AND
        unidades.municipio = ".$_GET['mun']." AND
        unidades.estatus_gasolina= 0 AND
        ".$val."
        users.perfil = 5
        ORDER BY
        unidades.ultima_fecha ASC,
        users.nombre_linea ASC,
        tipo_ruta_ente.tipo_ruta ASC";

        $con = $system->sql();
        if(count($con) > 0){
            echo json_encode(array('msg'=>true,'r'=>$system->sql()));
        }else{
            echo json_encode(array('msg'=>false,'r'=>$system->sql));
        }
    break;

    case 'mostrar_entes_grupos':
        $system->sql="SELECT
        users.nacionalidad,
        users.cedula,
        concat(users.nombre,' ',users.apellido) as nombre_completo,
        users.telefono,
        users.nac_lin,
        users.rif,
        users.nombre_linea,
        users.ruta,
        users.telefono,
        users.gremio,
        users.cant_socios,
        users.observaciones,
        tipo_ruta.tipo_ruta,
        users.usuario,
        users.cod_linea,
        users.id,
        (SELECT COUNT(*) from unidades where activo = 0 AND users.usuario = unidades.cod_linea) AS tunides,
        (SELECT COUNT(*) from unidades where activo = 1 AND users.usuario = unidades.cod_linea) AS tuniact,
        (SELECT COUNT(unidades.id) from unidades where cod_linea = users.usuario) as total_unidades
        FROM
        users
        INNER JOIN tipo_ruta ON users.tipo_ruta = tipo_ruta.id_ruta
        where estado =". $_SESSION['edo']." AND municipio =".$_SESSION['mun']." AND perfil = 4 ORDER BY tipo_ruta.tipo_ruta ASC, users.nombre_linea ASC";
        $r = $system->sql();
        if(count($r)){
            echo json_encode(array('msg'=>true,'r'=>$r));
        }else {
            echo json_encode(array('msg'=>false)); 
        }
    break;

    case 'eliminar_gasolinera':
        $key = base64_decode($_GET['key']);
        $system->sql="SELECT * FROM GASOLINERAS WHERE id=".$key;
        $con = $system->sql();
        if(count($con)>0){
            $system->table = 'gasolineras';
            $system->where = "id = '".$key."'";
            $res = $system->modificar(array(
                'estatus'=>0,
            ));
            if($res){
                echo json_encode(array('msg'=>true,'msj'=>'Gasolinera deshabilitada. por motivos de resguardar alguna planificación hecha con esta gasolinera y mantener los registros sin problemas la gasolinera pasa a un estado inhabilitado.'));
            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Error al eliminar gasolinera.'));    
            }
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error, imposible acceder a los datos de la gasolinera.'));
        }
    break;

    case 'modificar_gasolinera':
        $mod = $_POST['id_modificar'];
        unset($_POST['action'],$_POST['g91'],$_POST['g95'],$_POST['gdiesel'],$_POST['id_modificar']);
        $system->table = 'gasolineras';
        $system->where = "id = ".$mod;
        $res = $system->modificar($_POST);
        if($res){
            echo json_encode(array('msg'=>true,'msj'=>'La gasolinera fue modificada con éxito.'));
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar gasolinera.'));
        }
    break;

    case 'add_gasolina':
        unset($_POST['action']);
        $system->table = 'gasolineras_guia';
        $res=$system->guardar($_POST);
        if($res){
            $system->sql="SELECT * FROM almacenes_gasolineras where id=".$_POST['id_almacen'];
            $con = $system->sql();
            if(count($con)> 0){
                $system->table = 'almacenes_gasolineras';
                $system->where = "id = ".$_POST['id_almacen'];
                $res = $system->modificar(array(
                    'cantidad'=>$con[0]->cantidad + $_POST['cantidad'],
                    'disponible'=>$con[0]->disponible + $_POST['cantidad']
                ));
                if($res){
                    echo json_encode(array('msg'=>true,'msj'=>'El registro de entrada de gasolina fue agregado con éxito.'));
                }else{
                    echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar el almacen.')); 
                }
            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Error, imposible acceder a el almacen.'));    
            }
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error, imposible guardar el registro.')); 
        }
    break;

    case 'eliminar_guia':
        $system->sql="SELECT
        gasolineras_guia.cantidad,
        almacenes_gasolineras.cantidad AS al_cantidad,
        almacenes_gasolineras.disponible,
        gasolineras_guia.id_almacen,
        gasolineras_guia.fecha,
        gasolineras_guia.id
        FROM
        gasolineras_guia
        INNER JOIN almacenes_gasolineras ON gasolineras_guia.id_almacen = almacenes_gasolineras.id
        WHERE
        gasolineras_guia.id=".base64_decode($_GET['key']);
        $con = $system->sql();
        if(count($con)>0){
            if($con[0]->al_cantidad >= $con[0]->cantidad && $con[0]->disponible >= $con[0]->cantidad ){

                    $system->table = 'almacenes_gasolineras';
                    $system->where = "id = ".$con[0]->id_almacen;
                    $res = $system->modificar(array(
                        'cantidad'=>$con[0]->al_cantidad - $con[0]->cantidad,
                        'disponible'=>$con[0]->disponible - $con[0]->cantidad
                    ));
                    if($res){

                        $system->table = "gasolineras_guia";
                        $system->where = "id = ".$con[0]->id;
                        $res = $system->eliminar();
                        if($res){
                            echo json_encode(array('msg'=>true,'msj'=>'El registro de entrada de gasolina fue eliminado con éxito.'));
                        }else{
                            echo json_encode(array('msg'=>false,'msj'=>'Error, imposible eliminar el registro.'));
                        }

                    }else{
                        echo json_encode(array('msg'=>false,'msj'=>'Error, imposible modificar el almacen.')); 
                    }

            }else{
                echo json_encode(array('msg'=>false,'msj'=>'Error, la cantidad del registro es mayor que cantidad o disponibilidad del almacen.')); 
            }
            
        }else{
            echo json_encode(array('msg'=>false,'msj'=>'Error, imposible acceder al registro.')); 
        }
    break;
    
    
    default:
        echo 'No es valido ....';
    break;
  }

?>