<?php require_once ('inc/header.php');
require('core/functions.php');
$count=0;
if(isset($_SESSION['cart'])){
    $count=count($_SESSION['cart']);
} ?>

   
        <!-- Section-->
        <section class="py-5">
             
            <div class="container px-4 px-lg-5 mt-5">
                
                <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                     <?php foreach(get_product() as $product){?>
                    <div class="col mb-5">
                        <div class="card h-100">
                          
                           
                               
                            <!-- Product image-->
                              
                           <img class="card-img-top" src=" <?php echo "assets/images/".$product['img'];?>" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder">" <?php echo $product['name'];?>"</h5>
                                    <!-- Product price-->
                                   " <?php echo $product['price'];?>"
                                </div>
                           </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                 <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="handlers/order/addtocart.php?id=<?= $product['id'] ?>">Add to cart</a></div><br>
                               

                            </div>
                          
                    </div>
                    </div>
                          <?php }?> 
          
        </section>
<?php require_once ('inc/footer.php'); ?>