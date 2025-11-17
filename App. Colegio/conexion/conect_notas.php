<?php 

    $conexion = mysqli_connect("localhost", "root", "","colegio") or die("Problema conexión");

    mysqli_query($conexion, "INSERT INTO notas(nombre,codigo,nota) VALUE ('$_REQUEST[nombre]', '$_REQUEST[codigo]', '$_REQUEST[nota]')") or die("Problema en el Insert" . mysqli_error($conexion));

    mysqli_close($conexion);
    
    echo "<script>
            alert('Nota Registrada Correctamente')
            window.location.href='../curso1.php';
         </script>";
   


?>