<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require '../../conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
//////////////////////////////////////////
//ZONA HORARIA
date_default_timezone_set('America/Mexico_City');

     	//VARIABLES
     	$fecha=date("Y-m-d");
//////////////////////////////////////////7
$ventas=array();
$idcliente=$_POST['idcliente'];


//TABLA DE VENTA
$mostrarVen = mysqli_query($conexion, "SELECT id_venta, ven_total, ven_fechaServicio, ven_usuario, ven_status from ventas where numcliente='$idcliente' order by id_venta desc") or die 
            ("Problemas en el select 4:".mysqli_error($conexion));
            while($mosVen=mysqli_fetch_row($mostrarVen)){
    
                 $fec= date("d/m/Y", strtotime($mosVen[2]));
                // $hora = date("g:i a", strtotime($mosObs[3]));

                $venta=[
                    "idventa"=>$mosVen[0],
                    "total"=>$mosVen[1],
                    "fecha"=>$fec,
                    "usser"=>$mosVen[3], 
                    "statusVenta"=>$mosVen[4]
                ];

                        //TABLA DETALLES DE VENTA
                        $detalles=array();
                        $mostrarDetven = mysqli_query($conexion, "SELECT id_ventasdetalles, det_servicio, det_modalidad, det_costo, det_statusServicio, det_statusPago, det_resultado, det_vencimiento, det_traslado,det_usuario,det_descuento,det_status,det_pasaporteAnt from ventas_detalles where numventa='$mosVen[0]' ") or die 
                        ("Problemas en el select 4:".mysqli_error($conexion));
                        while($mosDet=mysqli_fetch_row($mostrarDetven)){

                            $venFormat=date("d/m/Y", strtotime($mosDet[7]));
                            $detVenta=[
                                "idventaDet"=>$mosDet[0],
                                "servicio"=>$mosDet[1],
                                "modalidad"=>$mosDet[2],
                                "costo"=>$mosDet[3],
                                "statusServicio"=>$mosDet[4],
                                "statusPago"=>$mosDet[5],
                                "resultado"=>$mosDet[6],
                                "vencimiento"=>$mosDet[7],
                                "vencimientoFormat"=>$venFormat,
                                "traslado"=>$mosDet[8],
                                "usuario"=>$mosDet[9],
                                "descuento"=>$mosDet[10],
                                "statusDet"=>$mosDet[11],
                                "pasaporteAnt"=>$mosDet[12]
                            ];


                            //BUSCAR OBSERVACIONES DE VENTA ELIMINADA
                            if($mosVen[4]==0){
                                $id="v".$mosVen[0];
                            }else if($mosDet[11]==0){
                                $id="d".$mosDet[0];
                            }else{
                                $id="";
                            }
                            // echo $id;


                            if(!empty($id)){
                                $mostrarObservacionesEliminadas= mysqli_query($conexion, "SELECT obs_observacion, obs_usuario from ventas_observaciones_eliminadas where numventa='$id'") or die 
                                ("Problemas en el select 2:".mysqli_error($conexion));
                                $mosEli = mysqli_fetch_array($mostrarObservacionesEliminadas);

                                $obsEli=[
                                    "observacion"=>$mosEli[0],
                                    "usuario"=>$mosEli[1]
                                ];

                                $detVenta["obsEliminada"]=$obsEli;
                            }




                            //TABLA DE CITAS
                            $citas=array();
                            $mostrarCitas = mysqli_query($conexion, "SELECT id_ventacitas, cit_fechaCita, cit_horaCita, cit_lugar, cit_traslado,cit_usuario from ventas_citas where numDetventa='$mosDet[0]' order by id_ventacitas asc") or die 
                            ("Problemas en el select 2:".mysqli_error($conexion));
                            while($mosCit=mysqli_fetch_row($mostrarCitas)){

                             $horaCite=date("g:i a", strtotime($mosCit[2]));

                            // $detVenta["idcita"]=$mosCit[0];
                            // $detVenta["fechaCita"]=$mosCit[1];
                            // $detVenta["horaCita"]=$mosCit[2];
                            // $detVenta["horaCite"]=$horaCite;
                            // $detVenta["lugarCita"]=$mosCit[3];
                            // $detVenta["trasladoCita"]=$mosCit[4];
                            // $detVenta["citaUsuario"]=$mosCit[5];

                            $cita=[
                                "idcita"=>$mosCit[0],
                                "fechaCita"=>$mosCit[1],
                                "horaCita"=>$mosCit[2],
                                "horaCite"=>$horaCite,
                                "lugarCita"=>$mosCit[3],
                                "trasladoCita"=>$mosCit[4],
                                "citaUsuario"=>$mosCit[5]
                                ];
                                array_push($citas, $cita);
                            }
                            $detVenta["citas"]=$citas;



                            //TABLA COMPLEMENTOS(EXTRAS)
                             $extras=array();
                            $mostrarCom = mysqli_query($conexion, "SELECT id_ventascomplementos, com_complemento, com_costo,com_usuario from ventas_complementos where numDetventa='$mosDet[0]'") or die 
                            ("Problemas en el select 4:".mysqli_error($conexion));
                            while($mosCom=mysqli_fetch_row($mostrarCom)){

                                $extra=[
                                    "idextra"=>$mosCom[0],
                                    "complemento"=>$mosCom[1],
                                    "costo"=>$mosCom[2],
                                    "usuario"=>$mosCom[3]
                                ];
                                array_push($extras, $extra);
                            }
                            $detVenta["extras"]=$extras;

                            //TABLA DOCUMENTOS
                            $documentos=array();
                            $mostrarDoc = mysqli_query($conexion, "SELECT id_ventasDocumento,doc_documento, doc_status,doc_usuario from ventas_documentos where numDetventa='$mosDet[0]'") or die 
                            ("Problemas en el select 4:".mysqli_error($conexion));
                            while($mosDoc=mysqli_fetch_row($mostrarDoc)){

                                $documento=[
                                    "iddocumento"=>$mosDoc[0],
                                    "documento"=>$mosDoc[1],
                                    "status"=>$mosDoc[2],
                                    "usuario"=>$mosDoc[3]
                                ];
                                array_push($documentos, $documento);
                            }
                            $detVenta["documentos"]=$documentos;

                            //PAGOS
                            $pagos=array();
                            $mostrarPag = mysqli_query($conexion, "SELECT id_ventapago, pag_cantidad, pag_tipo, pag_num, pag_fechaPago, pag_hora, pag_verificacion, pag_usuario from ventas_pagos where numDetventa='$mosDet[0]'") or die 
                            ("Problemas en el select 4:".mysqli_error($conexion));
                            while($mosPag=mysqli_fetch_row($mostrarPag)){

                                $fecpag= date("d/m/Y", strtotime($mosPag[4]));

                                $pago=[
                                    "idpago"=>$mosPag[0],
                                    "cantidad"=>$mosPag[1],
                                    "tipo"=>$mosPag[2],
                                    "numero"=>$mosPag[3],
                                    "fechap"=>$mosPag[4],
                                    "fechaPag"=>$fecpag,
                                    "hora"=>$mosPag[5],
                                    "verificacion"=>$mosPag[6],
                                    "usuarioPag"=>$mosPag[7]
                                ];
                                array_push($pagos, $pago);
                            }
                            $detVenta["pagos"]=$pagos;
                            array_push($detalles, $detVenta);
                }
                
                $venta["detServicio"]=$detalles;

                array_push($ventas, $venta);


                //BUSCAR OBSERVACIONES DE ELIMINADO
                if($mosVen[4]==0){

                }
            }


echo JSON_encode($ventas);