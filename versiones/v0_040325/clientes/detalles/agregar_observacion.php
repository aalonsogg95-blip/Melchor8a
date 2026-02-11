<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////
//ZONA HORARIA 
date_default_timezone_set('America/Mexico_City');
     

$hora= date("H:i:s");//HORA ACTUAL

//VARIABLES
$idcliente=$_POST['idcliente'];
$observacion=$_POST['fieldObservacion'];
$fecha=$_POST['fieldFechaObs'];
$usuario=$_POST['usuario'];



    //INSERTAR OBSERVACIONES
    $conexion->query("insert into observaciones(obs_observacion, obs_fecha,obs_hora,numcliente,obs_usuario) 
                    values ('$observacion','$fecha','$hora','$idcliente','$usuario')"); 
    $idobservacion=mysqli_insert_id($conexion);
   
   
   echo json_encode($idobservacion);