<?php

    $conexion = mysqli_connect("localhost", "root", "","colegio") or die("Problema conexión");

    mysqli_query($conexion, "INSERT INTO caja(fecha,nombre,identificador,direccion,curso,cuota,costo,descripcion) 
    VALUE ('$_REQUEST[fecha]', '$_REQUEST[nombre]', '$_REQUEST[identificador]', '$_REQUEST[direccion]', '$_REQUEST[curso]', '$_REQUEST[cuota]', '$_REQUEST[costo]', '$_REQUEST[descripcion]')") 
    or die("problema en el insert de caja" . mysqli_error($conexion));

    mysqli_close($conexion);

    header('location: ../factura.php');



?>