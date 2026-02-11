<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
///////////////////////////////////////////////


//VARIABLES
$servicio=$_POST['servicio'];
$modalidad=$_POST['modalidad'];
$costo=$_POST['costo'];
$idservicio=$_POST['idservicio'];
$sucursal=$_POST['sucursal'];



mysqli_query($conexion, "UPDATE servicios SET
                ser_nombre='$servicio',  ser_modalidad='$modalidad', ser_costo=$costo, ser_sucursal='$sucursal' WHERE id_servicio='$idservicio' LIMIT 1");


//VALIDAR EDICCION DE SERVICIO
$buscarServicio= mysqli_query($conexion, "SELECT count(*) from servicios where id_servicio='$idservicio' and ser_nombre='$servicio' and  ser_modalidad='$modalidad' and ser_costo=$costo and ser_sucursal='$sucursal'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarSer = mysqli_fetch_array($buscarServicio);

   
   echo json_encode($buscarSer[0]);