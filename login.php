<?php
    require_once __DIR__ . '/../security.php';
    app_session_start();
    include_once("header.php");
    if (isset($_SESSION['id']) && $_SESSION['id'] != "" && $_SESSION['id'] != "undefined") {
        header("location:./dashboard.php");
    }
?>



<div class="h-screen w-full px-[5%] m-auto flex justify-center items-center">
    <section class="w-[700px] h-[500px] grid grid-cols-1 md:grid-cols-2 shadow-lg">
        <div class="bg-primary flex justify-center items-center">
            <img src="./assets/images/logo/sreesphere.png" class="max-w-[150x] max-h-[150px]" alt="">
        </div>
        <form action="./backend/register.php" method="post">
            <?php echo csrf_field(); ?>


            <div class="bg-white flex justify-center flex-col p-5 my-auto h-full">
                <section class="flex flex-col gap-4 w-full">

                    <?php
                    if (isset($_GET["error"])) { ?>
                        <span class="text-red-500"> <?php echo e($_GET["error"]); ?> </span>
                    <?php }
                    ?>


                    <label class="flex flex-col w-full">
                        <span> Email </span>
                        <input type="email" name="email" placeholder="email@gmail.com" required />
                    </label>

                    <label class="flex flex-col w-full">
                        <span> Password </span>
                        <input type="password" minlength="8" name="password" placeholder="email@gmail.com" required />
                    </label>

                    <input type="submit" class="button_danger" value="Submit">

                </section>
            </div>
        </form>

    </section>
</div>


<?php include_once("footer.php") ?>
