<?php
//INCLUIR CONEXION 
require '../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////


 $idcorte=$_POST['idcorte'];

    //ELIMINAR OBSERVACIONES
    mysqli_query($conexion, "DELETE cortes FROM cortes
                    WHERE id_cortes='$idcorte'"); 


 //VALIDAR CLIENTE ELIMINADO
$buscarCorte = mysqli_query($conexion, "SELECT count(*) from cortes where id_cortes='$idcorte' limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarCor = mysqli_fetch_array($buscarCorte);

 echo json_encode($buscarCor[0]);