
<?php 
  define("BASEURL","http://localhost/pms/");
 session_start();
   //include ("C:/xampp/htdocs/pms/core/functions.php");?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Shop Homepage - EraaSoft PMS Template</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href=<?php echo BASEURL."css/styles.css"?> rel="stylesheet" />
    </head>
    <body>
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="#!">EraaSoft PMS</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href=<?php echo BASEURL."index.php"?>>Home</a></li>
                        <li class="nav-item"><a class="nav-link" href= <?php echo BASEURL ."views/about.php"?>>About</a></li>
                        <li class="nav-item"><a class="nav-link" href=<?php echo BASEURL ."views/contact.php"?>>Contact</a></li>
                        <li class="nav-item"><a class="nav-link" href=<?php echo BASEURL ."views/product/create_product.php"?>>Create product</a></li>
                        <li class="nav-item"><a class="nav-link" href=<?php echo BASEURL ."views/product/products.php"?>>products</a></li>


                        <?php if(isset($_SESSION['user'])):?>
                        <li class="nav-item"><a class="nav-link" href=<?php echo BASEURL ."handlers/auth/logout.php"?>>Logout</a></li>
                         <?php else:?>
                        <li class="nav-item"><a class="nav-link" href=<?php echo BASEURL ."views/auth/registerform.php"?>>Register</a></li>
                        <li class="nav-item"><a class="nav-link" href=<?php echo BASEURL ."views/auth/loginForm.php"?>>Login</a></li>
                        <?php endif; ?>

                    </ul><?php
                   
                      $counter = 0;

                       if(isset($_SESSION['cart'])){
                       foreach($_SESSION['cart'] as $quan){
                            $counter+= $quan;}}

?>

                    <form action ="<?= BASEURL ?>views/cart.php" name="add_to_cart" class="d-flex" >
                        <button class="btn btn-outline-dark" type="submit">
                            <i class="bi-cart-fill me-1" ></i>
                            Cart
                            <span class="badge bg-dark text-white ms-1 rounded-pill"><?= $counter;?></span>
                        </button>
                    </form>
                </div>
            </div>
        </nav>
          <header class="bg-dark py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bolder">Shop in style</h1>
                    <p class="lead fw-normal text-white-50 mb-0">With this shop hompeage template</p>
                </div>
            </div>
        </header>