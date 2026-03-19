<?php

require_once "conexion.php";

class ModeloCursos{


    static public function index($tabla1,$tabla2,$cantidad,$desde){

        if($cantidad!=null){
            $stmt=Conexion::conectar()->prepare("SELECT $tabla1.id ,$tabla1.titulo,$tabla1.descripcion,$tabla1.instructor,$tabla1.imagen,$tabla1.precio,$tabla1.id_creador, $tabla2.nombre, $tabla2.apellido FROM $tabla1 INNER JOIN $tabla2 ON $tabla1.id_creador = $tabla2.id LIMIT $desde,$cantidad");


        }else{
            $stmt=Conexion::conectar()->prepare("SELECT $tabla1.id ,$tabla1.titulo,$tabla1.descripcion,$tabla1.instructor,$tabla1.imagen,$tabla1.precio,$tabla1.id_creador, $tabla2.nombre, $tabla2.apellido FROM $tabla1 INNER JOIN $tabla2 ON $tabla1.id_creador = $tabla2.id");

        }

        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt->close();

        $stmt=null;


    }

    static public function create($tabla, $datos){

        $stmt = Conexion::conectar()->prepare(
            "INSERT INTO $tabla 
            (titulo, descripcion, instructor, imagen, precio, created_at, updated_at) 
            VALUES (:titulo, :descripcion, :instructor, :imagen, :precio, :created_at, :updated_at)"
        );

        $stmt->bindParam(":titulo", $datos["titulo"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":instructor", $datos["instructor"], PDO::PARAM_STR);
        $stmt->bindParam(":imagen", $datos["imagen"], PDO::PARAM_STR);
        $stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_STR);
        $stmt->bindParam(":created_at", $datos["created_at"], PDO::PARAM_STR);
        $stmt->bindParam(":updated_at", $datos["updated_at"], PDO::PARAM_STR);

        if($stmt->execute()){
            return "ok";
        }else{
            return "error";
        }

        $stmt->close();

        $stmt=null;

    }

    static public function verCursoPorId($tabla1,$tabla2,$id){
        $stmt=Conexion::conectar()->prepare("SELECT $tabla1.id ,$tabla1.titulo,$tabla1.descripcion,$tabla1.instructor,$tabla1.imagen,$tabla1.precio,$tabla1.id_creador, $tabla2.nombre, $tabla2.apellido FROM $tabla1 INNER JOIN $tabla2 ON $tabla1.id_creador = $tabla2.id WHERE $tabla1.id= :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS);

        $stmt->close();

        $stmt=null;


    }

    static public function verCursoId($tabla1, $tabla2, $id){

        $stmt = Conexion::conectar()->prepare("SELECT $tabla1.id ,$tabla1.titulo,$tabla1.descripcion,$tabla1.instructor,$tabla1.imagen,$tabla1.precio,$tabla1.id_creador, $tabla2.nombre, $tabla2.apellido FROM $tabla1 INNER JOIN $tabla2 ON $tabla1.id_creador = $tabla2.id WHERE $tabla1.id= :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);

        $stmt = null;
    }


    static public function update($tabla, $datosActualizar){
        $stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET 
            titulo = :titulo, 
            descripcion = :descripcion, 
            instructor = :instructor, 
            imagen = :imagen, 
            precio = :precio, 
            updated_at = :updated_at 
            WHERE id = :id"
        );

        $stmt->bindParam(":titulo", $datosActualizar["titulo"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", $datosActualizar["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":instructor", $datosActualizar["instructor"], PDO::PARAM_STR);
        $stmt->bindParam(":imagen", $datosActualizar["imagen"], PDO::PARAM_STR);
        $stmt->bindParam(":precio", $datosActualizar["precio"], PDO::PARAM_STR);
        $stmt->bindParam(":updated_at", $datosActualizar["updated_at"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $datosActualizar["id"], PDO::PARAM_INT);

        if($stmt->execute()){
            return "ok";         
        }else{
            return "error";
        }

        $stmt->close();

        $stmt=null;
    }


    static public function delete($tabla,$id){
        $stmt = Conexion::conectar()->prepare("Delete from $tabla where id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if($stmt->execute()){
            return "ok";
        }else{
            return "error";
        }
        
        $stmt->close();
        $stmt=null;


    }


}