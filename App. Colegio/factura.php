<!doctype html>
<html lang="en">
    <head>
        <title>Factura</title>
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

    <body style="background-color: silver;">
        <header>
            <?php include 'log/header.php' ?>
        </header>
        <main>

            

            <div
                class="container" style="margin: 50px; margin-left: 7%;"
            >
                
                <div
                    class="card border-primary"
                    style="background-color: grey;"
                >
                    
                    <img class="card-img-top col"  src="images/logo2.png" alt="Title" style="width: 10%;" />
                    
                    <div class="card-body">
                    <form action="conexion/caja.php" method="post">
                        <div
                            class="row justify-content-center align-items-center g-2"
                            
                        >
                            
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="" class="form-label" style="width:100%; height:35px; background-color: white; border-radius: 5px; padding: 5px;">Fecha</label>
                                        <input
                                            type="date"
                                            class="form-control"
                                            name="fecha"
                                            id=""
                                            aria-describedby="helpId"
                                            placeholder=""
                                        />
                                        
                                    </div>
                                    <div
                                        class="card border-light" style="height: 700px;"
                                    >
                                        <img class="card-img-top" src="images/factura.jpg" alt="Title" style="width: 150px;" />
                                        <div class="card-body">
                                            <h4 class="card-title">Datos de la Factura</h4>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Nombre</label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="nombre"
                                                    id=""
                                                    aria-describedby="helpId"
                                                    placeholder=""
                                                />
                                            </div>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Identificación</label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="identificador"
                                                    id=""
                                                    aria-describedby="helpId"
                                                    placeholder=""
                                                />
                                            </div>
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
                                    </div>
                                    
                                </div>
                                <div class="col" >
                                    <div
                                        class="card border-light"
                                        style="height: 800px;"
                                    >
                                        <img class="card-img-top" src="images/cuota.jpg" alt="Title" style="width: 150px; padding: 15px;"/>
                                        <div class="card-body">
                                            <h4 class="card-title">Cuota a Cancelar</h4>
                                            <div class="mb-3">
                                                
                                                <div class="mb-3">
                                                    <label for="" class="form-label">Curso</label>
                                                    <select
                                                        class="form-select form-select-lg"
                                                        name="curso"
                                                        id=""
                                                    >
                                                        <option selected>Seleccione Curso</option>
                                                        <option value="JAVA">JAVA</option>
                                                        <option value="PHP">PHP</option>
                                                        <option value="JAVASCRIPT">JAVASCRIPT</option>
                                                    </select>
                                                </div>
                                                
                                            </div>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Cuota</label>
                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    name="cuota"
                                                    id="num1"
                                                    aria-describedby="helpId"
                                                    placeholder=""
                                                />
                                                
                                            </div>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Costo</label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="costo"
                                                    id="num2"
                                                    aria-describedby="helpId"
                                                    placeholder=""
                                                />
                                                
                                            </div>

                                            <h2>Total: <span id="total"></span></h2>
                                            

                                            <div class="mb-3">
                                                <label for="" class="form-label">Descrición</label>
                                                <textarea class="form-control" name="descripcion" id="" rows="3"></textarea>
                                            </div>
                                            
                                            <button type="button" class="btn btn-primary" onclick="unir()">Calcular</button>
                                            <button type="submit" class="btn btn-primary" onclick="caja()">Guardar</button>
                                            
                                        </div>
                                    </div>
                                    
                                    
                                </div>

                                <script>
                                    function caja(){
                                        
                                        if(window.confirm("¿Desea guardar la operación?")){
                                            if(window.confirm("¿Seguro?, La operación se grabará.")){
                                            alert("Operación guardada correctamente.");
                                            }else{
                                            event.preventDefault();
                                            alert("No se guardó la operación");
                                            }
                                        }else{
                                            event.preventDefault();
                                            alert("No se guardó la operación");
                                        }
                                        
                                    }
                                </script>

                            </form>
                            <div class="col">
                                <div
                                    class="card border-light"
                                    style="height: 800px;"
                                >
                                    <img class="card-img-top" src="images/formadepago.png" alt="Title" style="width: 150px; padding: 10px;"/>
                                    <div class="card-body">
                                        <h4 class="card-title">Forma de Pago</h4>
                                        <p class="card-text">Text</p>
                                        <div class="accordion accordion-flush" id="accordionFlushExample">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                                    Tarjeta
                                                </button>
                                                </h2>
                                                <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                                <div class="accordion-body">
                                                    <!-- Modal trigger button -->
                                                    <button
                                                        type="button"
                                                        class="btn btn-primary btn-lg"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalId"
                                                        style="margin-left: 100px;"
                                                    >
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-credit-card" viewBox="0 0 16 16">
                                                        <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v1h14V4a1 1 0 0 0-1-1zm13 4H1v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1z"/>
                                                        <path d="M2 10a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/>
                                                    </svg>
                                                         PAGAR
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
                                                                <div class="modal-header" style="background-color: red;">
                                                                    <h5 class="modal-title" id="modalTitleId">
                                                                        Tarjeta
                                                                    </h5>
                                                                    <button
                                                                        type="button"
                                                                        class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"
                                                                    ></button>
                                                                </div>
                                                                <div class="modal-body" style="background-color: silver;">
                                                                    
                                                                    <div
                                                                        class="row justify-content-center align-items-center g-2"
                                                                        style="margin-left: 150px;"
                                                                    >
                                                                        
                                                                        <div class="col">
                                                                            <div class="card" style="width: 18rem;">
                                                                                <ul class="list-group list-group-flush">
                                                                                    <li class="list-group-item"><h4>Operación Bancaria</h4></li>
                                                                                    <li class="list-group-item">
                                                                                        <div id="areaImprimir">
                                                                                            <div id="precio" name="" style="border: 2px solid black; height: 150px; border-radius: 5px; text-align: center; padding: 20%;">
                                                                                                Monto a Facturar. 
                                                                                            </div>
                                                                                        </div>
                                                                                        
                                                                                    </li>
                                                                                    <li class="list-group-item" style="text-align: center;">
                                                                                        <button type="button" onclick="pago2()" class="btn btn-outline-dark">Calcular</button>
                                                                                        <button type="button" onclick="printDiv('areaImprimir')" class="btn btn-outline-dark">Imprimir Recibo</button>
                                                                                    </li>
                                                                                    
                                                                                </ul>
                                                                            </div>
                                                                        </div>

                                                                            <script>

                                                                                function pago2(){
                                                                                    const php = 350;
                                                                                    const jsp = 550;
                                                                                    const asp = 800;
                                                                                    let cantidad;
                                                                                    let curso;

                                                                                    cantidad = prompt("Cantidad a Pagar:");
                                                                                    curso = prompt("Curso a Pagar (php, jsp, asp): ");

                                                                                    switch(curso){
                                                                                        case "php":
                                                                                            document.getElementById('precio').innerHTML= cantidad*php + "€";
                                                                                            break;
                                                                                        case "jsp":
                                                                                            document.getElementById('precio').innerHTML= cantidad*jsp + "€";
                                                                                            break;
                                                                                        case "asp":
                                                                                            document.getElementById('precio').innerHTML= cantidad*asp + "€"; 
                                                                                            break;
                                                                                        default: 
                                                                                        document.getElementById('precio').innerHTML= "No existe ese curso, introduzca curso en minúsculas."; 
                                                                                    }

                                                                                }

                                                                                function printDiv(nombreDiv){
                                                                                    const original = document.body.innerHTML;
                                                                                    const imprimir = document.getElementById(nombreDiv).innerHTML;

                                                                                    document.body.innerHTML = imprimir;
                                                                                    window.print();
                                                                                    document.body.innerHTML = original;
                                                                                    /* window.location.href='factura.php'; */
                                                                                }
                                                                                
                                                                                    window.addEventListener("afterprint", () => {
                                                                                        setTimeout(() => {
                                                                                            const modal = document.getElementById("modalId");
                                                                                            if(modal){
                                                                                                modal.classList.add("show");
                                                                                                modal.style.display = "block";
                                                                                                modal.setAttribute("aria-hidden", "false");
                                                                                                document.body.classList.add("modal-open");
                                                                                            }
                                                                                            const btnCerrar = document.getElementById("btnClose");
                                                                                            if (btnCerrar){
                                                                                                btnCerrar.onclick = () => {
                                                                                                    modal.classList.remove("show");
                                                                                                    modal.style.display = "none";
                                                                                                    modal.setAttribute("aria-hidden", "true");
                                                                                                    const backdrop = document.querySelector(".modal-backdrop");
                                                                                                    if (backdrop) {
                                                                                                    backdrop.remove();
                                                                                                    }
                                                                                                    document.body.classList.remove("modal-open");
                                                                                                    document.body.style.overflow = "auto";
                                                                                                };
                                                                                            }
                                                                                        }, 100);
                                                                                        location.reload()
                                                                                    });
                                                                                

                                                                                function unir(){
                                                                                    var num1 = document.getElementById("num1").value;
                                                                                    var num2 = document.getElementById("num2").value;
                                                                                    var result = num1 * num2;

                                                                                    document.getElementById('total').innerHTML = result + "€";
                                                                                }


                                                                            </script>


                                                                        <div class="col">
                                                                            
                                                                            <div
                                                                                class="card border-light"
                                                                                style="margin-right: 45px;"
                                                                            >
                                                                                <form action="conexion/tarjeta.php" method="post">
                                                                                    <h5 class="card-title" style="margin: 20px;">Pagar con Tarjeta <span style="float: right;">💳💵💷🪙🏧</span></h5>
                                                                                    <hr style="margin-top: -5px;">
                                                                                    <div class="card-body" style="width: 420px; margin-left:50px;">
                                                                                        
                                                                                        <div class="mb-3">
                                                                                            
                                                                                            <input
                                                                                                type="date"
                                                                                                class="form-control"
                                                                                                name="fecha"
                                                                                                id=""
                                                                                                aria-describedby="helpId"
                                                                                                placeholder=""
                                                                                                
                                                                                            />
                                                                                            
                                                                                        </div>
                                                                                        <div class="col">
                                                                                            <div class="mb-3">
                                                                                                
                                                                                                <input
                                                                                                    type="text"
                                                                                                    class="form-control"
                                                                                                    name="importe"
                                                                                                    id=""
                                                                                                    aria-describedby="helpId"
                                                                                                    placeholder="💵 importe"
                                                                                                />
                                                                                                
                                                                                            </div>
                                                                                            
                                                                                        </div>
                                                                                        <div class="col">
                                                                                            <div class="mb-3">
                                                                                                
                                                                                                <input
                                                                                                    type="text"
                                                                                                    class="form-control"
                                                                                                    name="numtarjeta"
                                                                                                    id=""
                                                                                                    aria-describedby="helpId"
                                                                                                    placeholder="💳 Número de Tarjeta"
                                                                                                />
                                                                                                
                                                                                            </div>
                                                                                            
                                                                                        </div>
                                                                                        
                                                                                    </div>
                                                                                    <div
                                                                                        class="row justify-content-center align-items-center g-2"
                                                                                        style="width: 400px; margin-left:60px;"
                                                                                    >
                                                                                        
                                                                                        
                                                                                        <div class="col">
                                                                                            <div class="mb-3">
                                                                                                
                                                                                                <input
                                                                                                    type="text"
                                                                                                    class="form-control"
                                                                                                    name=""
                                                                                                    id=""
                                                                                                    aria-describedby="helpId"
                                                                                                    placeholder="📅 Caducidad"
                                                                                                />
                                                                                                
                                                                                            </div>
                                                                                            
                                                                                        </div>
                                                                                        <div class="col">
                                                                                            <div class="mb-3">
                                                                                                
                                                                                                <input
                                                                                                    type="text"
                                                                                                    class="form-control"
                                                                                                    name=""
                                                                                                    id=""
                                                                                                    aria-describedby="helpId"
                                                                                                    placeholder="🔒 CVV"
                                                                                                />
                                                                                                
                                                                                            </div>
                                                                                            
                                                                                        </div>
                                                                                        
                                                                                    </div >
                                                                                    <div style="width: 400px; margin-left: 60px; text-align: center; padding: 12px;">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="checkbox" value="" id="" />
                                                                                            <label class="form-check-label" for=""> 
                                                                                                <b>Recordar esta tarjeta</b> como método de pago en este dispositivo/navegador.
                                                                                            </label>
                                                                                        </div>
                                                                                        
                                                                                    </div>
                                                                                    <div style="width: 400px; margin-left: 60px; text-align: center; padding: 12px; background-color: silver;">
                                                                                        <p>
                                                                                            <b>!Divide el pago con Plazox¡</b>                                    
                                                                                        </p>
                                                                                        <p>
                                                                                        Este comercio ofrece la posibilidad de <b>fraccionar el pago</b> de tu compra sin papeleos y al instante con tu entidad bancaria y plazox            
                                                                                        </p>
                                                                                        <img
                                                                                            src="images/plazox.png"
                                                                                            class="img-fluid rounded-top"
                                                                                            alt=""
                                                                                            width="100px;"
                                                                                        />
                                                                                        <p>
                                                                                            <small>
                                                                                                ¿ <span style="color: red;"> <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-info-circle" viewBox="0 0 16 16">
                                                                                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                                                                                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                                                                                                </svg> </span> Que es Plazox?
                                                                                            </small>
                                                                                        </p>
                                                                                        
                                                                                        
                                                                                    </div>
                                                                                    <div style="width: 400px; margin-left: 60px; text-align: center; margin-top: 15px; margin-bottom: 15px;">
                                                                                        <button type="reset" class="btn btn-outline-secondary btn-lg" style="width: 195px;">Cancelar</button>
                                                                                        <button type="submit" class="btn btn-secondary btn-lg" onclick="pago()" style="width: 195px;">Pagar</button>
                                                                                    </div>
                                                                                </form>

                                                                                <script>

                                                                                    function pago(){
                                                                                        alert("El pago se realizó correctamente");
                                                                                    }

                                                                                </script>

                                                                            </div>
                                                                            
                                                                        </div>
                                                                        
                                                                    </div>
                                                                    




                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button
                                                                        type="button"
                                                                        id="btnClose"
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
                                                    

                                                </div>
                                                </div>
                                            </div>


                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                                     Efectivo
                                                </button>
                                                </h2>
                                                <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                                    <div class="accordion-body">
                                                        
                                                    <!-- Modal trigger button -->
                                                    <button
                                                        type="button"
                                                        class="btn btn-primary btn-lg"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalId2"
                                                        style="margin-left: 100px;"
                                                    >
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cash-coin" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M11 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8m5-4a5 5 0 1 1-10 0 5 5 0 0 1 10 0"/>
                                                        <path d="M9.438 11.944c.047.596.518 1.06 1.363 1.116v.44h.375v-.443c.875-.061 1.386-.529 1.386-1.207 0-.618-.39-.936-1.09-1.1l-.296-.07v-1.2c.376.043.614.248.671.532h.658c-.047-.575-.54-1.024-1.329-1.073V8.5h-.375v.45c-.747.073-1.255.522-1.255 1.158 0 .562.378.92 1.007 1.066l.248.061v1.272c-.384-.058-.639-.27-.696-.563h-.668zm1.36-1.354c-.369-.085-.569-.26-.569-.522 0-.294.216-.514.572-.578v1.1zm.432.746c.449.104.655.272.655.569 0 .339-.257.571-.709.614v-1.195z"/>
                                                        <path d="M1 0a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h4.083q.088-.517.258-1H3a2 2 0 0 0-2-2V3a2 2 0 0 0 2-2h10a2 2 0 0 0 2 2v3.528c.38.34.717.728 1 1.154V1a1 1 0 0 0-1-1z"/>
                                                        <path d="M9.998 5.083 10 5a2 2 0 1 0-3.132 1.65 6 6 0 0 1 3.13-1.567"/>
                                                    </svg>

                                                        PAGAR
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
                                                            class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl"
                                                            role="document"
                                                        >
                                                            <div class="modal-content">
                                                                <div class="modal-header" style="background-color: rgb(0, 255, 0);">
                                                                    <h5 class="modal-title" id="modalTitleId">
                                                                        Efectivo
                                                                    </h5>
                                                                    <button
                                                                        type="button"
                                                                        class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"
                                                                    ></button>
                                                                </div>
                                                                <div class="modal-body">

                                                                    <div
                                                                        class="row justify-content-center align-items-center g-2"
                                                                        style="background-color: silver; padding:15px; border-radius: 5px;"
                                                                    >
                                                                        
                                                                        <div class="col" >
                                                                            <h2>REGISTRO DE EFECTIVO</h2>
                                                                            <div class="mb-3">
                                                                                <label for="" class="form-label">Fecha</label>
                                                                                <input
                                                                                    type="date"
                                                                                    class="form-control"
                                                                                    name=""
                                                                                    id=""
                                                                                    aria-describedby="helpId"
                                                                                    placeholder=""
                                                                                />
                                                                                
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                
                                                                                <input
                                                                                    type="text"
                                                                                    class="form-control"
                                                                                    name=""
                                                                                    id="numero1"
                                                                                    aria-describedby="helpId"
                                                                                    placeholder="Ingrese el número de billetes de 100€"
                                                                                />
                                                                                
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                
                                                                                <input
                                                                                    type="text"
                                                                                    class="form-control"
                                                                                    name=""
                                                                                    id="numero2"
                                                                                    aria-describedby="helpId"
                                                                                    placeholder="Ingrese el número de billetes de 50€"
                                                                                />
                                                                                
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                
                                                                                <input
                                                                                    type="text"
                                                                                    class="form-control"
                                                                                    name=""
                                                                                    id="numero3"
                                                                                    aria-describedby="helpId"
                                                                                    placeholder="Ingrese el número de billetes de 20€"
                                                                                />
                                                                                
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                
                                                                                <input
                                                                                    type="text"
                                                                                    class="form-control"
                                                                                    name=""
                                                                                    id="numero4"
                                                                                    aria-describedby="helpId"
                                                                                    placeholder="Ingrese el número de billetes de 10€"
                                                                                />
                                                                                
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                
                                                                                <input
                                                                                    type="text"
                                                                                    class="form-control"
                                                                                    name=""
                                                                                    id="numero5"
                                                                                    aria-describedby="helpId"
                                                                                    placeholder="Ingrese el número de billetes de 5€"
                                                                                />
                                                                                
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                
                                                                                <input
                                                                                    type="text"
                                                                                    class="form-control"
                                                                                    name=""
                                                                                    id="numero6"
                                                                                    aria-describedby="helpId"
                                                                                    placeholder="Ingrese el valor de las monedas recibidas"
                                                                                />
                                                                                
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                
                                                                                <input
                                                                                    type="text"
                                                                                    class="form-control"
                                                                                    name=""
                                                                                    id="resultado"
                                                                                    aria-describedby="helpId"
                                                                                    readonly placeholder="Total pagado en efectivo."
                                                                                />
                                                                                
                                                                            </div>
                                                                            
                                                                            <script>
                                                                                const inpnum1 = document.getElementById('numero1');
                                                                                const inpnum2 = document.getElementById('numero2');
                                                                                const inpnum3 = document.getElementById('numero3');
                                                                                const inpnum4 = document.getElementById('numero4');
                                                                                const inpnum5 = document.getElementById('numero5');
                                                                                const inpnum6 = document.getElementById('numero6');
                                                                                const inpResult = document.getElementById('resultado');

                                                                                inpnum1.addEventListener('input',calcularMulti);
                                                                                inpnum2.addEventListener('input',calcularMulti);
                                                                                inpnum3.addEventListener('input',calcularMulti);
                                                                                inpnum4.addEventListener('input',calcularMulti);
                                                                                inpnum5.addEventListener('input',calcularMulti);
                                                                                inpnum6.addEventListener('input',calcularMulti);


                                                                                function calcularMulti(){
                                                                                    const cien = 100;
                                                                                    const cincuenta = 50;
                                                                                    const veinte = 20;
                                                                                    const diez = 10;
                                                                                    const cinco = 5;
                                                                                    const moneda = parseFloat(inpnum6.value) || 0;

                                                                                    const canti100 = parseFloat(inpnum1.value) || 0;
                                                                                    const canti50 = parseFloat(inpnum2.value) || 0;
                                                                                    const canti20 = parseFloat(inpnum3.value) || 0;
                                                                                    const canti10 = parseFloat(inpnum4.value) || 0;
                                                                                    const canti5 = parseFloat(inpnum5.value) || 0;
                                                                                    multi = (cien * canti100) + (cincuenta * canti50) + (veinte * canti20) + 
                                                                                    (diez * canti10) + (cinco * canti5) + (moneda);
                                                                                    inpResult.value = "Total: " + multi + "€";


                                                                                }
                                                                            </script>

                                                                        </div>

                                                                        <div class="col" style="padding: 15px;;">
                                                                            
                                                                            <div
                                                                                class="card border-danger"
                                                                            >
                                                                                <div class="d-flex align-items-center" style="padding: 15px;">
                                                                                    <img class="card-img-top" src="images/logo2.png" alt="Title" style= "width: 50px;"/>
                                                                                    <h4 class="card-title">RECIBO DE CAJA</h4>
                                                                                </div>
                                                                                
                                                                                <div class="card-body">
                                                                                    

                                                                                    <p  class="card-text">Recibí de: <span id="rec1"></span></p>
                                                                                    <p  class="card-text">La cantidad de: <span id="rec2"></span>€</p>
                                                                                    <p  class="card-text">Por concepto de: <span id="rec3"></span></p>
                                                                                    <p>
                                                                                        En <span id="rec4"></span> a, <span id="rec7"> </span> de <span id="rec6"></span> de <span id="rec5"></span>
                                                                                    </p>
                                                                                   

                                                                                   <p>Recibí Conforme: <span id="rec8"></span></p> <p style="float: right;">Entregué Conforme: <span id="rec9"></span></p>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <script>

                                                                                function recibo(){
                                                                                    let nombre;
                                                                                    let cantidad;
                                                                                    let concepto;
                                                                                    let loc;
                                                                                    let mes;
                                                                                    let ano;
                                                                                    let dia;
                                                                                    let recibe;
                                                                                    let entrega;

                                                                                    nombre = prompt("Nombre del Cliente");
                                                                                    cantidad = prompt("Cantidad recibida");
                                                                                    concepto = prompt("Concepto del pago");
                                                                                    loc = prompt("En lugar");
                                                                                    ano = prompt("Año");
                                                                                    mes = prompt("Mes");
                                                                                    dia = prompt("Dia");
                                                                                    recibe = prompt("Quien recibe el dinero");
                                                                                    entrega = prompt("Quien entrega el dinero");

                                                                                    document.getElementById("rec1").innerHTML = nombre;
                                                                                    document.getElementById("rec2").innerHTML = cantidad;
                                                                                    document.getElementById("rec3").innerHTML = concepto;
                                                                                    document.getElementById("rec4").innerHTML = loc;
                                                                                    document.getElementById("rec5").innerHTML = ano;
                                                                                    document.getElementById("rec6").innerHTML = mes;
                                                                                    document.getElementById("rec7").innerHTML = dia;
                                                                                    document.getElementById("rec8").innerHTML = recibe;
                                                                                    document.getElementById("rec9").innerHTML = entrega;

                                                                                }

                                                                            </script>

                                                                                
                                                                        </div>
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
                                                                    <button type="button" class="btn btn-primary">Save</button>
                                                                    <button type="button" class="btn btn-success" onclick="recibo()">Recibo</button>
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
                                                    
                                                        
                                                    
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="accordion-item">
                                                <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                                    Transferencia
                                                </button>
                                                </h2>
                                                <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                                <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the third item’s accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            

                
                




            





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
