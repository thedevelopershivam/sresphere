<?php
include_once("./sessionCheck.php");
include_once("./header.php");
include_once("./backend/connection.php");
?>

<main class="pb-10">
    <section class="bodyWrapper px-5">
    <?php include_once("./successError.php"); ?>

    <?php 
        $row;
        if(isset($_GET['id']))
        {
            $get = mysqli_query($con, "SELECT id, subject FROM blogsubject where id = '".$_GET['id']."' ");
            if(mysqli_num_rows($get) > 0)
            {
                $row = mysqli_fetch_assoc($get);
            }
        }
    ?>

        
        <form action="./backend/blogSubject.php" class="flex flex-col gap-5" method="POST">
            <label class="flex flex-col gap-1">
                <span> Subject </span>
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>"/>
                <input type="text" name="subject" value="<?php echo $row['subject']; ?>" required>
            </label>
            <input type="submit" class="mt-5" value="submit">
        </form>
    </section>
</main>





<?php include_once("./footer.php"); ?>