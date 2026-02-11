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

     	// //VARIABLES
     	// $fecha=date("Y-m-d");
//////////////////////////////////////////
$citas=array();

        $mostrarFechaCita = mysqli_query($conexion, "SELECT cit_fechaCita from clientes c
        inner join ventas ven on
            c.id_cliente=ven.numcliente 
            inner join ventas_detalles vd on
            vd.numventa=ven.id_venta
            inner join ventas_citas vc on
            vd.id_ventasdetalles=vc.numDetventa 
        where vd.det_statusServicio!=1 and det_status=1 and ven_status=1 group by cit_fechaCita desc") or die 
                        ("Problemas en el select 1:".mysqli_error($conexion));
                        while($mostrarcita=mysqli_fetch_row($mostrarFechaCita)){

                             //FECHA
                             if($mostrarcita[0]!="0000-00-00"){
                                    $dia=date("d", strtotime($mostrarcita[0]));
                                    $mes=date("n", strtotime($mostrarcita[0]));
                                    $anual=date("Y", strtotime($mostrarcita[0]));

                                    $meses = array("ninguno","Ene", "Feb", "Mar", 
                                    "Abr", "May", "Jun", "Jul","Ago","Sep",
                                    "Oct","Nov","Dic");
                                    $fech= $dia." de ".$meses[$mes]." de ".$anual;
                            }else{
                                $fech="";
                            }
                            

                            $cita=[
                                "fecha"=>$mostrarcita[0],
                                "fechaFormat"=>$fech
                            ];


                            $detcitas=array();
                        $mostrarCita = mysqli_query($conexion, "SELECT cli_nombre, cli_telefono, concat(det_servicio,' ',det_modalidad),cit_fechaCita,cit_lugar,id_ventacitas,id_cliente,cit_traslado,cit_horaCita,cit_usuario,id_ventasdetalles,cli_domicilio,cli_municipio, cli_usuario, cli_estado, cli_fechaRegistro, det_statusPago,cli_curp, det_pasaporteAnt, cli_correo  from clientes c
                        inner join ventas ven on
                        c.id_cliente=ven.numcliente 
                        inner join ventas_detalles vd on
                        vd.numventa=ven.id_venta
                        inner join ventas_citas vc on 
                        vd.id_ventasdetalles=vc.numDetventa
                        where vc.cit_fechaCita='$mostrarcita[0]' and vd.det_statusServicio!=1 and det_status=1 and ven_status=1 order by cit_horaCita asc") or die 
                        ("Problemas en el select 4:".mysqli_error($conexion));
                        while($mosCit=mysqli_fetch_row($mostrarCita)){

                            //TRASLADO
                            if($mosCit[7]==0){
                                $tras="No";
                            }else{
                                $tras="Si";
                            }

                            //FECHA
                            if($mosCit[3]!="0000-00-00"){
                                $fec=date("d/m/Y", strtotime($mosCit[3]));
                            }else{
                                $fec="Sin registro";
                            }
                            
                            //FECHA NORMAL DE CLIENTE
                            $fechaClienteNormal=date("d/m/Y", strtotime($mosCit[15]));

                            //HORA
                            if($mosCit[8]!="00:00:00"){
                            $hor=date("g:i a", strtotime($mosCit[8]));
                            }else{
                            $hor="Sin registro";
                            }

              

                            //OBTENER COSTO DE SERVICIO Y COMPLEMENTOS
                            $buscarCosto= mysqli_query($conexion, "SELECT det_costo from ventas_detalles
                            where id_ventasdetalles='$mosCit[10]'") or die 
                                ("Problemas en el select 2:".mysqli_error($conexion));
                                $busCos = mysqli_fetch_array($buscarCosto);
                           

                                $buscarComplementos= mysqli_query($conexion, "SELECT sum(com_costo) from ventas_complementos
                            where numDetventa='$mosCit[10]'") or die 
                                ("Problemas en el select 2:".mysqli_error($conexion));
                                $busCom = mysqli_fetch_array($buscarComplementos);

                                $total=intval($busCos[0])+intval($busCom[0]);

                                //BUSCAR PAGOS DEL CLIENTE AL SERVICIO
                                $buscarPagos= mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas_pagos
                                where numDetventa='$mosCit[10]'") or die 
                                    ("Problemas en el select 2:".mysqli_error($conexion));
                                    $busPag = mysqli_fetch_array($buscarPagos);

                                   $resto=$total-$busPag[0];


                            $detcita=[
                                "cliente"=>$mosCit[0],
                                "telefono"=>$mosCit[1],
                                "servicio"=>$mosCit[2],
                                "fechaCita"=>$mosCit[3],
                                "fechaCitaFormat"=>$fec,
                                "lugarCita"=>$mosCit[4],
                                "idventacitas"=>$mosCit[5],
                                "idcliente"=>$mosCit[6],
                                "traslado"=>$tras,
                                "horaCita"=>$mosCit[8],
                                "horaCitaFormat"=>$hor,
                                "usuario"=>$mosCit[9],
                                "idventasdetalles"=>$mosCit[10],
                                "domicilio"=>$mosCit[11],
                                "municipio"=>$mosCit[12],
                                "usuarioCliente"=>$mosCit[13],
                                "estado"=>$mosCit[14],
                                "fechaClienteFormat"=>$mosCit[15],
                                "fechaClienteNormal"=>$fechaClienteNormal,
                                "statusPago"=>$mosCit[16],
                                "curp"=>$mosCit[17],
                                "resto"=>$resto,
                                "passanterior"=>$mosCit[18],
                                "correo"=>$mosCit[19]
                                
                            ];

                            array_push($detcitas, $detcita);

                        }
                        $cita["detalles"]=$detcitas;
                array_push($citas, $cita);
        }

echo JSON_encode($citas);