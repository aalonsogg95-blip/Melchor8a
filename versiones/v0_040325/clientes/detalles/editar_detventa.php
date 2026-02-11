<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////

//VARIABLES
$idventaDet=$_POST['idventaDet'];
    $resultado=$_POST['fieldResultado'];
    $vencimiento=$_POST['fieldVencimiento'];
    $fieldNumeropas=$_POST['fieldNumeropas'];
    if($vencimiento==""){
        $vencimiento='0000-00-00';
    }


    if($fieldNumeropas==""){
        $fieldNumeropas="vacio";
    }



    //EDITAR
    mysqli_query($conexion, "UPDATE ventas_detalles SET
                         det_resultado='$resultado', det_vencimiento='$vencimiento', det_pasaporteAnt='$fieldNumeropas'
                      WHERE id_ventasdetalles=' $idventaDet' LIMIT 1");

                    //VALIDAR LA ACTUALIZACIÓN
                    $buscarVenta= mysqli_query($conexion, "SELECT count(*) from ventas_detalles where id_ventasdetalles='$idventaDet' and  det_resultado=$resultado and det_vencimiento='$vencimiento' and det_pasaporteAnt='$fieldNumeropas'
                    ") or die 
                        ("Problemas en el select 2:".mysqli_error($conexion));
                        $buscarVen = mysqli_fetch_array($buscarVenta);
                        //VALIDAR QUE LOS DATOS SE HAYAN ACTUALIZADO

                        if($buscarVen[0]>0){
                            //CAMBIAR STATUS DE SERVICIO DE FORMA AUTOMATICA
                            $buscarStatus= mysqli_query($conexion, "SELECT count(*) from ventas_detalles where id_ventasdetalles='$idventaDet' and  det_resultado!=0  limit 1") or die 
                                        ("Problemas en el select 2:".mysqli_error($conexion));
                                        $buscarSta = mysqli_fetch_array($buscarStatus);
                                        //VALIDAR QUE LOS DATOS DE RESULTADO Y VENCIMIENTO SEN DIFERENTES A 0
                                        if($buscarSta[0]>0){
                                            //SI SON DIFERENTES DE 0
                                            mysqli_query($conexion, "UPDATE ventas_detalles SET
                                                det_statusServicio='1'
                                            WHERE id_ventasdetalles=' $idventaDet' LIMIT 1");
                                        }else{
                                            //SON IGUALES A 0, NO HAY CAMBIOS EN LA INFORMACIÓN POR DEFAULT
                                            mysqli_query($conexion, "UPDATE ventas_detalles SET
                                                det_statusServicio='0'
                                            WHERE id_ventasdetalles=' $idventaDet' LIMIT 1");
                                        }
                            $resultado=$buscarVen[0];
                        }else{
                            $resultado=0;
                        }


echo json_decode($resultado);