<?php
if(!isset($_SESSION)) { session_start(); }
function set_msg($type,$msg){
    $_SESSION['msg']=[
        'type'=>$type,
        'text'=>$msg,

    ];
}
function show_msg(){
   if(isset($_SESSION['msg'])){
    $type=$_SESSION['msg']['type'];
    $text=$_SESSION['msg']['text'];
     echo "<div class='alert alert-$type'>$text</div>";

        unset($_SESSION['msg']);

   }
}

 function register($name,$email,$pass){
    $register_json="../../data/user.json";
    $hash_pass=password_hash($pass,PASSWORD_DEFAULT);
    $user_data=[
        'name'=>$name,
        'email'=>$email,
       //'pass'=>$pass,

        'pass'=>$hash_pass,
       
    ];
     $oldData=json_decode(file_get_contents($register_json),true);
    $oldData[]=$user_data;
    file_put_contents($register_json,json_encode($oldData,JSON_PRETTY_PRINT));
    return true;
   
 }
  function login($email,$pass){
    $login_json=__DIR__."/../data/user.json";
  

     $users=json_decode(file_get_contents($login_json),true);
    
      foreach($users as $user){
        if($user['email']==$email && password_verify($pass,$user['pass'])){
            $_SESSION['user']=[
                'name'=>$user['name'],
            'email'=>$user['email']];
            return true;
        }
    }
  
    return false;
   
 }
 //--------------------------contact us----------
 function contact($name,$email,$msg){

    $customer_json="../../data/customer.json";
  
    $customer_data=[
        'name'=>$name,
        'email'=>$email,
        'msg'=>$msg
       
    ];
     $oldData=json_decode(file_get_contents($customer_json),true);
    $oldData[]=$customer_data;
    file_put_contents($customer_json,json_encode($oldData,JSON_PRETTY_PRINT));
    return true;
  
 }
 //=============create product=============
 function create_product($name,$price,$desc,$img){
    $product_json="../../data/product.json";
    $image=$_FILES['img']['name'];
    $file_obj=$_FILES['img']['tmp_name'];
	$folder=__DIR__.'/../assets/images/'.$image;
	move_uploaded_file($file_obj,$folder);
   $oldData=json_decode(file_get_contents($product_json),true);
   
if(empty($oldData)){
    $newId=1;
}else{
    $ids=array_column($oldData,'id');
    $newId=max($ids)+1;
}
//var_dump($newId);
//exit;
   
    $product_data=[
        'id'=>$newId,
      'name'=>$name,
        'price'=>$price,
        'desc'=>$desc,
        'img'=>$image
        
    ];
   // implode($product_data,$image);
    $oldData[]=$product_data;
    file_put_contents($product_json,json_encode($oldData,JSON_PRETTY_PRINT));
    return true;
  
 }
  //get products

function get_product(){
      $productJson=__DIR__."/../data/product.json";

      return (file_exists($productJson)?json_decode(file_get_contents($productJson),true):[]);


}
//===========edit product==================
function update_product($id,$name,$price,$desc,$img){
    $product_json="../../data/product.json";
    $image=$_FILES['img']['name'];
    $file_obj=$_FILES['img']['tmp_name'];
	$folder=__DIR__.'/../assets/images/'.$image;
	move_uploaded_file($file_obj,$folder);
   $oldData=file_get_contents($product_json);
   $oldDataproduct=json_decode($oldData,true);
   $flag=null;
   foreach($oldDataproduct as &$prod){
    if($prod['id']==$id){
        $prod['name']=$name;
        $prod['price']=$price;
        $prod['desc']=$desc;
        $prod['img']=$image;
        //$prod['image']=$image;
        $flag=true;
        break;
  
    }

   }
   if($flag){
    file_put_contents($product_json,json_encode($oldDataproduct,JSON_PRETTY_PRINT));
    return true;
   }
   return false;
   
}
//==================delete product===============
function deleteProduct($id){
    $product_json="../../data/product.json";
   $oldData=file_get_contents($product_json);
   $oldDataproduct=json_decode($oldData,true);
   $flag=false;
   foreach($oldDataproduct as $key => $product){
    if($product['id'] == $id) {
        unset($oldDataproduct[$key]);
        $flag=true;
        break;
}}
    if($flag){
    $product=array_values($oldDataproduct);
    file_put_contents($product_json,json_encode($product,JSON_PRETTY_PRINT));
    return true;
   }
   return false;
   
}
//-----------------create order---------------------
function create_order($name,$email,$phone,$address,$cart)
{   $file = '../../data/orders.json';
    $json = file_get_contents($file);
    $orders = json_decode($json, true);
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

  

    $orders[] = $order;

    file_put_contents($file, json_encode($orders, JSON_PRETTY_PRINT));

    unset($_SESSION['cart']);
  
 

} 
//--------------
// function get_order(){
//     //     $orderJson=__DIR__."/../data/order.json";

//     //   return (file_exists($orderJson)?json_decode(file_get_contents($orderJson),true):[]);
 

// }

    








?>