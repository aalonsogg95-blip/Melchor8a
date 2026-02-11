<?php


 $datos=JSON_decode($_GET["i"], true);

 $totalServicio=$datos[0]["totalServicio"];
 $ubicacion=strtoupper($datos[0]["ubicacion"]);
 $cliente=strtoupper($datos[0]["Clinombre"]);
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

$pdf->Ln(12);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(190,4,utf8_decode("$ubicacion, JALISCO A ").$fechaFormat,0,1,'R');
$pdf->Ln(12);
$pdf->Cell(190,4,utf8_decode("CONTRATO DE PRESTACIÓN DE SERVICIOS (RENOVACIÓN)"),0,1,'C');
$pdf->Ln(5);




//TEXTOS
$pdf->SetFont('Poppins-light','',10);//FUENTE
 $pdf->MultiCell(190,4,utf8_decode(
    "CONTRATO DE PRESTACIÓN DE SERVICIOS SOLUCIONES MIGRATORIAS  MELCHOR OCHOA, representado por la Sra. Ma. de Jesús Ochoa Avalos, se compromete a cumplir este contrato con el SOLICITANTE, comprometiéndose a lo siguiente:"
),0,'J');

$pdf->Ln(6);

$pdf->Cell(10,4,"1)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "Hacer su cita para SOLICITUD DE VISA al SOLICITANTE,informándole  que las fechas de espera pueden ser variables ya que se depende totalmente de la disponibilidad de citas de la Embajada de EEUU, con opción de adelanto por parte de la misma , previa notificación a su correo designado para este trámite."
),0,'J');

$pdf->Ln(4);
$pdf->Cell(10,4,"2)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "Se pedirá al solicitante un correo electrónico con el propósito de que reciba  los mensajes que le envíe la embajada con respecto a su trámite y a su vez el mismo solicitante notifique a esta oficina."
),0,'J');


$pdf->Ln(4);
$pdf->Cell(10,4,"3)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "Proporcionar al SOLICITANTE el servicio de ASESORIA en cuanto a la documentación que ha de requerir para el día de su ENTREVISTA."
),0,'J');

$pdf->Ln(4);
$pdf->Cell(10,4,"4)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "Preparl@ para su entrevista, de manera personalizada, revisando la información que se envió de su perfil  socio económico a la Embajada con su cuestionario de preguntas y respuestas."
),0,'J');

$pdf->Ln(4);
$pdf->Cell(10,4,"5)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "Proporcionar el SERVICIO DE TRANSPORTACIÓN, las cuales serán dos citas, una al CAS y otra a la EMBAJADA, (con costo independiente, es decir el importe se determina a la fecha de las citas dependiendo el numero de solicitantes a transportar. "
),0,'J');

$pdf->Ln(4);
$pdf->Cell(10,4,"6)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "Darle servicio de ASISTENCIA durante sus citas (en caso de nosotros transportarlo) es decir formarlo en la fila y esperarl@ a que salga de las mismas para traerlo de regreso a su punto de partida. "
),0,'J');

$pdf->Ln(4);
$pdf->Cell(10,4,"7)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "En caso de aprobación, ENTREGAMOS SU VISA (en la oficina) si lo desea el solicitante. "
),0,'J');

$pdf->Ln(4);
$pdf->Cell(10,4,"8)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "En caso de negación, nos comprometeremos a seguir insistiendo una vez más, previo acuerdo de fechas, haciendo de nuevo su solicitud de visa y usted pagará precio especial para VISA rechazada, de acuerdo a los costos manejados al momento en que se de esta situación. "
),0,'J');

$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Ln(4);
 $pdf->MultiCell(190,4,utf8_decode(
    "Se hace de su conocimiento que NO VENDEMOS VISAS, ni tenemos acuerdos con la Embajada para aprobación de las mismas. La decisión de aprobar o negar es exclusivamente del Cónsul al momento de su entrevista. VENDEMOS servicios que le ayudarán a llevar las máximas posibilidades de aprobación únicamente y los testimonios que tenemos a la fecha, indican que la mayoría de solicitudes son aprobadas. "
),0,'J');

$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Ln(4);
$pdf->Cell(10,4,"9)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "LOS PRECIOS ESTÁN SUJETOS  a cambios sin previo aviso, debido al cambio y cuota por parte de la Embajada. "
),0,'J');


$pdf->Ln(4);
$pdf->Cell(10,4,"10)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "En caso de que el SOLICITANTE, decida por algún motivo no continuar su trámite; el depósito no será reembolsable. Este quedá en depósito y será valido durante 6 meses en caso de que decida continuar. Caso contrario, lo pierde"
),0,'J');


$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Ln(4);
$pdf->MultiCell(190,4,utf8_decode(
    "El SOLICITANTE, se compromete a: 1) pagar estos servicios por un costo de $".number_format($totalServicio)." pesos por concepto de RENOVACION DE VISA mismos que se pagarán al iniciar su solicitud con el 50% por la cantidad de $".number_format($mitad)." y el resto $".number_format($mitad)." El día de la entrega de su información enviada a la embajada y antes de agendar su cita, aproximadamente 15 días después de iniciado su trámite. "
),0,'J');



$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Ln(4);
$pdf->Cell(10,4,"11)",0,0,'R');
$pdf->MultiCell(180,4,utf8_decode(
    "En caso de aprobación de visa, acepto que mi foto sea publicada en redes sociales de SOLUCIONES MIGRATORIAS Melchor Ochoa:  Si____ No____ Leídas estas claúsulas, y enteradas ambas partes del contenido de cada una, firman de conformidad."
),0,'J');




//FIRMAS
$pdf->Ln(9);
$pdf->Cell(90,6,"MA. DE JESUS OCHOA AVALOS","T",0,'C');
$pdf->Cell(10,6," ",0,0,'C');
$pdf->Cell(90,6,$cliente,"T",1,'C');
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(95,5,"REPRESENTANTE DE MELCHOR OCHOA ASOCIADOS",0,0,'C');
$pdf->Cell(95,5,"SOLICITANTE",0,0,'C');



$pdf->Output('contratoServicioRenovacion.pdf','I');