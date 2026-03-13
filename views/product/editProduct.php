<?php require_once('../../inc/header.php'); ?>



<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-8 mx-auto">
                <?php 
               
                include('../../core/functions.php');
                 $id=$_GET['id'];
                if(!isset($id)){
                    set_msg("danger","No product selected");
                    header("Location:../../index.php");
                    exit;     }
                
                    $products=get_product();
                    $product=null;
                    foreach($products as $prod){
                        if($prod['id']==$id)
                            {$product=$prod;
                        break;}
                    }
                    // var_dump($product);
                    // exit;
                
                
                show_msg();?>
                <form action="../../handlers/product/edit.php" method="POST" class="form border my-2 p-3" enctype="multipart/form-data">
                    <input type="hidden" name='id' value="<?php echo $product['id']?>">
                    <div class="mb-3">
                       
                        <div class="mb-3">
                            <label for="">Name</label>
                            <input type="text" name="name" id="" class="form-control" value="<?php echo $product['id']?>">
                        </div>
                        <div class="mb-3">
                            <label for="">Price</label>
                            <input type="number" name="price" id="" class="form-control"  value="<?php echo $product['price']?>">
                        </div>
                        <div class="mb-3">
                            <label for="">Descrption</label>
                            <input type="text" name="desc" id="" class="form-control"  value="<?php echo $product['desc']?>">
                        </div>
                         <div class="mb-3">
                            <label for="">Img</label>
                            <img src="../../assets/images/<?php  echo $product['img']?>" alt="" style="width:100px; height:100px;"><br><br>
                            <input type="file" name="img" id="" class="form-control" value="<?php echo $product['image']?>">
                        </div>
                        <div class="mb-3">
                            <input type="submit" value="Send" name="submit" id="" class="btn btn-success">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require_once('../../inc/footer.php'); ?>
