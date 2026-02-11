<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////


//VARIABLES
$fieldDocumento=$_POST['fieldDocumento'];
 $idventaDet=$_POST['idventaDet'];
 $usuario=$_POST['usuario'];


//INSERTAR EN TABLA VENTA COMPLEMENTOS
$conexion->query("insert into ventas_documentos(doc_documento,doc_status,doc_usuario,numDetventa)
                             values ('$fieldDocumento',0,'$usuario',$idventaDet)"); 
           $idventaDoc=mysqli_insert_id($conexion);

echo json_encode($idventaDoc);
