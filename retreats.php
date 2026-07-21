<?php
include_once("./backend/connection.php");
if (isset($_GET['id'])) {
    $retreatId = mysqli_real_escape_string($con, $_GET['id']);
    $metaTag = mysqli_query($con, "SELECT file, metaKeywords, metaTitle, metaDescription FROM retreatsubject WHERE id = '" . $retreatId . "'");
    if (mysqli_num_rows($metaTag) > 0) {
        $mr = mysqli_fetch_assoc($metaTag);
        $meta_image = "./assets/images/" . $mr['file'] ?? $meta_title; // Use default if null
        $meta_title = $mr['metaTitle'] ?? $meta_title; // Use default if null
        $meta_description = $mr['metaDescription'] ?? $meta_description;
        $meta_keywords = $mr['metaKeywords'] ?? $meta_keywords;
    }
}
else
{
    $meta_url = $_SERVER['REQUEST_URI'] != "www.sreesphere.com" ? $_SERVER['REQUEST_URI'] : "";
}



include_once("./header.php");
include_once("./components/fileExist.php");
?>

<?php
if (!isset($_GET['id'])) { ?>

    <main class="mt-20 flex flex-col gap-10 px-5 md:px-[5%]">
        <h1 class="heading-xl">
            Retreats
        </h1>
        <section class="grid grid-cols-1  sm:grid-cols-2 gap-10">

            <?php
            $sel = mysqli_query($con, query: "SELECT id, file, subject FROM retreatsubject ORDER BY dateTime DESC");
            if (mysqli_num_rows($sel) > 0) {
                while ($row = mysqli_fetch_assoc($sel)) {
                    ?>

                    <a href="./retreats.php?id=<?php echo $row['id']; ?>" class="flex flex-col gap-5 max-w-[300px] mx-auto"
                        title="<?php echo $row['subject']; ?>">
                        <section class="rounded-top-lg shadow-lg rounded max-h-[300px] ">
                            <img src="<?php fileExist($row['file']); ?>" class="w-full h-full rounded-lg"
                                alt="<?php echo $row['subject']; ?>" />
                        </section>

                        <h1 class="text-center text-xl capitalize text-primary">
                            <?php echo $row['subject']; ?>
                        </h1>
                    </a>

                    <?php
                }
            }

            ?>

            <!-- first retreat -->

        </section>
        
        
    </main>

<?php } else {

    include_once("./components/retreat/retreat.php");

}
?>



<?php include_once("./footer.php") ?>