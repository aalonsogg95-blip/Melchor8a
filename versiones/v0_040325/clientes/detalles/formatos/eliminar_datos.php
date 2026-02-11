<?php
//INCLUIR CONEXION 
require '../../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////

//VARIABLES
$idventaDet=$_POST['idventaDet'];


mysqli_query($conexion, "DELETE solicitud_visa FROM solicitud_visa
            WHERE numventaDet='$idventaDet'");

 //VALIDAR SOLICITUD ELIMINADA
 $buscarSolicitud = mysqli_query($conexion, "SELECT count(*) from solicitud_visa where numventaDet='$idventaDet'") or die 
 ("Problemas en el select 2:".mysqli_error($conexion));
 $buscarSol = mysqli_fetch_array($buscarSolicitud);

echo json_encode($buscarSol[0]);