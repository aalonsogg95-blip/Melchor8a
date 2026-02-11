<?php
// require('WriteHTML.php');
//VARIABLE
// $fechaCita=$_GET["fec"];
// $lugares=JSON_decode($_GET["lug"]);
 $datos=JSON_decode($_GET["i"], true);

 $totalServicio=$datos[0]["totalServicio"];
 $ubicacion=strtoupper($datos[0]["ubicacion"]);
 $mitad= $totalServicio/2;

//////////////////////////////////////////////
//FECHA
date_default_timezone_set('America/Mexico_City');

    $dia=date("d");
    $mes=date("n");
    $anual=date("Y");
    $hora= date("g : i a"); 

    $meses = array("ninguno","ENERO", "FEBRERO", "MARZO", 
    "ABRIL", "MAYO", "JUNIO", "JULIO","AGOSTO","SEPTIEMBRE",
    "OCTUBRE","NOVIEMBRE","DICIEMBRE");
$fechaFormat= $dia." DE ".$meses[$mes]." DE ".$anual;

///////////////////////////////////////////////////////////////////////
//INCLUIR LIBRERIA(PDF)
require('fpdf/fpdf.php');

class PDF extends FPDF{
   
}

$pdf = new PDF('P','mm','A4'); // TAMAÑO TICKET 80MM x 150 MM (LARGO APROX)
header("Content-Type: text/html; charset=iso-8859-1 ");
$pdf->AddFont('Poppins-semibold','','Poppins-SemiBold.php');
$pdf->AddFont('Poppins-light','','Poppins-Light.php');

// $pdf->SetMargins(0, 0 , 0);
#Establecemos los márgenes izquierda, arriba y derecha:
$pdf->SetMargins(10, 0 , 10);

#Establecemos el margen inferior:
$pdf->SetAutoPageBreak(true,25); 

$pdf->AddPage();


//LOGO
$pdf->Image('../../img/logo_melchor8a.png',12,3,40,25);

$pdf->Ln(8);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(190,4,utf8_decode("$ubicacion, JALISCO A ").$fechaFormat,0,1,'R');
$pdf->Ln(12);
$pdf->Cell(190,4,utf8_decode("CONTRATO DE PRESTACIÓN DE SERVICIOS"),0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Poppins-light','',10);//FUENTE
 $pdf->MultiCell(190,4,utf8_decode(
    "MELCHOR OCHOA ASOCIADOS, representado por la Sra. Ma. de Jesús Ochoa Avalos, se compromete a cumplir este contrato con el SOLICITANTE, comprometiendose a lo siguiente:"
),0,'J');

$pdf->Ln(6);

$pdf->Cell(20,4,"1)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "Hacer su cita para SOLICITUD DE VISA al SOLICITANTE, dependiendo de la disponibilidad de la agenda de la Embajada, entendiendose que las fechas de espera pueden ser en el año 2025 o 2026 con opción de adelanto. Por parte de la embajada de EEUU en México. Se ofrecerá al solicitante el correo electrónico que se creó para su trámite con el propósito de que pueda darnos a conocer los mensajes que le envíe la embajada."
),0,'J');


$pdf->Ln(4);
$pdf->Cell(20,4,"2)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "Proporcionar al SOLICITANTE el servicio de ASESORIA en cuanto a la documentación que ha de requerir para el día de su ENTREVISTA."
),0,'J');


$pdf->Ln(4);
$pdf->Cell(20,4,"3)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "Preparl@ para su entrevista, revisando la información que se envió de su perfil csocio económico, con su cuestionario en mano."
),0,'J');

$pdf->Ln(4);
$pdf->Cell(20,4,"4)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "Proporcionar el SERVICIO DE TRANSPORTACIÓN, las cuales serán dos citas, una al CAS y otra a la EMBAJADA, (con costo independiente, es decir el importe se determina a la fecha de las citas dependiendo el numero de solicitantes a transportar (minimo 6 solicitantes)."
),0,'J');

$pdf->Ln(4);
$pdf->Cell(20,4,"5)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "Darle servicio de ASISTENCIA durante sus citas, es decir formarlo en la fila y esperarl@ a que salga de las mismas para traerlo de regreso a su punto de parada."
),0,'J');

$pdf->Ln(4);
$pdf->Cell(20,4,"6)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "En caso de aprobación ENTREGA DE VISA, si lo desee el solicitante."),0,'FJ');

$pdf->Ln(4);
$pdf->Cell(20,4,"7)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "En caso de negación, nos comprometeremos a seguir insistiendo una vez más, previo acuerdo de fechas, haciendo de nuevo su solicitud de visa y usted pagará unicamente gastos, de acuerdo a los costos manejados al momento en que se de esta situación. (6 MESES)."
),0,'J');

