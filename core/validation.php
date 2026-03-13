<?php
//--------------All---------------------
function validateRequired($value,$fieldname){
    return(!empty($value))?null:$fieldname." is required";
}
function validateEmail($email){
    return(filter_var($email,FILTER_VALIDATE_EMAIL)?null:"Not valid Email");
}
function ValidatePassword($pass){
    if(strlen($pass<8)){
        return "Password must be more than 8 characters";

    }
    if(!preg_match("/[A-Z]/",$pass)){
        return "Password should contain uppercase characters";

    }
     if(!preg_match("/[a-z]/",$pass)){
        return "Password should contain lower case characters";

    }if(!preg_match("/[0-9]/",$pass)){
        return "Password should contain numbers";

    }
 
}
 function validateConfirmpass($pass,$confirmpass){
   return($confirmpass==$pass)?null:"confirm password not the same as password";
 }
 //--------------Register-----------------------
function validateRegister($name,$email,$pass,$confirmpass){
    $registeration_array=[
        'name'=>$name,
        'email'=>$email,
        'pass'=>$pass,
        'confirmpass'=>$confirmpass,
   ];
  foreach($registeration_array as $fieldname=>$value){
    if($error=validateRequired($value,$fieldname)){
        return $error;
    }
      if($error=validateEmail($email)){
        return $error;
    }  if($error=ValidatePassword($pass)){
        return $error;
    }
      if($error=validateConfirmpass($pass,$confirmpass)){
        return $error;
    }
  }
}
//------------------------------Login----------------
function validateLogin($email,$pass){
    $login_array=[
        'email'=>$email,
       'pass'=>$pass

      //  'pass'=>$hashpass
    ];
    foreach($login_array as $fieldname=>$value){
    if($error=validateRequired($value,$fieldname)){
        return $error;
    }
   
    
    }}
//-----------------------contact us----------------
function validateContact($name,$email,$msg){
    $customers=[
        'name'=>$name,
        'email'=>$email,
        'msg'=>$msg

    ];
    foreach($customers as $fieldname=> $value){
        if($error=validateRequired($value,$fieldname)){
            return $error;
        }
          if($error=validateEmail($email)){
            return $error;
        }
    }
}
//--------------------product---------------------------
//=======================create======================
function validateProduct($name,$price,$desc,$img){

    $products=[
        'name'=>$name,
        'price'=>$price,
        'desc'=>$desc,
        'img'=>$img
    ];
      foreach($products as $fieldname=> $value){
        if($error=validateRequired($value,$fieldname)){
            return $error;
        }
    
      }}
    //---------image
function validateImg($img){
    if ($error=$_FILES["img"]["size"] > 500000) {
       return $error;
       $uploadOk = 0;
}
}
//-----------------------order
 function validateorder($name,$email,$address,$phone,$notes){
     $clients=[
        'name'=>$name,
        'email'=>$email,
        'address'=>$address,
        'phone'=>$phone,
        'notes'=>$notes];

      foreach($clients as $fieldname=> $value){
         if($error=validateRequired($value,$fieldname)){
            return $error;
        if($error=validateEmail($email)){
            return $error;
        }
       
        }
    
      }}










?>