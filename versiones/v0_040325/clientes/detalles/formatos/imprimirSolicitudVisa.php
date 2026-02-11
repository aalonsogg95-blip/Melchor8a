<?php

 $solicitud=JSON_decode($_GET["sol"], true);

 $usuario=$solicitud['usuario'];
 $fieldDS=$solicitud['fieldDS'];
 $fieldCorreo=$solicitud['fieldCorreo'];
 $fieldInicio=$solicitud['fieldInicio'];
 if($fieldInicio!=""){
    $fecInicio= date("d/m/Y", strtotime($fieldInicio));
}else{
    $fecInicio="";
}
 $fieldCitacas=$solicitud['fieldCitacas'];
 if($fieldCitacas!=""){
    $fecCitacas= date("d/m/Y", strtotime($fieldCitacas));
}else{
    $fecCitacas="";
}

 $fieldEmbajda=$solicitud['fieldEmbajda'];
 $fieldTiposervicio=$solicitud['fieldTiposervicio'];
 $fieldAprovado=$solicitud['fieldAprovado'];


$nombre=$solicitud["fieldNombre"];
$nacimiento= $solicitud["fieldLugarNacimiento"];
$curp= $solicitud["fieldCurp"];
$pasaporte= $solicitud["fieldPasaporte"];
$lugarPasaporte= $solicitud["fieldLugarPasaporte"];
$expedicion=$solicitud["fieldExpedicion"];
    if($expedicion!=""){
        $fecExpedicion= date("d/m/Y", strtotime($expedicion));
    }else{
        $fecExpedicion="";
    }
    
$vencimiento= $solicitud["fieldVencimiento"];
    if($vencimiento!=""){
        $fecVencimiento= date("d/m/Y", strtotime($vencimiento));
    }else{
        $fecVencimiento="";
    }
    
$domicilio= $solicitud["fieldDomicilio"];
$telefono= $solicitud["fieldTelefono"];
$estadoCivil=$solicitud["estadoCivil"];
$conyuge=$solicitud["fieldConyuge"];
$nacimientoConyuge= $solicitud["fieldNacimientoConyuge"];
$nacimientoPapa=$solicitud["fieldNacimientoPapa"];
$nacimientoMama=$solicitud["fieldNacimientoMama"];
$familiarEu=$solicitud["fieldFamiliarEu"];
$direccionEu=$solicitud["fieldDireccionEu"];
$gastos=$solicitud["fieldGastos"];
$domicilioGastos=$solicitud["fieldDomicilioGastos"];
$datosOcupacion=$solicitud["fieldDatosOcupacion"];
$renovacion=$solicitud["fieldRenovacion"];
$fechaRenovacion=$solicitud["fieldFechaRenovacion"];
if($fechaRenovacion!=""){
    $fechaRenovacion= date("d/m/Y", strtotime($fechaRenovacion));
}else{
    $fechaRenovacion="";
}
$lugarExpedicion=$solicitud["fieldLugarExpedicion"];
$rechazado=$solicitud["fieldRechazado"];
$ilegal=$solicitud['fieldilegal'];
$residencia=$solicitud["fieldResidencia"];
$comoViajar=$solicitud["comoViajar"];
$acompanantes=$solicitud["fieldAcompanantes"];
$fechaLlegada=$solicitud["fieldFechaLlegada"];
    if($fechaLlegada!=""){
        $fecLlegada= date("d/m/Y", strtotime($fechaLlegada));
    }else{
        $fecLlegada="";
    }
    
$estancia=$solicitud["fieldEstancia"];


switch($usuario){
    case 'admin': $sucursal="TECALITLÁN"; break;
    case 'cinthia': $sucursal="TUXPAN"; break;
    case 'yadhira': $sucursal="TECALITLÁN"; break;
    case 'elide': $sucursal="TAMAZULA"; break;
    case 'mayra': $sucursal="TAMAZULA"; break;
    case 'alondra': $sucursal="TECALITLÁN"; break;
}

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
require('../fpdf/fpdf.php');

class PDF extends FPDF{
   
}

$pdf = new PDF('P','mm','A4'); // TAMAÑO TICKET 80MM x 150 MM (LARGO APROX)
header("Content-Type: text/html; charset=iso-8859-1 ");
$pdf->AddFont('Poppins-semibold','','Poppins-SemiBold.php');
$pdf->AddFont('Poppins-light','','Poppins-Light.php');

// $pdf->SetMargins(0, 0 , 0);
#Establecemos los márgenes izquierda, arriba y derecha:
$pdf->SetMargins(10, 2 , 10, 0);

#Establecemos el margen inferior:
$pdf->SetAutoPageBreak(true,25); 