$pdf->Ln(4);
$pdf->Cell(20,4,"8)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "Se hace de su conocimiento que NO VENDEMOS VISAS, ni tenemos acuerdos con la Embajada para aprobación de las mismas. La decisión de aprobar o negar es exclusivamente del Cónsul al momento de su entrevista. VENDEMOS servicios que le ayudarán a llevar las máximas posibilidades de aprobación únicamente y los testimonios que tenemos a la fecha, indican que la mayoría de solicitudes son aprobadas."
),0,'J');

$pdf->Ln(4);
$pdf->Cell(20,4,"9)",0,0,'R');
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(103,4,utf8_decode("LOS PRECIOS ESTÁN SUJETOS  a cambios sin previo aviso,"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Cell(67,4,"debido al cambio y cuota por parte ",0,1,'L');
$pdf->Cell(20,4," ",0,0,'R');
$pdf->Cell(29,4,"de la Embajada.",0,1,'L');
// $pdf->MultiCell(60,4,utf8_decode(
//     "debido al cambio y cuota por parte de la Embajada."
// ),1,'FJ');






$pdf->Ln(4);
$pdf->Cell(20,4,"10)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "En caso de que el SOLICITANTE, decida por algún motivo no continuar su trámite; el depósito no será reembolsable. Este quedá en depósito y será valido durante 6 meses en caso de que decida continuar."
),0,'J');

$pdf->Cell(20,4," ",0,0,'R');
$pdf->Cell(170,4,"Caso contrario lo pierde",0,1,'L');

$pdf->Cell(20,4," ",0,0,'R');
$pdf->Cell(170,4,"El SOLICITANTE, se compromente a: ",0,1,'L');







$pdf->Cell(20,4," ",0,0,'R');
$pdf->Cell(74,4,"1) pagar estos servicios por un costo de ",0,0,'L');
$pdf->SetFont('Poppins-semibold','',11);//FUENTE
$pdf->Cell(12,4,"$".number_format($totalServicio),0,0,'R');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Cell(83,4,utf8_decode("mismos que se pagarán al iniciar su solicitud"),0,1,'L');
$pdf->Cell(20,4," ",0,0,'R');
$pdf->Cell(54,4,utf8_decode("con el 50% por la cantidad de"),0,0,'L');
$pdf->SetFont('Poppins-semibold','',11);//FUENTE
$pdf->Cell(13,4,"$".number_format($mitad),0,0,'R');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Cell(18,4,utf8_decode("y el resto"),0,0,'L');
$pdf->SetFont('Poppins-semibold','',11);//FUENTE
$pdf->Cell(12,4,"$".number_format($mitad),0,1,'R');
$pdf->SetFont('Poppins-light','',10);//FUENTE


// $pdf->MultiCell(170,4,utf8_decode(
//     "1) pagar estos servicios por un costo de $".number_format($totalServicio)." mismos que se pagarán al iniciar su solicitud con el 50% por la cantidad de $".number_format($mitad). " y el resto $".number_format($mitad)
// ),1,'FJ');



$pdf->Cell(20,4," ",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "El día de la entrega de su información enviada a la embajada y antes de agendar su cita, aproximadamente 15 días después de iniciado su trámite."
),0,'J');

$pdf->Ln(3);
$pdf->Cell(20,4," 11)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "Brindamos servicio de transporte con costo adicional dependiendo el número de solicitantes por viaje."
),0,'J');

$pdf->Ln(3);
$pdf->Cell(20,4," 12)",0,0,'R');
$pdf->MultiCell(170,4,utf8_decode(
    "En caso de aprobación de visa, acepto que mi foto sea publicada en redes sociales de Melchor Ochoa Asociados: Si____ No____"
),0,'J');


// $pdf->Ln(3);
// $pdf->MultiCell(190,4,utf8_decode(
//     "Por parte de la embajada de EEUU en México. Se ofrecerá al solicitante el correo electrónico que se creó para su trámite con el propósito de que pueda darnos a conocer los mensajes que le envíe la embajada."
// ),0,'J');

// $pdf->Ln(3);
// $pdf->Cell(20,4," 12)",0,0,'R');
// $pdf->MultiCell(170,4,utf8_decode(
//     "En el precio del costo de su paquete de servicios esta incluido únicamente su transporte personal, si desea llevar acompañante, deberá indicarlo al momento de inicar su trámite para hacerle la reservación del mismo, con un costo de $550 pesos por cada cita."
// ),0,'J');

$pdf->Ln(3);
$pdf->MultiCell(190,4,utf8_decode(
    "Leídas estas claúsulas, y enteradas ambas partes del contenido de cada una, firman de conformidad."
),0,'J');


//FIRMAS
$pdf->Ln(9);
$pdf->Cell(90,6,"MA. DE JESUS OCHOA AVALOS","T",0,'C');
$pdf->Cell(10,6," ",0,0,'C');
$pdf->Cell(90,6," ","T",1,'C');
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(95,5,"REPRESENTANTE DE MELCHOR OCHOA ASOCIADOS",0,0,'C');
$pdf->Cell(95,5,"SOLICITANTE",0,0,'C');



$pdf->Output('contratoServicio.pdf','I');

