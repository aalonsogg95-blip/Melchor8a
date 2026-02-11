<?php

//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////


$idobservacion=$_POST['id'];

//ELIMINAR CLIENTE
mysqli_query($conexion, "DELETE observaciones FROM observaciones
                WHERE id_observacion='$idobservacion'"); 



//VALIDAR PRODUCTO ELIMINADO
$buscarObservacion = mysqli_query($conexion, "SELECT count(*) from observaciones where id_observacion='$idobservacion'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarObs = mysqli_fetch_array($buscarObservacion);

echo json_encode($buscarObs[0]);