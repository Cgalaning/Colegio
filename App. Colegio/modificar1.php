<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>

        <?php
            include './conexion/conectar.php';

            $registro = mysqli_query($conexion, "SELECT * FROM notas WHERE codigo = '$_REQUEST[codigo]' ")
            or die("problema en el Select" . mysqli_error($conexion));

            if($reg = mysqli_fetch_array($registro)){
                ?>
                    <div
                        class="container" style="width: 500px;"
                    >
                        <div class="card d-flex justify-content-center align-items-center" style=" background-color: silver; margin-top:50px;">
                            
                            <div class="card-body">
                            <form action="modificar2.php" method="post">
                            
                            <div class="mb-3" class="">

                                <div style="width: 100%; align-items: center;">
                                    <label for="" class="form-label"><h2>Modificar Nota</h2></label>
                                    
                                </div>

                                <div>
                                    <small id="helpId" class="form-text text-muted"><b>INTRODUCIR: 1 (Aprobado) / 2 (Suspenso)</b></small>
                                </div>
                                
                                <div >
                                    <input
                                        type="text"
                                        class="form-control"
                                        name="nota"
                                        id=""
                                        aria-describedby="helpId"
                                        placeholder=""
                                        value="<?php echo $reg['nota'] ?>"
                                        style="text-align: center;"
                                    />
                                </div>
                                
                                
                            </div>
                            <div class="mb-3">
                                
                                <input
                                    type="hidden"
                                    class="form-control"
                                    name="codigo"
                                    id=""
                                    aria-describedby="helpId"
                                    placeholder=""
                                    value="<?php echo $reg['codigo'] ?>"
                                />
                                
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Modificar</button>
                        </form>
                            </div>
                        </div>
                        
                        
                    </div>
                    
                    

                <?php
            }else{
                echo "Ese Código no Existe";
            }


        ?>




        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>


