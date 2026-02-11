<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
/////////////////////////////////////////////////

//VARIABLES
$idcliente=$_POST['idcliente'];


//ELIMINAR VENTAS
    $buscarVenta= mysqli_query($conexion, "SELECT id_venta from ventas where numcliente='$idcliente'") or die 
    ("Problemas en el select 4:".mysqli_error($conexion));
    while($idventa=mysqli_fetch_row($buscarVenta)){


            $buscarDetVenta= mysqli_query($conexion, "SELECT id_ventasdetalles from ventas_detalles where numventa='$idventa[0]'") or die 
        ("Problemas en el select 4:".mysqli_error($conexion));
        while($idventaDet=mysqli_fetch_row($buscarDetVenta)){

            //ELIMINAR DOCUMENTOS RELACIONADOS A LA VENTA
            mysqli_query($conexion, "DELETE ventas_documentos FROM ventas_documentos
            WHERE numDetventa='$idventaDet[0]'");
            
            //ELIMINAR COMPLEMENTOS RELACIONADOS A LA VENTA
            mysqli_query($conexion, "DELETE ventas_citas FROM ventas_citas
            WHERE numDetventa='$idventaDet[0]'"); 

            //ELIMINAR PAGOS RELACIONADOS A LA VENTA
            mysqli_query($conexion, "DELETE ventas_pagos FROM ventas_pagos
            WHERE numDetventa='$idventaDet[0]'"); 

            //ELIMINAR COMPLEMENTOS RELACIONADOS A LA VENTA
            mysqli_query($conexion, "DELETE ventas_complementos FROM ventas_complementos
            WHERE numDetventa='$idventaDet[0]'");

        }
        //ELIMINAR DETALLES DE VENTA
        mysqli_query($conexion, "DELETE ventas_detalles FROM ventas_detalles
                WHERE numventa='$idventa[0]'"); 

        
    }

    //ELIMINAR VENTA
    mysqli_query($conexion, "DELETE ventas FROM ventas where numcliente='$idcliente'"); 
    //ELIMINAR OBSERVACIONES
    mysqli_query($conexion, "DELETE observaciones FROM observaciones
    WHERE numcliente='$idcliente'");
    //ELIMINAR CLIENTE
    mysqli_query($conexion, "DELETE clientes FROM clientes where id_cliente='$idcliente'"); 



     //VALIDAR CLIENTE ELIMINADO
     $buscarCliente = mysqli_query($conexion, "SELECT count(*) from clientes where id_cliente='$idcliente'") or die 
     ("Problemas en el select 2:".mysqli_error($conexion));
     $buscarCli = mysqli_fetch_array($buscarCliente);

    echo json_encode($buscarCli[0]);