<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////

//VARIABLES
$idventaCom=$_POST['idextra'];
$costoCom=$_POST['costo'];
 $totalVenta=$_POST['total'];
$idventa=$_POST['idventa'];



                        //ELIMINAR COMPLEMENTO DE VENTA
                        mysqli_query($conexion, "DELETE ventas_complementos FROM ventas_complementos
                        WHERE id_ventascomplementos='$idventaCom'"); 


                        //VALIDAR VENTA ELIMINADA
                        $buscarComplemento = mysqli_query($conexion, "SELECT count(*) from ventas_complementos where id_ventascomplementos='$idventaCom'") or die 
                                ("Problemas en el select 2:".mysqli_error($conexion));
                                $buscarCom = mysqli_fetch_array($buscarComplemento);
                       
                                //VALIDAR SI SE ELIMINO COMPLEMENTO
                                if($buscarCom[0]==0){
                                        //SI SE ELIMINO EL COMPLEMENTO, RESTAR EL COMPLEMENTO AL TOTAL DE LA VENTA
                                        $resta=$totalVenta-$costoCom;
                                      
                                       //EDITAR TOTAL DE VENTA
                                        mysqli_query($conexion, "UPDATE ventas SET
                                        ven_total='$resta'
                                        WHERE id_venta='$idventa' LIMIT 1");
                                }


echo json_encode($buscarCom[0]);