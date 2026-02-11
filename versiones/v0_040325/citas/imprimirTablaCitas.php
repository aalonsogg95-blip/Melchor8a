<?php

//VARIABLE
$fechaCita=$_GET["fec"];
$lugares=JSON_decode($_GET["lug"]);
$citas=JSON_decode($_GET["cit"]);


///////////////////////////////////////////////////////////////////////
//INCLUIR LIBRERIA(PDF)
require('fpdf/fpdf.php');

class PDF extends FPDF{
   
}

$pdf = new FPDF('L','mm','A4'); // TAMAÑO TICKET 80MM x 150 MM (LARGO APROX)
header("Content-Type: text/html; charset=iso-8859-1 ");
$pdf->AddFont('Poppins-semibold','','Poppins-SemiBold.php');
$pdf->AddFont('Poppins-light','','Poppins-Light.php');

// Set margins (left, top, right)
$pdf->SetMargins(0, 15, 0);

$pdf->AddPage();




if($lugares){
    $lugaresLen=sizeof($lugares);
}else{
    $lugaresLen=0;
}


for($i=0; $i<$lugaresLen; $i++){
    $pdf->Ln(10);
    //MOSTRAR LUGAR
    $pdf->SetFont('Poppins-semibold','',14);
$pdf->Cell(50, 8,"Lugar:", 0, 0, 'R', 0);
$pdf->SetFont('Poppins-light','',14);
$pdf->Cell(50, 8, utf8_decode($lugares[$i]), 0, 0, 'L', 0);
    //MOSTRAR FECHA
    $fecha= date("d/m/Y", strtotime($fechaCita)); 
$pdf->SetFont('Poppins-semibold','',14);
$pdf->Cell(50, 8,"Fecha:", 0, 0, 'R', 0);
$pdf->SetFont('Poppins-light','',14);
$pdf->Cell(50, 8, utf8_decode($fecha), 0, 1, 'L', 0);
//CABECERA DE TABLA
$pdf->Ln(2);
$pdf->SetFont('Poppins-semibold','',12);

        $pdf->Cell(10, 8, '', 0, 0, 'C', 0);
        $pdf->Cell(6, 8, '', 0, 0, 'C', 0); 
        $pdf->Cell(95, 8, 'SOLICITANTE', 1, 0, 'C', 0);
        $pdf->Cell(37, 8, 'PAGO PENDIENTE', 1, 0, 'C', 0);
        $pdf->Cell(33, 8, 'TELEFONO', 1, 0, 'C', 0);
        $pdf->Cell(80, 8, 'SERVICIO', 1, 0, 'C', 0);
        $pdf->Cell(30, 8, 'HORA', 1, 0, 'C', 0);
        $pdf->Cell(10, 8, '', 0, 1, 'C', 0);


        if($citas){
            $cit=sizeof($citas);
        }else{
            $cit=0;
        }

        $cont=0;

        for($c=0; $c<$cit; $c++){                       
                   
            $pdf->SetFont('Poppins-semibold','',10);
            if($lugares[$i]==$citas[$c]->lugarCita){
                $cont++;
                $pdf->Cell(10, 6, '', 0, 0, 'C', 0);
                    // $pdf->Cell(95, 6, utf8_decode($citas[$c]->cliente." ".$citas[$c]->municipio), 1, 0, 'C', 0);
                    
                    $pdf->Cell(6, 8, $cont, 0, 0, 'C', 0); 
                    $pdf->Cell(65, 6, utf8_decode($citas[$c]->cliente), 1, 0, 'C', 0); 
                    $pdf->Cell(30, 6, utf8_decode($citas[$c]->municipio), 1, 0, 'C', 0);

                    $pdf->Cell(37, 6, "$".number_format($citas[$c]->resto), 1, 0, 'C', 0);

                        $pdf->Cell(33, 6, $citas[$c]->telefono, 1, 0, 'C', 0);
                        $pdf->Cell(80, 6, utf8_decode($citas[$c]->servicio), 1, 0, 'C', 0);
                        $pdf->Cell(30, 6, $citas[$c]->horaCitaFormat, 1, 0, 'C', 0);
                        $pdf->Cell(10, 6, '', 0, 1, 'C', 0);

                        $pdf->Cell(100, 6, utf8_decode("Curp: ".$citas[$c]->curp), 0, 0, 'C', 0);
                        $pdf->Cell(40, 6, utf8_decode("Correo: ".$citas[$c]->correo), 0, 0, 'C', 0);
                        $pos = strpos($citas[$c]->servicio, "Pasaporte");
                        $posp = strpos($citas[$c]->servicio, "pasaporte");

                        $posmod = strpos($citas[$c]->servicio, "Renovacion");
                        $posmodr = strpos($citas[$c]->servicio, "renovacion");

                        if(($pos!==false and $posmod!==false) or ($posp!== false and $posmodr!==false)){
                            $pdf->Cell(50, 6, utf8_decode("Num passaporte ant: ".$citas[$c]->passanterior), 0, 1, 'C', 0);
                        }else{
                            $pdf->Ln(6);
                        }
                        

                        $pdf->Ln(2);
            }
                    
        }

    }

$pdf->Output('tablaCitas.pdf','I');

