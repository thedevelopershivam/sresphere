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



if (isset($_POST['id']) && $_SERVER['REQUEST_METHOD'] === "POST") {

    // update
    $oldFile;
    if (isset($_FILES['file']['name']) && $_FILES['file']['name'] !== '') {
        echo "we are here";
        if (file_exists("../../assets/images/" . $_POST['old_file'])) {
            unlink(filename: "../../assets/images/" . $_POST['old_file']);
        }
        $target_dir = "../../assets/images/";
        $fileId = uniqid('sresphere');
        $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $newName = $target_dir . $fileId . "." . $fileExt;
        $oldFile = basename($newName);
        move_uploaded_file($_FILES['file']['tmp_name'], $newName);
        $oldFile = $con->real_escape_string(basename($oldFile));
    } else {
        $oldFile = $_POST['old_file'];
    }

    $title = $con->real_escape_string($_POST['title']);
    $message = $con->real_escape_string($_POST['message']);
    $fp = $con->real_escape_string($_POST['fp']);
    $sp = $con->real_escape_string($_POST['sp']);

    $update = mysqli_query($con, "UPDATE retreatdatas SET 
    file = '" . $oldFile . "',
    title = '" . $title . "',
    firstPara = '" . $fp . "',
    secondPara = '" . $sp . "',
    paymentMessage = '" . $message . "',
    retreatSubjectId = '" . $_POST['retreatSubjectId'] . "'
    where id =  '" . $_POST['id'] . "'");

    if ($update) {
        $_SESSION['success'] = "Updated Successfully";
    } else {
        $_SESSION['error'] = "something went wrong pls try again";
    }
    header("location:../retreat-data.php");
} else {
    // create this file
    if (isset($_POST['title']) && isset($_POST['retreatSubjectId']) && isset($_POST['fp']) && isset($_POST['sp']) && isset($_POST['message']) && $_FILES['file']['name'] && $_SERVER['REQUEST_METHOD'] === "POST") {

        $target_dir = "../../assets/images/";
        $fileId = uniqid('sresphere');
        $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $newName = $target_dir . $fileId . "." . $fileExt;
        $file = basename($newName);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $newName)) {

            $title = $con->real_escape_string($_POST['title']);
            $message = $con->real_escape_string($_POST['message']);
            $fp = $con->real_escape_string($_POST['fp']);
            $sp = $con->real_escape_string($_POST['sp']);

            $create = mysqli_query(
                $con,
                "INSERT INTO retreatdatas (file, title, firstPara, secondPara,  paymentMessage, userId, retreatSubjectId, dateTime)  
            values('" . $file . "', '" . $title . "', '" . $fp . "', '" . $sp . "', '" . $message . "','" . $_SESSION['id'] . "', '" . $_POST['retreatSubjectId'] . "', now())"
            );
            if ($create) {
                $_SESSION['success'] = "Subject Created Successfully";
            } else {
                $_SESSION['error'] = "something went wrong pls try again";
            }
            header("location:../retreat-data-create.php");
        } else {
            $_SESSION['error'] = "file not saved!";
            header("location:../retreat-data-create.php");
        }
    }
}



// delete file
if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === "GET") {
    verify_csrf();

    $sel = mysqli_query($con, "SELECT file FROM retreatdatas where id = '" . $_GET['id'] . "' ");
    if (mysqli_num_rows($sel) > 0) {
        $row = mysqli_fetch_assoc($sel);
        deleteFile($row['file']);
    }

    $del = mysqli_query($con, "DELETE FROM retreatdatas where id = '" . $_GET['id'] . "' ");

    if ($del) {
        $_SESSION["success"] = "Deleted Successfully!";
        header("location:../retreat-data.php");
    } else {
        $_SESSION["error"] = "something went wrong!, Please try again later.";
        header("location:../retreat-data.php");
    }
}

?>
