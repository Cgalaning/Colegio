<?php

    $conexion = mysqli_connect("localhost", "root", "","colegio") or die("Problema conexión");

    mysqli_query($conexion, "INSERT INTO tarjeta(fecha,importe,numtarjeta) VALUE ('$_REQUEST[fecha]', '$_REQUEST[importe]', '$_REQUEST[numtarjeta]')") or die("problema en el insert de tarjeta" . mysqli_error($conexion));

    mysqli_close($conexion);

    header('location: ../factura.php');



?>