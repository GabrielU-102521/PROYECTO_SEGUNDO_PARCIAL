<?php
require_once __DIR__ . "/../models/Product.php";

class ShopController
{

    private $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    public function index()
    {

        // Si viene búsqueda
        if (isset($_GET['search']) && !empty($_GET['search'])) {
            $productos = $this->productModel->search($_GET['search']);

            // Si viene filtro por tipo
        } elseif (isset($_GET['type']) && !empty($_GET['type'])) {
            $productos = $this->productModel->getByType($_GET['type']);

            // Si no hay nada, mostrar todo
        } else {
            $productos = $this->productModel->getAll();
        }

        // Mandar a la vista
        require_once __DIR__ . "/../views/shop.php";
    }

    // Para ver detalle de producto
    public function show($id)
    {
        $producto = $this->productModel->getById($id);
        require_once __DIR__ . "/../views/detail.php";
    }
/*
    public function detail()
    {
        $id = $_GET['id'];
        $producto = $this->productModel->getById($id);
        require "views/detail.php";
    }*/

    public function detail()
    {
        $id = $_GET['id'];
        $producto = $this->productModel->getById($id);
        $relacionados = $this->productModel->getRelated($id);
        require_once __DIR__ . "/../views/detail.php";
    }
}
