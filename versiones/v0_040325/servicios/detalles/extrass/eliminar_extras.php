<?php
//INCLUIR CONEXION 
require '../../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////


$idextra=$_POST['idextra'];

//ELIMINAR DOCUMENTO
mysqli_query($conexion, "DELETE servicios_extras FROM servicios_extras
                WHERE id_servicioextra='$idextra'"); 



//VALIDAR EXTRA ELIMINADO
$buscarExtra = mysqli_query($conexion, "SELECT count(*) from servicios_extras where id_servicioextra='$idextra' limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarExt = mysqli_fetch_array($buscarExtra);

echo json_encode($buscarExt[0]);