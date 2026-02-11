<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require '../conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
//////////////////////////////////////////
//VARIABLES
$usuario=$_POST['usuario'];


//////////////////////////////////////////
$pagos=array();

//VALIDAR QUE USUARIO ESTA CONSULTANDO LA INFORMACIÓN
if($usuario=="admin"){
    //USUARIO ADMIN VE TODOS LOS PAGOS
$mostrarFecha = mysqli_query($conexion, "SELECT pag_fechaPago  from ventas_pagos vp
                inner join ventas_detalles vd on
            vd.id_ventasdetalles=vp.numDetventa
            inner join ventas v on
            v.id_venta= vd.numventa where ven_status=1 and det_status=1
                    group by pag_fechaPago") or die 
                        ("Problemas en el select 1:".mysqli_error($conexion));
                        while($mosfec=mysqli_fetch_row($mostrarFecha)){

                            $mes=intval(date("m", strtotime($mosfec[0])));
                            $anual=intval(date("Y", strtotime($mosfec[0])));
                            $fechaFormat=date("d/m/Y", strtotime($mosfec[0]));

                            $pago=[
                                "fecha"=>$mosfec[0],
                                "mes"=>$mes,
                                "fechaFormat"=>$fechaFormat,
                                "anual"=>$anual  
                            ];


                            $detPagos=[];
                //BUSCAR PAGOS
                $mostrarPagos = mysqli_query($conexion, "SELECT pag_cantidad, pag_tipo, pag_num,pag_verificacion,vp.numcliente,numDetventa,id_ventapago, pag_usuario  from ventas_pagos vp
                inner join ventas_detalles vd on
                vd.id_ventasdetalles=vp.numDetventa
                inner join ventas v on
                v.id_venta= vd.numventa
                 where pag_fechaPago='$mosfec[0]' and ven_status=1 and det_status=1") or die 
                        ("Problemas en el select 1:".mysqli_error($conexion));
                        while($mospag=mysqli_fetch_row($mostrarPagos)){

                           
                            //BUSCAR CLIENTE
                            $mostrarCliente= mysqli_query($conexion, "SELECT cli_nombre, cli_telefono, cli_domicilio, cli_municipio, cli_estado, cli_fechaRegistro, id_cliente from clientes where id_cliente='$mospag[4]' ") or die 
                            ("Problemas en el select 2:".mysqli_error($conexion));
                            $mosCli = mysqli_fetch_array($mostrarCliente);

                            $fec=date("d/m/Y", strtotime($mosCli[5]));


                                //BUSCAR SERVICIO VENDIDO
                                $mostrarServicio= mysqli_query($conexion, "SELECT CONCAT(det_servicio,' ',det_modalidad), det_costo from ventas_detalles where id_ventasdetalles='$mospag[5]' ") or die 
                                ("Problemas en el select 2:".mysqli_error($conexion));
                                $mosSer = mysqli_fetch_array($mostrarServicio);

                                

                            $detpago=[
                                "nombre"=>$mosCli[0],
                                "idcliente"=>$mosCli[6],
                                "telefono"=>$mosCli[1],
                                "domicilio"=>$mosCli[2],
                                "municipio"=>$mosCli[3],
                                "estado"=>$mosCli[4],
                                "fechaNormal"=>$fec,
                                "fechaFormat"=>$mosCli[5],
                                "servicio"=>$mosSer[0],
                                "cantidad"=>$mospag[0],
                                "tipo"=>$mospag[1],
                                "num"=>$mospag[2],
                                "verificacion"=>$mospag[3],
                                "idpago"=>$mospag[6],
                                "idventaDet"=>$mospag[5],
                                "usuario"=>$mospag[7],
                                "costoServicio"=>$mosSer[1]
                            ];

                            array_push($detPagos, $detpago);

                        }   
                        $pago["detPago"]=$detPagos;
                        array_push($pagos, $pago);
                    }
    }else{
        //USUARIO DE EMPLEADO, SOLO VE SUS PAGOS

        $mostrarFecha = mysqli_query($conexion, "SELECT pag_fechaPago  from ventas_pagos vp
        inner join ventas_detalles vd on
        vd.id_ventasdetalles=vp.numDetventa
        inner join ventas v on
        v.id_venta= vd.numventa
        where pag_usuario='$usuario' and ven_status=1 and det_status=1 group by pag_fechaPago") or die 
                        ("Problemas en el select 1:".mysqli_error($conexion));
                        while($mosfec=mysqli_fetch_row($mostrarFecha)){

                            $mes=intval(date("m", strtotime($mosfec[0])));
                            $anual=intval(date("Y", strtotime($mosfec[0])));
                            $fechaFormat=date("d/m/Y", strtotime($mosfec[0]));

                            $pago=[
                                "fecha"=>$mosfec[0],
                                "mes"=>$mes,
                                "fechaFormat"=>$fechaFormat,
                                "anual"=>$anual  
                            ];


                            $detPagos=[];
                //BUSCAR PAGOS
                $mostrarPagos = mysqli_query($conexion, "SELECT pag_cantidad, pag_tipo, pag_num,pag_verificacion,vp.numcliente,numDetventa,id_ventapago,pag_usuario  from ventas_pagos vp
                inner join ventas_detalles vd on
                vd.id_ventasdetalles=vp.numDetventa
                inner join ventas v on
                v.id_venta= vd.numventa
                 where pag_fechaPago='$mosfec[0]' and ven_status=1 and det_status=1 and pag_usuario='$usuario'") or die 
                        ("Problemas en el select 1:".mysqli_error($conexion));
                        while($mospag=mysqli_fetch_row($mostrarPagos)){

                           
                            //BUSCAR CLIENTE
                            $mostrarCliente= mysqli_query($conexion, "SELECT cli_nombre, cli_telefono, cli_domicilio, cli_municipio, cli_estado, cli_fechaRegistro, id_cliente from clientes where id_cliente='$mospag[4]' ") or die 
                            ("Problemas en el select 2:".mysqli_error($conexion));
                            $mosCli = mysqli_fetch_array($mostrarCliente);

                            $fec=date("d/m/Y", strtotime($mosCli[5]));


                                //BUSCAR SERVICIO VENDIDO
                                $mostrarServicio= mysqli_query($conexion, "SELECT CONCAT(det_servicio,' ',det_modalidad) from ventas_detalles where id_ventasdetalles='$mospag[5]' ") or die 
                                ("Problemas en el select 2:".mysqli_error($conexion));
                                $mosSer = mysqli_fetch_array($mostrarServicio);

                                

                             $detpago=[
                                 "nombre"=>$mosCli[0],
                                 "idcliente"=>$mosCli[6],
                                 "telefono"=>$mosCli[1],
                                "domicilio"=>$mosCli[2],
                                 "municipio"=>$mosCli[3],
                                 "estado"=>$mosCli[4],
                                 "fechaNormal"=>$fec,
                                 "fechaFormat"=>$mosCli[5],
                                "servicio"=>$mosSer[0],
                                 "cantidad"=>$mospag[0],
                                 "tipo"=>$mospag[1],
                                "num"=>$mospag[2],
                                "verificacion"=>$mospag[3],
                                "idpago"=>$mospag[6],
                                "idventaDet"=>$mospag[5],
                                "usuario"=>$mospag[7]
                             ];

                             array_push($detPagos, $detpago);

                         }   
                        $pago["detPago"]=$detPagos;
                        array_push($pagos, $pago);
                    }
    }

    
echo JSON_encode($pagos);