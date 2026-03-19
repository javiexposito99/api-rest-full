<?php

class ControladorClientes{
    public function create($datos){

        
        //    echo "<pre> Te muestro mi info: ";
        //    print_r($datos);
        //    echo "</pre>";
            //Validación del nombre
        if(!isset($datos["nombre"]) || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ]+$/' , $datos["nombre"])){

            $json = array(
                "Formato del nombre incorrecto."
            );
            echo json_encode($json, true);
            return;
            //Validación del apellido
        }else if(!isset($datos["apellido"]) || !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ]+$/' , $datos["apellido"])){
            $json = array(
                    "status"=>200,
                    "Formato del apellido incorrecto."
            );
            echo json_encode($json, true);
            return;
            //Validación del email
        }else if(!isset($datos["email"]) || !preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/' , $datos["email"])){
            $json = array(
                    "status"=>200,
                    "Formato del email incorrecto."
            );
            echo json_encode($json, true);
            return;
            
        }


        // Validar email repetido
        $clientes = ModeloClientes::index("clientes");

        if (is_array($clientes)) {
            foreach ($clientes as $key => $value) {
                if ($value["email"] == $datos["email"]) {
                    $json = array(
                        "status" => 404,
                        "Detalle" => "El correo ya esta en la base de datos."
                    );
                    echo json_encode($json, true);
                    return;
                }

            }
        }

        echo "<pre>";
        print_r($clientes[0]);
        echo "</pre>";
        return;

        $tabla="clientes";
        //Generar id del cliente
        $id_cliente=crypt($datos["nombre"].$datos["apellido"].$datos["email"], '$2a$07$usesomesillystringforsalt$');
        $llave_secreta=crypt($datos["email"].$datos["apellido"].$datos["nombre"], '$2a$07$usesomesillystringforsalt$');    

        $json = array(
            "status" => 200,
            "Detalle" => "Validación correcta",
            "id_cliente" => $id_cliente,
            "llave_secreta" => $llave_secreta
        );

        echo json_encode($json, true);
        

        $datos=array("nombre"=>$datos["nombre"],
            "apellido"=>$datos["apellido"],
            "email"=>$datos["email"],
            "id_cliente"=>$id_cliente,
            "llave_secreta"=>$llave_secreta,
            "created_at"=>date("Y-m-d H:i:s"),
            "updated_at"=>date("Y-m-d H:i:s"));  


        $create=ModeloClientes::create($tabla,$datos);
        if($create=="ok"){
            $json = array(
                "status" => 200,
                "Detalle" => "Registro exitoso"
            );
            echo json_encode($json, true);
            return;
        }else{
            $json = array(
                "status" => 500,
                "Detalle" => "Error al registrar el cliente"
            );
            echo json_encode($json, true);
            return;
        }  
        
        


        
    }

    /*public function delete($datos){
        $tabla="clientes";
        $delete=ModeloClientes::delete($tabla,$datos);
        if($delete=="ok"){
            $json = array(
                "status" => 200,
                "Detalle" => "Registro eliminado"
            );
            echo json_encode($json, true);
            return;
        else{
            $json = array(
                "status" => 500,
                "Detalle" => "Error al eliminar el cliente"
            );
            echo json_encode($json, true);
            return;
        }


    }*/

    public function index(){
        $json = array(
            "Hola Javier" => "Esta en la pantalla de Clientes."
        );
        echo json_encode($json, true);
        return;
    }
}

?>