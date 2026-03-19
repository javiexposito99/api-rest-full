<?php

class ControladorCursos{
    public function index($pagina){


    $clientes = ModeloClientes::index("cursos","clientes");
    $user = isset($_SERVER['PHP_AUTH_USER']) ? $_SERVER['PHP_AUTH_USER'] : null;
    $pass = isset($_SERVER['PHP_AUTH_PW']) ? $_SERVER['PHP_AUTH_PW'] : null;

    if(isset($user) && isset($pass)){
        foreach($clientes as $key => $value){
            if($user.":".$pass == $value["id_cliente"].":".$value["llave_secreta"]){
                $json = array(
                    "status"=>200,
                    "Detalle"=>"Acceso permitido, credenciales correctas.",
                    "User"=>$value["nombre"]." ".$value["apellido"]
                );
                echo json_encode($json,true);   
                return;

            }
        }

        $json = array(
            "status"=>404,
            "Detalle"=>"Acceso denegado, credenciales incorrectas."
        );
        echo json_encode($json,true);   
        return;
    }


    if($pagina != null){
        $pagina=10;

        $desde=($pagina-1)*$cantidad;

        $cursos = ModeloCursos::index("cursos","clientes",$cantidad,$desde);
        
    }else{
        $cursos = ModeloCursos::index("cursos","clientes");
    }


        $json=array(
                    "Hola Mundo"=>$cursos,
                );
                echo json_encode($json,true);   
                return;
                
    }
    public function create($datos){

        // Validación de credenciales del cliente
        $clientes = ModeloClientes::index("clientes");
        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];
        if(isset($user) && isset($pass)){
            foreach($clientes as $key => $value){
                if($user.":".$pass == $value["id_cliente"].":".$value["llave_secreta"]){
                    //Validar los datos recibidos
                    if(isset($datos["titulo"]) && isset($datos["descripcion"]) && isset($datos["instructor"]) && isset($datos["imagen"]) && isset($datos["precio"])){
                        //Crear el curso
                        $respuesta = ModeloCursos::create("cursos", $datos);
                        if($respuesta == "ok"){
                            $json = array(
                                "status"=>200,
                                "Detalle"=>"Curso creado exitosamente."
                            );
                            echo json_encode($json,true);   
                            return;
                        }else{
                            $json = array(
                                "status"=>500,
                                "Detalle"=>"Error al crear el curso."
                            );
                            echo json_encode($json,true);   
                            return;
                        }
                    }
                }
            }
        }

        $json=array(
            "Hola Mundo"=>"Esta en la pantalla de Cursos de Create."
            );
        echo json_encode($json,true);   
        return;
    }


    public function show($id){

        $clientes = ModeloClientes::index("clientes");
        $user = $_SERVER['PHP_AUTH_USER'] ?? null;
        $pass = $_SERVER['PHP_AUTH_PW'] ?? null;

        if($user && $pass){

            foreach($clientes as $key => $value){

                if($user.":".$pass == $value["id_cliente"].":".$value["llave_secreta"]){

                    $verCursos = ModeloCursos::verCursoPorId("cursos","clientes",$id);

                    if($verCursos){

                        $json = array(
                            "status"=>200,
                            "Detalle"=>"Curso encontrado.",
                            "Curso"=>$verCursos
                        );

                    } else {

                        $json = array(
                            "status"=>404,
                            "Detalle"=>"Curso no encontrado."
                        );
                    }

                    echo json_encode($json,true);   
                    return; 
                }    
            }

            // credenciales incorrectas
            echo json_encode([
                "status"=>403,
                "Detalle"=>"Credenciales incorrectas"
            ]);
            return;
        }

        // no hay credenciales
        echo json_encode([
            "status"=>400,
            "Detalle"=>"No se enviaron credenciales"
        ]);
        return;
    }

    public function update($id, $datos){

        $clientes = ModeloClientes::index("clientes");

        if(!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])){
            echo json_encode(array(
                "status" => 400,
                "Detalle" => "Se requieren credenciales"
            ), true);
            return;
        }

        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];

        foreach($clientes as $key => $valueCliente){

            if($user.":".$pass == $valueCliente["id_cliente"].":".$valueCliente["llave_secreta"]){

                $curso = ModeloCursos::verCursoId("cursos", $id);

                if(!$curso){
                    echo json_encode(array(
                        "status" => 404,
                        "Detalle" => "No existe el curso"
                    ), true);
                    return;
                }

                if($curso->id_creador != $valueCliente["id"]){
                    echo json_encode(array(
                        "status" => 403,
                        "Detalle" => "No tienes permiso para editar este curso"
                    ), true);
                    return;
                }

                $datosActualizar = array(
                    "id" => $id,
                    "titulo" => $datos["titulo"],
                    "descripcion" => $datos["descripcion"],
                    "instructor" => $datos["instructor"],
                    "imagen" => $datos["imagen"],
                    "precio" => $datos["precio"],
                    "updated_at" => date("Y-m-d H:i:s")
                );

                /*"<pre>";
                print_r($datosActualizar); 
                "</pre>";
                */
                
                $update = ModeloCursos::update("cursos", $datosActualizar);

                if($update == "ok"){
                    echo json_encode(array(
                        "status" => 200,
                        "Detalle" => "Curso actualizado correctamente"
                    ), true);
                }else{
                    echo json_encode(array(
                        "status" => 500,
                        "Detalle" => "Error al actualizar el curso"
                    ), true);
                }

                return;
            }
        }

        echo json_encode(array(
            "status" => 401,
            "Detalle" => "Credenciales inválidas"
        ), true);
        return;
    }

    public function delete($id){

        $clientes = ModeloClientes::index("clientes");
        if(!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])){
            echo json_encode(array(
                "status" => 400,
                "Detalle" => "Se requieren credenciales"
            ), true);
            return;
        }

        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];

        foreach($clientes as $key => $valueCliente){
            if($user.":".$pass == $valueCliente["id_cliente"].":".$valueCliente["llave_secreta"]){
                $curso = ModeloCursos::verCursoId("cursos", $id);
                
                if(!$curso){
                    echo json_encode(array(
                        "status" => 404,
                        "Detalle" => "No existe el curso"
                    ), true);
                    return;
                }

                $deleteCurso = Array(
                    "id"=>$id
                );

                //"<pre>";
                //print_r($deleteCurso);  
                //"</pre>";

                $delete = ModeloCursos::delete("cursos", $deleteCurso);

                if($delete == "ok"){
                    echo json_encode(array(
                        "status" => 200,
                        "Detalle" => "Curso eliminado correctamente"
                    ), true);
                    return;
                }else{
                    echo json_encode(array(
                        "status" => 500,
                        "Detalle" => "Error al eliminar el curso"
                    ), true);
                    return;
                }
                
            }
        }

        $json=array(
                    "Esta en la pantalla de Curso Eliminado --> ".$id 
                );
                echo json_encode($json,true);   
                return;
    }

    public function consulta(){
        $json=array(
                    "Esta en la pantalla de Curso 1 de Consulta." 
                );
                echo json_encode($json,true);   
                return;
    }

    /*public function verIdCurso($id){

        $verCursos=ModeloCursos::verCursoPorId("cursos",$id);
    
        echo json_encode([
            "detalle" => "ok",
            "curso" => $verCursos
        ]);
        return;

    }*/





};



?>