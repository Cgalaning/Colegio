<!doctype html>
<html lang="en">
    <head>
        <title>Administración</title>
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
        <script src="JS/administracion.js"></script>
    </head>

    <body>
        <header>
            <?php include 'log/header.php' ?>
        </header>
        <main>

            <div
                class="container"
                style="text-align: center; margin-top: 20px; margin-bottom: 20px;"
            >
            
                <!-- Modal trigger button -->
                <button
                    type="button"
                    class="btn btn-primary btn-lg"
                    data-bs-toggle="modal"
                    data-bs-target="#modalId"
                >
                    VENTAS
                </button>
                
                <!-- Modal Body -->
                <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                <div
                    class="modal fade"
                    id="modalId"
                    tabindex="-1"
                    data-bs-backdrop="static"
                    data-bs-keyboard="false"
                    
                    role="dialog"
                    aria-labelledby="modalTitleId"
                    aria-hidden="true"
                >
                    <div
                        class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl"
                        role="document"
                    >
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalTitleId">
                                    Modal title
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

                                    $registro2 = mysqli_query($conexion, "SELECT fecha,nombre,identificador,direccion,curso,cuota,costo,descripcion FROM caja") 
                                    or die ("Problemas en el Select." . mysqli_error($conexion));

                                    while($reg = mysqli_fetch_array($registro2)){
                                        
                                        echo " <div
                                            class='table-responsive'

                                            >
                                                <table
                                                    class= 'table table-primary'
                                                    style='text-align: center'
                                                >
                                                    <tr >
                                                        <th>
                                                            fecha:
                                                        </th>
                                                        <th>
                                                            nombre:
                                                        </th>
                                                        <th>
                                                            identificador:
                                                        </th>
                                                        <th>
                                                            direccion:
                                                        </th>
                                                        <th>
                                                            curso:
                                                        </th>
                                                        <th>
                                                            cuota:
                                                        </th>
                                                        <th>
                                                            costo:
                                                        </th>
                                                        <th>
                                                            descripcion:
                                                        </th>

                                                    </tr>
                                                    <tr >
                                                        <td>
                                                            $reg[fecha]
                                                        </td>
                                                        <td>
                                                            $reg[nombre]
                                                        </td>
                                                        <td>
                                                            $reg[identificador]
                                                        </td>
                                                        <td>
                                                            $reg[direccion]
                                                        </td>
                                                        <td>
                                                            $reg[curso]
                                                        </td>
                                                        <td>
                                                            $reg[cuota]
                                                        </td>
                                                        <td>
                                                            $reg[costo]
                                                        </td>
                                                        <td>
                                                        $reg[descripcion]
                                                        </td>

                                                    
                                                    </tr>
                                                </table>
                                            </div>               
                                        ";
                                        
                                        echo "TOTAL PAGADO: " . $reg['costo']*$reg['cuota'];
                                    }
                                
                                    ?>

                                    <?php

                                    $movimientos = mysqli_query($conexion, "SELECT count(*) as descripcion FROM caja")
                                    or die("Problemas en el Select del count." . mysqli_error($conexion));

                                    $reg2 = mysqli_fetch_array($movimientos);
                                    echo "<h5 style='float: right; margin-top:20px; color: blue;'> Total de registros: $reg2[descripcion]</h5>" ;

                                    mysqli_close($conexion);
                                
                                ?>

                                <form action="conexion/eliminar.php" method="post">

                                    <div class="mb-3" style="width: 25%; border: 2px solid silver; padding: 15px; border-radius: 15px; background-color: silver;">
                                        <label for="" class="form-label">Eliminar pago</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            name="nombre"
                                            id=""
                                            aria-describedby="helpId"
                                            placeholder=""
                                        />
                                        <button type="submit" class="btn btn-danger" onclick="eliminar()" style="margin-top: 15px;">Eliminar</button>

                                        <script>
                                            function eliminar(){
                                                alert("Ingreso eliminado.");
                                            }
                                        </script>

                                    </div>
                                    

                                </form>


                            </div>
                            <div class="modal-footer">
                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal"
                                >
                                    Close
                                </button>
                                <button type="button" class="btn btn-primary">Save</button>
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
                

                <!-- ========== Start Modal 2 ========== -->

                <!-- Modal trigger button -->
                <button
                    type="button"
                    class="btn btn-primary btn-lg"
                    data-bs-toggle="modal"
                    data-bs-target="#modalId2"
                >
                    REGISTRO
                </button>
                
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
                                    Modal title
                                </h5>
                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"
                                ></button>
                            </div>
                            <div class="modal-body">Body</div>
                            <div class="modal-footer">
                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal"
                                >
                                    Close
                                </button>
                                <button type="button" class="btn btn-primary">Save</button>
                            </div>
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
                
                
                <!-- ========== End Modal 2 ========== -->
                

            

            </div>
            
            <div
                class="container"
                style="margin-top: 25px; margin-bottom: 25px; border: 2px solid silver; border-radius: 15px;"
                
            >
                <h3 style="text-align: center; margin-top: 15px;">LIBRO DIARIO</h3>
                <div
                    class="table-responsive"
                    
                >
                    <table
                        class="table table-light"
                        
                    >
                        <thead>
                            <tr class="table-primary" style="text-align: center;">
                                <th scope="col">Fecha</th>
                                <th scope="col">Cuenta</th>
                                <th scope="col">Debe €</th>
                                <th scope="col">Haber €</th>
                                <th scope="col">Registros</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="" style="text-align: center;">
                                <td id="fecha" scope="row"></td>
                                <td id="cuenta"></td>
                                <td id="debe"></td>
                                <td id="haber"></td>
                                <td>
                                    <button type="button" class="btn btn-danger" onclick="libro_diario()" style="margin-bottom: 15px;">Registrar</button>
                                </td>
                            </tr>

                            <tr class="table-secondary" style="text-align: center;">
                                <td scope="row" id="fecha2"></td>
                                <td id="cuenta2"></td>
                                <td id="debe2"></td>
                                <td id="haber2"></td>
                                <td>
                                    <button type="button" class="btn btn-danger" onclick="libro_diario2()" style="margin-bottom: 15px;">Registrar</button>
                                </td>
                            </tr>

                            <!-- 
                                *********************************************************************************************
                                    Solamente implementada la función en la 1era y 2da filas, habría que repetir la función 
                                    para cada fila y modificar el nombre de la función y los id de los td de cada fila.
                                *********************************************************************************************
                            -->


                            <tr class="" style="text-align: center;">
                                <td scope="row"></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    <button type="button" class="btn btn-danger" onclick="libro_diario3()" style="margin-bottom: 15px;">Registrar</button>
                                </td>
                            </tr>
                            <tr class="table-secondary" style="text-align: center;">
                                <td scope="row"></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    <button type="button" class="btn btn-danger" onclick="libro_diario4()" style="margin-bottom: 15px;">Registrar</button>
                                </td>
                            </tr>
                            <tr class="" style="text-align: center;">
                                <td scope="row"></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    <button type="button" class="btn btn-danger" onclick="libro_diario5()" style="margin-bottom: 15px;">Registrar</button>
                                </td>
                            </tr>
                            
                        </tbody>
                    </table>
                </div>

                
                
            </div>
            
        <script>
            function libro_diario(){

                let fecha;
                let cuenta;
                let cuenta2;
                let debe;
                let haber;

                fecha = prompt("Fecha del registro.");
                cuenta = prompt("Cuenta del registro.");
                cuenta2 = prompt("Va a registrar 'debe' o 'haber'");

                switch(cuenta2){
                    case 'debe':
                        debe = prompt("Introduzca cantidad debe");
                        document.getElementById('fecha').innerHTML=fecha;
                        document.getElementById('cuenta').innerHTML=cuenta; 
                        document.getElementById('debe').innerHTML=debe;
                        break;
                    case 'haber':
                        haber = prompt("Introduzca cantidad haber");
                        document.getElementById('fecha').innerHTML=fecha;
                        document.getElementById('cuenta').innerHTML=cuenta; 
                        document.getElementById('haber').innerHTML=haber;
                        break;
                    default:
                        alert("Debe escribir 'debe' o 'haber' ");
                }
  

            }

            function libro_diario2(){

                let fecha;
                let cuenta;
                let cuenta2;
                let debe;
                let haber;

                fecha = prompt("Fecha del registro.");
                cuenta = prompt("Cuenta del registro.");
                cuenta2 = prompt("Va a registrar 'debe' o 'haber'");

                switch(cuenta2){
                    case 'debe':
                        debe = prompt("Introduzca cantidad debe");
                        document.getElementById('fecha2').innerHTML=fecha;
                        document.getElementById('cuenta2').innerHTML=cuenta; 
                        document.getElementById('debe2').innerHTML=debe;
                        break;
                    case 'haber':
                        haber = prompt("Introduzca cantidad haber");
                        document.getElementById('fecha2').innerHTML=fecha;
                        document.getElementById('cuenta2').innerHTML=cuenta; 
                        document.getElementById('haber2').innerHTML=haber;
                        break;
                    default:
                        alert("Debe escribir 'debe' o 'haber' ");
                }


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
