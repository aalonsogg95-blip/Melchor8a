<?php

$host="localhost";
$nombre="vmelchor_visas";
$usuario="vmelchor_marichuy";
$password="mlch8asoc";


$fecha=date('Ymd_His');
$nombre_sql = $nombre . '_' . $fecha.'.sql';

$dump="mysqldump -h$host -u$usuario -p$password $nombre > $nombre_sql";

exec($dump);


$zip=new ZipArchive();

$nombre_zip='/home1/vmelchor/public_html/respaldos/'.$nombre.'_'.$fecha.'.zip';

if($zip->open($nombre_zip, ZipArchive::CREATE)===true){
    $zip->addFile($nombre_sql);
    $zip->close();
    unlink($nombre_sql);
}
