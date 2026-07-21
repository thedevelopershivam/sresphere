<?php 
    include_once("./backend/connection.php");

if (isset($_GET['id'])) {
    $courseId = mysqli_real_escape_string($con, $_GET['id']);
    $metaTag = mysqli_query($con, "SELECT file, metaKeywords, metaTitle, metaDescription FROM course WHERE id = '" . $courseId . "'");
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

<main>
    <?php
    if (!isset($_GET['id'])) { 
        include_once("./components/courses/allCourses.php");
    } else if(isset($_GET['id'])) {  
        include_once("./components/courses/oneCourse.php");
    }
    else
    { ?>
    <div>
        <span class="text-red-500 text-center text-4xl">
            Something went wrong pls try again!
        </span>
    </div>
    <?php }
    ?>

</main>


<?php include_once("./footer.php") ?>