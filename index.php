<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud en php y mysql</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/288b70a0ec.js" crossorigin="anonymous"></script>
</head>

<body>
    <script>
        function eliminar() {
            
            var respuesta =confirm("¿Estás seguro de eliminar este registro?");
            return respuesta; // Retorna true si se confirma, false si se cancela
        }
    </script>

    <h1 class="text-center p-3">CRUD</h1>

    <!-- Acá llamamos al controlador-->
     <?php
      include "modelo/conexion.php";
      include "controlador/borrar_persona.php";
     ?>

    <div class="container-fluid row">
        <div class="row">
         <!-- Aqui empieza el formulario-->

            <form class="col-4 p-3" method="POST">
                <h3 class="text-center text-secondary">Registro de personas</h3>

                  <!-- acá se llama  alas funciones (se llama en php) -->
                <?php
                
                include "controlador/registro_persona.php";
                ?>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Nombre de la persona</label>
                    <input type="text" class="form-control" name="nombre">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Apellido de la persona</label>
                    <input type="text" class="form-control" name="apellido">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">DNI de la persona</label>
                    <input type="text" class="form-control" name="dni">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Fecha de nacimiento</label>
                    <input type="date" class="form-control" name="fecha">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Correo electronico</label>
                    <input type="text" class="form-control" name="correo">
                </div>

                <button type="submit" class="btn btn-primary" name="btnregistrar" value="ok">Registrar</button>

              <!-- acá empieza la tabla done se muestra los datos-->    
            </form>
            <div class="col-8 p-3">
                <table class="table">
                    <thead class="bg-info ">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">NOMBRES</th>
                            <th scope="col">APELLIDOS</th>
                            <th scope="col">DNI</th>
                            <th scope="col">FECHA DE NACIMIENTO</th>
                            <th scope="col">CORREO</th>
                            <th scope="col"></th>

                        </tr>
                    </thead>
                      <!-- acá recolecta las datos de la tabla y lo almacena en la variable llamada "$datos"-->
                    <tbody>
                        <?php
                        include 'modelo/conexion.php';
                        
                        $sql = $conexion->query("select * from persona");
                        while ($datos = $sql->fetch_object()) { ?>
                            <tr>

                                <td><?= $datos-> id_persona ?></td>
                                <td><?= $datos-> nombre ?></td>
                                <td><?= $datos-> apellido ?></td>
                                <td><?= $datos-> dni ?></td>
                                <td><?= $datos-> fecha_nac ?></td>
                                <td><?= $datos-> correo ?></td>
                                <td>
                                      <!-- aqui estan los botones de eliminar y editar -->
                                              <!-- estamos enviando el id en una variable llamada "id"-->
                                    <a href="modificar_persona.php?id=<?= $datos-> id_persona ?>" class="btn btn-small btn-warning"><i
                                            class="fa-solid fa-pen-to-square"></i></a>

                                             <!-- estamos enviando el id en una variable llamada "id"-->
                                    <a onclick="return eliminar() " href="index.php?id=<?= $datos-> id_persona ?>" class="btn btn-small btn-danger" ><i class="fa-solid fa-trash"></i></a>
    <!-- en esta parte agregamo un evento que va llamar a la funcion eliminar--> 
                                </td>
                            </tr>


                        <?php }
                        ?>
                        <tr>

                            

                    </tbody>
                </table>
            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</body>

</html>