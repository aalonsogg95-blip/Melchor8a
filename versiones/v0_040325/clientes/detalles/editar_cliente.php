<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
///////////////////////////////////////////////
//ZONA HORARIA
date_default_timezone_set('America/Mexico_City');

//VARIABLES
$idcliente=$_POST['idcliente'];
$nombre=$_POST['fieldNombre'];
$domicilio=$_POST['fieldDomicilio'];
$telefono=$_POST['fieldTelefono'];
$municipio=$_POST['fieldMunicipio'];
$estado=$_POST['fieldEstado'];
$fecha=$_POST['fieldFecha'];
$usuario=$_POST['usuario'];
$curp=$_POST['fieldCurp'];
$correo=$_POST['fieldCorreo'];



mysqli_query($conexion, "UPDATE clientes SET
                cli_nombre='$nombre',  cli_domicilio='$domicilio', cli_telefono='$telefono', cli_municipio='$municipio', cli_estado='$estado', cli_fechaRegistro='$fecha', cli_curp='$curp',cli_usuario='$usuario', cli_correo='$correo' WHERE id_cliente='$idcliente' LIMIT 1");


//VALIDAR EDICCION DE CLIENTE
$buscarCliente= mysqli_query($conexion, "SELECT count(*) from clientes where id_cliente='$idcliente' and cli_nombre='$nombre' and cli_domicilio='$domicilio' and cli_telefono='$telefono' and cli_municipio='$municipio' and cli_estado='$estado' and cli_fechaRegistro='$fecha' and cli_usuario='$usuario' and cli_curp='$curp' and cli_correo='$correo'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarCli = mysqli_fetch_array($buscarCliente);

        $fec= date("d/m/Y", strtotime($fecha));


$datos=array($buscarCli[0], $fec);
   echo json_encode($datos);