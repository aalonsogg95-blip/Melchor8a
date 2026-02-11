<?php
//INCLUIR CONEXION 
require '../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////

//VARIABLE
$mes=$_POST["mes"];
$anual=$_POST['anual'];

$cantDias= array('0',32,29,32,31,32,31,32,32,31,32,31,32);

//DIAS
    $dias = array('','Lunes','Martes','Miercoles','Jueves','Viernes','Sabado', 'Domingo');


$ventas=array();
//CICLO PARA RECORRER LOS DIAS DEL MES
for($i = 1; $i <$cantDias[$mes]; $i++){
        //FECHA PARA SELECCIONAR EL DIA DE LA SEMANA
            $fecha = $anual."-".$mes."-".$i;
            //OBTENER EL DIA DE LA SEMANA
        	$no = date("N", strtotime($fecha));

//CLIENTES POR DIA
$contarClientes = mysqli_query($conexion, "SELECT count(*) from clientes where year(cli_fechaRegistro)='$anual' and MONTH(cli_fechaRegistro)='$mes' and day(cli_fechaRegistro)='$i'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $contarClien = mysqli_fetch_array($contarClientes);
        $contarCli=number_format($contarClien[0]);


//SERVICIOS VENDIDOS POR DÍA
$contarServicios = mysqli_query($conexion, "SELECT sum(ven_cantidad) from ventas v 
where ven_status!=0 and year(ven_fechaServicio)='$anual' and MONTH(ven_fechaServicio)='$mes' and day(ven_fechaServicio)='$i'") or die ("Problemas en el select 2:".mysqli_error($conexion));
        $contarServi = mysqli_fetch_array($contarServicios);
        $contarSer=number_format($contarServi[0]);


//INGRESOS POR DÍA
$contarIngresos = mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas v
inner join ventas_detalles vd on
v.id_venta=vd.numventa
inner join ventas_pagos vp on
vp.numDetventa=vd.id_ventasdetalles
where ven_status!=0 and year(pag_fechaPago)='$anual' and MONTH(pag_fechaPago)='$mes' and day(pag_fechaPago)='$i' and pag_verificacion=1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $contarIngre = mysqli_fetch_array($contarIngresos);
        $contarIng=$contarIngre[0];


//GASTOS POR DIA 
$contarGastos = mysqli_query($conexion, "SELECT sum(gas_costo) from gastos
where year(gas_fecha)='$anual' and MONTH(gas_fecha)='$mes' and day(gas_fecha)='$i'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $contarGasto= mysqli_fetch_array($contarGastos);
        $contarGas=$contarGasto[0];

        $utilidad = $contarIng-$contarGas;

        $datos=[
            "numdia"=>$i,
            "dia"=>$dias[$no],
            "clientes"=>$contarCli,
            "servicios"=>$contarSer,
            "ingresos"=>$contarIng,
            "gastos"=>$contarGas,
            "utilidad"=>$utilidad
        ];


        array_push($ventas,$datos);

    }

echo json_encode($ventas);


         



































 /*
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////

//VARIABLE
$mes=$_POST["mes"];
$anual=$_POST['anual'];

$cantDias= array('0',32,29,32,31,32,31,32,32,31,32,31,32);

//DIAS
    $dias = array('','Lunes','Martes','Miercoles','Jueves','Viernes','Sabado', 'Domingo');


$ventas=array();
//CICLO PARA RECORRER LOS DIAS DEL MES
for($i = 1; $i <$cantDias[$mes]; $i++){
        //FECHA PARA SELECCIONAR EL DIA DE LA SEMANA
            $fecha = $anual."-".$mes."-".$i;
            //OBTENER EL DIA DE LA SEMANA
        	$no = date("N", strtotime($fecha));

//CLIENTES POR DIA
$contarVen = mysqli_query($conexion, "SELECT count(*) from his_clientes where year(hcli_fecha)='$anual' and MONTH(hcli_fecha)='$mes' and day(hcli_fecha)='$i'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $coVen = mysqli_fetch_array($contarVen);


//PRODUCTOS VENDIDOS POR DÍA
$contarPro = mysqli_query($conexion, "SELECT sum(hven_cantidad) from his_ventas where year(hven_fecha)='$anual' and MONTH(hven_fecha)='$mes' and day(hven_fecha)='$i'") or die ("Problemas en el select 2:".mysqli_error($conexion));
        $conPro = mysqli_fetch_array($contarPro);



//INGRESOS POR DÍA
$contarIng = mysqli_query($conexion, "SELECT sum(hcli_total) from his_clientes where year(hcli_fecha)='$anual' and MONTH(hcli_fecha)='$mes' and day(hcli_fecha)='$i'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $coIng = mysqli_fetch_array($contarIng);
        
        //ENVIO
        $envio = mysqli_query($conexion, "SELECT sum(hcli_envio) from his_clientes where MONTH(hcli_fecha)='$mes' and year(hcli_fecha)='$anual' and day(hcli_fecha)='$i'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $env = mysqli_fetch_array($envio);
        $total=intval($coIng[0])+intval($env[0]);

 //GASTOS POR DÍA
$contarGastos = mysqli_query($conexion, "SELECT sum(gas_costo) from gastos where year(gas_fecha)='$anual' and MONTH(gas_fecha)='$mes' and day(gas_fecha)='$i'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $coGas = mysqli_fetch_array($contarGastos);



        $utilidad = $total-$coGas[0];

        $datos=[
            "numdia"=>$i,
            "dia"=>$dias[$no],
            "venta"=>number_format($coVen[0]),
            "productos"=>number_format($conPro[0]),
            "ingresos"=>number_format($total),
            "gastos"=>number_format($coGas[0]),
            "utilidad"=>number_format($utilidad)
        ];


        array_push($ventas,$datos);


      

     }



echo json_encode($ventas); */