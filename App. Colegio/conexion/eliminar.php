<?php 

    include 'conectar.php';

    $registro = mysqli_query($conexion, "SELECT identificador FROM caja WHERE nombre='$_REQUEST[nombre]'") 
    or die("Problema en el select: " . mysqli_error($conexion));

    if($reg = mysqli_fetch_array($registro)){

        mysqli_query($conexion, "DELETE FROM caja WHERE nombre='$_REQUEST[nombre]'")
        or die("Problema en el delete: " . mysqli_error($conexion));

    }else{
        echo "No existe el ";
    }

    mysqli_close($conexion);
    header('Location: ../administracion.php');
?>