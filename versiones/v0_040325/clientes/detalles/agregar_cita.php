<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////


//VARIABLES
$fieldFechaCitaO=trim($_POST['fieldFechaCitaO']);
$fieldHoraCitaO=trim($_POST['fieldHoraCitaO']);
$fieldLugarCitaO=trim($_POST['fieldLugarCitaO']);
$fieldTrasladoCitaO=trim($_POST['fieldTrasladoCitaO']);
 $idventaDet=$_POST['idventaDet'];
 $usuario=trim($_POST['usuario']);


//INSERTAR EN TABLA VENTA COMPLEMENTOS
$conexion->query("insert into ventas_citas(cit_fechaCita,cit_horaCita,cit_lugar,Cit_traslado,numDetventa,cit_usuario)
                             values ('$fieldFechaCitaO','$fieldHoraCitaO','$fieldLugarCitaO','$fieldTrasladoCitaO',$idventaDet,'$usuario')"); 
           $idventaDoc=mysqli_insert_id($conexion);

echo json_encode($idventaDoc);