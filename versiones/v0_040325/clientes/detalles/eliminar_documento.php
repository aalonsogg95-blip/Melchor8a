<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////

//VARIABLES
$idventaDoc=$_POST['iddocumento'];

                        //ELIMINAR DOCUMENTO DE VENTA
                        mysqli_query($conexion, "DELETE ventas_documentos FROM ventas_documentos
                        WHERE id_ventasDocumento='$idventaDoc'"); 

                        //VALIDAR DOCUMENTO ELIMINADA
                        $buscarDocumento = mysqli_query($conexion, "SELECT count(*) from ventas_documentos where id_ventasDocumento='$idventaDoc'") or die 
                                ("Problemas en el select 2:".mysqli_error($conexion));
                                $buscarDoc = mysqli_fetch_array($buscarDocumento);
                    

echo json_encode($buscarDoc[0]);