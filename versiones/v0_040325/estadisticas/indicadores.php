<?php
//INCLUIR CONEXION 
require '../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////

//VARIABLES
$mes=$_POST["mes"];
$anual=$_POST['anual'];

// if($mes==1){
//         $anualAnterior=2022-1;
//         $mesAnterior=12;
// }else{
//         $anualAnterior=2022;
//         $mesAnterior=$mes-1;
// }


//CLIENTES POR MES
$contarClientes = mysqli_query($conexion, "SELECT count(*) from clientes where year(cli_fechaRegistro)='$anual' and MONTH(cli_fechaRegistro)='$mes'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $contarClien = mysqli_fetch_array($contarClientes);
        $contarCli=number_format($contarClien[0]);

        //INDICADORES, MES ANTERIOR
        // $contarClientesAnterior = mysqli_query($conexion, "SELECT count(*) from clientes where year(cli_fechaRegistro)='$anualAnterior' and MONTH(cli_fechaRegistro)='$mesAnterior'") or die 
        // ("Problemas en el select 2:".mysqli_error($conexion));
        // $contarClienAnterior = mysqli_fetch_array($contarClientesAnterior);
        // $contarCliAnter=number_format($contarClienAnterior[0]);

//SERVICIOS VENIDOS POR MES
$contarServicios = mysqli_query($conexion, "SELECT sum(ven_cantidad) from ventas v
where ven_status!=0 and year(v.ven_fechaServicio)='$anual' and MONTH(v.ven_fechaServicio)='$mes'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $contarServi= mysqli_fetch_array($contarServicios);
        $contarSer=number_format($contarServi[0]);


//INGRESOS POR MES
$contarIngresos = mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas v
inner join ventas_detalles vd on
v.id_venta=vd.numventa
inner join ventas_pagos vp on
vp.numDetventa=vd.id_ventasdetalles
where ven_status!=0 and year(pag_fechaPago)='$anual' and MONTH(pag_fechaPago)='$mes' and vp.pag_verificacion=1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $contarIngre = mysqli_fetch_array($contarIngresos);
        $contarIng=number_format($contarIngre[0]);

//GASTOS POR MES
$contarGastos = mysqli_query($conexion, "SELECT sum(gas_costo) from gastos
where year(gas_fecha)='$anual' and MONTH(gas_fecha)='$mes'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $contarGasto= mysqli_fetch_array($contarGastos);
        $contarGas=number_format($contarGasto[0]);
        
$utilidad=number_format($contarIngre[0]-$contarGasto[0]);  

//IMPUESTOS
$impuesto=number_format($contarIngre[0]*0.02);

//ARRAY DE DATOS
$datos=array($contarCli,$contarSer, $contarIng, $contarGas, $utilidad,$impuesto);

 echo json_encode($datos);