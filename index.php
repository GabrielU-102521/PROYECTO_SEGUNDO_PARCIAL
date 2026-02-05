<?php
require_once "controllers/ShopController.php";

$controller = new ShopController();

if(isset($_GET['action']) && $_GET['action'] == "detail"){
    $controller->detail();
} else {
    $controller->index();
}
