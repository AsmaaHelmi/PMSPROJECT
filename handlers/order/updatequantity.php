<?php
session_start();

if($_SERVER['REQUEST_METHOD'] == "POST"){

$id = $_POST['id'];
$quantity = $_POST['quan'];

if($quantity <= 0){
    unset($_SESSION['cart'][$id]);
}else{
    $_SESSION['cart'][$id] = $quantity;
}

}

header("Location: ../../views/cart.php");
exit;?>