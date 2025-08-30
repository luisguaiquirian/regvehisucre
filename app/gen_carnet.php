<?php
	if(!isset($_SESSION)){
		session_start();
	}	
	
	

    $_SESSION['base_url'] = $_SERVER['DOCUMENT_ROOT'].'/'.explode('/',$_SERVER['REQUEST_URI'])[1].'/';
	$_SESSION['base_url1'] = 'http://'.$_SERVER['HTTP_HOST'].'/'.explode('/',$_SERVER['REQUEST_URI'])[1].'/';


	require($_SESSION['base_url'].'lib/fpdf/fpdf.php');

    include_once $_SESSION['base_url'].'/class/system.php';

    System::validar_logueo();


class PDF extends FPDF

{

// Cabecera de página
function Header()
{
	$system = new System;
	$db = new Conexion();
    

    
    // Logo
    $this->Image($_SESSION['base_url'].'assets/images/banner.png' , 10 ,8, 190 , 25,'png');
	$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
	$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	$fecha = $dias[date('w',strtotime("- 6 hour"))]." ".date('d',strtotime("- 6 hour"))." de ".$meses[date('n')-1]. " del ".date('Y');
	$this->SetFont('Arial', '', 10);
	$this->Cell(18, 10, '', 0);
	$this->SetFont('Arial', '', 9);
	$this->Ln(11);
	$this->Ln(11);
	$this->Cell(190, 10, $fecha, 0, 0, 'R', 0);
	$this->Ln(8);
	$this->SetFont('Arial', '', 18);
	$this->Cell(190, 10, utf8_decode("CARNET DEL USUARIO"),0, 0, 'C', 0);
	$this->Ln(8);
}
// Pie de página
function Footer()
{
	$pag = utf8_decode("Página");
    // Posición: a 1,5 cm del final
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
	$this->Line(10, 280, 200, 280);
    // Número de página
    $this->Cell(0,10,''.$pag.' '.$this->PageNo().'/{nb}',0,0,0 ,0, 'L', 0);
}
    
}
$db = new Conexion();
$system = new System;
$pdf = new PDF('P','mm','A4');
//$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 7);   

		$user = base64_decode(trim($_GET['u']));

        $system->sql = "SELECT
                        users.id,
                        users.cod_linea,
                        users.usuario,
                        users.`password`,
                        users.perfil,
                        CONCAT( users.nacionalidad, '-', users.cedula ) AS ced,
                        users.nombre,
                        users.apellido,
                        users.telefono,
                        users.email,
                        users.direccion,
                        users.foto,
                        users.serial_cp,
                        users.cod_cp,
                        users.activo,
                        users.password_activo,
                        users.nac_lin,
                        users.rif,
                        users.nombre_linea,
                        users.tipo_ruta,
                        users.ruta,
                        users.gremio,
                        users.observaciones,
                        users.qr,
                        users.cant_socios,
                        CONCAT(municipios.municipio, '/', parroquias.parroquia ) AS proce,
                        tipo_ruta_ente.tipo_ruta AS tipor,
                        profesiones.profesion as prof
                        FROM
                        users
                        INNER JOIN estados ON estados.id_estado = users.estado
                        INNER JOIN municipios ON municipios.id_municipio = users.municipio AND municipios.id_estado = users.estado
                        INNER JOIN tipo_ruta_ente ON tipo_ruta_ente.id_ruta = users.tipo_ruta
                        LEFT JOIN profesiones ON profesiones.id = users.profesion
                        INNER JOIN parroquias ON parroquias.id_parroquia = users.parroquia AND parroquias.id_municipio = users.municipio AND parroquias.id_estado = users.estado
                        WHERE
                        users.id = $user AND
                        users.perfil = 5";
		$obj = $system->sql();
		
        $usu = $obj[0]->usuario;

        $system->sql = "SELECT
                        Count(*) AS num,
                        unidades.tipo_unidad,
                        rutas.ruta,
                        rutas.tipo_ruta,
                        tipo_ruta_ente.tipo_ruta as uso
                        FROM
                        unidades
                        INNER JOIN rutas ON rutas.id = unidades.ruta
                        INNER JOIN tipo_ruta_ente ON tipo_ruta_ente.id_ruta = rutas.tipo_ruta
                        WHERE
                        unidades.cod_afiliado ='".$usu."'";
		$obj2 = $system->sql();
		


    $valor['nombres']=$obj[0]->nombre.' '.$obj[0]->apellido;
	$valor['linea']=$obj[0]->nombre_linea;
	$valor['direccion']=$obj[0]->direccion;
	$valor['uso']=$obj[0]->tipor;
	$valor['cant_veh']=$obj2[0]->num;
	$valor['cod_carnet_patria']=$obj[0]->cod_cp;
	$valor['foto']=$obj[0]->foto;
	$valor['qr']=$obj[0]->qr;
	$valor['proce']=$obj[0]->proce;
	$valor['ced']=$obj[0]->ced;
	$valor['id']=$obj[0]->id;
	$valor['prof']=$obj[0]->prof;


