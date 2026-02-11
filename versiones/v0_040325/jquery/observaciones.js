
let observaciones=[];

    //OBSERVACIONES***********
    //CARGAR OBSERVACIONES
    function cargarObservaciones(){
        $.ajax({
				type:'POST',
                beforeSend: function() { Spinner(containerObservaciones)},
                complete: function() { mostrarObservaciones()},
				url:'cargar_observaciones.php',
				data:{idcliente},
				success:function(respos){
                     observaciones=eval(respos);
                    
                }
			});
           
    }
    function mostrarObservaciones(){
        limpiarHtmlOBS(containerObservaciones);


        if(observaciones.length>0){
            for(o=0; o<observaciones.length; o++){
                let {observacion, idobs, fecha, hora, usuario} =observaciones[o];

                let div1= document.createElement('div');
                div1.classList.add("comentario");
                div1.classList.add("burbuja");
                    div1.innerHTML=`<p>${observacion}</p>`;

                    containerObservaciones.appendChild(div1);

                let div2= document.createElement('div');
                div2.classList.add("fech");
                div2.innerHTML=`<span class='fechObse'>${fecha} &nbsp; ${hora}  <span>${usuario}</span> 
                <a href='#/' id='eliminarObs' onclick='eliminarObservacion(${idobs})'></a>`;

                containerObservaciones.appendChild(div2);
            }
            

        }else{
            let pa=document.createElement("p");
                pa.textContent="No hay observaciones registradas para este cliente";
                pa.classList.add("nohay");
                containerObservaciones.appendChild(pa);
        }


    }

    function limpiarHtmlOBS(content){
        while(content.firstChild){
            content.removeChild(content.firstChild);
        }
    }




    //MOSTRAR FORMULARIO
    function agregarObsForm(){
        $(".containerObservaciones").hide();
        $("#observacionesForm").slideDown('slow');
        $("#linkAgregarObs").hide();
        position = $('#observacionesForm').position();
        $('html, body').animate({scrollTop: (position.top - 90)}, 1000);

        //MOSTRAR FECHA EN CAMPO
        let date = new Date();
        let output = date.getFullYear() +"-"+ String(date.getMonth() + 1).padStart(2, '0')  + '-' + String(date.getDate()).padStart(2, '0');
        document.querySelector("#fieldFechaObs").value=output;
    }


    //CANCELAR FORMULARIO
    function cancelarObsForm(){
        $("#formObs").on('submit', function(evt){
            evt.preventDefault();  
        });
        $(".containerObservaciones").show();
        $("#observacionesForm").slideUp('slow');
        $("#linkAgregarObs").show();
        let fieldObservacion= document.querySelector("#fieldObservacion").value="";
    }



    //ELIMINAR OBERVACIONES
    function eliminarObservacion(id){
        $.ajax({
				type:'POST',
				url:'eliminar_observacion.php',
				data:{id},
				success:function(respos){
                    let resultado=eval(respos);
                   //VALIDAR SI SE ACTUALIZO CLIENTE
                   if(resultado==0){
                            //SI SE REGISTRO
                            ventanasModales("bien","Observacion eliminada");
                            cargarObservaciones();
                        }else{
                            //NO SE REGISTRO
                            ventanasModales("erro","Observacion no eliminada");
                        }
                }
			});
    }



    //AGREGAR OBSERVACIONES
    function agregarObs(){
        $("#formObs").on('submit', function(evt){
            evt.preventDefault();  
        });
        let fieldObservacion= document.querySelector("#fieldObservacion").value;
        let fieldFechaObs=document.querySelector("#fieldFechaObs").value;

                    //VALIDAR QUE LOS CAMPOS CONTENGAN TEXTO
                    if(fieldFechaObs!="" && fieldObservacion!=""){
                        //SI TIENEN TEXTO
                        $.ajax({
                            type:'POST',
                            url:'agregar_observacion.php',
                            data:{idcliente,fieldFechaObs,fieldObservacion,usuario},
                            success:function(respos){
                             
                            let resultado = eval(respos);
                            //VALIDAR SI SE REGISTRO OBSERVACION
                            if(resultado!=0){
                                    //SI SE REGISTRO
                                    ventanasModales("bien","Observacion registrada");
                                    cancelarObsForm();
                                    cargarObservaciones();
                                }else{
                                    //NO SE REGISTRO
                                    ventanasModales("erro","Observacion no registrada");
                                }
                            }
                        });
                
                        }else{
                            //NO TIENEN TEXTO
                            ventanasModales("adve","Campos obligatorios");
                        }
            

                        
    }


  
    