<?php require_once('../inc/header.php');
require_once('../core/functions.php');  ?>

<!-- Header-->

<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-4">
                <div class="border p-2">
                    <div class="products">
                        <ul class="list-unstyled">
                              <?php
                              $total=0;
                               $cart=isset($_SESSION['cart'])?$_SESSION['cart']:[];
                              
                            foreach($cart as $id => $quan):
                                  $product = null;
                                 
                                 $products=get_product();
                                 foreach($products as $prod){
                                     if($prod['id'] == $id){
                                         $product = $prod;
                                         break;
        }
    }
    if(!$product) continue;

    $subtotal = $product['price'] * $quan;
    $total += $subtotal;

?>

<li class="border p-2 my-1"> <?php echo $product['name']?> <br><br>
                  
<span class="text-success mx-2 mr-auto bold"><?php echo $quan."x".$product['price']."$"?></span>
</li>
<?php endforeach; ?>




            

  
        
                         
                           
                        </ul>
                    </div>
                    <h3><?php echo $total."$"?></h3>
                </div>
            </div>
            <div class="col-8">
                <form action="../handlers/order/clientorder.php" method="POST" class="form border my-2 p-3">
                    <div class="mb-3">
                        <div class="mb-3">
                            <?php if(isset($_SESSION['user'])):?>
                            <label for="">name</label>
                            <input type="text" name="name" id=""value="<?php echo $_SESSION['user']['name']?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Email</label>
                            <input type="email" name="email" id=""value="<?php echo $_SESSION['user']['email']?>" class="form-control">
                        </div>
                        <?php else:?>
                            <label for="">name</label>
                            <input type="text" name="name" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Email</label>
                            <input type="email" name="email" id="" class="form-control">
                        </div>
                        <?php endif;?>
                        <div class="mb-3">
                            <label for="">Address</label>
                            <input type="text" name="address" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Phone</label>
                            <input type="number" name="phone" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Notes</label>
                            <input type="text" name="notes" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <input type="submit" value="Send" id="" class="btn btn-success">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
   
</section>
<?php require_once('../inc/footer.php'); ?>