<?
    $system->sql = "SELECT t2.*,
                    (SELECT estado from estados where id = t1.estado) AS estado_nombre,
                    (SELECT municipio from municipios where id_municipio = t1.municipio and id_estado = t1.estado) AS municipio_nombre,
                    concat(t1.nombre,' ',t1.apellido) AS nombre_completo,
                    t1.telefono,
                    t3.modelo AS modelo_carro,
                    t4.marca AS marca_carro,
                    t5.ruta AS ruta_carro,
                    t6.tipo_unidad AS tipo_unidad_carro,
                    t7.lubricante AS lubricantes_carro,
                    t8.neumatico AS tipo_caucho
                    FROM
                    users AS t1
                    INNER JOIN unidades AS t2 ON t1.usuario = t2.cod_afiliado
                    INNER JOIN modelos_vehiculos AS t3 ON t3.id = t2.modelo
                    INNER JOIN marcas_vehiculos AS t4 ON t4.id = t2.marca
                    INNER JOIN rutas AS t5 ON t5.id = t2.ruta
                    INNER JOIN tipo_unidad AS t6 ON t6.id = t2.tipo_unidad
                    INNER JOIN lubricantes AS t7 ON t7.id = t2.tipo_lub
                    INNER JOIN cauchos AS t8 ON t8.id = t2.num_neu
                    WHERE
                    (t6.id = 14 OR t6.id = 7) AND t2.estado=".$_SESSION['edo']." and t2.municipio=".$_SESSION['mun'];

    $sql = $system->sql();
?>

<div id="modalMotos" class="modal fade" role="dialog" style="z-index: 1600;">
    <div class="modal-dialog" style="width: 80%;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header login-header" style="background-color: black; color: white;">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title"><i class="fas fa-motorcycle"></i> Motos Particulares municipio <?= $est[0]->municipio  ?></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                      <table class="table table-bordered table-responsive datatable-default">
                        <thead>
                          <tr>
                            <th class="text-center">Propietario</th>
                            <th class="text-center">Telefono</th>
                            <th class="text-center">Modelo-Placa</th>
                            <th class="text-center">Marca</th>
                            <th class="text-center">Ruta</th>
                            <th class="text-center">Tipo</th>
                            <th class="text-center">Lubricante</th>
                            <th class="text-center">Num Neumaticos</th>
                          </tr>
                        </thead>
                        <tbody class="text-center">
                          <?
                            foreach ($system->sql() as $row) {
                              echo "  <tr>
                                        <td>{$row->nombre_completo}</td>
                                        <td><span class='badge alert-danger'>{$row->telefono}</span></td>
                                        <td>{$row->modelo_carro}<br/>{$row->placa}</td>
                                        <td>{$row->marca_carro}</td>
                                        <td>{$row->ruta_carro}</td>
                                        <td>{$row->tipo_unidad_carro}</td>
                                        <td>{$row->lubricantes_carro}</td>
                                        <td>{$row->tipo_caucho}</td>
                                      </tr>";
                            }
                          ?>
                        </tbody>
                      </table>
                    </div>
                </div>
            </div><!-- fin modal-body -->
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div><!-- fin modal-content -->
    </div><!-- fin modal-dialog -->
</div> <!-- fin modal -->