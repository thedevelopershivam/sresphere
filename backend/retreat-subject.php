<?php

include_once("../sessionCheck.php");
include_once("./connection.php");
include_once("./deleteFile.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE && !valid_image_upload($_FILES['file'])) {
        http_response_code(422);
        exit('Please upload an image up to 5 MB (JPG, PNG, GIF, WebP, or AVIF).');
    }
}

if (isset($_POST["checkVal"]) && $_SERVER['REQUEST_METHOD'] == "GET") {
    $check = mysqli_query($con, "SELECT subject FROM retreatsubject where subject = '" . $_POST['checkVal'] . "' ");
    if (mysqli_num_rows($check) > 0) {
        echo 1;
    } else {
        echo 0;
    }
}

// update
if(isset($_POST['id']) && $_SERVER['REQUEST_METHOD'] === "POST")
{

    $check = mysqli_query($con, "SELECT subject FROM retreatsubject where subject = '" . $_POST['subject'] . "' ");
    if (mysqli_num_rows($check) > 1) {
        $_SESSION["error"] = "this subject already exist!";
        header("location:../retreat-category-edit.php");
    }
    else
    {
        $oldFile;
        if (isset($_FILES['file']['name']) && $_FILES['file']['name'] !== '') {
            if (file_exists("../../assets/images/" . $_POST['old_file'])) {
                unlink(filename: "../../assets/images/" . $_POST['old_file']);
            }
            $target_dir = "../../assets/images/";
            $fileId = uniqid(prefix: 'sresphere');
            $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $newName = $target_dir . $fileId . "." . $fileExt;
            move_uploaded_file($_FILES['file']['tmp_name'], $newName);
            $oldFile = $con->real_escape_string(basename($newName));
        } else {
            $oldFile = $_POST['old_file'];
        }

        $subject = $con->real_escape_string($_POST['subject']);
        $update = mysqli_query($con, "UPDATE retreatsubject SET
        subject = '" . $subject . "', 
        price = '" . $_POST['price'] . "', 
        file = '".$oldFile."', 
        status = '". $_POST['status']."',
        metaKeywords = '". $_POST['metaKeywords']."', 
        metaDescription = '" . $_POST['metaDescription'] . "',
        metaTitle = '" . $_POST['metaTitle'] . "',
        userId = '".$_SESSION['id']."' WHERE id = '".$_POST['id']."'");

    }
    if ($update) {
        $_SESSION['success'] = "Data Updated Successfully";

    } else {
        $_SESSION['error'] = "something went wrong pls try again";
    }
    header("location:../retreat-category.php");
}

else
{
    // create this file
    if (isset($_POST['subject']) && isset($_POST['price']) && isset($_POST['status']) && isset($_POST['metaKeywords']) && isset($_POST['metaTitle']) && isset($_POST['metaDescription']) && $_SERVER['REQUEST_METHOD'] === "POST") {
        $check = mysqli_query($con, "SELECT subject FROM retreatsubject where subject = '" . $_POST['subject'] . "' ");
        if (mysqli_num_rows($check) > 0) {
            $_SESSION["error"] = "this subject already exist!";
            header("location:../retreat-category-create.php");
        } else {
    
            $target_dir = "../../assets/images/";
    
            $fileId = uniqid('sresphere');
            $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $newName = $target_dir . $fileId . "." . $fileExt;
            $file = basename($newName);
    
    
            
            if (move_uploaded_file($_FILES['file']['tmp_name'], $newName)) {
    
                $subject = $con->real_escape_string($_POST['subject']);
    
                $create = mysqli_query($con, "INSERT INTO retreatsubject (subject, price, file, status,  metaKeywords, metaDescription, metaTitle, userId, dateTime)  values('" . $subject . "', '" . $_POST['price'] . "', '" . $file . "', '" . $_POST['status'] . "', '" . $_POST['metaKeywords'] . "','" . $_POST['metaDescription'] . "','" . $_POST['metaTitle'] . "', '" . $_SESSION['id'] . "', now())");
                if ($create) {
                    $_SESSION['success'] = "Subject Created Successfully";
                } else {
                    $_SESSION['error'] = "something went wrong pls try again";
                }
                header("location:../retreat-category-create.php");
            } else {
                $_SESSION['error'] = "file not saved!";
                header("location:../retreat-category-create.php");
            }
    
        }
    }


}


// delete file
if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === "GET") {
    verify_csrf();

    $sel = mysqli_query($con, "SELECT file FROM retreatsubject where id = '" . $_GET['id'] . "' ");
    if (mysqli_num_rows($sel) > 0) {
        $row = mysqli_fetch_assoc($sel);
        deleteFile($row['file']);
    }

    $del = mysqli_query($con, "DELETE FROM retreatsubject where id = '" . $_GET['id'] . "' ");

    if ($del) {
        $_SESSION["success"] = "Deleted Successfully!";
        header("location:../retreat-category.php");
    } else {
        $_SESSION["error"] = "something went wrong!, Please try again later.";
        header("location:../retreat-category.php");
    }
}

?>
