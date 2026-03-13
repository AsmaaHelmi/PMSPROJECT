<?php
include('../../core/functions.php');
include('../../core/validation.php');

if($_SERVER['REQUEST_METHOD']==='POST'){
$name=trim($_POST['name']);
$email=trim($_POST['email']);
$pass=trim($_POST['pass']);
$confirmpass=trim($_POST['confirmpass']);
$error=validateRegister($name,$email,$pass,$confirmpass);
if(!empty($error)){
    set_msg("danger",$error);
    header("Location:../../views/auth/registerform.php");
    exit;
}
if(register($name,$email,$pass,$confirmpass)){
    set_msg("successful","register done");
    header("Location:../../index.php");
    exit;

}

}








?>