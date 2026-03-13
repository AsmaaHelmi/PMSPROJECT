<?php
require "../../core/validation.php";
require "../../core/functions.php";

    $id=trim($_GET['id']);
    
     if(!isset($id)){

       set_msg("danger","No product deleted");
       header("Location:../../index.php");
       exit;     
       }
       if(deleteProduct($id)){
       set_msg("success","product deleted successfully");
       header("Location:../../index.php");
       exit;   


       }



?>
