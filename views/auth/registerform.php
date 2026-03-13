<?php require_once('../../inc/header.php'); ?>



<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row">
            <div class="col-8 mx-auto">
                <?php 
                include('../../core/functions.php');
                
                
                show_msg();?>
                <form action="../../handlers/auth/register.php" method="POST" class="form border my-2 p-3">
                    <div class="mb-3">
                        <div class="mb-3">
                            <label for="">Name</label>
                            <input type="text" name="name" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Email</label>
                            <input type="email" name="email" id="" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="">Password</label>
                            <input type="password" name="pass" id="" class="form-control">
                        </div>
                         <div class="mb-3">
                            <label for="">Confirm Password</label>
                            <input type="password" name="confirmpass" id="" class="form-control">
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
