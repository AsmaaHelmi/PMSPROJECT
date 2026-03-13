<?php require_once('../../inc/header.php'); ?>



<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-8 mx-auto">
                <?php 
                include('../../core/functions.php');
                
                
                show_msg();?>
                <form action="../../handlers/product/create.php" method="POST" class="form border my-2 p-3" enctype="multipart/form-data">
                    <div class="mb-3">
                        <div class="mb-3">
                            <label for="">Name</label>
                            <input type="text" name="name" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Price</label>
                            <input type="number" name="price" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Descrption</label>
                            <input type="text" name="desc" id="" class="form-control">
                        </div>
                         <div class="mb-3">
                            <label for="">Img</label>
                            <input type="file" name="img" id="" class="form-control">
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
