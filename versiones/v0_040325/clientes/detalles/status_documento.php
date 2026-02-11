<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////


//VARIABLES
 $idventaDoc=$_POST['iddocumento'];
 $statusDoc=$_POST['status'];
 $usuario=$_POST['usuario'];

if($statusDoc==0){
    $statusDoc=1;
}else{
    $statusDoc=0;
}

    mysqli_query($conexion, "UPDATE ventas_documentos SET
                    doc_status=$statusDoc and doc_usuario='$usuario'
                 WHERE id_ventasDocumento='$idventaDoc' LIMIT 1");
   
    //VALIDAR LA ACTUALIZACIÓN
    $buscarDocumento= mysqli_query($conexion, "SELECT count(*) from ventas_documentos where  
        id_ventasDocumento='$idventaDoc' and doc_status=$statusDoc and doc_usuario='$usuario'
     limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarDoc = mysqli_fetch_array($buscarDocumento);
    


 echo json_decode($buscarDoc[0]);