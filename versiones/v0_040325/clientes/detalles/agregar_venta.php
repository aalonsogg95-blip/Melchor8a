<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require '../../conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
//////////////////////////////////////////
//ZONA HORARIA 
date_default_timezone_set('America/Mexico_City');
     

$hora= date("H:i");//HORA ACTUAL

//SUMAR UN MINUTO A HORA
$segundos_horaInicial=strtotime($hora);
$segundos_minutoAnadir=2*60;
$nuevaHora=date("H:i",$segundos_horaInicial+$segundos_minutoAnadir);



//VARIABLES
$cantidad=$_POST['fieldCantidad'];
$fecha=$_POST['fieldFechaSer'];
$total=$_POST['total'];
$usuario=trim($_POST['usuario']);
$idcliente=$_POST['idcliente'];
$servicios=json_decode($_POST['arraySer']);
$cont=0;


$buscarVenta= mysqli_query($conexion, "SELECT count(*) from ventas where ven_cantidad='$cantidad' and ven_total='$total' and ven_fechaServicio='$fecha' and ven_usuario='$usuario' and numcliente='$idcliente' and (ven_hora between '$hora' and '$nuevaHora')") or die ("Problemas en el select 2:".mysqli_error($conexion));
            $busVe = mysqli_fetch_array($buscarVenta);



if($busVe[0]==0){
    
    //INSERTAR EN TABLA VENTA
    $conexion->query("insert into ventas(ven_cantidad,ven_total,ven_fechaServicio,ven_usuario,numcliente,ven_status,ven_hora)
    values ($cantidad,$total,'$fecha','$usuario',$idcliente,1,'$hora')"); 
    $idventa=mysqli_insert_id($conexion);


//VALIDAR SI SE REGISTRO VENTA
    if($idventa>0){
        //RECORRER ARREGLO DE SERVICIOS
        for($i=0; $i<sizeof($servicios); $i++){
            $servicio=$servicios[$i]->servicio;
            $modalidad=$servicios[$i]->modalidad;
            $costo=$servicios[$i]->costo;
            $traslado=$servicios[$i]->traslado;
            $descuento=$servicios[$i]->descuentos;
            // if(descuentos!=0){
            //     $descuento=1;
            // }else{
            //      $descuento=0;
            // }



        //DETALLES DE VENTA
        $conexion->query("insert into ventas_detalles(det_servicio, det_modalidad, det_costo,det_statusServicio,det_statusPago,det_resultado,det_vencimiento,det_traslado,numventa,det_usuario, det_descuento, det_status,det_pasaporteAnt)
        values ('$servicio','$modalidad',$costo,0,0,0,'0000-00-00',$traslado,$idventa,'$usuario','$descuento',1,'vacio')"); 
        $idventaDet=mysqli_insert_id($conexion);

        //VALIDAR SI RE REGISTRO DETALLES DE VENTA
        if($idventaDet>0){
        $cont++;
        // REGISTRAR DATOS CITAS
        $conexion->query("insert into ventas_citas(cit_fechaCita, cit_horaCita, cit_lugar, cit_traslado, numDetventa, cit_usuario)
        values ('0000-00-00','00:00:00','Na',$traslado,$idventaDet,'$usuario')"); 




        //VALIDAR SI HAY DOCUMENTOS AGREGADOS AL SERVICIO
        if($servicios[$i]->documentos){
        $documentos=sizeof($servicios[$i]->documentos);
        }else{
        $documentos=0;
        }

        if($documentos>0){
        for($d=0; $d<$documentos; $d++){
        $documento=$servicios[$i]->documentos[$d]->documento;
        $conexion->query("insert into ventas_documentos(doc_documento,doc_status,doc_usuario,numDetventa)
        values ('$documento',0,'$usuario',$idventaDet)"); 
        }
        }


        //VALIDAR SI HAY COMPLEMENTOS AGREGADOS AL SERVICIO
        if($servicios[$i]->extras){
        $complementos=sizeof($servicios[$i]->extras);
        }else{
        $complementos=0;
        }

        if($complementos>0){
        for($c=0; $c<$complementos; $c++){
        $complemento=$servicios[$i]->extras[$c]->extra;
        $comcos=$servicios[$i]->extras[$c]->costo;
        $conexion->query("insert into ventas_complementos(com_complemento,com_costo,numDetventa,com_usuario)
        values ('$complemento',$comcos,$idventaDet,'$usuario')"); 
        }
        }

        }
        }

        }



        // VALIDAR SI SE REGISTRARON LOS SERVICIOS
        if($cont==$cantidad){
            $id=1;
        }else{
            $id=0;
        }
}else{
    $id=0;
}

echo json_encode($id);