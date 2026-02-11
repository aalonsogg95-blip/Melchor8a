<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////


$idventa=$_POST['idventa'];
$usuario=$_POST['usuario'];
$observacion= $_POST['fieldCancelarObservacion'];


//**LAS VENTAS SE ELIMINAN, SOLO SI SE INGRESA CON EL USUARIO ADMIN
//** SI SE INGRESO CON EL USUARIO DE UN EMPLEADO, SE PONEN EN STATUS ELIMINADO 

if($usuario=="admin"){

       
        //OBTENER ID DE VENTA DETALLES
        $mostrarDetalles = mysqli_query($conexion, "SELECT id_ventasdetalles from ventas_detalles where numventa='$idventa'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        while($mostrarDet=mysqli_fetch_row($mostrarDetalles)){
                $idventaDet=$mostrarDet[0];

                //ELIMINAR DOCUMENTOS RELACIONADOS A LA VENTA
                mysqli_query($conexion, "DELETE ventas_documentos FROM ventas_documentos
                WHERE numDetventa='$idventaDet'");
                
                //ELIMINAR COMPLEMENTOS RELACIONADOS A LA VENTA
                mysqli_query($conexion, "DELETE ventas_citas FROM ventas_citas
                WHERE numDetventa='$idventaDet'"); 

                //ELIMINAR COMPLEMENTOS RELACIONADOS A LA VENTA
                mysqli_query($conexion, "DELETE ventas_complementos FROM ventas_complementos
                WHERE numDetventa='$idventaDet'");
                
                //ELIMINAR PAGOS RELACIONADOS A LA VENTA
                mysqli_query($conexion, "DELETE ventas_pagos FROM ventas_pagos
                WHERE numDetventa='$idventaDet'"); 
        }


                        //ELIMINAR DETALLES DE VENTA
                        mysqli_query($conexion, "DELETE ventas_detalles FROM ventas_detalles
                        WHERE numventa='$idventa'"); 

                        //ELIMINAR VENTA
                        mysqli_query($conexion, "DELETE ventas FROM ventas
                        WHERE id_venta='$idventa'"); 

                        //ELIMINAR OBSERVACIONES DE VENTA ELIMINADA
                        mysqli_query($conexion, "DELETE ventas FROM ventas
                        WHERE numventa='d$idventa'");


                        //VALIDAR VENTA ELIMINADA
                        $buscarVenta = mysqli_query($conexion, "SELECT count(*) from ventas where id_venta='$idventa' limit 1") or die 
                                ("Problemas en el select 2:".mysqli_error($conexion));
                                $buscarVen = mysqli_fetch_array($buscarVenta);

                                //ELIMINAR OBSERVACIONES DE VENTA ELIMINADA
                mysqli_query($conexion, "DELETE ventas_observaciones_eliminadas FROM ventas_observaciones_eliminadas
                WHERE numventa='v$idventa'"); 
}else{

        mysqli_query($conexion, "UPDATE ventas SET
                    ven_status=0
                 WHERE id_venta='$idventa' LIMIT 1");


        //INSERTAR OBSERVACION DE VENTA ELIMINADA
        $conexion->query("insert into ventas_observaciones_eliminadas(obs_observacion, obs_usuario,numventa)
        values ('$observacion','$usuario','v$idventa')"); 
        $idobs=mysqli_insert_id($conexion);


        //VALIDAR STATUS ELIMINADO DE VENTA
        $buscarVenta = mysqli_query($conexion, "SELECT count(*) from ventas where id_venta='$idventa' and ven_status=1 limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarVen = mysqli_fetch_array($buscarVenta);

}
        


echo json_encode($buscarVen[0]);