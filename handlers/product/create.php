<?php
include('../../core/functions.php');
include('../../core/validation.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
   $name=trim($_POST['name']);
   $price=trim($_POST['price']);
   $desc=trim($_POST['desc']);
  // $file=$_FILES['img'];
   $img=trim($_FILES['img']['tmp_name']);
   
 }
   $error=validateProduct($name,$price,$desc,$img);
   if(!empty($error)){
    set_msg("danger",$error);
    header("Location:../../views/product/create_product.php");
    exit;
}
if(create_product($name,$price,$desc,$img)){
    set_msg("success","product created successfully!");
    header("Location:../../index.php");
    exit;}



 
	
			// $size=$_POST['size'];
			// $image=$_FILES['image']['name'];
			// $file_obj=$_FILES['image']['tmp_name'];
			// $folder='./images/'.$image;
			// move_uploaded_file($file_obj,$folder);













?>