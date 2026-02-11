<?php

session_start();
include_once "conexion.php";

$nombre=mysqli_real_escape_string($conn, $_POST['nombre']);
$password=mysqli_real_escape_string($conn, $_POST['password']);
if(!empty($nombre) && !empty($password)){
    //LET'S CHECK USERS ENTERED EMAIL & PASSWORD MATCHED TO DATABASE ANY TABLE ROW EMAIL AND PASSWORD
    $sql= mysqli_query($conn, "SELECT * FROM usuarios WHERE nombre_usuarios ='{$nombre}' AND contrasena_usuarios = '{$password}'");

    if(mysqli_num_rows($sql)>0){
         $row=mysqli_fetch_assoc($sql);
   
               
                
                 ////////////////////////////////////////////
                //BUSCAR AREAS A LAS QUE ESTA ASIGNADO EL USUARIO
                $areas=array();
                $sql1= mysqli_query($conn, "SELECT * FROM areas 
                inner join rel_usuarios_areas on
                rel_usuarios_areas.id_area_relacion = areas.id_area
                WHERE id_usuario_relacion=$row[id_usuario]");
                while ($rowareas = mysqli_fetch_assoc($sql1)) {

                    //VALIDAR CATEGORIAS ASIGNADAS
                    $categorias=array();
                    $sql2= mysqli_query($conn, "SELECT * FROM categorias 
                        inner join rel_areas_categorias on
                        rel_areas_categorias.id_categoria = categorias.id_categoria
                        WHERE id_rel_usuario_area=$rowareas[id_rel_usuario_area]");
                        while ($rowcategorias = mysqli_fetch_assoc($sql2)) {
                            $categorias[]=$rowcategorias;
                        }
                        $rowareas["categorias"]=$categorias;

                    $areas[]=$rowareas;
                }

               
                 ////////////////////////////////////////////
                 //ACTUALIZAR FECHA DE INGRESO AL SISTEMA
                 $sql3=mysqli_query($conn, "UPDATE usuarios SET acceso_usuarios = CURRENT_TIMESTAMP WHERE id_usuario = '$row[id_usuario]'");
                    if($sql3){
                        echo "success";
                    }else{
                        echo "error";
                    }



                 $datos=[
                    "idusuario"=>$row["id_usuario"],
                    "usuario"=>$row["nombre_usuarios"],
                    "role"=>$row["role_usuarios"],
                    "areas"=>$areas
                  
                ];
                 $_SESSION["datosUsuarioVinitex"]=$datos;


                

       
       
    }else{
        echo "<i class='fa-solid fa-circle-exclamation'></i>Usuario o contraseña incorrectos";
    }

}else{
    echo "<i class='fa-solid fa-circle-exclamation'></i>Todos los campos son obligatorios";
}