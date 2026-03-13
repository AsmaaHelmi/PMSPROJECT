<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php require_once ('../../inc/header.php');
require_once ('../../core/functions.php');
$product_data="../../data/product.json";
$product_data=json_decode(file_get_contents($product_data),true);


?>
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Product Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Description</th>
                            <th scope="col">Update</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                    <?php foreach(get_product() as $product){?>
                    <tbody>
                        <tr>
                            <th scope="row"><?php echo $product['id']?></th>
                            

                            <td><?php echo $product['name']?></td>
                            <td><?php echo $product['price']?></td>
                           
                            <td><?php echo $product['desc']?></td>
                            <td>
                                <a href="editProduct.php?id=<?php echo $product['id'];?>" class="btn btn-success">Update</a>
                            </td>
                            <td>
                                <a href="../../handlers/product/deleteProduct.php?id=<?php echo $product['id'];?>" class="btn btn-danger">Delete</a>
                            </td>
                        </tr>
                       
                    
                      <?php }?>
                </table>
            </div>
        </div>
    </div>
</section>


















?>
</body>
</html>