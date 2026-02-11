<?php
//INCLUIR CONEXION 
require '../conexion.php';
//PASAR FUNCION A VARIABLE
$conn = conectarDB();
$conn->set_charset("utf8");
/////////////////////////////////////////////////

date_default_timezone_set('America/Mexico_City');
$fecha = date("Y-m-d"); 


//DATOS PERSONALES
$nombre=mysqli_real_escape_string($conn, $_POST['item1']);
$domicilio=mysqli_real_escape_string($conn, $_POST['item2']);
$telefono=mysqli_real_escape_string($conn, $_POST['item3']);
$municipio=mysqli_real_escape_string($conn, $_POST['item4']);
$estado=mysqli_real_escape_string($conn, $_POST['item5']);
$curp=mysqli_real_escape_string($conn, $_POST['item6']);
$usuario=mysqli_real_escape_string($conn, $_POST['usuario']);
$correo="Ninguno";



if(!empty($nombre) and !empty($domicilio) and !empty($telefono) and !empty($municipio) and !empty($estado) and !empty($curp) and !empty($usuario)){


     //BUSCAR
        $sql= mysqli_query($conn, "SELECT cli_nombre FROM clientes WHERE  cli_nombre='$nombre'");
        if(mysqli_num_rows($sql)>0){
            echo "<p><i class='fa-solid fa-circle-exclamation'></i> Cliente ya existe</p>";
        }else{

        
        //AGREGAR
        $sql2=mysqli_query($conn, "insert into clientes(cli_nombre, cli_domicilio, cli_telefono, cli_municipio, cli_estado, cli_fechaRegistro,cli_curp, cli_correo, cli_usuario) 
            values ('$nombre','$domicilio','$telefono','$municipio','$estado','$fecha','$curp','$correo','$usuario')");
        if($sql2){
            echo "success";
        }else{
            echo "error";
        }
        
     }
}else{
    echo "<i class='fa-solid fa-circle-exclamation'></i> * Campos obligatorios";
}
