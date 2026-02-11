<?php
//INCLUIR CONEXION 
require '../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////


//VARIABLES
$mes=$_POST["mes"];
$anual=$_POST['anual'];

$sucursales=array();
$ciudades=array();
//SUCURSAL, USUARIOS
$usuarios = mysqli_query($conexion, "SELECT ses_usuario,ses_sucursal from sesiones where ses_usuario!='admin'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        while($user=mysqli_fetch_row($usuarios)){

         
              if(in_array($user[1],$ciudades)){

              }else{
                array_push($ciudades, $user[1]);
              }
             


            $ingresos = mysqli_query($conexion, "SELECT sum(pag_cantidad) from ventas v
            inner join ventas_detalles vd on
            v.id_venta=vd.numventa
            inner join ventas_pagos vp on
            vp.numDetventa=vd.id_ventasdetalles
            where ven_status!=0 and year(pag_fechaPago)='$anual' and MONTH(pag_fechaPago)='$mes' and pag_verificacion=1 and pag_usuario='$user[0]'") or die 
            ("Problemas en el select 2:".mysqli_error($conexion));
            $ing= mysqli_fetch_array($ingresos);

                $sucursa=[
                    "sucursal"=>$user[1],
                    "ingresos"=>intval($ing[0])
                ];
                array_push($sucursales, $sucursa);
          
    }

$datos=array($ciudades, $sucursales);
    // echo $key = array_search('Tamazula',array_column($sucursales, 'sucursal'));

    echo json_encode($datos);