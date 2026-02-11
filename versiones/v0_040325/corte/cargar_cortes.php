<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require '../conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
////////////////////////////////////////////////////

$cortes=array();
$mostrarCortes = mysqli_query($conexion, "SELECT * from cortes order by cor_fechaRegistro desc") or die 
                        ("Problemas en el select 2:".mysqli_error($conexion));
                        while($mostrarCor=mysqli_fetch_row($mostrarCortes)){

                            $fechaIni= date("d/m/Y", strtotime($mostrarCor[1]));
                            $fechaFin= date("d/m/Y", strtotime($mostrarCor[2]));
                            $fecha= date("d/m/Y", strtotime($mostrarCor[6]));

                            $hora= date("g:i A", strtotime($mostrarCor[7]));

                            $corte=[
                                'idcorte'=>$mostrarCor[0],
                                'fechaIni'=>$fechaIni,
                                'fechaFin'=>$fechaFin,
                                'cantidad'=>number_format($mostrarCor[3]),
                                'pagos'=>$mostrarCor[4],
                                'servicios'=>number_format($mostrarCor[5]),
                                'fecha'=>$fecha,
                                'hora'=>$hora,
                                'usuario'=>$mostrarCor[8]
                            ];

                            array_push($cortes, $corte);
                        }

echo json_encode($cortes);