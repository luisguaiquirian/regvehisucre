<?php
	if(!isset($_SESSION)){
		session_start();
	}	
	if(isset($_GET['logout'])){
		$_SESSION = [];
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
	$this->Ln(12);
	$this->SetFont('Arial', '', 18);
	$this->Cell(190, 10, utf8_decode("IDENTIFICACIÓN DEL VEHÍCULO"),0, 0, 'C', 0);
	$this->Ln(8);
	$this->Ln(6);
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
    $this->Cell(0,10,''.$pag.' '.$this->PageNo().'/{nb}',0,0,'C');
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
users.nombre,
users.apellido,
unidades.qr,
unidades.placa
FROM
users
INNER JOIN unidades ON unidades.cod_afiliado = users.usuario
WHERE
unidades.id =".$user;
		$obj = $system->sql();
		
		


    $valor['nombres']=$obj[0]->nombre.' '.$obj[0]->apellido;
	$valor['qr']=$obj[0]->qr;
	$valor['placa']=$obj[0]->placa;



/* seleccionamos el tipo, estilo y tamaño de la letra a utilizar */
$pdf->SetFont('courier','B', 20);

$pdf->SetXY(36,79);
$pdf->Cell(10,13,"Propietario: "." ".utf8_decode($valor['nombres']),'C');
$pdf->SetXY(75,210);
$pdf->Cell(10,13,"PLACA: ".utf8_decode($valor['placa']),'C');

$pdf->Image($_SESSION['base_url'].$valor['qr'],50,100,110,110);

$pdf->Output('qr-vehiculo-'.$valor['placa'],'I');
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