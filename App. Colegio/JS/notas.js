
function nota(){

    let nota1 = 0;
    let nota2 = 0;
    let nota3 = 0;
    let notafinal;

    nota1 = prompt("Coloque la nota de Prog. web en el entorno cliente");
    nota2 = prompt("Coloque la nota de Prog. web en el entorno servidor");
    nota3 = prompt("Implementación de App. Web en el entorno de Internet");
    notafinal = (Number(nota1)+Number(nota2)+Number(nota3))/3;

    document.getElementById('demo1').innerHTML=nota1;
    document.getElementById('demo2').innerHTML=nota2;
    document.getElementById('demo3').innerHTML=nota3;
    document.getElementById('demo4').innerHTML=notafinal;

    if(notafinal < 5){
        document.getElementById('demo5').innerHTML='Suspenso';
    }else{ 
        document.getElementById('demo5').innerHTML='Aprobado';
    };


};
