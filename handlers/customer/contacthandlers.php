<?php
include('../../core/functions.php');

include('../../core/validation.php');



if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']);
    $email=trim($_POST['email']);
    $msg=trim($_POST['msg']);
    $error=validateContact($name,$email,$msg);
    if(!empty($error)){
        set_msg("danger",$error);
        header("Location:../../views/contact.php");
        exit;
    }
      if(contact($name,$email,$msg)){
        set_msg("success","Thanks for contact we will response soon!");
        header("Location:../../index.php");
        exit;
    }

}









?>