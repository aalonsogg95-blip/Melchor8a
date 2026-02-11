<?php
/****///DOCUMENTACION
//RECIBO QUE CONTIENEN SOLO UN SERVICIO Y COMPLEMENTOS
//EJEMPLO VISA O PASAPORTE CON HONORARIOS Y TRASLADO
//SE MUESTRAN LOS PAGOS ASIGANDOS SOLO A ESE SERVICIO


//FECHA
date_default_timezone_set('America/Mexico_City');


///////////////////////////////////////////////////
//VARIABLES

$recibo=json_decode($_GET['rec'],true);
$cliente=$recibo[0]["nombre"];
$telefono=$recibo[0]["telefono"];
$fecha=$recibo[0]["fecha"];
$total=$recibo[0]["total"];
$idventa=$recibo[0]["idventa"];
$detServicio=$recibo[0]["detServicio"];
$usser=$recibo[0]["usser"];


$sumPagos=0;
for($i=0; $i<sizeof($detServicio); $i++){
    $pagos=$detServicio[$i]["pagos"];
    for($e=0; $e<sizeof($pagos); $e++){
        $ver=$pagos[$e]["verificacion"];
        if($ver==1){
           $sumPagos+= $pagos[$e]["cantidad"];
        }
        
    }

}

$resto=$total-$sumPagos;


// $dia=substr($fecha, 0,2);
// $mes=intval(substr($fecha, 3,2));
// $anual=substr($fecha, 6,4);

    $dia=date("d");
    $mes=date("n");
    $anual=date("Y");
    $hora= date("g : i a"); 


//    $resto=$totalServicio-$totalPagos; 






    $meses = array("ninguno","Enero", "Febrero", "Marzo", 
    "Abril", "Mayo", "Junio", "Julio","Agosto","Septiembre",
    "Octubre","Noviembre","Diciembre");
$fechaFormat= $dia." de ".$meses[$mes]." de ".$anual;
///////////////////////////////////////////////////////////////////////
//INCLUIR LIBRERIA(PDF)

 require('fpdf/fpdf.php');

class PDF extends FPDF{
   
}

$pdf = new PDF('P','mm',array(72,800)); // TAMAÑO TICKET 80MM x 150 MM (LARGO APROX)
header("Content-Type: text/html; charset=iso-8859-1 ");
$pdf->AddFont('Poppins-semibold','','Poppins-SemiBold.php');
$pdf->AddFont('Poppins-light','','Poppins-Light.php');
$pdf->AddFont('GreatVibes-Regular','','GreatVibes-Regular.php');
$pdf->SetMargins(0, 0 , 0);

$pdf->AddPage();

//LOGO
$pdf->Image('../../img/logo_melchor8a.png',12,3,50,30);

//DATOS DE LA EMPRESA
$pdf->Ln(37);
$pdf->SetFont('Poppins-semibold','',8);
$pdf->Cell(70,4,'Victoria #190, Tecalitlan Jal.',0,1,'C');;
$pdf->SetFont('Poppins-light','',8);//FUENTE
$pdf->Cell(70,4,'Tel: 371 418 16 26 Horario: 8:30 am a 3:30 pm',0,1,'C');

$pdf->SetFont('Poppins-semibold','',8);
$pdf->Cell(70,4,utf8_decode('Pino Suárez #6, centro. Tuxpan Jal.'),0,1,'C');
$pdf->SetFont('Poppins-light','',8);//FUENTE
$pdf->Cell(70,4,'Tel: 371 417 38 05 Horario: 9 am a 4 pm',0,1,'C');


$pdf->SetFont('Poppins-semibold','',8);
$pdf->Cell(70,4,utf8_decode('Ramón Corona #304, centro. Tamazula Jal.'),0,1,'C');
$pdf->SetFont('Poppins-light','',8);//FUENTE
$pdf->Cell(70,4,'Tel: 358 416 91 00 Horario: 9 am a 7 pm',0,1,'C');


//  $pdf->Cell(10,4, " ",0,1,'c');
$pdf->SetFont('Poppins-semibold','',8);
$pdf->Cell(70,4,utf8_decode('Ma. de Jesús Ochoa Avalos'),0,1,'C');
$pdf->SetFont('Poppins-light','',8);//FUENTE
$pdf->Cell(70,4,utf8_decode($usser),0,0,'C');


//FECHA Y HORA
$pdf->Ln(8);
$pdf->SetFont('Poppins-light','',8);//FUENTE
$pdf->Cell(70,4,$fechaFormat."  ".$hora,0,1,'C');

//FOLIO
$pdf->Ln(2);
$pdf->SetFont('Poppins-semibold','',8);//FUENTE
$pdf->Cell(70,4,"Folio: $idventa",0,1,'C');

//DATOS DEL CLIENTE
$pdf->Ln(2);
$pdf->SetFont('Poppins-semibold','',9);//FUENTE
$pdf->Cell(70,4,utf8_decode("Recibí de:"),0,1,'C');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Cell(70,4,utf8_decode($cliente),0,1,'C');
$pdf->SetFont('Poppins-light','',9);//FUENTE
$pdf->Cell(70,4,utf8_decode($telefono),0,1,'C');
$pdf->Ln(2);
$pdf->SetFont('Poppins-semibold','',9);//FUENTE
$pdf->Cell(70,4,utf8_decode("La cantidad de: "),0,1,'C');
$pdf->SetFont('Poppins-light','',12);//FUENTE
$pdf->Cell(70,4,utf8_decode("$".number_format($sumPagos)),0,1,'C');

//SERVICIOS
$pdf->Ln(2);
$pdf->SetFont('Poppins-semibold','',9);//FUENTE
$pdf->Cell(70,4,"Servicios:",0,1,'C');
$pdf->SetFont('Poppins-light','',10);//FUENTE

//MOSTRAR SERVICIO Y COMPLEMENTOS



 for($d=0; $d<sizeof($detServicio); $d++){
    $extras=$detServicio[$d]["extras"];
    $pdf->MultiCell(70,4,utf8_decode($detServicio[$d]["servicio"]),0,'C');
    for($x=0; $x<sizeof($extras); $x++){
        // $com=$extras[$x]["complemento"];
        $pdf->MultiCell(70,4,utf8_decode($extras[$x]["complemento"]),0,'C');
    }

}
//  for($i=0; $i<$numser; $i++){  
//         // $pdf->Cell(3,4,"",0,0,'C');
//         $pdf->MultiCell(70,4,utf8_decode($extras[$i]["complemento"]),0,'C');
//  }



//SALDO
$pdf->Ln(5);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(50,4,"Total: ",0,0,'R');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Cell(20,4,"$".number_format($total),0,1,'L');

$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(50,4,"A cuenta: ",0,0,'R');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Cell(20,4,"$".number_format($sumPagos),0,1,'L');

$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(50,4,"Saldo: ",0,0,'R');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Cell(20,4,"$".number_format($resto),0,1,'L');


//CLAUSULA
$pdf->Ln(5);
$pdf->SetFont('Poppins-light','',9);//FUENTE
$pdf->Cell(10,4,"",0,0,'C');
$pdf->MultiCell(50,4,utf8_decode("*No hay reembolso en caso de cancelación"),0,'C');

//FIRMA
$pdf->Ln(10);
$pdf->SetFont('Poppins-semibold','',8);//FUENTE
$pdf->Cell(70,4,"________________________",0,1,'C');
$pdf->Cell(70,4,"Firma",0,1,'C');



$pdf->Output('tickets.pdf','I');
