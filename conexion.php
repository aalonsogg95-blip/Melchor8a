<?php

//   //CONEXION A LA BASE DE DATOS
//  function conectarDB(){

//       $user="vmelchor_marichuy";//USUARIO
//       $pass="mlch8asoc";//CONTRASEÑA
//       $server="localhost";//SERVIDOR
//       $db="vmelchor_visas";//BASE DE DATOS

//     $conexion = mysqli_connect($server, $user, $pass, $db) or die 
//     ("Error en la conexion");

//     return $conexion;
//   }


 //CONEXION A LA BASE DE DATOS
 function conectarDB(){

      $user="alonsog4_marichuy";//USUARIO
      $pass="mlch8asoc25";//CONTRASEÑA
      $server="localhost";//SERVIDOR
      $db="alonsog4_visas";//BASE DE DATOS

    $conexion = mysqli_connect($server, $user, $pass, $db) or die 
    ("Error en la conexion");

    return $conexion;
  }