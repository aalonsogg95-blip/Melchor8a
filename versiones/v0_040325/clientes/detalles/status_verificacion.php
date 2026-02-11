<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////


//VARIABLES
 $idventaPago=$_POST['idpago'];
 $fieldVerificacion=$_POST['fieldVerificacion'];
 $idventaDet=$_POST['idventaDet'];
 $totalServicio=$_POST['totalServicio'];
//  $idcliente=$_POST['idcliente'];


    mysqli_query($conexion, "UPDATE ventas_pagos SET
                    pag_verificacion=$fieldVerificacion
                 WHERE id_ventapago='$idventaPago' LIMIT 1");
   
    //VALIDAR LA ACTUALIZACIÓN
    $buscarPago= mysqli_query($conexion, "SELECT count(*) from ventas_pagos where  
        id_ventapago='$idventaPago' and pag_verificacion=$fieldVerificacion") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarPag = mysqli_fetch_array($buscarPago);
    
        //VALIDAR SI SE REALIZO LA ACTUALIZACIÓN
        if($buscarPag[0]>0){
         //SI SE REALIZO LA ACTUALIZACION

               //VALIDAR SI SE CONCLUYO EL PAGO
                        $SumarPagos= mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas_pagos where numDetventa='$idventaDet' and pag_verificacion=1") or die ("Problemas en el select 2:".mysqli_error($conexion));
                        $sumarPag = mysqli_fetch_array($SumarPagos);

//                                  //COMPLEMENTOS
//                                  $SumarComplementos= mysqli_query($conexion, "SELECT sum(com_costo) from ventas_complementos where numDetventa='$idventaDet' ") or die ("Problemas en el select 2:".mysqli_error($conexion));
//                                  $sumarCom = mysqli_fetch_array($SumarComplementos);
//                                  if(!empty($sumarCom)){
//                                     $sumarCom=$sumarCom[0];
//                                  }else{
//                                     $sumarCom=0;
//                                  }

//                               $total=$costoServicio+$sumarCom;
                     if($sumarPag[0]>=$totalServicio){

                        mysqli_query($conexion, "UPDATE ventas_detalles SET
                              det_statusPago=1
                           WHERE id_ventasdetalles='$idventaDet'");
                     }else{
                        mysqli_query($conexion, "UPDATE ventas_detalles SET
                              det_statusPago=0
                           WHERE id_ventasdetalles='$idventaDet'");
                     }
        }else{
//            //NO SE REALIZO LA ACTUALIZACION

        }


 echo json_decode($buscarPag[0]);