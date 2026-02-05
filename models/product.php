<?php

class Product
{

    private $host = "localhost";
    private $db = "tienda_php";
    private $user = "root";
    private $pass = "";
    private $conn;

    public function __construct()
    {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db};charset=utf8",
                $this->user,
                $this->pass
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    //Traer TODOS los productos en stock
    public function getAll()
    {
        $sql = "SELECT * FROM tabla_producto WHERE estado = 'S'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Traer productos por tipo
    public function getByType($tipo)
    {
        $sql = "SELECT * FROM tabla_producto WHERE tipo = :tipo AND estado = 'S'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":tipo", $tipo);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Buscar por nombre
    public function search($texto)
    {
        $sql = "SELECT * FROM tabla_producto 
                WHERE nombre LIKE :texto 
                AND estado = 'S'";
        $stmt = $this->conn->prepare($sql);
        $texto = "%$texto%";
        $stmt->bindParam(":texto", $texto);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Obtener un producto por ID
    public function getById($id)
    {
        $sql = "SELECT * FROM tabla_producto WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getRelated($currentId)
    {
        $sql = "SELECT * FROM tabla_producto 
            WHERE estado = 'S' AND id != :id
            LIMIT 6";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $currentId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
