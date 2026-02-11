<?php
//////////////////////////////////////////
//INLCUIR ARCHIVO A LA CONEXION
require 'conexion.php';
//PASAR FUNCION DE CONEXION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8"); //ELIMINAR CARACTERES ESPECIALES
//////////////////////////////////////////
//ZONA HORARIA
date_default_timezone_set('America/Mexico_City');

     	//VARIABLES
     	$fecha=date("Y-m-d");
//////////////////////////////////////////
$sucursal=$_POST['ubicacion'];

if($sucursal=="Na"){
    $sucu="Tuxpan";
}elseif($sucursal=="Tecalitlan"){
    $sucu="Tuxpan";
}else{
    $sucu=$sucursal;
}

$servicios=array();


$mostrarServicio= mysqli_query($conexion, "SELECT * from servicios where ser_sucursal='General' or ser_sucursal='$sucu'") or die 
            ("Problemas en el select 4:".mysqli_error($conexion));
            while($mosSer=mysqli_fetch_row($mostrarServicio)){

    
                $servicio=[
                    "idservicio"=>$mosSer[0],
                    "servicio"=>$mosSer[1],
                    "modalidad"=>$mosSer[2],
                    "costo"=>$mosSer[3],
                    "sucursal"=>$mosSer[4]
                ];


                //DOCUMENTACIÓN
                $documentos=array();
                $mostrarDocumentos= mysqli_query($conexion, "SELECT id_serviciodocumento,doc_documento from servicios_documentos where numservicio='$mosSer[0]'") or die 
                ("Problemas en el select 4:".mysqli_error($conexion));
                while($mosDoc=mysqli_fetch_row($mostrarDocumentos)){
                    
                    $documento=[
                        "iddocumento"=>$mosDoc[0],
                        "documento"=>$mosDoc[1]
                    ];

                    array_push($documentos, $documento);
                }

                $servicio["documentos"]=$documentos;


                //EXTRAS
                $extras=array();
                $mostrarExtras= mysqli_query($conexion, "SELECT id_servicioextra, ext_servicio, ext_costo from servicios_extras where numservicio='$mosSer[0]'") or die 
                ("Problemas en el select 4:".mysqli_error($conexion));
                while($mosEx=mysqli_fetch_row($mostrarExtras)){

                    $extra=[
                        "idextra"=>$mosEx[0],
                        "servicioextra"=>$mosEx[1],
                        "costoextra"=>$mosEx[2]
                    ];
                     array_push($extras, $extra);
                }
                $servicio['extras']=$extras;


                //DESCUENTOS
                $descuentos=array();
                $mostrarDescuentos= mysqli_query($conexion, "SELECT id_serviciodescuento, des_categoria, des_porcentaje from servicios_descuentos where numservicio='$mosSer[0]'") or die 
                ("Problemas en el select 4:".mysqli_error($conexion));
                while($mosDes=mysqli_fetch_row($mostrarDescuentos)){

                    $descuento=[
                        "iddescuento"=>$mosDes[0],
                        "descuento"=>$mosDes[1],
                        "porcentaje"=>$mosDes[2]
                    ];
                     array_push($descuentos, $descuento);
                }
                $servicio['descuentos']=$descuentos;

                array_push($servicios, $servicio);
            }

echo JSON_encode($servicios);