<?
	Class Conexion
	{	
		public function conectarPostgre()
		{
			// conexión a mysql pero la nombro así para no modificar la libreria

			try
			{
				$dsn = 'mysql:host=localhost;dbname=regvehisucre';
				$nombre_usuario = 'root';
				$contraseña = '';
				$opciones = array(
					PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
					PDO::MYSQL_ATTR_INIT_COMMAND => "SET lc_time_names='es_ES'" 
				); 

				$gbd = new PDO($dsn, $nombre_usuario, $contraseña, $opciones);

				return $gbd;
			}
			catch(PDOException $e)
			{
				echo 'No se ha podido establecer la conexión, '.$e->message();
			}
		}
	}
?>