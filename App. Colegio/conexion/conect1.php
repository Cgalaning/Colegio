<?php 

    $conexion = mysqli_connect("localhost", "root", "","colegio") or die("Problema conexión");

    $registro = mysqli_query($conexion, "SELECT nombre, identificacion, telefono, direccion,
     email, curso FROM estudiantes WHERE codigo = '$_REQUEST[codigo]'") or 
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
        /* Lo pintamos con un alert desde un script */
        /*
        echo    "<script> 
                    
                    alert(('\\n Nombre: $reg[nombre]') + 
                    ('\\n Identificación: $reg[identificacion]') +
                    ('\\n Teléfono: $reg[telefono]'));

                    window.location.href='../consulta.php';

                </script>";
        */
        /* Lo pintamos desde PHP directamente */
        /*
        echo "Nombre: " . $reg['nombre'] . "<br>";
        echo "Identificacion: " . $reg['identificacion'] . "<br>";
        echo "Teléfono: " . $reg['telefono'] . "<br>";
        echo "Curso: ";
        switch($reg['curso']){
            case 1: 
                echo "PHP";
                break;
            case 2:
                echo "ASP";
                break;
            case 3:
                echo "JSP";
                break;
            default: "No está Inscrito en ningún curso";
                break;
        }
        */
        /*
     }else{
        echo "No existe el estudiante. Revise Código";
     }
     */

     mysqli_close($conexion);
     
     /* Si dejamos esta línea se salta el script de arriba y no hace el alert, 
        Esta la usamos si lo pintamos directamente desde PHP*/
     /* header('location: ../consulta.php'); */ 
?>