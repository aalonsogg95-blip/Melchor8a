<?php
//INCLUIR CONEXION 
require '../../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////


$iddocumento=$_POST['iddocumento'];

//ELIMINAR DOCUMENTO
mysqli_query($conexion, "DELETE servicios_documentos FROM servicios_documentos
                WHERE id_serviciodocumento='$iddocumento'"); 



//VALIDAR DOCUMENTO ELIMINADO
$buscarDocumento = mysqli_query($conexion, "SELECT count(*) from servicios_documentos where id_serviciodocumento='$iddocumento' limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarDoc = mysqli_fetch_array($buscarDocumento);

echo json_encode($buscarDoc[0]);