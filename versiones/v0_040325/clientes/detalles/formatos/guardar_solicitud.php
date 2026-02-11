<?php
//INCLUIR CONEXION 
require '../../../conexion.php';
//PASAR FUNCION A VARIABLE
$conexion = conectarDB();
$conexion->set_charset("utf8");
/////////////////////////////////////////////////


//VARIABLES
$idventaDet=$_POST['idventaDet'];

$DS=$_POST['fieldDS'];
$Correo=$_POST['fieldCorreo'];
$Inicio=$_POST['fieldInicio'];
if(empty($Inicio)){
    $Inicio="0000-00-00";
}
$Citacas=$_POST['fieldCitacas'];
if(empty($Citacas)){
    $Citacas="0000-00-00";
}
$Embajada=$_POST['fieldEmbajda'];
$Tiposervicio=$_POST['fieldTiposervicio'];
$Aprovado=$_POST['fieldAprovado'];

$nombre=$_POST["fieldNombre"];
$nacimiento= $_POST["fieldLugarNacimiento"];
$curp= $_POST["fieldCurp"];
$pasaporte= $_POST["fieldPasaporte"];
$lugarPasaporte=$_POST['fieldLugarPasaporte'];
$expedicion=$_POST["fieldExpedicion"];
if(empty($expedicion)){
    $expedicion="0000-00-00";
} 
$vencimiento= $_POST["fieldVencimiento"]; 
if(empty($vencimiento)){
    $vencimiento="0000-00-00";
} 
$domicilio= $_POST["fieldDomicilio"];
$telefono= $_POST["fieldTelefono"];
$estadoCivil=$_POST["estadoCivil"];
$conyuge=$_POST["fieldConyuge"];
$nacimientoConyuge= $_POST["fieldNacimientoConyuge"];
$nacimientoPapa=$_POST["fieldNacimientoPapa"];
$nacimientoMama=$_POST["fieldNacimientoMama"];
$familiarEu=$_POST["fieldFamiliarEu"];
$direccionEu=$_POST["fieldDireccionEu"];
$gastos=$_POST["fieldGastos"];
$domicilioGastos=$_POST["fieldDomicilioGastos"];
$datosOcupacion=$_POST["fieldDatosOcupacion"];
$renovacion=$_POST["fieldRenovacion"];
$fechaRenovacion=$_POST["fieldFechaRenovacion"];
if(empty($fechaRenovacion)){
    $fechaRenovacion="0000-00-00";
} 
$lugarExpedicion=$_POST["fieldLugarExpediccion"];
$rechazado=$_POST["fieldRechazado"];
$ilegal=$_POST['fieldilegal'];
$residencia=$_POST["fieldResidencia"];
$comoViajar=$_POST["comoViajar"];
$acompanantes=$_POST["fieldAcompanantes"];
$fechaLlegada=$_POST["fieldFechaLlegada"];
if(empty($fechaLlegada)){
    $fechaLlegada="0000-00-00";
} 
$estancia=$_POST["fieldEstancia"];


$buscarSolicitud= mysqli_query($conexion, "SELECT count(*) from solicitud_visa where numventaDet='$idventaDet'") or die 
        ("Problemas en el select 2:".mysqli_error($conexion));
        $buscarSol = mysqli_fetch_array($buscarSolicitud);
