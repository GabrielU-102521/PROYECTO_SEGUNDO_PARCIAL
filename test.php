<?php
require_once "models/Product.php";

$p = new Product();
$productos = $p->getAll();

print_r($productos);
