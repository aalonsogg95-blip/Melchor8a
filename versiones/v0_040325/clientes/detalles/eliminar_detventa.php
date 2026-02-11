<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////


$idventaDet=$_POST['idventaDet'];
$idventa=$_POST['idventa'];
$totalServicio=$_POST['totalServicio'];
$total=$_POST['total'];
 $cantidad=$_POST['cantidadServicios'];
 $usuario=$_POST['usuario'];
$observacion= $_POST['fieldCancelarObservacion'];
$statusDet=$_POST['statusDet'];

 if($usuario=="admin"){

    //ELIMINAR DOCUMENTOS RELACIONADOS A LA VENTA
    mysqli_query($conexion, "DELETE ventas_documentos FROM ventas_documentos
    WHERE numDetventa='$idventaDet'");
    
    //ELIMINAR COMPLEMENTOS RELACIONADOS A LA VENTA
    mysqli_query($conexion, "DELETE ventas_citas FROM ventas_citas
    WHERE numDetventa='$idventaDet'"); 

    //ELIMINAR PAGOS RELACIONADOS A LA VENTA
    mysqli_query($conexion, "DELETE ventas_pagos FROM ventas_pagos
    WHERE numDetventa='$idventaDet'"); 

    //ELIMINAR COMPLEMENTOS RELACIONADOS A LA VENTA
    mysqli_query($conexion, "DELETE ventas_complementos FROM ventas_complementos
    WHERE numDetventa='$idventaDet'");




                    //VALIDAR LA CANTIDAD DE SERVICIOS AGREGADOS A LA VENTA SEA MAYOR QUE 1
                    if($cantidad>1){
                        if(statusDet==1){
                            //SI HAY MAS DE UN SERVICIO
                            $resto=$total-$totalServicio;
                            $cantidad=$cantidad-1;

                                //ACTUALIZAR TOTAL DE LA VENTA
                                mysqli_query($conexion, "UPDATE ventas SET
                                ven_total=$resto, ven_cantidad=$cantidad
                            WHERE id_venta='$idventa' LIMIT 1");

                             //ELIMINAR OBSERVACIONES DE VENTA ELIMINADA
                            mysqli_query($conexion, "DELETE ventas_observaciones_eliminadas FROM ventas_observaciones_eliminadas
                    WHERE numventa='d$idventaDet'");
                        }
                        

                    }else{
                        //NO HAY MAS DE UN SERVICIO
                        //ELIMINAR VENTA
                        mysqli_query($conexion, "DELETE ventas FROM ventas
                        WHERE id_venta='$idventa'");

                         //ELIMINAR OBSERVACIONES DE VENTA ELIMINADA
                    mysqli_query($conexion, "DELETE ventas_observaciones_eliminadas FROM ventas_observaciones_eliminadas
                    WHERE numventa='v$idventa'");
                    
                    }

                   



    //ELIMINAR DETALLES DE VENTA
    mysqli_query($conexion, "DELETE ventas_detalles FROM ventas_detalles
    WHERE id_ventasdetalles='$idventaDet'"); 


    //VALIDAR VENTA ELIMINADA
    $buscarDetventa = mysqli_query($conexion, "SELECT count(*) from ventas_detalles where id_ventasdetalles='$idventaDet' limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarDet = mysqli_fetch_array($buscarDetventa);
     }else{


        //VALIDAR LA CANTIDAD DE SERVICIOS AGREGADOS A LA VENTA SEA MAYOR QUE 1
        if($cantidad>1){
            //SI HAY MAS DE UN SERVICIO
                $resto=$total-$totalServicio;
                $cantidad=$cantidad-1;

                //ACTUALIZAR TOTAL DE LA VENTA
                mysqli_query($conexion, "UPDATE ventas SET
                ven_total=$resto, ven_cantidad=$cantidad
            WHERE id_venta='$idventa' LIMIT 1");

            mysqli_query($conexion, "UPDATE ventas_detalles SET
            det_status=0
            WHERE id_ventasdetalles='$idventaDet' LIMIT 1");

             //INSERTAR OBSERVACION DE VENTA ELIMINADA
        $conexion->query("insert into ventas_observaciones_eliminadas(obs_observacion, obs_usuario, numventa)
        values ('$observacion','$usuario','d$idventaDet')"); 
        $idobs=mysqli_insert_id($conexion);


            //VALIDAR CAMBIO DE STATUS DE VENTA
        $buscarDetventa = mysqli_query($conexion, "SELECT count(*) from ventas_detalles where id_ventasdetalles='$idventaDet' and det_status=1 limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarDet = mysqli_fetch_array($buscarDetventa);

        }else{
            //NO HAY MAS DE UN SERVICIO
            //ELIMINAR VENTA
            // mysqli_query($conexion, "DELETE ventas FROM ventas
            // WHERE id_venta='$idventa'");
            mysqli_query($conexion, "UPDATE ventas SET
                    ven_status=0
                 WHERE id_venta='$idventa' LIMIT 1");

                  //INSERTAR OBSERVACION DE VENTA ELIMINADA
        $conexion->query("insert into ventas_observaciones_eliminadas(obs_observacion, obs_usuario, numventa)
        values ('$observacion','$usuario','v$idventa')"); 
        $idobs=mysqli_insert_id($conexion);

                 //VALIDAR CAMBIO DE STATUS DE VENTA
        $buscarDetventa = mysqli_query($conexion, "SELECT count(*) from ventas where id_venta='$idventa' and ven_status=1 limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarDet = mysqli_fetch_array($buscarDetventa);
        }
        

     }
                


echo json_encode($buscarDet[0]);