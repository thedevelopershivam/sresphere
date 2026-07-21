<?php


include_once("../sessionCheck.php");
include_once("./connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE && !valid_image_upload($_FILES['file'])) {
        http_response_code(422);
        exit('Please upload an image up to 5 MB (JPG, PNG, GIF, WebP, or AVIF).');
    }
}



// echo "<pre>";
// print_r($_POST);
// print_r($_FILES['file']);


if (isset($_POST['link30']) && isset($_POST['link60']) && isset($_POST['price30']) && isset($_POST['price60']) && isset($_POST['status']) && isset($_POST['metaKeywords']) && isset($_POST['metaTitle']) && isset($_POST['metaDescription']) && isset($_POST['firstThetaName']) && isset($_POST['secondThetaName']) && isset($_POST['text']) && isset($_FILES['file']['name']) && $_SERVER['REQUEST_METHOD'] === "POST") {


    
    
    $target_dir = "../../assets/images/";
    // Generate unique file name
    $fileId = uniqid('sresphere');
    $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $newName = $target_dir . $fileId . "." . $fileExt;
    
    $file = basename($newName);
    
    $check = mysqli_query($con, "SELECT text FROM theta");

    // Move the uploaded file to the target directory
    if (mysqli_num_rows($check) > 0) {
        if (move_uploaded_file($_FILES['file']['tmp_name'], $newName)) {
            $update = mysqli_query($con, "UPDATE theta SET 
            file = '" . $file . "', 
            text = '" . $_POST['text'] . "',
            firstThetaName = '" . $_POST['firstThetaName'] . "',
            secondThetaName = '" . $_POST['secondThetaName'] . "',
            link30 = '" . $_POST['link30'] . "',
            link60 = '" . $_POST['link60'] . "',
            price30 = '" . $_POST['price30'] . "',
            price60 = '" . $_POST['price60'] . "',
            status = '" . $_POST['status'] . "',
            metaKeywords = '" . $_POST['metaKeywords'] . "',
            metaTitle = '" . $_POST['metaTitle'] . "',
            metaDescription = '" . $_POST['metaDescription'] . "' where id = '" . $_POST['id'] . "' ");


            if ($update) {
                $_SESSION['success'] = "Updated Successfully";
            } else {
                $_SESSION['error'] = "something went wrong pls try again";
            }
            header("location: ../theta-healings.php");
        } else {
            $_SESSION['error'] = "file not saved! something went wrong!";
            header("location: ../theta-healings.php");
        }
    } else {
        $create = mysqli_query($con, "INSERT INTO theta (file, firstThetaName, secondThetaName, text, link30, link60, price30, price60, metaKeywords, metaTitle, metaDescription, status, userId, dateTime) 
        values('" . $file . "', '" . $_POST['firstThetaName'] . "', '" . $_POST['secondThetaName'] . "', '" . $_POST['text'] . "','" . $_POST['link30'] . "','" . $_POST['link60'] . "', '" . $_POST['price30'] . "', '" . $_POST['price60'] . "', '" . $_POST['metaKeywords'] . "', '" . $_POST['metaTitle'] . "', '" . $_POST['metaDescription'] . "', '" . $_POST['status'] . "', '" . $_SESSION['id'] . "',  now())");

        if ($create) {
            $_SESSION['success'] = "Subject Created Successfully";
        } else {
            $_SESSION['error'] = "something went wrong pls try again";
        }
        header("location:../theta-healings.php");
    }
} else {
    // $_SESSION['error'] = "all fields are mandatory!";
    // header("location:../theta-healings.php");
}





if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === "GET") {
    $del = mysqli_query($con, "DELETE FROM blogsubject where id = '" . $_GET['id'] . "' ");

    if ($del) {
        $_SESSION["success"] = "Deleted Successfully!";
        header("location:../theta-healing.php");
    } else {
        $_SESSION["error"] = "something went wrong!, Please try again later.";

        header("location:../theta-healing.php");
    }
}


?>
