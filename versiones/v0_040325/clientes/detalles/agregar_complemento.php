<?php
//INCLUIR CONEXION 
require '../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////


//VARIABLES
$fieldComplemento=$_POST['fieldComplemento'];
$fieldCosto=$_POST['fieldCosto'];
 $idventaDet=$_POST['idventaDet'];
 $totalVenta=$_POST['total'];
 $idventa=$_POST['idventa'];
 $usuario=$_POST['usuario'];



//INSERTAR EN TABLA VENTA COMPLEMENTOS
$conexion->query("insert into ventas_complementos(com_complemento,com_costo,numDetventa,com_usuario)
                             values ('$fieldComplemento','$fieldCosto',$idventaDet,'$usuario')"); 
           $idventaCom=mysqli_insert_id($conexion);
//VALIDAR SI SE REGISTRO COMPLEMENTO
if($idventaCom>0){
     //SI SE REGISTRO COMPLEMENTO
    $total=$totalVenta+$fieldCosto;
      //EDITAR TOTAL DE VENTA
      mysqli_query($conexion, "UPDATE ventas SET
      ven_total='$total'
      WHERE id_venta='$idventa' LIMIT 1");
}else{
    //NO SE REGISTRO COMPLEMENTO

}

echo json_encode($idventaCom);
