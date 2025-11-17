<?php 

    $conexion = mysqli_connect("localhost", "root", "","colegio") or die("Problema conexión");

    $registro = mysqli_query($conexion, "SELECT nombre, identificacion, telefono, direccion,
     email, curso FROM profesores WHERE codigo = '$_REQUEST[codigo]'") or 
     die("Problema en el Select" . mysqli_error($conexion));

     if($reg = mysqli_fetch_array($registro)){
        
        
        switch($reg['curso']){
            case 1: 
                echo    
                    "<script> 
                        
                        alert(('\\n Nombre: $reg[nombre]') + 
                        ('\\n Identificación: $reg[identificacion]') +
                        ('\\n Teléfono: $reg[telefono]') + 
                        ('\\n Curso: PHP'));

                        window.location.href='../consulta.php';

                    </script>";
                break;
            case 2:
                echo    
                    "<script> 
                        
                        alert(('\\n Nombre: $reg[nombre]') + 
                        ('\\n Identificación: $reg[identificacion]') +
                        ('\\n Teléfono: $reg[telefono]') + 
                        ('\\n Curso: ASP'));

                        window.location.href='../consulta.php';

                    </script>";
                break;
            case 3:
                echo    
                    "<script> 
                        
                        alert(('\\n Nombre: $reg[nombre]') + 
                        ('\\n Identificación: $reg[identificacion]') +
                        ('\\n Teléfono: $reg[telefono]') + 
                        ('\\n Curso: JSP'));

                        window.location.href='../consulta.php';

                    </script>";
                break;
            default: 
                echo
                    "<script>
                        alert('\\n No existe el estudiante');
                        window.location.href='../consulta.php';
                    </script>";
                break;
        }
    }   
    mysqli_close($conexion);
    ?>