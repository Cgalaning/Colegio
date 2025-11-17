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
            <?php include 'log/header.php' ?>
        </header>
        <main>

                <div
                    class="card border-primary"
                    style="background-color: silver; border-radius:0%; margin: 50px;"
                >
                        
                        <div class="card-body">
                            <h4 class="card-title" style="text-align: center;">REGISTRO DE PROFESORES</h4>
                            <form action="./conexion/registro2.php" method="post">
                                <div
                                    class="row justify-content-center align-items-center g-2"
                                >
                                    <div class="col">
                                        
                                        <div class="mb-3" style="margin-left: 15px;">
                                            <label for="" class="form-label">Código</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="codigo"
                                                id=""
                                                aria-describedby="helpId"
                                                placeholder=""
                                                style="width: 200px;"
                                                value="Valor Automático"
                                                disabled
                                            />
                                            
                                        </div>
                                        
                                    </div>  

                                </div>

                                <div
                                    class="row justify-content-center align-items-center g-2"
                                >
                                    <div class="col" style="margin-left: 15px;">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Nombre y Apellido</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="nombre"
                                                id=""
                                                aria-describedby="helpId"
                                                placeholder=""
                                                
                                            />
                                            
                                        </div>
                                        
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Identificación</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="identificacion"
                                                id=""
                                                aria-describedby="helpId"
                                                placeholder=""
                                            />
                                            
                                        </div>
                                        
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Teléfono</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="telefono"
                                                id=""
                                                aria-describedby="helpId"
                                                placeholder=""
                                            />
                                            
                                        </div>
                                        
                                    </div>
                                </div>

                                <div
                                    class="row justify-content-center align-items-center g-2"
                                >
                                    <div class="col" style="margin-left: 15px;">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Dirección</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="direccion"
                                                id=""
                                                aria-describedby="helpId"
                                                placeholder=""
                                            />
                                            
                                        </div>
                                        
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Correo Electrónico</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="email"
                                                id=""
                                                aria-describedby="helpId"
                                                placeholder=""
                                            />
                                            
                                        </div>
                                        
                                    </div>
                                    
                                </div>
                                
                                <div
                                    class="row justify-content-center align-items-center g-2"
                                    style="margin-top: 15px;;"
                                >
                                    <div class="col" style="margin-left: 15px;">
                                        <div class="input-group mb-3">
                                            
                                            <select class="form-select" name="curso" id="inputGroupSelect01" >
                                                <option selected style="color: red;">Selecciona Curso...</option>
                                                <option value="1">PHP</option>
                                                <option value="2">ASP</option>
                                                <option value="3">JSP</option>
                                            </select>
                                        </div>
                                    
                                    </div>

                                    <div class="col" >
                                        <button type="submit" class="btn btn-success" style="float: right;" onclick="alerta_registro2()">REGISTRAR</button>
                                        <button type="reset" class="btn btn-danger" style="float: right; margin-right: 50px;">BORRAR</button>
                                        
                                    </div>
                                    
                                </div>
                            
                            </form>
                            
                        </div>
                </div>

                <script>
                function alerta_registro2(){
                    alert("Se registró correctamente");
                }
            </script>

        </main>


        <footer>
            <?php include 'log/footer.php' ?>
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
