<?php
//INCLUIR CONEXION 
require '../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////


//VARIABLES
$nombre=$_POST['fieldNombre'];
$domicilio=$_POST['fieldDomicilio'];
$telefono=$_POST['fieldTelefono'];
$municipio=$_POST['fieldMunicipio'];
$estado=$_POST['fieldEstado'];
$fecha=$_POST['fieldFecha'];
$curp=$_POST['fieldCurp'];
$usuario=$_POST['usuario'];
$correo="Ninguno";


//VALIDAR QUE LAS VARIABLES NO TENGAN CARACTERES ESPECIALES
    if(preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚÑ ]+$/', $nombre) and preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚ ]+$/', $telefono) and preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚ#Ñ ]+$/', $domicilio) and preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚÑ ]+$/', $municipio) and preg_match('/^[a-zA-Z0-9ñáéíóúÁÉÍÓÚÑ ]+$/', $estado)){

        //BUSCAR CLIENTE CON MISMOS DATOS
        $buscarCliente= mysqli_query($conexion, "SELECT id_cliente from clientes
                 where cli_nombre='$nombre' and cli_domicilio='$domicilio' and cli_telefono='$telefono' and cli_municipio='$municipio' and cli_estado='$estado' and cli_fechaRegistro='$fecha' and cli_curp='$curp' and cli_usuario='$usuario'") or die 
                    ("Problemas en el select 2:".mysqli_error($conexion));
                    $busCli = mysqli_fetch_array($buscarCliente);

            if(empty($busCli[0])){

                //INSERTAR DATOS DEL CLIENTE
            $conexion->query("insert into clientes(cli_nombre, cli_domicilio, cli_telefono, cli_municipio, cli_estado, cli_fechaRegistro,cli_curp, cli_correo, cli_usuario) 
            values ('$nombre','$domicilio','$telefono','$municipio','$estado','$fecha','$curp','$correo','$usuario')"); 
                $idcliente=mysqli_insert_id($conexion);
            }else{
                $idcliente=$busCli[0];
            }
    
   }else{
       $idcliente=0;
   }
   
   
   echo json_encode($idcliente);