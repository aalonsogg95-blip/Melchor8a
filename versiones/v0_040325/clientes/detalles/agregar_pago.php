<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////
//ZONA HORARIA 
date_default_timezone_set('America/Mexico_City');
     

$hora= date("H:i");//HORA ACTUAL

//SUMAR UN MINUTO A HORA
$segundos_horaInicial=strtotime($hora);
$segundos_minutoAnadir=1*60;
$nuevaHora=date("H:i",$segundos_horaInicial+$segundos_minutoAnadir);

//VARIABLES
$idcliente=$_POST['idcliente'];
$idventaDet=$_POST['idventaDet'];
$cantidad=$_POST['fieldCantidad'];
$fecha=$_POST['fieldFecha'];
$tipo=$_POST['fieldTipo'];
$numero=$_POST['fieldNumero'];
$costo=$_POST['costo'];
$totalExtra=$_POST['totalExtra'];

$usuario=trim($_POST['usuario']);
$verificacion=$_POST['fieldVerificacion'];


            $buscarPago= mysqli_query($conexion, "SELECT count(*) from ventas_pagos where pag_cantidad='$cantidad' and pag_tipo='$tipo' and pag_num='$numero' and pag_fechaPago='$fecha' and pag_verificacion='$verificacion' and numDetventa='$idventaDet' and numcliente='$idcliente' and pag_usuario='$usuario' and (pag_hora between '$hora' and '$nuevaHora')") or die ("Problemas en el select 2:".mysqli_error($conexion));
            $busPa = mysqli_fetch_array($buscarPago);

                if($busPa[0]==0){
                    //INSERTAR DATOS DEL CLIENTE
                        $conexion->query("insert into ventas_pagos(pag_cantidad, pag_tipo, pag_num, pag_fechaPago, pag_hora,pag_verificacion, numDetventa, numcliente,pag_editar,pag_usuario) 
                        values ('$cantidad',$tipo,'$numero','$fecha','$hora','$verificacion','$idventaDet','$idcliente',0,'$usuario')"); 
                        $idpago=mysqli_insert_id($conexion);

                        //OBTENER COSTO TOTAL DEL SERVICIO
                        // $costoServicio= mysqli_query($conexion, "SELECT det_costo from ventas_detalles where id_ventasdetalles='$idventaDet'") or die ("Problemas en el select 2:".mysqli_error($conexion));
                        // $costoSer = mysqli_fetch_array($costoServicio);

                        //VALIDAR SI SE CONCLUYO EL PAGO
                        $SumarPagos= mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas_pagos where numDetventa='$idventaDet' and numcliente='$idcliente' and pag_verificacion=1") or die ("Problemas en el select 2:".mysqli_error($conexion));
                        $sumarPag = mysqli_fetch_array($SumarPagos);

                                //COMPLEMENTOS
                                // $SumarComplementos= mysqli_query($conexion, "SELECT sum(com_costo) from ventas_complementos where numDetventa='$idventaDet' ") or die ("Problemas en el select 2:".mysqli_error($conexion));
                                // $sumarCom = mysqli_fetch_array($SumarComplementos);

                                // if(!empty($sumarCom)){
                                //     $sumarCom=$sumarCom[0];
                                // }else{
                                //     $sumarCom=0;
                                // }

                            $total=$costo+$totalExtra;
                        if($sumarPag[0]>=$total){

                        mysqli_query($conexion, "UPDATE ventas_detalles SET
                            det_statusPago=1
                        WHERE id_ventasdetalles='$idventaDet'");
                        }

                }else{
                    $idpago=0;   
                }
   
   
   echo json_encode($idpago);