function libro_diario(){

    let fecha;
    let cuenta;
    let cuenta2;
    let debe;
    let haber;

    fecha = prompt("Fecha del registro.");
    cuenta = prompt("Cuenta del registro.");
    cuenta2 = prompt("Va a registrar 'debe' o 'haber'");

    switch(cuenta2){
        case 'debe':
            debe = prompt("Introduzca cantidad debe");
            document.getElementById('debe').innerHTML=debe;
            break;
        case 'haber':
            haber = prompt("Introduzca cantidad haber");
            document.getElementById('haber').innerHTML=haber;
            break;
        default:
            "Debe escribir 'debe' o 'haber' ";
    }

    document.getElementById('fecha').innerHTML=fecha;
    document.getElementById('cuenta').innerHTML=cuenta;  

}