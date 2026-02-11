<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require '../../conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
//////////////////////////////////////////
//ZONA HORARIA
date_default_timezone_set('America/Mexico_City');

     	//VARIABLES
     	$fecha=date("Y-m-d");
//////////////////////////////////////////7
$observaciones=array();
$idcliente=$_POST['idcliente'];


$mostrarObs = mysqli_query($conexion, "SELECT id_observacion,obs_observacion, obs_fecha, obs_hora, obs_usuario from observaciones where numcliente='$idcliente' order by obs_fecha desc") or die 
            ("Problemas en el select 4:".mysqli_error($conexion));
            while($mosObs=mysqli_fetch_row($mostrarObs)){
    
                $fec= date("d/m/Y", strtotime($mosObs[2]));
                $hora = date("g:i a", strtotime($mosObs[3]));

                $observacion=[
                    "idobs"=>$mosObs[0],
                    "observacion"=>$mosObs[1],
                    "fecha"=>$fec,
                    "hora"=>$hora,
                    "usuario"=>$mosObs[4]
                ];

                array_push($observaciones, $observacion);
            }


echo JSON_encode($observaciones);