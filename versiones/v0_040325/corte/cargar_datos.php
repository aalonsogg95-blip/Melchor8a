<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require '../conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
////////////////////////////////////////////////////

//VARIABLES
$fechaIni=$_POST['fieldFechaIni'];
$fechaFin=$_POST['fieldFechaFin'];
$empleado=$_POST['fieldEmpleado'];

$array=array();
//BUSCAR SERVICIOS VENDIDOS
$buscarServicios = mysqli_query($conexion, "SELECT sum(ven_cantidad) from ventas v
inner join clientes c on c.id_cliente = v.numcliente
where ven_usuario='$empleado' and ven_status!=0 and (ven_fechaServicio between '$fechaIni' and '$fechaFin')") or die ("Problemas en el select 2:".mysqli_error($conexion));
        $busSer = mysqli_fetch_array($buscarServicios);


        //BUSCAR PAGOS
        $buscarPagos = mysqli_query($conexion, "SELECT count(*) from ventas v
        inner join ventas_detalles vd on
        v.id_venta=vd.numventa
        inner join ventas_pagos vp on
        vp.numDetventa=vd.id_ventasdetalles
where pag_tipo=1 and pag_usuario='$empleado' and ven_status!=0 and (pag_fechaPago between '$fechaIni' and '$fechaFin')") or die ("Problemas en el select 2:".mysqli_error($conexion));
        $busPa = mysqli_fetch_array($buscarPagos);

        //BUSCAR DINERO EN PAGOS
        $buscarDinero = mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas v
        inner join ventas_detalles vd on
        v.id_venta=vd.numventa
        inner join ventas_pagos vp on
        vp.numDetventa=vd.id_ventasdetalles
where pag_tipo=1 and pag_usuario='$empleado' and ven_status!=0 and (pag_fechaPago between '$fechaIni' and '$fechaFin')") or die ("Problemas en el select 2:".mysqli_error($conexion));
        $dinPa = mysqli_fetch_array($buscarDinero);


        //GASTOS
        $buscarGastos = mysqli_query($conexion, "SELECT sum(gas_costo) from gastos
        where  gas_usuario='$empleado' and (gas_fecha between '$fechaIni' and '$fechaFin')") or die ("Problemas en el select 2:".mysqli_error($conexion));
        $busGa = mysqli_fetch_array($buscarGastos);

        //RESTO
        $resto=intval($dinPa[0])-intval($busGa[0]);

array_push($array, intval($busSer[0]), intval($busPa[0]), intval($dinPa[0]), intval($busGa[0]), $resto);

echo json_encode($array);