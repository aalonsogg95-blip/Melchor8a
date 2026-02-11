<?php
//INCLUIR CONEXION 
require '../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
/////////////////////////////////////////////////


//VARIABLES
$nombre=$_POST['fieldNombre'];
$modalidad=$_POST['fieldModalidad'];
$costo=$_POST['fieldCosto'];
$sucursal=$_POST['fieldSucursal'];




//VALIDAR QUE LAS VARIABLES NO TENGAN CARACTERES ESPECIALES
    if(preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚ ]+$/', $nombre) and preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚ ]+$/', $modalidad)){

            //INSERTAR DATOS DEL SERVICIO
            $conexion->query("insert into servicios(ser_nombre, ser_modalidad, ser_costo, ser_sucursal) 
                            values ('$nombre','$modalidad','$costo','$sucursal')"); 
            $idservicio=mysqli_insert_id($conexion);
   
   }else{
       $idservicio=0;
   }
   
   
   echo json_encode($idservicio);