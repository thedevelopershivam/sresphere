<?php
include_once("../sessionCheck.php");
ob_start();
include_once("./connection.php");
include_once("./compressFile.php");
include_once("./deleteFile.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE && !valid_image_upload($_FILES['file'])) {
        http_response_code(422);
        exit('Please upload an image up to 5 MB (JPG, PNG, GIF, WebP, or AVIF).');
    }
}


if(isset($_POST['id']) && $_SERVER['REQUEST_METHOD'] === "POST")
{
    $oldFile;
    if(isset($_FILES['file']['name']) && $_FILES['file']['name'] !== '')
    {
        if(file_exists("../../assets/images/" . $_POST['old_file']))
        {
            unlink(filename: "../../assets/images/" . $_POST['old_file']);
        }
        $target_dir =  "../../assets/images/";
        $fileId = uniqid(prefix: 'sresphere');
        $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $newName = $target_dir . $fileId . "." . $fileExt;
        move_uploaded_file($_FILES['file']['tmp_name'], $newName);
        $oldFile = $con->real_escape_string(basename($newName));
    }
    else{
        $oldFile = $_POST['old_file'];
    }

        $title = $con->real_escape_string($_POST['title']);
        $summary = $con->real_escape_string($_POST['summary']);
        $details = $con->real_escape_string($_POST['details']);

        $update = mysqli_query($con, "UPDATE blogs SET 
        realFile = '" . $oldFile . "',
        blogSubjectId =  '" . $_POST['blogSubjectId'] . "',
        title =  '" . $title . "',
        details =  '" . $details . "',
        blogSummary =  '" . $summary . "',
        userId =  '" . $_SESSION['id'] . "',
        metaTitle =  '" . $_POST['metaTitle'] . "',
        metaDescription =  '" . $_POST['metaDescription'] . "',
        metaKeywords =  '" . $_POST['metaKeywords'] . "' WHERE id = '".$_POST['id']."'"
    );

    if ($update) {
        $_SESSION['success'] = "successfully updated!";
        header("location: ../blogs.php");
    } else {
        $_SESSION['error'] = "something went wrong pls try again!";
        header("location: ../blogs.php");
    }
}
else if(!isset($_POST['id']) && $_SERVER['REQUEST_METHOD'] === "POST")
{
    if (isset($_POST['blogSubjectId']) && isset($_POST['title']) && isset($_POST['summary']) && isset($_POST['details']) && isset($_FILES['file']['name']) && $_SERVER['REQUEST_METHOD'] === "POST") {
        // Define target directory
        $target_dir = "../../assets/images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        // Generate unique file name
        $fileId = uniqid('sresphere');
        $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $newName = $target_dir . $fileId . "." . $fileExt;
        $baseName = basename($newName);
        $title = $con->real_escape_string($_POST['title']);
        $summary = $con->real_escape_string($_POST['summary']);
        $details = $con->real_escape_string($_POST['details']);

        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES['file']['tmp_name'], $newName)) {
            $create = mysqli_query($con, "INSERT INTO blogs(realFile, blogSubjectId, title, details, blogSummary, userId, metaTitle, metaDescription, metaKeywords, dateTime) values('" . $baseName . "', '" . $_POST['blogSubjectId'] . "', '" . $title . "', '" . $details . "', '" . $summary . "', '" . $_SESSION['id'] . "', '" . $_POST['metaTitle'] . "','" . $_POST['metaDescription'] . "','" . $_POST['metaKeywords'] . "', now())");

            if ($create) {
                $_SESSION['success'] = "successfully created!";
                header("location: ../blogs.php");
            } else {
                $_SESSION['error'] = "something went wrong pls try again!";
                header("location: ../blogs.php");
            }
        } else {
            $_SESSION['error'] = "failed to upload file! pls try again.";
            header("location: ../blogs.php");
        }
    }
}


// get method
if(isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === "GET")
{    
    verify_csrf();
    $check = mysqli_query($con, "SELECT realFile FROM blogs where id = '".$_GET['id']."' ");
    $checkRow = mysqli_fetch_assoc($check);

    if(file_exists("../../assets/images/" . $checkRow['realFile']))
    {
        unlink("../../assets/images/" . $checkRow['realFile']);
    }

    $del = mysqli_query($con, "DELETE FROM blogs where id = '".$_GET['id']."'");
    if($del)
    {
        $_SESSION['success'] = "Deleted Successfully!";
        header("location: ../blogs.php");
    }
    {
        $_SESSION['error'] = "Something went wrong!";
        header("location: ../blogs.php");
    }
} 


ob_end_flush();
?>