/* seleccionamos el tipo, estilo y tamaño de la letra a utilizar */
$pdf->SetFont('courier','B', 9);

$pdf->Image($_SESSION['base_url'].'assets/images/carnet2.png',15,70,184,65,'png');
$pdf->SetXY(32.2,82);
$pdf->Cell(10,13,utf8_decode($valor['nombres']),0 ,0, 'L', 0);
$pdf->SetXY(32,84.5);
$pdf->SetFont('courier','B', 5);
if($obj[0]->tipo_ruta == "1"){
$pdf->Cell(10,63,utf8_decode($valor['linea']),0 ,0, 'L', 0);
}else{
    $pdf->SetFont('courier','B', 9);

    $pdf->Cell(10,62,utf8_decode($valor['proce']),0 ,0, 'L', 0);
}
$pdf->SetFont('courier','B', 7);
$pdf->SetXY(32,83.5);
$pdf->Cell(10,46,utf8_decode($valor['direccion']),0 ,0, 'L', 0);
$pdf->SetXY(32,82.5);
$pdf->SetFont('courier','B', 9);
$pdf->Cell(10,30,utf8_decode($valor['uso']),0 ,0, 'L', 0);
$pdf->SetXY(45,85);
$pdf->Cell(10,80,utf8_decode($valor['cant_veh']),0 ,0, 'L', 0);
$pdf->SetXY(70,85);
$pdf->Cell(10,80,utf8_decode($valor['ced']),0 ,0, 'L', 0);
$pdf->SetXY(165,61.5);
$pdf->Cell(30,117,utf8_decode($valor['id']),0 ,0, 'L', 0);
$pdf->SetXY(149,61.5);
$pdf->SetFont('Arial', 'B', 9);   
$pdf->Cell(40,130,utf8_decode($valor['prof']),0, 0, 'C', 0);
$pdf->SetFont('courier','B', 9);
    $a=56.2;
    $b=56.2;
    $pdf->SetFont('courier','B', 5.5);

    $system->sql = "SELECT * FROM unidades WHERE unidades.cod_afiliado ='".$usu."' limit 5";	

    foreach ($system->sql() as $row) 
    {
 
    $pdf->SetXY(120.2,$a);
    $pdf->Cell(10,110,utf8_decode($row->placa),0 ,0, 'L', 0);
    $a = $a + 3;
    }

    $system->sql = "SELECT * FROM unidades WHERE unidades.cod_afiliado ='".$usu."' LIMIT 5,5";	

    foreach ($system->sql() as $row2) 
    {
 
    $pdf->SetXY(130,$b);
    $pdf->Cell(10,110,utf8_decode($row2->placa),0 ,0, 'L', 0);
    $b = $b + 3;
    }

$pdf->Image($_SESSION['base_url'].'assets/images/fotos/'.$valor['foto'],78,87,25,30);

$pdf->Image($_SESSION['base_url'].$valor['qr'],154,83,29,29);

$pdf->Output('CarnetPropietario-'.$valor['ced'],'I');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Carnet</title>
</head>

<body>
</body>
</html>