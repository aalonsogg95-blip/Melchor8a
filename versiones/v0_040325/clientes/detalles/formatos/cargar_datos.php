<?php
//INCLUIR CONEXION 
require '../../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////

$idventaDet=$_POST['idventaDet'];

$solicitudes=array();
//BUSCAR SOLICITUD
$buscarSolicitud= mysqli_query($conexion, "SELECT * from solicitud_visa where numventaDet='$idventaDet'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarSol = mysqli_fetch_array($buscarSolicitud);
    for($l=0; $l<39;$l++){
        array_push($solicitudes, $buscarSol[$l]);
    }

        
echo JSON_encode($solicitudes);