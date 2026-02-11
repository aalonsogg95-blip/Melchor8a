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

///ARRAY DE CLIENTES
$ventasXdia = array();

///CICLO PARA RECORRER LOS DIAS DEL MES
for($i = 1; $i <$cantDias[$mes]; $i++){
    
    $fecha=$anual."-".$num."-".$i;
    
  //VENTAS POR DIA
    $contarVentas = mysqli_query($conexion, "SELECT sum(ven_cantidad) from ventas where ven_status!=0 and year(ven_fechaServicio)='$anual' and MONTH(ven_fechaServicio)='$mes' and day(ven_fechaServicio)='$i'") or die 
    ("Problemas en el select 2:".mysqli_error($conexion));
    $coVen = mysqli_fetch_array($contarVentas);
    $coVen=number_format($coVen[0]);
      
    array_push($ventasXdia,$coVen); 
}


echo json_encode($ventasXdia);