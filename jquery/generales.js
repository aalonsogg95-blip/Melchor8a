

///////////////////////////////////////////////
    //FUNCIONES GENERALES

    //CARACTERES ESPECIALES
    function caracteresEspeciales(cadena){
        let regex = /["|{}&<>#']/;
            if (regex.test(cadena)) {
                return true; // La cadena contiene caracteres especiales
            } else {
                return false; // La cadena no contiene caracteres especiales
            }
    }

    //SPINNER DE CARGANDO
    function Spinner(contenedor){
        const divSpinner = document.createElement('div');
        divSpinner.classList.add('spinner');
        divSpinner.innerHTML=`
        <div class="bounce1"></div>
        <div class="bounce2"></div>
        <div class="bounce3"></div>`;
        contenedor.appendChild(divSpinner);
    }

     

    //LIMPIAR CONTENEDOR
    function limpiarHtml(contenedor){
            while(contenedor.firstChild){
                contenedor.removeChild(contenedor.firstChild);
            }
        }


    

        //FORMATEAR FECHA
        function convertirFecha(fechaOriginal) {
            let fecha = new Date(fechaOriginal);
            let dia = fecha.getDate().toString().padStart(2, '0');
            let mes = (fecha.getMonth() + 1).toString().padStart(2, '0');
            let anio = fecha.getFullYear();
            
            return `${dia}/${mes}/${anio}`;
        }