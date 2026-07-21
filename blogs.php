<?php
include_once("./backend/connection.php");

if (isset($_GET['id'])) {
    $blogId = mysqli_real_escape_string($con, $_GET['id']);
    $metaTag = mysqli_query($con, "SELECT blogs.realFile, blogs.id, blogs.metaKeywords, blogs.metaTitle, blogs.metaDescription FROM blogs RIGHT JOIN blogsubject ON blogsubject.id = blogs.blogSubjectId WHERE blogs.id = '" . $blogId . "'");
    if (mysqli_num_rows($metaTag) > 0) {

        $mr = mysqli_fetch_assoc($metaTag);
        $meta_image = "./assets/images/".$mr['realFile'] ?? $meta_title; // Use default if null
        $meta_title = $mr['metaTitle'] ?? $meta_title; // Use default if null
        $meta_description = $mr['metaDescription'] ?? $meta_description;
        $meta_keywords = $mr['metaKeywords'] ?? $meta_keywords;
        $meta_url = $_SERVER['REQUEST_URI'] != "www.sreesphere.com" ? $_SERVER['REQUEST_URI'] : "";
    }
}
else
{
    $meta_url = $_SERVER['REQUEST_URI'] != "www.sreesphere.com" ? $_SERVER['REQUEST_URI'] : "";
}

include_once("./header.php");
include_once("./components/fileExist.php");
?>




<main class="mt-[90px]">
    <?php $meta_title == true ? "loading" :
        isset($_GET["id"]);
    if (!isset($_GET["id"])) {
        include_once("./components/blogs/all-blogs.php");
    } else if (isset($_GET["id"])) {
        include_once("./components/blogs/single-blog.php");
    } else { ?>
            <div class="my-8 max-h-[400px] flex justify-center items-center">
                <img src="./assets/images/globals/no-record-found.jpg" alt="shesphere no-record-found" class="max-h-[400px]" />
            </div>
    <?php }
    ?>
</main>

<?php include_once("footer.php") ?>