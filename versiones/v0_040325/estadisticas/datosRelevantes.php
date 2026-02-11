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

//ARREGLO DIAS
$dias = array('','Lunes','Martes','Miercoles','Jueves','Viernes','Sabado', 'Domingo');
$days = array('','Domingo','Lunes','Martes','Miercoles','Jueves','Viernes','Sabado');



//FECHA CON MAS VENTAS
$contarMasVentas = mysqli_query($conexion, "SELECT day(ven_fechaServicio),sum(ven_cantidad) as tot from ventas where ven_status!=0 and MONTH(ven_fechaServicio)='$mes' and year(ven_fechaServicio)='$anual' group by day(ven_fechaServicio) order by tot desc limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $contarVentas= mysqli_fetch_array($contarMasVentas);

        if(empty($contarVentas[0])){
            $coFecha="Ninguno";
            $contarVentas=0;
        }else{
        	//OBTENER EL DIA DE LA SEMANA
        	$no = date("N", strtotime($anual."-".$mes."-".$contarVentas[0]));
            $coFecha=$dias[$no]." ".$contarVentas[0];
            //CANTIDAD DE GARRAFONES
            $contarVentas=$contarVentas[1];
        }


//SERVICIO MAS VENDIDO
        $contarMasServicio = mysqli_query($conexion, "SELECT concat(det_servicio,' ',det_modalidad) as ser, sum(ven_cantidad) as tot from ventas_detalles vd
        inner join ventas v on
        v.id_venta=vd.numventa
        where ven_status!=0 and MONTH(ven_fechaServicio)='$mes' and year(ven_fechaServicio)='$anual' group by ser order by tot desc limit 1") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $contarServicio= mysqli_fetch_array($contarMasServicio);

        if(empty($contarServicio[0])){
            $coServicio="Ninguno (0)";
            // $contarSer=0;
        }else{
        	$coServicio=$contarServicio[0]."(".$contarServicio[1].")";
            // $contarSer=$contarServicio[1];
        }



$datos=array($coFecha,$contarVentas,$coServicio);
// var_dump($datos);
 echo json_encode($datos);