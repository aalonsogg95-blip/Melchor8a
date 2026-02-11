<?php
//INCLUIR CONEXION 
require '../../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
/////////////////////////////////////////////////


//VARIABLES
$documento=$_POST['documento'];
$idservicio=$_POST['idservicio'];




//VALIDAR QUE LAS VARIABLES NO TENGAN CARACTERES ESPECIALES
    if(preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚ() ]+$/', $documento)){

            //INSERTAR DATOS DEL SERVICIO
            $conexion->query("insert into servicios_documentos(doc_documento, numservicio) 
                            values ('$documento','$idservicio')"); 
            $iddocumento=mysqli_insert_id($conexion);
   
   }else{
       $iddocumento=0;
   }
   
   
   echo json_encode($iddocumento);