<?php
//INCLUIR CONEXION 
require '../../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////


$iddescuento=$_POST['iddescuento'];

//ELIMINAR DESCUENTO
mysqli_query($conexion, "DELETE servicios_descuentos FROM servicios_descuentos
                WHERE id_serviciodescuento='$iddescuento'"); 



//VALIDAR DESCUENTO ELIMINADO
$buscarDescuento = mysqli_query($conexion, "SELECT count(*) from servicios_descuentos where id_serviciodescuento='$iddescuento' limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarDes = mysqli_fetch_array($buscarDescuento);

echo json_encode($buscarDes[0]);