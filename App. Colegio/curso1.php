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
        <script src="JS/notas.js"></script>
    </head>

    <body>
        <header>
            <?php include 'log/header.php' ?>
        </header>
        <main>

            <div
                class="container"
            >
                
                <div style="text-align: center;">
                    <br>
                    <h2 style="text-align: center">DESARROLLO DE APLICACIONES CON TECNOLOGÍA WEB</h2>
                    
                    
                    <a href="curso2.php"> <button type="button" class="btn btn-primary">(IFCD0215)</button></a>
                    <a href=""> <button type="button" class="btn btn-primary">(IFCD0227)</button></a>
                </div>

                <br>
                
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-secondary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">Módulos Certificados</th>
                                <th scope="col">Horas</th>
                                <th scope="col">Nota Parcial</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="">
                                <td scope="row">Programación Web en el entorno cliente</td>
                                <td>180h</td>
                                <td id="demo1"></td>
                            </tr>
                            <tr class="">
                                <td scope="row">Programación web en el entorno servidor</td>
                                <td>240h</td>
                                <td id="demo2"></td>
                            </tr>
                            <tr class="">
                                <td scope="row">Implantación de Aplicaciones Web en entorno Internet</td>
                                <td>90h</td>
                                <td id="demo3"></td>
                            </tr>
                            <tr class="">
                                <td id="">Nota Final: <h3  id="demo4"></h3></td>
                                <td ><h3 id="demo5"></h3></td>
                                <td><button type="button" class="btn btn-primary" style="float: right;" onclick="nota()">Calcular</button></td>   
                            </tr>
                            
                        </tbody>
                    </table>
                </div>
                
                <br>

                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">Nombre del Estudiante</th>
                                <th scope="col">Código</th>
                                <th scope="col">Nota</th>
                            </tr>
                        </thead>
                        <tbody>

                            <form action="conexion/conect_notas.php" method="post">
                                <tr class="">
                                    <td scope="row">
                                        
                                            <div class="mb-3">
                                                
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="nombre"
                                                    id=""
                                                    aria-describedby="helpId"
                                                    placeholder=""
                                                />
                                                
                                            </div>
                                        
                                    </td>
                                    <td>
                                        <div class="mb-3">
                                            
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="codigo"
                                                id=""
                                                aria-describedby="helpId"
                                                placeholder=""
                                            />
                                            
                                        </div>
                                        
                                    </td>
                                    <td>
                                        <div class="mb-3">
                                            
                                            <select
                                                class="form-select form-select-lg"
                                                name="nota"
                                                id=""
                                            >
                                                <option selected>Seleccione</option>
                                                <option value="1">Aprobado</option>
                                                <option value="2">Suspenso</option>
                                                
                                            </select>
                                        
                                        </div>
                                        
                                    </td>
                                </tr>
                                <tr class="">
                                    <td scope="row"><button type="reset" class="btn btn-danger btn-lg">Borrar</button></td>
                                    <td>
                                        <!-- Modal trigger button -->
                                        <button
                                            type="button"
                                            class="btn btn-primary btn-lg"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalId"
                                        >
                                            Consultar Notas
                                        </button>
                                        
                                        <!-- Modal Body -->
                                        <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                                        <div
                                            class="modal fade"
                                            id="modalId"
                                            tabindex="-1"
                                            data-bs-backdrop="false"
                                            data-bs-keyboard="false"
                                            
                                            role="dialog"
                                            aria-labelledby="modalTitleId"
                                            aria-hidden="true"
                                        >
                                            <div
                                                class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg"
                                                role="document"
                                            >
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="modalTitleId">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-clipboard-check" viewBox="0 0 16 16">
                                                            <path fill-rule="evenodd" d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                                                            <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z"/>
                                                            <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z"/>
                                                        </svg>
                                                            Registro de Notas
                                                        </h5>
                                                        <button
                                                            type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                            aria-label="Close"
                                                        ></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        
                                                        <?php 
                                                            include 'conexion/conectar.php';
                                                            $registros = mysqli_query($conexion , "SELECT nombre,codigo,nota FROM 
                                                            notas"); 
                                                            while($reg = mysqli_fetch_array($registros)){
                                                               echo "
                                                                    <div
                                                                        class='table-responsive' 
                                                                    >
                                                                        <table
                                                                            class='table table-primary'
                                                                            
                                                                        >
                                                                            
                                                                                <tr>
                                                                                    <th>Nombre</th>
                                                                                    <th>Código</th>
                                                                                    <th>Nota</th>
                                                                                </tr>
                                                                            
                                                                           
                                                                                <tr class=''>
                                                                                    <td style='width: 33%;'>$reg[nombre]</td>
                                                                                    <td style='width: 33%;'>$reg[codigo]</td>
                                                                                    ";
                                                                                    switch($reg['nota']){
                                                                                        case 1:
                                                                                            echo '<td>Aprobado</td>';
                                                                                            break;
                                                                                        case 2:
                                                                                            echo '<td>Suspenso</td>';
                                                                                            break;
                                                                                    }
                                                                                    echo "

                                                                                    
                                                                                    </td>
                                                                                </tr>
                                                                                
                                                                            
                                                                        </table>
                                                                    </div>
                                                                                   
                                                               "; 



                                                            }
                                                            mysqli_close($conexion);
                                                        ?>

                                                    
                                                    






                                                    </div>
                                                    <div class="modal-footer">
                                                        <button
                                                            type="button"
                                                            class="btn btn-secondary btn-lg"
                                                            data-bs-dismiss="modal"
                                                        >
                                                            Cerrar
                                                        </button>
                                                        <button
                                                            type="button"
                                                            class="btn btn-primary btn-lg"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalId2"
                                                        >
                                                            Modificar
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Optional: Place to the bottom of scripts -->
                                        <script>
                                            const myModal = new bootstrap.Modal(
                                                document.getElementById("modalId"),
                                                options,
                                            );
                                        </script>


                                        
                                    </td>
                                    <td><button type="submit" class="btn btn-success btn-lg" style="float:right;">Registrar Nota</button></td>
                                    
                                </tr>
                            </form>
                        </tbody>
                    </table>
                </div>
                







            </div>
            

            <!-- ========== Start Nuevo Modal Modificar dentro del Modal de Registro de Notas ========== -->
                <!-- Modal trigger button -->
                
                        <!-- ******* El botón del modal es el del botón de Modificar ********-->
                
                <!-- Modal Body -->
                <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                <div
                    class="modal fade"
                    id="modalId2"
                    tabindex="-1"
                    data-bs-backdrop="static"
                    data-bs-keyboard="false"
                    
                    role="dialog"
                    aria-labelledby="modalTitleId"
                    aria-hidden="true"
                >
                    <div
                        class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
                        role="document"
                    >
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalTitleId">
                                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                </svg>
                                    Código del Alumno
                                </h5>
                                
                            </div>
                            <form action="modificar1.php" method="post">
                                <div class="modal-body">
                                    
                                        <label for="" class="form-label">Ingrese Código</label>
                                        <div class="mb-3">
                                            
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="codigo"
                                                id=""
                                                aria-describedby="helpId"
                                                placeholder=""
                                            />
                                            
                                        </div>
                                                
                                </div>
                                <div class="modal-footer">
                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal"
                                        
                                        
                                    >
                                        Close
                                    </button>
                                        
                                    <button type="submit" class="btn btn-primary">Seleccionar</button>
                                    
                                    
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Optional: Place to the bottom of scripts -->
                <script>
                    const myModal2 = new bootstrap.Modal(
                        document.getElementById("modalId"),
                        options,
                    );
                </script>
                
            

            
            <!-- ========== End Nuevo Modal Modificar dentro del Modal de Registro de Notas ========== -->
            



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
