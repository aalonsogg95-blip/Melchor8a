<?php
//INCLUIR CONEXION 
require '../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////
//ZONA HORARIA 
date_default_timezone_set('America/Mexico_City');
     

$hora= date("H:i");//HORA ACTUAL

//SUMAR UN MINUTO A HORA
$segundos_horaInicial=strtotime($hora);
$segundos_minutoAnadir=1*60;
$nuevaHora=date("H:i",$segundos_horaInicial+$segundos_minutoAnadir);

$fecha=date("Y-m-d");//FECHA ACTUAL COMPLETA

//VARIABLES
$servicios=intval($_POST['fieldServicios']);
$pagos=intval($_POST['fieldPagos']);
$ingresos=intval($_POST['fieldIngresos']);
$fechaIni=$_POST['fieldFechaIni'];
$fechaFin=$_POST['fieldFechaFin'];
$fieldEmpleado=$_POST['fieldEmpleado'];


        //BUSCAR CLIENTE CON MISMOS DATOS
        $buscarCorte= mysqli_query($conexion, "SELECT count(*) from cortes
                 where cor_fechaIni='$fechaIni' and cor_fechaFin='$fechaFin' and cor_cantidad='$ingresos' and cor_pagos='$pagos' and cor_servicios='$servicios' and cor_fechaRegistro='$fecha' and cor_usuario='$fieldEmpleado' and (cor_hora between '$hora' and '$nuevaHora')") or die 
                    ("Problemas en el select 2:".mysqli_error($conexion));
                    $busCor = mysqli_fetch_array($buscarCorte);

                    if($busCor[0]==0){
                        $conexion->query("insert into cortes(cor_fechaIni, cor_fechaFin,cor_cantidad,cor_pagos,cor_servicios,cor_fechaRegistro, cor_hora, cor_usuario) 
                        values ('$fechaIni','$fechaFin','$ingresos','$pagos','$servicios','$fecha','$hora','$fieldEmpleado')"); 
                            $idcorte=mysqli_insert_id($conexion);
                    }else{
                        $idcorte=0;
                    }
           
   
   echo json_encode($idcorte);