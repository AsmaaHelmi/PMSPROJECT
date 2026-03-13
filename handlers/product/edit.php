<?php
include('../../core/functions.php');
include('../../core/validation.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
   $id=trim($_POST['id']);

   $name=trim($_POST['name']);
   $price=trim($_POST['price']);
   $desc=trim($_POST['desc']);
  // $file=$_FILES['img'];
   $img=trim($_FILES['img']['tmp_name']);
   
 }$error=validateProduct($name,$price,$desc,$img);
   if(!empty($error)){
    set_msg("danger",$error);
    header("Location:../../views/product/editproduct.php");
    exit;
}
if(update_product($id,$name,$price,$desc,$img)){
    set_msg("success","product updated successfully!");
    header("Location:../../index.php");
    exit;}else{
         set_msg("danger","fail to update");
    header("Location:../../views/product/editproduct.php");
    exit;

    }













?>