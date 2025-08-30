<?


	include_once './class/system.php';
	$system = new System;


	$system->sql = "SELECT usu from u";

	foreach ($system->sql() as $row) 
	{

		//$row->municipio = str_replace(' ', '_', trim($row->municipio));

            
				$system->table = 'unidades';
				$system->where = "cod_afiliado = ".$row->usu;

		$arreglo = [
					'cod_linea' => '179256560871'
				];
			$system->modificar($arreglo);
	}
	
echo 'Listo';
?>