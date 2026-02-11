
let meses=["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre","diciembre"];

//FECHA EN LA PARTE SUPERIOR DE CADA PAGINA
function fecha(){
        const fecha = new Date();
        const sem= fecha.getDay();
        const hoy = fecha.getDate();
        const mes = fecha.getMonth(); 
        const ano = fecha.getFullYear();
        
        var semana=["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
    
        var StringFecha=semana[sem]+" "+hoy+" de "+meses[mes]+" del "+ano;
        document.getElementById("fecha").innerHTML=StringFecha;
    }