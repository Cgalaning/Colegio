<?php 

    $conexion = mysqli_connect("localhost", "root", "","colegio") or die("Problema conexión");

    mysqli_query($conexion, "INSERT INTO estudiantes(nombre,identificacion,telefono,direccion,email,curso) VALUE ('$_REQUEST[nombre]', '$_REQUEST[identificacion]', '$_REQUEST[telefono]', '$_REQUEST[direccion]', '$_REQUEST[email]', '$_REQUEST[curso]')") or die("problema en el insert" . mysqli_error($conexion));

    mysqli_close($conexion);

    header('location: ../registro_estudiantes.php');


?>