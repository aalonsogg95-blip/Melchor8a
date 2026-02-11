<?php

//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////


$idventaPago=$_POST['idpago'];
$totalServicio=$_POST['totalServicio'];
$idventaDet=$_POST['idventaDet'];



//ELIMINAR PAGO
mysqli_query($conexion, "DELETE ventas_pagos FROM ventas_pagos
                WHERE id_ventapago='$idventaPago'"); 



        //VALIDAR PAGO ELIMINADO
        $buscarPago = mysqli_query($conexion, "SELECT count(*) from ventas_pagos where id_ventapago='$idpago' limit 1") or die 
                ("Problemas en el select 2:".mysqli_error($conexion));
                $buscarPag = mysqli_fetch_array($buscarPago);


        //VALIDAR SI SE CONCLUYO EL PAGO
        $SumarPagos= mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas_pagos where numDetventa='$idventaDet' and pag_verificacion=1") or die ("Problemas en el select 2:".mysqli_error($conexion));
        $sumarPag = mysqli_fetch_array($SumarPagos);

                //COMPLEMENTOS
                // $SumarComplementos= mysqli_query($conexion, "SELECT sum(com_costo) from ventas_complementos where numDetventa='$idventaDet' ") or die ("Problemas en el select 2:".mysqli_error($conexion));
                // $sumarCom = mysqli_fetch_array($SumarComplementos);
                // if(!empty($sumarCom)){
                //     $sumarCom=$sumarCom[0];
                // }else{
                //     $sumarCom=0;
                // }

            //   $total=$costoServicio+$sumarCom;
    if($sumarPag[0]<$totalServicio){

        mysqli_query($conexion, "UPDATE ventas_detalles SET
            det_statusPago=0
         WHERE id_ventasdetalles='$idventaDet'");
    }



 echo json_encode($buscarPag[0]);