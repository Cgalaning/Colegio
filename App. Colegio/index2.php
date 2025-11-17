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

    <body style="background-color: silver;">
        <header>
            <!-- place navbar here -->
        </header>
        <main>

            <div
                class="card border-secondary"
                style="width: 400px; margin: 100px; background-color: crimson; text-align: center; margin-left: 35%;"
            >   
                <div style="margin-top: 15px;;">
                    <img class="card-img-top" src="./images/logo2.png" alt="Title" style="width: 100px; "/>
                    <h3>COLEGIO NUEVOS HORIZONTES</h3>
                </div>
                
                <div class="card-body" style="padding: 35px;">
                    <form name="login" method="post">
                        <div class="mb-3">
                            <label for="" class="form-label"><b>USUARIO</b></label>
                            <input
                                type="text"
                                class="form-control"
                                name="usuario"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                                value=""
                            />
                        </div>
                        <br>
                        <div class="mb-3">
                            <label for="" class="form-label"><b>CLAVE</b></label>
                            <input
                                type="text"
                                class="form-control"
                                name="clave"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                                value=""
                            />
                            
                        </div>
                        <br>
                            <button type="button" class="btn btn-light" style="margin-bottom: 20px;" onclick="login_a()"><b>Enviar</b></button>
                        
                        <br>
                    </form>
                    
                    
                </div>
            </div>
            

        <script>

            function login_a(){
                var usuario = document.login.usuario.value; /* Este login.usuario viene del nombre del form*/
                var clave = document.login.clave.value;

                if(usuario=="admin" && clave=="1234"){
                    window.location='inicio.php';
                }else if(usuario=="secre" && clave=="1234"){
                    window.location="inicio2.php";
                }else if(usuario=="docen" && clave=="1234"){
                    window.location="inicio3.php";
                }else{
                    alert("Usuario no autorizado");
                }
                
                
            }



        </script>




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
