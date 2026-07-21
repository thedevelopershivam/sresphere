<?php
    include_once("./sessionCheck.php");
    include_once("./header.php");
?>

<main class="pb-10">
    <section class="bodyWrapper px-5">

        <?php include_once("./successError.php"); ?>

        <form action="./backend/blogSubject.php" class="flex flex-col gap-5" method="post">
            <label class="flex flex-col gap-1">
                <span> Subject </span>
                <input type="text" name="subject" required>
            </label>

            <input type="submit" class="mt-5" value="submit">
        </form>
    </section>
</main>





<?php include_once("./footer.php"); ?>