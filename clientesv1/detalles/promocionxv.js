/*======================================
    DESCUENTO PROMOCION XV
    =====================================*/


function descuentoPromocionxv(){
    

    let tdCom = document.querySelectorAll('.tdComplementos');
    for(d=0; d<tdCom.length; d++){
        let checkPromo= document.querySelector('.checkPromo'+d);
        let servicio= document.querySelectorAll('.fieldServicio')[d].value;
            let ser=JSON.parse(servicio);

            let nombreservicio=ser.servicio;
            let arrayextras=ser.extras;
            let costoextra=0;
            if(arrayextras.length>0){
                costoextra=(arrayextras.filter(f=>f.servicioextra=="Honorarios"));
                if(costoextra.length>0){
                    costoextra=costoextra[0].costoextra;
                }
            }

            

        if(checkPromo.checked){

                if(nombreservicio.toLowerCase().includes('pasaporte')){
                    let extras=tdCom[d].querySelectorAll("li");
                    for(x=0; x<extras.length; x++){

                        let resultado=extras[x].querySelector("input[type=checkbox]").value;
                        if(resultado=="Honorarios"){
                                extras[x].querySelector("input[type=number]").value=0;
                                totalServicio(d);
                        }
                    }

                }else if(nombreservicio.toLowerCase().includes('visa')){

                    let ubicacion=localStorage.getItem("ubicacionMelchor");

                    let descuento=0;
                    if(ubicacion=="Tecalitlan"){
                        descuento =390;
                    }else if(ubicacion=="Tuxpan"){
                        descuento =390;
                    }else if(ubicacion=="Tamazula"){
                        descuento =410;
                    }

                    let total=document.querySelector('#fieldCosto'+d).value;

                    let operaciones=parseInt(total)-parseInt(descuento);
                    document.querySelector('#fieldCosto'+d).value=operaciones
                    totalServicio(d);

                }
        }else{
           
            if(nombreservicio.toLowerCase().includes('pasaporte')){
                let extras=tdCom[d].querySelectorAll("li");
                    for(x=0; x<extras.length; x++){

                        let resultado=extras[x].querySelector("input[type=checkbox]").value;
                        if(resultado=="Honorarios"){
                                extras[x].querySelector("input[type=number]").value=costoextra;
                                totalServicio(d);
                        }
                    }
            }else if(nombreservicio.toLowerCase().includes('visa')){
                let ubicacion=localStorage.getItem("ubicacionMelchor");

                let descuento=0;
                if(ubicacion=="Tecalitlan"){
                    descuento =390;
                }else if(ubicacion=="Tuxpan"){
                    descuento =390;
                }else if(ubicacion=="Tamazula"){
                    descuento =410;
                }

                let total=document.querySelector('#fieldCosto'+d).value;

                let operaciones=parseInt(total)+parseInt(descuento);
                document.querySelector('#fieldCosto'+d).value=operaciones
                totalServicio(d);
            }


        }
    }


    
}