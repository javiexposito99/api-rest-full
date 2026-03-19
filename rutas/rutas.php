<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$arrayRutas = explode('/', $path);
$rutas = array_values(array_filter($arrayRutas));


if(isset($_GET["pagina"]) && is_numeric($_GET["pagina"])) {
   
    $cursos = new ControladorCursos();
    $cursos->index($_GET["pagina"]);

}else{


    if (count($rutas) == 3) {

        if ($rutas[2] == "cursos") {
            if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == "POST") {

                //Capturación de datos  
                $datos = array(
                    "titulo" => $_POST["titulo"],
                    "descripcion" => $_POST["descripcion"],
                    "instructor" => $_POST["instructor"],
                    "imagen" => $_POST["imagen"],
                    "precio" => $_POST["precio"]    
                );

                //echo "<pre>"; print_r($datos);
                //echo "</pre>";

                //return;


                $cursos = new ControladorCursos();
                $cursos->create($datos);
                
            }
            else if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == "GET"){
                $cursos = new ControladorCursos();
                $cursos->index(null);
                return;
            }



        }

        if ($rutas[2] == "registros") {
            if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD']=="GET"){
                $registros = new ControladorClientes();
                $registros->index();
                return;
            }
            else if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD']=="POST"){

                $datos=array("nombre"=>$_POST["nombre"],
                "apellido"=>$_POST["apellido"],
                "email"=>$_POST["email"]);

                //echo "<pre>"; print_r($datos); echo "</pre>";

                $registros = new ControladorClientes();
                $registros->create($datos);
                return;
            }
            
        }
    }else if(count($rutas)==4){

        //Petición GET
        if($rutas[2]=="cursos"&& ($rutas[3])){
                
                if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD']=="GET"){
                    $cursos = new ControladorCursos();
                    $cursos->show(array_filter($rutas)[3]);
                    return;
                }
        }
    //Petición PUT
        if($rutas[2]=="cursos"&& ($rutas[3])){
                
                if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD']=="PUT"){
                    
                    $datos = array(); 
                    parse_str(file_get_contents("php://input"), $datos);

                    //echo "<pre>"; print_r($datos); echo "</pre>";
                    //return;
                
                
                    $editarcursos = new ControladorCursos();
                    $editarcursos->update(array_filter($rutas)[3],$datos);
                    return;
                }
        }
    // Petición DELETE
        if($rutas[2]=="cursos"&& ($rutas[3])){
                
                if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD']=="DELETE"){
                    $deletecursos = new ControladorCursos();
                    $deletecursos->delete(array_filter($rutas)[3]);
                    return;
                }
        }
    // Petición GET - > Cambiar a ruta 5.
    /*    if($rutas[2]=="cursos"&& ($rutas[3])){

            if(isset($_SERVER['REQUEST_METHOD'])&& $_SERVER['REQUEST_METHOD']=="GET"){
                $verCurso=new ControladorCursos();
                $verCurso->verCurso($id);
                return;
            }
        }
    */

        // Petición GET para saber curso concreto.
        /*if($rutas[2]=="cursos" && $rutas[3]=="1"){
            if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD']=="GET"){
                // Controlar errores
                if(!isset($_GET["id"]) || !is_numeric($_GET["id"])){
                    echo json_encode(["detalle"=>"id invalido"]);
                    return;
                }

                $verIdCurso=new ControladorCursos();
                $verIdCurso->verIdCurso((int)$_GET["id"]);
                return;

            }
        }*/

    }

    echo json_encode([
        "detalle" => "Ruta no encontrada"
    ]);

}    