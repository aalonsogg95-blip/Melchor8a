
/*===============================================
CARGAR
================================================*/
cargar();
function cargar(){
    let content = document.getElementById("contentClientes");
    let input = document.getElementById("campoclientes").value;
    let pagina = document.getElementById("pagina").value || 1;
    let num_registros = document.getElementById("num_registrosclientes").value;

    // limpiarHtml(content);

    // $("#formularioClientes").hide();

    $.ajax({
        type:'POST',
        // beforeSend: function() { Spinner(content)},
        data:{input, num_registros, pagina},
        url:'cargar.php',
        success:function(resps){
            let datos=eval(resps);
            // console.log(datos);

                let registros=datos[0];
                let paginacion=datos[1];
                let totalRegistros=datos[2];
                let cont=registros.length;
                limpiarHtml(content);
               

                document.querySelector('#numerosRegistrosClientes').innerHTML=`Mostrando ${cont} de ${new Intl.NumberFormat().format(totalRegistros)} registros`
                document.getElementById("nav-paginacion_clientes").innerHTML = paginacion.join('');
                

                if(registros.length>0){
                    for(d=0; d<registros.length; d++){
                        let {id_cliente, cli_nombre, cli_domicilio, cli_telefono, cli_municipio, cli_fechaRegistro, cli_usuario}=registros[d];

                        let string=JSON.stringify(registros[d]);

                        let tr= document.createElement("tr");
                            tr.innerHTML=`
                                        <td><a href='#/' onclick='clienteSeleccionado(${string})'>${cli_nombre}</a></td>
                                        <td>${cli_domicilio}</td>
                                        <td>${cli_telefono}</td>
                                        <td>${cli_municipio}</td>
                                       <td>${convertirFecha(cli_fechaRegistro)}</td>
                                       <td><i class="fa-solid fa-user"></i> ${cli_usuario}</td>
                                            
                                            `;

                        content.appendChild(tr);
                    }
                }else{
                    content.innerHTML=`<td colspan='8' class='tdnohay'> <p class='nohay cancelar-text'><i class="fa-solid fa-circle-exclamation"></i> No hay clientes registrados</p></td>`;
                }

            }
        });
}


   //CLIENTE SELECCIONADO
   function clienteSeleccionado(cliente){
   

    const nuevoFormato = {
        nombre: cliente.cli_nombre,
        domicilio: cliente.cli_domicilio,
        telefono: cliente.cli_telefono,
        municipio: cliente.cli_municipio,
        fechaNormal: convertirFecha(cliente.cli_fechaRegistro),
        fechaFormat: cliente.cli_fechaRegistro,
        estado: cliente.cli_estado,
        curp: cliente.cli_curp,
        correo: cliente.cli_correo,
        idcliente:cliente.id_cliente
    };



    let client=JSON.stringify(nuevoFormato);
    localStorage.setItem('clienteSeleccionadoMelchor',client);
    window.location.href='detalles/detalles_cliente.html';
}


// Función para cambiar de página
function nextPageClientes(pagina) {
    
    document.getElementById('pagina').value = pagina
    cargar();
}



document.getElementById("campoclientes").addEventListener("keyup", cargar);
document.getElementById("num_registrosclientes").addEventListener("change", cargar);


/*===============================================
AGREGAR
================================================*/

function agregarClientesForm(){
    $("#formularioClientes").slideToggle();
    $("#clientes").slideToggle();

    $("#btnagregar").show();
    $("#btneditar").hide();

    document.querySelector(".formulario form").reset();
}

const formulario = document.querySelector(".formulario form");
        continueBtn= formulario.querySelector(".formulario #btnagregar"),
        errorMessage= document.querySelector('.fields-message');

        formulario.onsubmit = (e)=>{
            e.preventDefault();
        }

        continueBtn.onclick=()=>{

            //SPINNER
            continueBtn.classList.add('is-loading');
            continueBtn.querySelector('.btn-text').innerHTM =`Guardando...`;
            continueBtn.disabled = true;

            let usuario=sessionStorage.getItem("usuarioMelchor");

            let xhr=new XMLHttpRequest();
                xhr.open("POST", "agregar.php", true);
                xhr.onload=()=>{
                    if(xhr.readyState===XMLHttpRequest.DONE){
                        if(xhr.status===200){
                            let data=xhr.response;
                            // console.log(data);
                            
                            if(data=="success"){
                                ventanasModales("bien", "Cliente registrado");
                                agregarClientesForm();
                                cargar();
                            
                            }else if(data=="error"){
                                ventanasModales("erro", "Cliente no registrado");
                              
                            }else{
                                errorMessage.innerHTML=data;
                                errorMessage.style.display="block"; 
                            }

                            continueBtn.classList.remove('is-loading');
                            continueBtn.querySelector('.btn-text').innerHTM = `Registrar <i class="fa-solid fa-arrow-right"></i>`;
                            continueBtn.disabled = false;
                        }
                    }
                }
                //WE HAVE TO SEND THE FROM DATA THROUGH AJAX TO PHP
                const formData=new FormData(formulario);
                formData.append("usuario", usuario);
            
                xhr.send(formData);
        }



        function cerrarSesion(){
            sessionStorage.removeItem("usuarioMelchor");
            localStorage.removeItem("serviciosMelchor");
            localStorage.removeItem("ubicacionMelchor");
            window.location.href='../index.html';
        }
