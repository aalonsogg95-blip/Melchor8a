<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require '../conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
//////////////////////////////////////////

//VARIABLES
$idventacitas=$_POST['idcita'];
$fecha=trim($_POST['fieldFechaCita']);
if(empty($fecha)){
        $fecha="0000-00-00";
}
$hora=trim($_POST['fieldHoraCita']);
if(empty($hora)){
        $hora="00:00:00";
}
$lugar=trim($_POST['fieldLugarCita']);
if(empty($lugar)){
    $lugar="Na";
}
$usuario=$_POST['usuario'];



mysqli_query($conexion, "UPDATE ventas_citas SET
                cit_fechaCita='$fecha',  cit_horaCita='$hora', cit_lugar='$lugar', cit_usuario='$usuario'  WHERE id_ventacitas='$idventacitas' LIMIT 1");


//VALIDAR EDICCION DE CLIENTE
$buscarCita= mysqli_query($conexion, "SELECT count(*) from ventas_citas where id_ventacitas='$idventacitas' and cit_fechaCita='$fecha' and  cit_horaCita='$hora' and cit_lugar='$lugar' and cit_usuario='$usuario' ") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarCit = mysqli_fetch_array($buscarCita);


echo JSON_encode($buscarCit[0]);