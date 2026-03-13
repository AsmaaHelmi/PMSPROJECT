<?php
include('../../core/functions.php');

include('../../core/validation.php');
session_start();

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $cart = $_SESSION['cart'] ?? [];

    if(empty($cart)){
        header("Location: ../../views/cart.php");
        exit;
    }
    $products = get_product();

    $order_items = [];
    $total = 0;

    foreach($cart as $id => $quan){
        $product = null;
        foreach($products as $prod){
            if($prod['id'] == $id){
                $product = $prod;
                break;
            }
        }
        if(!$product) continue;

        $subtotal = $product['price'] * $quan;
        $total += $subtotal;

        $order_items[] = [
            "id" => $product['id'],
            "name" => $product['name'],
            "price" => $product['price'],
            "quantity" => $quan,
            "subtotal" => $subtotal
        ];
    }

    $order = [
        "id" => uniqid(), 
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "address" => $address,
        "items" => $order_items,
        "total" => $total,
        "date" => date("Y-m-d H:i:s")
    ];
    $file = '../../data/order.json';
    $json = file_get_contents($file);
    $orders = json_decode($json, true);
    $orders[] = $order;
    file_put_contents($file, json_encode($orders, JSON_PRETTY_PRINT));
    unset($_SESSION['cart']);

    header("Location:../../index.php");
    exit;
}

 
















?>