$pdf->AddPage();


//LOGO
$pdf->Image('../../../img/logo_melchor8a.png',12,3,40,25);

$pdf->Ln(8);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(190,4,utf8_decode($sucursal.", JALISCO A ").$fechaFormat,0,1,'R');
$pdf->Ln(7);
$pdf->SetFont('Poppins-semibold','',12);//FUENTE
$pdf->Cell(190,4,utf8_decode("SOLICITUD DE VISA"),0,1,'C');
$pdf->Ln(5);




//DS-160
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(35,4,utf8_decode("DS-160:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(155,4,utf8_decode($fieldDS),0,1,'L');
// $pdf->Ln(5);
//CORREO
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(35,4,utf8_decode("Correo:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(155,4,utf8_decode($fieldCorreo),0,1,'L');
// $pdf->Ln(5);
//FECHA DE INICIO
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(35,4,utf8_decode("Fecha de inicio:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(155,4,utf8_decode($fecInicio),0,1,'L');
// $pdf->Ln(5);
//FECHA CITA CAS
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(35,4,utf8_decode("Fecha cita CAS:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(155,4,utf8_decode($fecCitacas),0,1,'L');
// $pdf->Ln(5);
//EMBAJADA
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(35,4,utf8_decode("Embajada:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(155,4,utf8_decode($fieldEmbajda),0,1,'L');
// $pdf->Ln(5);
//APROVADO
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(35,4,utf8_decode("Aprobado:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(80,4,utf8_decode($fieldAprovado),0,0,'L');
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(25,4,utf8_decode("Tipo servicio:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(30,4,utf8_decode($fieldTiposervicio),0,1,'L');
$pdf->Ln(10);







//NOMBRE COMPLETO
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(35,4,utf8_decode("Nombre completo:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(155,4,utf8_decode($nombre),0,1,'L');
// $pdf->Ln(5);

///LUGAR Y FECHA DE NACIMIENTO
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(53,4,utf8_decode("Lugar y fecha de nacimiento:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(137,4,utf8_decode($nacimiento),0,1,'L');
// $pdf->Ln(5);

//CURP
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(11,4,utf8_decode("Curp:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(69,4,utf8_decode($curp),0,0,'L');


//NUMERO DE PASAPORTE
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(41,4,utf8_decode("Numero de pasaporte:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(69,4,utf8_decode($pasaporte),0,1,'L');
// $pdf->Ln(5);

//FECHA DE EXPEDICIÓN
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(33,4,utf8_decode("Fecha expedición:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(60,4,utf8_decode($fecExpedicion),0,0,'L');

//FECHA DE VENCIMIENTO
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(36,4,utf8_decode("Fecha vencimiento:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(61,4,utf8_decode($fecVencimiento),0,1,'L');
//LUGAR DE EXPEDICION
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(37,4,utf8_decode("Lugar de expedición:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(153,4,utf8_decode($lugarPasaporte),0,1,'L');

///LUGAR Y FECHA DE NACIMIENTO
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(37,4,utf8_decode("Domicilio completo:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(153,4,utf8_decode($domicilio),0,1,'L');
// $pdf->Ln(5);

///TELEFONOS
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(52,4,utf8_decode("Telefonos (casa y/o celular):"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(138,4,utf8_decode($telefono),0,1,'L');
// $pdf->Ln(5);

//ESTADO CIVIL
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(22,4,utf8_decode("Estado civil:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(168,4,utf8_decode($estadoCivil),0,1,'L');
// $pdf->Ln(5);

//NOMBRE DEL CONYUGE
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(97,4,utf8_decode("Nombre del conyuge (aun siendo viudo o divorciado):"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(93,4,utf8_decode($conyuge),0,1,'L');
// $pdf->Ln(5);

//LUGAR Y FECHA DE NACIMIENTO CONYUGE
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(76,4,utf8_decode("Lugar y fecha de nacimiento del conyuge:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(114,4,utf8_decode($nacimientoConyuge),0,1,'L');
// $pdf->Ln(5);

//NOMBRE Y FECHA DE NACIMIENTO DE PAPÁ
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(73,4,utf8_decode("Nombre y fecha de nacimiento de papá:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(117,4,utf8_decode($nacimientoPapa),0,1,'L');
// $pdf->Ln(5);

//NOMBRE Y FECHA DE NACIMIENTO DE MAMÁ
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(75,4,utf8_decode("Nombre y fecha de nacimiento de mamá:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(115,4,utf8_decode($nacimientoMama),0,1,'L');
// $pdf->Ln(5);


//MENCIONAR SI TIENE FAMILIARES EN EEUU
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->MultiCell(190,4,utf8_decode("Mencionar si tiene familiar en EEUU (papá, mamá, herman@s, espos@) anotar nombre completo y estatus migratorio:"),0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->MultiCell(190,4,utf8_decode($familiarEu),0,'L');
$pdf->Ln(5);


//NOMBRE, DIRECCIÓN CON CÓDIGO POSTAL Y TELÉFONO
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->MultiCell(190,4,utf8_decode("Nombre, dirección con código postal y teléfono a donde llegará en EEUU:"),0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->MultiCell(190,4,utf8_decode($direccionEu),0,'L');
$pdf->Ln(5);

//¿QUIEN PAGARÁ LOS GASTOS?
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(48,4,utf8_decode("¿Quien pagará los gastos?"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(142,4,utf8_decode($gastos),0,1,'L');
// $pdf->Ln(5);

//DOMICILIO DE QUIEN PAGARA LOS GASTOS
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(68,4,utf8_decode("Domicilio de quién pagará los gastos:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(122,4,utf8_decode($domicilioGastos),0,1,'L');
// $pdf->Ln(5);

//DATOS DE SU OCUPACIÓN
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->MultiCell(190,4,utf8_decode("Datos de su ocupación (empleo, estudio, sueldo mensual, nombre de jefe inmediato, dirección del negocio, empresa, escuela):"),0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->MultiCell(190,4,utf8_decode($datosOcupacion),0,'L');
$pdf->Ln(5);

//EN CASO DE RENOVACIÓN
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->MultiCell(190,4,utf8_decode("En caso de renovación, anotar las ultimas 5 visitas a EEUU: "),0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->MultiCell(190,4,utf8_decode($renovacion),0,'L');
$pdf->Ln(5);

//FECHA DE RENOVACION
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(57,4,utf8_decode("Fecha de expedición de su visa: "),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(133,4,utf8_decode($fechaRenovacion),0,'L');
$pdf->Ln(5);

//LUGAR DE EXPEDICION
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(38,4,utf8_decode("Lugar de expedición: "),0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(152,4,utf8_decode($lugarExpedicion),0,'L');
$pdf->Ln(5);

//EN CASO DE HABER SIDO RECHAZADO
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->MultiCell(190,4,utf8_decode("En caso de haber sido rechazad@, anotar fechas(s) y motivo (si lo conoce): "),0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->MultiCell(190,4,utf8_decode($rechazado),0,'L');
$pdf->Ln(5);

//USTED A INGRESADO ILEGALMENTE A EUA
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->MultiCell(190,4,utf8_decode("¿Usted ha entrado ilegalmente a EEUU alguna vez?, si es si, ¿De que forma entró?: "),0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->MultiCell(190,4,utf8_decode($ilegal),0,'L');
$pdf->Ln(5);


//MENCIONAR SI ALGUIEN HA TRAMITADO UNA SOLICITUD DE VISA
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->MultiCell(190,4,utf8_decode("Mencionar si alguien ha tramitado una solicitud de residencia en su nombre (fecha y nombre de la persona que lo ha solicitado):"),0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->MultiCell(190,4,utf8_decode($residencia),0,'L');
$pdf->Ln(5);


//¿COMO VIAJARAS?
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(31,4,utf8_decode("¿Como viajaras? "),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(159,4,utf8_decode($comoViajar),0,'L');
$pdf->Ln(5);


//SI ES ACOMPAÑADO, ANOTAR NOMBRES
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->MultiCell(190,4,utf8_decode("Si es acompañado, anotar los nombres:"),0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->MultiCell(190,4,utf8_decode($acompanantes),0,'L');
$pdf->Ln(5);

//FECHA PROBABLE DE LLEGADA
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(50,4,utf8_decode("Fecha probable de llegada:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(140,4,utf8_decode($fecLlegada),0,1,'L');
// $pdf->Ln(5);

//TIEMPO DE ESTANCIA
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(37,4,utf8_decode("Tiempo de estancia:"),0,0,'L');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->SetTextColor(255, 1, 1);
$pdf->Cell(153,4,utf8_decode($estancia),0,1,'L');
$pdf->Ln(15);

//FIRMA
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->MultiCell(190,4,utf8_decode("He leido la información contenida y estoy de acuerdo en darsela a la embajda de los EEUU para mi trámite de visa:"),0,'C');
$pdf->Ln(7);
$pdf->Cell(50,6," ",0,0,'C');
$pdf->Cell(90,6,"FIRMA","T",0,'C');
$pdf->Cell(50,6," ",0,0,'C');




$pdf->Output('solicitudVisa.pdf','I');

