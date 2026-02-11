<?php
//INCLUIR CONEXION 
require '../../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
/////////////////////////////////////////////////


//VARIABLES
$categoria=$_POST['categoria'];
$porcentaje=$_POST['porcentaje'];
$idservicio=$_POST['idservicio'];




//VALIDAR QUE LAS VARIABLES NO TENGAN CARACTERES ESPECIALES
    if(preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚ ]+$/', $categoria)){

            //INSERTAR DATOS DEL SERVICIO
            $conexion->query("insert into servicios_descuentos(des_categoria,des_porcentaje, numservicio) 
                            values ('$categoria','$porcentaje','$idservicio')"); 
            $iddescuento=mysqli_insert_id($conexion);
   
   }else{
       $iddescuento=0;
   }
   
   
   echo json_encode($iddescuento);