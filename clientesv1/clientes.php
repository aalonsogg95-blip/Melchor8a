<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Clientes</title>

     <!-- FONTAWESOME -->
     <link rel="stylesheet" href="../fontawesome-free-6.4.0-web/css/all.min.css">
    <link rel="stylesheet" href="../boostrap/bootstrap.min.css">


    <!-- CSS -->
    <link rel="stylesheet" href="../header.css">
    <link rel="stylesheet" href="../mostrar_registros.css">
    <link rel="stylesheet" href="../spinner.css">
    <link rel="stylesheet" href="../ventanas.css">
    <link rel="stylesheet" href="../formulario.css">

    <!-- INCLUIR JQUERY -->
    <script src="../jquery/jquery-3.5.1.min.js"></script>
    <script src="../boostrap/bootstrap.bundle.min.js"></script> 
    <script src="../boostrap/popper.min.js"></script>
   

    <!-- ICONO -->
    <link rel="shortcut icon" type='image/x-icon' href='../img/clientes.png'> 
</head>
<body>

<!-- CABECERA-->
<header class='header'>
    <!-- TITULO -->
    <div class="header_title">
        <h1 class='header_tit'>Clientes</h1>
    </div>
    <!-- BOTON SALIR -->
    <div class="header_salir">
        <a href="#" class='header_cta' onclick='cerrarSesion()' id="usuarioCerrar"></a>
    </div>
    
  </header>


   <!-- MENU NAVEGACION -->
   <nav class="menu">
       <a href="../inicio.html" class='menu_item menu_item-home'>Inicio</a><a href="clientes.php" class='menu_item'>/Clientes</a>
   </nav>
  





<!--===================================================
CARGAR PRODUCTOS
===================================================== -->
<section id='principal' class='bd'>

<section class='bd' id='clientes'>
            <h2>Clientes</h2>

            <div class="div_header bd">
                    <div class='bd filtro_filas'>
                        <div class="bd">
                                <label for="num_registros" class="col-form-label">Mostrar: </label>
                            </div>

                            <div class="bd">
                                <select name="num_registros" id="num_registrosclientes" class="">
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>

                            <div class="">
                                <label for="num_registros" class="">registros </label>
                            </div>
                    </div>

                    <!-- <div class='filtros_marca'>
                        <h2>Filtros por Marca</h2>
                        <div class='mostrar_filtros_marcas'>

                        </div>

                    </div> -->



                    <div class='filtro_input bd'>
                        <div class='link_agregar'>
                            <a href="#/" onclick="agregarClientesForm()"><i class="fa-solid fa-circle-plus"></i> Agregar clientes</a>
                        </div>
                        <div class='inpt'>
                            <div class="">
                                <label for="campo" class="">Buscar: </label>
                            </div>
                            <div class="">
                                <input type="text" name="campo" id="campoclientes" placeholder='Nombre cliente...'>
                            </div>
                        </div>
                    </div>
                </div>
                

                    <div class="tabla">
                        <table>
                            <thead>
                                <tr>    
                                    
                                    <th>Nombre cliente</th>
                                    <th>Domicilio</th>
                                    <th>Teléfono</th>
                                    <th>Municipio</th>
                                    <th>Fecha</th>
                                    <th>Usuario</th>
                                
                                </tr>
                            </thead>
                            <tbody id="contentClientes">
                               
                            </tbody>
                        </table>
                    </div>

                    <div class="pie bd">
                        <div class="pie_texto bd">
                            <label id="numerosRegistrosClientes">Mostrando 0 de 0 registros</label>
                        </div>
                        
                        <div class="nav-paginacion bd" id="nav-paginacion_clientes">
                        </div>

                            <input type="hidden" id="pagina" value="1">
                            <input type="hidden" id="orderCol" value="0">
                            <input type="hidden" id="orderType" value="asc">
                    </div>
        </section>

</section>

<!--===================================================
FORMUlARIO
===================================================== -->
<div id='formularioClientes' class='formulario bd' style='display:none'>
            <div class="container">
            <header>
                <span id='formheader'>Registro de cliente </span> 
                <a href="#/" onclick='agregarClientesForm()' class='cancelar-text'>Cancelar</a>
            </header>
               
            <form action="#">
                <div class="form first">

                    <div class="details personal">
                        <span class="title"><i class="fa-solid fa-address-card"></i> Datos del cliente</span>
                        <div class='fields-message cancelar-text' style='display:none'>
                         
                        </div>
                        <div class="fields">
                            <div class="input-field">
                                <label>*Nombre cliente</label>
                                <input type="hidden" name='Eiditem'>
                                <input type="text" name='item1' placeholder="Escribe nombre del cliente">
                            </div>  

                            <div class="input-field">
                                <label>*Domicilio</label>
                                <input type="hidden" name='Eiditem'>
                                <input type="text" name='item2' placeholder="Escribe el domicilio">
                            </div> 

                            <div class="input-field">
                                <label>*Teléfono</label>
                                <input type="hidden" name='Eiditem'>
                                <input type="text" name='item3' placeholder="Escribe el número de teléfono">
                            </div> 

                        </div>

                        <div class="fields">
                            <div class="input-field">
                                <label>*Municipio</label>
                                <input type="hidden" name='Eiditem'>
                                <input type="text" name='item4' placeholder="Escribe el municipio">
                            </div>  

                            <div class="input-field">
                                <label>*Estado</label>
                                <input type="hidden" name='Eiditem'>
                                <input type="text" name='item5' placeholder="Escribe el estado">
                            </div> 

                            <div class="input-field">
                                <label>*Curp</label>
                                <input type="hidden" name='Eiditem'>
                                <input type="text" name='item6' placeholder="Escribe la CURP">
                            </div> 
                        </div>

                        
                    </div>





                    <div class='btns bd'>
                        <button id='btnagregar' class="btn">
                            <span class="btn-spinner"></span>
                            <span class="btn-text">Registrar <i class="fa-solid fa-arrow-right"></i></span>
                        </button>
                        <button id='btneditar' class="btn" style='display:none'>
                            <span class="btn-spinner"></span>
                            <span class="btn-text">Guardar <i class="fa-solid fa-arrow-right"></i></span>
                        </button>
                    </div>
                    

                </div>
            </form>
        </div>
</div> 




  <!-- /////////////////////////// -->
  <!-- VENTANA MODAL GENERAL -->
  <div class="modal_confirmado" id='modal'>
        <p class='modal_text'></p>
    </div>
    


    

    <script src='../jquery/generales.js'></script>
    <script src="../jquery/ventanas.js"></script>
    <script src='clientes.js'></script>
    
    

    </body>
</html>