<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require '../conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
//////////////////////////////////////////
//ZONA HORARIA
date_default_timezone_set('America/Mexico_City');

     	//VARIABLES
     	$fecha=date("Y-m-d");
//////////////////////////////////////////7
$empleadas=array();


$mostrarEmpleadas = mysqli_query($conexion, "SELECT ses_usuario from sesiones") or die 
            ("Problemas en el select 4:".mysqli_error($conexion));
            while($mosEmp=mysqli_fetch_row($mostrarEmpleadas)){

                if($mosEmp[0]=="yadhira"){

                }else{
                    array_push($empleadas, $mosEmp[0]);
                }
            }

echo json_encode($empleadas);