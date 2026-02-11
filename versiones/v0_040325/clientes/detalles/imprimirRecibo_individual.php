<?php
/****///DOCUMENTACION
//RECIBO QUE CONTIENEN SOLO UN SERVICIO Y COMPLEMENTOS
//EJEMPLO VISA O PASAPORTE CON HONORARIOS Y TRASLADO
//SE MUESTRAN LOS PAGOS ASIGANDOS SOLO A ESE SERVICIO


//INCLUIR CONEXION 
// require '../../conexion.php';
// //PASAR FUNCION A VARIABLE
// $conexion = conectarDB();
// $conexion->set_charset("utf8");
//////////////////////////////////////////////
//FECHA
date_default_timezone_set('America/Mexico_City');

///////////////////////////////////////////////////
//VARIABLES

$recibo=json_decode($_GET['rec'],true);

$cliente=$recibo[0]["nombre"];
$telefono=$recibo[0]["telefono"];
$totalServicio=$recibo[0]["totalServicio"];
$cantidad=$recibo[0]["cantidad"];
$fecha=$recibo[0]["fechap"];
$servicio=$recibo[0]["servicio"];
$extras=$recibo[0]["ext"];
$hora=$recibo[0]["hora"];
$idventa=$recibo[0]["idventa"];
$totalPagos=$recibo[0]["totalPagos"];
$usuarioPag=$recibo[0]["usuarioPag"];

//DATOS DEL CLIENTE
// $buscarCliente= mysqli_query($conexion, "SELECT cli_nombre,cli_telefono from clientes where id_cliente='$idcliente' limit 1") or die 
//         ("Problemas en el select 2:".mysqli_error($conexion));
//         $buscarClien = mysqli_fetch_array($buscarCliente);






//DETALLES DEL SERVICIO
// $sumaCosto=0;
// $buscarVentas= mysqli_query($conexion, "SELECT concat(det_servicio,' ',det_tipo,' ',det_modalidad) as servicio,det_costo,numventa from ventas_detalles where id_ventasdetalles='$idventaDet' limit 1") or die 
//         ("Problemas en el select 2:".mysqli_error($conexion));
//         $buscarVen = mysqli_fetch_array($buscarVentas);
//               $sumaCosto+=$buscarVen[1];
//               array_push($arrayServicios,$buscarVen[0]);  

//         //COMPLEMENTOS
//         $buscarComplementos= mysqli_query($conexion, "SELECT count(*) from ventas_complementos where numDetventa='$idventaDet' limit 1") or die 
//         ("Problemas en el select 2:".mysqli_error($conexion));
//         $buscarCom = mysqli_fetch_array($buscarComplementos);
//         if($buscarCom[0]>0){
//                 $mostrarComplementos = mysqli_query($conexion, "SELECT com_complemento,com_costo from ventas_complementos where numDetventa='$idventaDet'") or die 
//                 ("Problemas en el select 2:".mysqli_error($conexion));
//                 while($mostrarCom=mysqli_fetch_row($mostrarComplementos)){
//                         array_push($arrayServicios,$mostrarCom[0]);
//                         $sumaCosto+=$mostrarCom[1];
//                 }
//         }

//DATOS DEL PAGO
// $buscarPagos= mysqli_query($conexion, "SELECT pag_cantidad,pag_fechaPago,pag_hora from ventas_pagos where id_ventapago='$idventaPago' and pag_verificacion=1 limit 1") or die 
//         ("Problemas en el select 2:".mysqli_error($conexion));
//         $buscarPag = mysqli_fetch_array($buscarPagos);
//         if(!empty($buscarPag[1])){
//                 //SI HAY PAGO
//                 $dia=date("d", strtotime($buscarUltimo[0]));
//                 $mes=date("n", strtotime($buscarUltimo[0]));
//                 $anual=date("Y", strtotime($buscarUltimo[0]));
//                 $hora= date("g : i a", strtotime($buscarUltimo[1]));    
//         }else{
//             //NO HAY PAGO //MOSTRAR FECHA ACTUAL
//             $dia=date("d");
//             $mes=date("n");
//             $anual=date("Y");
//             $hora= date("g : i a"); 
//         }

$dia=date("d", strtotime($fecha));
$mes=date("n", strtotime($fecha));
$anual=date("Y", strtotime($fecha));
$horaFormat= date("g : i a", strtotime($hora));    


    //SUMAR PAGOS
    // $sumarPagos= mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas_pagos where numDetventa='$idventaDet' and pag_verificacion=1") or die 
    // ("Problemas en el select 2:".mysqli_error($conexion));
    // $sumarPag = mysqli_fetch_array($sumarPagos);

   $resto=$totalServicio-$totalPagos; 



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
$pdf->Cell(70,4,utf8_decode($usuarioPag),0,0,'C');

//FECHA Y HORA
$pdf->Ln(8);
$pdf->SetFont('Poppins-light','',8);//FUENTE
$pdf->Cell(70,4,$fechaFormat."  ".$horaFormat,0,1,'C');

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
$pdf->Cell(70,4,utf8_decode("$".number_format($cantidad)),0,1,'C');

//SERVICIOS
$pdf->Ln(2);
$pdf->SetFont('Poppins-semibold','',9);//FUENTE
$pdf->Cell(70,4,"Servicios:",0,1,'C');
$pdf->SetFont('Poppins-light','',10);//FUENTE

//MOSTRAR SERVICIO Y COMPLEMENTOS

 $numser=sizeof($extras);
 $pdf->MultiCell(70,4,utf8_decode($servicio),0,'C');
 for($i=0; $i<$numser; $i++){  
        // $pdf->Cell(3,4,"",0,0,'C');
        $pdf->MultiCell(70,4,utf8_decode($extras[$i]["complemento"]),0,'C');
 }



//SALDO
$pdf->Ln(5);
$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(50,4,"Total: ",0,0,'R');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Cell(20,4,"$".number_format($totalServicio),0,1,'L');

$pdf->SetFont('Poppins-semibold','',10);//FUENTE
$pdf->Cell(50,4,"A cuenta: ",0,0,'R');
$pdf->SetFont('Poppins-light','',10);//FUENTE
$pdf->Cell(20,4,"$".number_format($cantidad),0,1,'L');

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
