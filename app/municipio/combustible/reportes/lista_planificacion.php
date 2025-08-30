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

class PDF extends FPDF

{

// Cabecera de página
function Header()
{
	$system = new System;
	$db = new Conexion();
    
    $id = base64_decode($_GET['id']);
    

    $system->sql = "SELECT
    planificacion.fecha,
    planificacion.hora,
    planificacion.codigo,
    gasolineras.referencia,
    gasolineras.nombre,
    gasolineras.telefono,
    tipo_gasolina.nombre AS nombre_gas
    FROM
    planificacion
    INNER JOIN tipo_gasolina ON planificacion.tipo_gasolina = tipo_gasolina.id
    INNER JOIN gasolineras ON planificacion.id_gasolinera = gasolineras.id
    WHERE
    planificacion.id =
    ".$id;
    
    $data = $system->sql();

    
    // Logo
    $this->Image($_SESSION['base_url'].'assets/images/banner.png' , 10 ,8, 275 , 25,'png');
	/*$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
	$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	$fecha = $dias[date('w',strtotime("- 6 hour"))]." ".date('d',strtotime("- 6 hour"))." de ".$meses[date('n')-1]. " del ".date('Y');*/
	$this->SetFont('Arial', '', 10);
	$this->Cell(18, 10, '', 0);
	$this->SetFont('Arial', '', 9);
	$this->Ln(11);
    $this->Ln(11);
    $this->Cell(270, 10, "Fecha: ".date("d/m/Y", strtotime($data[0]->fecha))." / CS: ".utf8_decode($data[0]->codigo)." / Gasolinera: ".$data[0]->nombre. " / Tipo: ".utf8_decode($data[0]->nombre_gas)." / Telf: ".$data[0]->telefono, 0, 0, 'R', 0);
	$this->Ln(4);
    $this->SetFillColor( 234, 236, 238 );
    $this->Rect(10, 45, 275 , 5, 'F');	
    //$this->Line(10, 65, 285, 65);
	//$this->Line(10, 60, 285, 60);
	$this->SetFont('Arial', 'I', 8);
	$this->Ln(4);
	$cedula = utf8_decode("CÉDULA");
	//$año = utf8_decode("AÑO");
	$this->Ln(4);
	$this->Cell(4, 8, 'N', 0,0,'C');
	$this->Cell(16, 8, $cedula, 0);
    $this->Cell(40, 8, "PROPIETARIO", 0,0,'L');
    $this->Cell(18, 8, "PLACA", 0,0);
    $this->Cell(30, 8, "SECTOR", 0,0);
    $this->Cell(80, 8, "ENTE", 0,0);
    $this->Cell(20, 8, "TELEFONO", 0,0);
    $this->Cell(15, 8, "CANTIDAD", 0,0,'L');
    $this->Cell(15, 8, "HORA", 0,0,'L');
    $this->Cell(20, 8, utf8_decode("¿ATENDIDO?"), 0,0);
    $this->Cell(15, 8, utf8_decode("SURTIDO"), 0,0);
	/*$this->Cell(60, 8, "ENTE", 0);
	//$this->Cell(8, 8, $año, 0);
	$this->Cell(10, 8, "GRUPO", 1);
	/*$this->Cell(100, 8, "TELEFONO", 0);
	$this->Cell(15, 8, "CANTIDAD ASIGNADA", 0);
	$this->Cell(20, 8, utf8_decode("¿ATENDIDO?"), 0);*/
	// Salto de línea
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
//$pdf = new PDF('P','mm','A4');
$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 7);
//CONSULTA

$id = base64_decode($_GET['id']);
    

    $system->sql = "SELECT
    planificacion.fecha,
    planificacion_unidades.cantidad_asignada,
    planificacion_unidades.telefono,
    tipo_ruta_ente.tipo_ruta,
    planificacion_unidades.placa,
    planificacion_unidades.hora,
    users.nacionalidad,
    users.cedula,
    users.nombre,
    users.apellido,
    users.nombre_linea,
    planificacion.codigo,
    planificacion.id
FROM
planificacion
LEFT JOIN planificacion_unidades ON planificacion.id = planificacion_unidades.id_planificacion
LEFT JOIN tipo_ruta_ente ON planificacion_unidades.tipo_ruta = tipo_ruta_ente.id_ruta
LEFT JOIN users ON planificacion_unidades.usuario = users.usuario
WHERE
planificacion.estado = ". $_SESSION['edo']." AND
    planificacion.municipio = ".$_SESSION['mun']." AND
    planificacion.id = ".$id."
ORDER BY
    planificacion_unidades.hora ASC,
    tipo_ruta_ente.tipo_ruta ASC,
    users.nombre_linea ASC
    ";

    $i = 1;
foreach ($system->sql() as $row) 
    {
        $nom = explode(" ",$row->nombre);
        $ape = explode(" ",$row->apellido);
        //$nombres = utf8_decode($nom[0].' '.$ape[0]);  
    $pdf->Cell(4, 5, $i, 0,0,'C');
	$pdf->Cell(16, 5, $row->nacionalidad.'-'.$row->cedula, 0,0,'L');      
    $pdf->Cell(40, 5, utf8_decode($nom[0].' '.$ape[0]), 0,0,'L');
    $pdf->Cell(18, 5, $row->placa, 0,0,'L');
    $pdf->Cell(30, 5, $row->tipo_ruta, 0,0,'L');
    $pdf->Cell(80, 5, utf8_decode(substr($row->nombre_linea, 0, 50)), 0,0,'L');
    $pdf->Cell(20, 5, $row->telefono, 0,0,'L');
    $pdf->Cell(15, 5, $row->cantidad_asignada." L", 0,0,'C');
    $pdf->Cell(15, 5, $row->hora, 0,0,'C');
    $pdf->Cell(20, 5, "SI___; NO___", 0,0,'C');
    $pdf->Cell(15, 5, "", 1,0,'C');
	/*$pdf->Cell(20, 5, $row->placa, 1,0,'L');
	$pdf->Cell(60, 5, $row->tipo_ruta, 1,0,'L');
	$pdf->Cell(10, 5, $row->nombre_linea, 1,0,'C');
    /*$pdf->Cell(100, 5, $row->telefono, 0,0,'L');
    $pdf->Cell(15, 5, $row->cantidad_asignada, 0,0,'L');
	$pdf->Cell(20, 5, "SI___; NO___", 0,0,'C');*/
        
    $pdf->Ln(6);
	$i++;
    }

$archivo = "Planilla de Verificación.pdf";

$pdf->Output($archivo, 'I');
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Planilla de Planificación</title>
</head>

<body>
</body>
</html>