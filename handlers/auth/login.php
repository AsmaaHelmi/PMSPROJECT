<?php
include('../../core/functions.php');
include('../../core/validation.php');

if($_SERVER['REQUEST_METHOD']==='POST'){

$email=trim($_POST['email']);
$pass=trim($_POST['pass']);

$error=validateLogin($email,$pass);
if(!empty($error)){
    set_msg("danger",$error);
    header("Location:../../views/auth/loginForm.php");
    exit;
}
if(login($email,$pass)){
    set_msg("success","User login successfully");
    header("Location:../../index.php");
    exit;

}else{
      set_msg("danger","login failed");
    header("Location:../../views/auth/loginForm.php");
    exit;
}

}








?>