if($buscarSol[0]==0){
    //INSERTAR EN TABLA VENTA SOLICITUD VENTA
$conexion->query("insert into solicitud_visa(ds160,
                    correo,
                    fecha_inicio,
                    fecha_cita_cas,
                    embajada,
                    aprovado, 

                    nombre,
                    lugar_nacimiento, 
                    curp,
                    numero_pasaporte,
                    lugar_pasaporte,
                    fecha_expedicion, 
                    fecha_vencimiento,
                    domicilio,

                    telefonos,
                    estado_civil,
                    nombre_conyuge,
                    nacimiento_conyuge,
                    nombre_nacimiento_papa,
                    nombre_nacimiento_mama,
                    familiares_eua,
                    nombre_direccion_postal,

                    pagar_gastos,
                    domicilio_gastos,
                    ocupacion,
                    renovacion_visitas,
                    fecha_renovacion,
                    lugar_expedicion,
                    rechazada_fechas,
                    ilegal,
                    residencia_asunombre,
                    viaje,
                    acompanado,
                    fecha_llegada,
                    tiempo_estancia,
                    tiposervicio,
                    numventaDet)
                    values ('$DS',
                    '$Correo',
                    '$Inicio',
                    '$Citacas',
                    '$Embajada',
                    '$Aprovado',

                    '$nombre', 
                    '$nacimiento', 
                    '$curp',
                    '$pasaporte',
                    '$lugarPasaporte',
                    '$expedicion', 
                    '$vencimiento',
                    '$domicilio',

                    '$telefono',
                    '$estadoCivil', 
                    '$conyuge',
                    '$nacimientoConyuge',
                    '$nacimientoPapa',
                    '$nacimientoMama',
                    '$familiarEu',
                    '$direccionEu',
                    '$gastos',
                    '$domicilioGastos',
                    '$datosOcupacion',
                    '$renovacion',
                    '$fechaRenovacion',
                    '$lugarExpedicion',
                    '$rechazado',
                    '$ilegal',
                    '$residencia',
                    '$comoViajar',
                    '$acompanantes',
                    '$fechaLlegada',
                    '$estancia',
                    '$Tiposervicio',
                    '$idventaDet')");
 $idsolicitud=mysqli_insert_id($conexion);
}else{
    mysqli_query($conexion, "DELETE solicitud_visa FROM solicitud_visa
            WHERE numventaDet='$idventaDet'");

    $conexion->query("insert into solicitud_visa(ds160,
                    correo,
                    fecha_inicio,
                    fecha_cita_cas,
                    embajada,
                    aprovado, 

                    nombre,
                    lugar_nacimiento, 
                    curp,
                    numero_pasaporte,
                    lugar_pasaporte,
                    fecha_expedicion, 
                    fecha_vencimiento,
                    domicilio,

                    telefonos,
                    estado_civil,
                    nombre_conyuge,
                    nacimiento_conyuge,
                    nombre_nacimiento_papa,
                    nombre_nacimiento_mama,
                    familiares_eua,
                    nombre_direccion_postal,

                    pagar_gastos,
                    domicilio_gastos,
                    ocupacion,
                    renovacion_visitas,
                    fecha_renovacion,
                    lugar_expedicion,
                    rechazada_fechas,
                    ilegal,
                    residencia_asunombre,
                    viaje,
                    acompanado,
                    fecha_llegada,
                    tiempo_estancia,
                    tiposervicio,
                    numventaDet)
                    values ('$DS',
                    '$Correo',
                    '$Inicio',
                    '$Citacas',
                    '$Embajada',
                    '$Aprovado',

                    '$nombre', 
                    '$nacimiento', 
                    '$curp',
                    '$pasaporte',
                    '$lugarPasaporte',
                    '$expedicion', 
                    '$vencimiento',
                    '$domicilio',

                    '$telefono',
                    '$estadoCivil', 
                    '$conyuge',
                    '$nacimientoConyuge',
                    '$nacimientoPapa',
                    '$nacimientoMama',
                    '$familiarEu',
                    '$direccionEu',
                    '$gastos',
                    '$domicilioGastos',
                    '$datosOcupacion',
                    '$renovacion',
                    '$fechaRenovacion',
                    '$lugarExpedicion',
                    '$rechazado',
                    '$ilegal',
                    '$residencia',
                    '$comoViajar',
                    '$acompanantes',
                    '$fechaLlegada',
                    '$estancia',
                    '$Tiposervicio',
                    '$idventaDet')");
 $idsolicitud=mysqli_insert_id($conexion);


    // mysqli_query($conexion, "UPDATE solicitud_visa SET
    //                 ds160='$DS',
    //                 correo='$Correo',
    //                 fecha_inicio='$Inicio',
    //                 fecha_cita_cas='$Citacas',
    //                 embajada='$Embajada',
    //                 aprovado='$Aprovado', 

    //                 nombre='$nombre',
    //                 lugar_nacimiento='$nacimiento', 
    //                 curp='$curp',
    //                 numero_pasaporte='$pasaporte',
    //                 lugar_pasaporte='$lugarPasaporte',
    //                 fecha_expedicion='$expedicion', 
    //                 fecha_vencimiento='$vencimiento',
    //                 domicilio='$domicilio',

    //                 telefonos='$telefono',
    //                 estado_civil='$estadoCivil',
    //                 nombre_conyuge='$conyuge',
    //                 nacimiento_conyuge='$nacimientoConyuge',
    //                 nombre_nacimiento_papa='$nacimientoPapa',
    //                 nombre_nacimiento_mama='$nacimientoMama',
    //                 familiares_eua='$familiarEu',
    //                 nombre_direccion_postal='$direccionEu',

    //                 pagar_gastos='$gastos',
    //                 domicilio_gastos='$domicilioGastos',
    //                 ocupacion='$datosOcupacion',
    //                 renovacion_visitas='$renovacion',

    //                 fecha_renovacion='$fechaRenovacion',
    //                 lugar_expedicion='$lugarExpedicion',

    //                 rechazada_fechas='$rechazado',
    //                 ilegal='$ilegal',
    //                 residencia_asunombre='$residencia',
    //                 viaje='$comoViajar',
    //                 acompanado='$acompanantes',
    //                 fecha_llegada='$fechaLlegada',
    //                 tiempo_estancia='$estancia',
    //                 tiposervicio='$Tiposervicio',
    //     WHERE numventaDet='$idventaDet'");

    // $validarSolicitud= mysqli_query($conexion, "SELECT count(*) from solicitud_visa where ds160='$DS' and correo='$Correo' and  fecha_inicio='$Inicio' and fecha_cita_cas='$Citacas' and embajada='$Embajada' and aprovado='$Aprovado' and nombre='$nombre' and lugar_nacimiento='$nacimiento' and curp='$curp' and numero_pasaporte='$pasaporte' and lugar_pasaporte='$lugarPasaporte' and fecha_expedicion='$expedicion' and fecha_vencimiento='$vencimiento' and domicilio='$domicilio' and telefonos='$telefono' and estado_civil='$estadoCivil' and nombre_conyuge='$conyuge' and nacimiento_conyuge='$nacimientoConyuge' and nombre_nacimiento_papa='$nacimientoPapa' and nombre_nacimiento_mama='$nacimientoMama' and familiares_eua='$familiarEu' and nombre_direccion_postal='$direccionEu' and pagar_gastos='$gastos' and domicilio_gastos='$domicilioGastos' and ocupacion='$datosOcupacion' and
    // renovacion_visitas='$renovacion' and fecha_renovacion='$fechaRenovacion' and
    //                 lugar_expedicion='$lugarExpedicion' and rechazada_fechas='$rechazado' and ilegal='$ilegal' and residencia_asunombre='$residencia' and
    // viaje='$comoViajar' and acompanado='$acompanantes' and fecha_llegada='$fechaLlegada' and
    // tiempo_estancia='$estancia' and tiposervicio='$Tiposervicio' and  numventaDet='$idventaDet'") or die 
    //         ("Problemas en el select 2:".mysqli_error($conexion));
    //         $validarSol = mysqli_fetch_array($validarSolicitud);
    //         $idsolicitud=$validarSol[0];

}
 
           

   echo json_encode($idsolicitud);
