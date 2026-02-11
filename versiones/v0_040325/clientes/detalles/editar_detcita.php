<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////

//EDITAR DATOS CITA
$idcita= $_POST['idcita'];
$usuario=$_POST['usuario'];

$cita=$_POST['fieldHoraCita'];
if($cita==""){
    $cita="00:00:00";
}else{
    $cita=date("H:i:s", strtotime($cita));
}
$lugar=$_POST['fieldLugar'];
if($lugar==""){
    $lugar="Na";
}
$fecha=$_POST['fieldFechaCita'];
if($fecha==""){
    $fecha="0000-00-00";
}

$traslado=$_POST['fieldTraslado'];


//EDITAR
mysqli_query($conexion, "UPDATE ventas_citas SET
                     cit_fechaCita='$fecha', cit_horaCita='$cita', cit_lugar='$lugar', cit_traslado=$traslado, cit_usuario='$usuario'
                  WHERE id_ventacitas='$idcita' LIMIT 1");

                //VALIDAR LA ACTUALIZACIÓN
                $buscarCita= mysqli_query($conexion, "SELECT count(*) from ventas_citas where id_ventacitas='$idcita' and  cit_fechaCita='$fecha' and cit_horaCita='$cita' and cit_lugar='$lugar' and cit_traslado=$traslado and cit_usuario='$usuario'
                ") or die 
                    ("Problemas en el select 2:".mysqli_error($conexion));
                    $buscarCit = mysqli_fetch_array($buscarCita);
                    //VALIDAR QUE LOS DATOS SE HAYAN ACTUALIZADO
                    $resultado=$buscarCit[0];




echo json_decode($resultado);