<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////

//VARIABLES
$idcita=$_POST['idcita'];

        //ELIMINAR DOCUMENTO DE VENTA
        mysqli_query($conexion, "DELETE ventas_citas FROM ventas_citas
        WHERE id_ventacitas='$idcita'"); 

        //VALIDAR DOCUMENTO ELIMINADA
        $buscarCita = mysqli_query($conexion, "SELECT count(*) from ventas_citas where id_ventacitas='$idcita'") or die 
                ("Problemas en el select 2:".mysqli_error($conexion));
                $buscarCit = mysqli_fetch_array($buscarCita);
                    

echo json_encode($buscarCit[0]);