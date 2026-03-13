<?php require_once('../inc/header.php'); 
require_once('../core/functions.php'); 
$products=get_product();
$cart=isset($_SESSION['cart'])?$_SESSION['cart']:[];
 $total=0;
?>


 <section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Product</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                       <?php if(empty($cart)):?>
                        <tr>
                           <td colspan="5">No product in the cart</td>
                        </tr>
                       
                    
                        
                </table>
            </div>
        </div>
    </div>
</section> 

<?php else:

   $counter=0;
  

if(isset($_SESSION['cart'])){
foreach($_SESSION['cart'] as $quan){
$counter+= $quan;
}

}


  
         foreach($cart as $id => $quan):
            
            $product = null;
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




                           <tr>
                            <td><? $counter?></td>
                            <td><?php echo $product['name']?></td>
                            <td><?php echo $product['price']?></td>
                            <td>
                                <input type="number"  name="quantity" value="<?= $quan ?>" min="1">
                            </td>
                            <td><?php echo $subtotal?></td>
                            <td>
                                <a href="../handlers/order/delete_order.php?id=<?= $product['id'] ?>" class="btn btn-danger">Delete</a>
                            </td>
                        </tr>
                       
                    
                        <tr>
                             <?php endforeach; ?>
                            <td colspan="2">
                               <?php echo $total?>
                            </td>
                            <td colspan="3">
                                <h3> <?php echo $total."$"?></h3>
                            </td>
                            <td>
                                <a href="checkout.php" class="btn btn-primary">Checkout</a>
                            </td>
                        </tr>
                        <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</section>
<?php require_once('../inc/footer.php'); ?>