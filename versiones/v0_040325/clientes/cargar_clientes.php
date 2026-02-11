<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require '../conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
//////////////////////////////////////////
//ZONA HORARIA
date_default_timezone_set('America/Mexico_City');

     	//VARIABLES
     	$fecha=date("Y-m-d");
//////////////////////////////////////////7
$clientes=array();


$mostrarCliente = mysqli_query($conexion, "SELECT id_cliente, cli_nombre, cli_domicilio, cli_telefono, cli_municipio, cli_usuario, cli_fechaRegistro,cli_estado, cli_curp, cli_correo from clientes order by cli_fechaRegistro desc") or die 
            ("Problemas en el select 4:".mysqli_error($conexion));
            while($mosCli=mysqli_fetch_row($mostrarCliente)){


                $dateDifference = abs(strtotime($mosCli[6]) - strtotime($fecha));
                $years  = floor($dateDifference / (365 * 60 * 60 * 24));
                $months = floor(($dateDifference - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
                $days   = floor(($dateDifference - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 *24) / (60 * 60 * 24));

                $hace="Hace";
                if($years==1){
                    if($months>1){
                    $year=$years." año,";
                    }else{
                        $year=$years." año";
                    }
                }else if($years>1){
                    if($months>1){
                             $year=$years." años,";
                        }else{
                            $year=$years." años";
                        }
                }else{
                    $year="";
                }


                if($months==1){
                    if($days>=1){
                        $month=$months." mes, ";
                    }else{
                        $month=$months." mes";
                    }
                }else if($months>1){
                    if($days>=1){
                        $month=$months." meses, ";
                    }else{
                        $month=$months." meses";
                    }
                }else{
                    $month="";
                }

                if($days==1){
                    $day=$days." día";
                }else if($days>=1){
                    $day=$days." días";
                }else{
                    $day="";
                    $hace="";
                }

                if($fecha==$mosCli[6]){
                    $day="Hoy";
                }

                $fec= date("d/m/Y", strtotime($mosCli[6]));
                $fechaFormat= $hace." ".$year." ".$month." ".$day;

                //BUSCAR PAGOS PENDIENTES DE CLIENTE
                $buscarPago = mysqli_query($conexion, "SELECT count(*) from ventas v
                inner join ventas_detalles vd on
                    vd.numventa=v.id_venta
                where v.numcliente='$mosCli[0]' and det_statusPago='0'") or die 
                            ("Problemas en el select 2:".mysqli_error($conexion));
                            $busPag = mysqli_fetch_array($buscarPago);

                //BUSCAR OBSERVACIONES DE CLIENTE
                $buscarObs = mysqli_query($conexion, "SELECT count(*) from observaciones where numcliente='$mosCli[0]'") or die 
                            ("Problemas en el select 2:".mysqli_error($conexion));
                            $busObs = mysqli_fetch_array($buscarObs);
    

                //BUSCAR SERVICIO VENCIDO
                $buscarVencido = mysqli_query($conexion, "SELECT count(*) from ventas v
                inner join ventas_detalles vd on
                    vd.numventa=v.id_venta
                where v.numcliente='$mosCli[0]' and det_vencimiento!='0000-00-00' and DATE(NOW())>DATE(det_vencimiento)") or die 
                            ("Problemas en el select 2:".mysqli_error($conexion));
                            $busVen = mysqli_fetch_array($buscarVencido);


                //BUSCAR VENTAS ELIMINADAS
                $buscarEliminada = mysqli_query($conexion, "SELECT count(*) from ventas v
                inner join ventas_detalles vd on
                    vd.numventa=v.id_venta
                where v.numcliente='$mosCli[0]' and (ven_status=0 or det_status=0)") or die 
                            ("Problemas en el select 2:".mysqli_error($conexion));
                            $busEli = mysqli_fetch_array($buscarEliminada);


                $cliente=[
                    "idcliente"=>$mosCli[0],
                    "nombre"=>$mosCli[1],
                    "domicilio"=>$mosCli[2],
                    "telefono"=>$mosCli[3],
                    "municipio"=>$mosCli[4],
                    "usuario"=>$mosCli[5],
                    "fecha"=>$fechaFormat,
                    "fechaFormat"=>$mosCli[6],
                    "estado"=>$mosCli[7],
                    "fechaNormal"=>$fec,
                    "observaciones"=>intval($busObs[0]),
                    "pagoPendiente"=>intval($busPag[0]),
                    "servicioVencido"=>intval($busVen[0]),
                    "curp"=>$mosCli[8],
                    "eliminadas"=>$busEli[0],
                    "correo"=>$mosCli[9]
                ];

                array_push($clientes, $cliente);
            }


echo JSON_encode($clientes);