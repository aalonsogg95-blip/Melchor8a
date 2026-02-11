<?php
//INCLUIR CONEXION 
require '../../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
/////////////////////////////////////////////////


//VARIABLES
$extra=$_POST['extra'];
$costo=$_POST['costo'];
$idservicio=$_POST['idservicio'];




//VALIDAR QUE LAS VARIABLES NO TENGAN CARACTERES ESPECIALES
    if(preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚ() ]+$/', $extra)){

            //INSERTAR DATOS DEL SERVICIO
            $conexion->query("insert into servicios_extras(ext_servicio, ext_costo, numservicio) 
                            values ('$extra','$costo','$idservicio')"); 
            $idextras=mysqli_insert_id($conexion);
   
   }else{
       $idextras=0;
   }
   
   
   echo json_encode($idextras);