<?php
//INCLUIR CONEXION 
require '../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////

//VARIABLE
$anual=$_POST['ano'];

///////////////////////////////////////////////////////////
//ARREGLOS 
    $clientesXmes = array();
    $ventasXmes = array();
    $ingresosXmes = array();

///CICLO PARA RECORRER LOS DIAS DEL MES
for($i=1;$i<13; $i++){
    
    //CLIENTES NUEVOS POR MES
    $contarClientes = mysqli_query($conexion, "SELECT count(*) from clientes where MONTH(cli_fechaRegistro)='$i' and year(cli_fechaRegistro)='$anual'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $coCli = mysqli_fetch_array($contarClientes);
    
    array_push($clientesXmes,$coCli[0]);
    
    //VENTAS POR MES
    $contarVentas = mysqli_query($conexion, "SELECT sum(ven_cantidad) from ventas v
    where ven_status!=0 and MONTH(ven_fechaServicio)='$i' and year(ven_fechaServicio)='$anual'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $coVen = mysqli_fetch_array($contarVentas);
    
    array_push($ventasXmes,number_format($coVen[0]));
    
    //INGRESOS POR MES
    $contarIngresos = mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas v
    inner join ventas_detalles vd on
    v.id_venta=vd.numventa
    inner join ventas_pagos vp on
    vp.numDetventa=vd.id_ventasdetalles
    where ven_status!=0 and MONTH(pag_fechaPago)='$i' and year(pag_fechaPago)='$anual'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $coIng = mysqli_fetch_array($contarIngresos);
        $coIng=intval($coIng[0]);

    array_push($ingresosXmes,$coIng);
}


$datos=array($clientesXmes, $ventasXmes, $ingresosXmes);
echo json_encode($datos);