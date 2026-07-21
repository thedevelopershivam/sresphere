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

    $title = $con->real_escape_string(basename($_POST['title']));
    $days = $con->real_escape_string(basename($_POST['days']));
    $details = $con->real_escape_string($_POST['details']);
    $course = $con->real_escape_string($_POST['courseDetails']);

    $update = mysqli_query($con, "UPDATE retreat SET 
    file = '" . $oldFile . "',
    title= '" . $title . "',
    details= '" . $details . "',
    course= '" . $course . "',
    days= '" . $_POST['days'] . "',
    retreatSubjectId= '" . $_POST['retreatSubjectId'] . "' WHERE id = '" . $_POST['id'] . "'");
    if ($update) {
        $_SESSION['success'] = "Updated Successfully";
    } else {
        $_SESSION['error'] = "something went wrong pls try again";
    }
    header("location:../retreat.php");
} else {
    // create this file
    if (isset($_POST['retreatSubjectId']) && isset($_POST['days']) && isset($_POST['title']) && isset($_POST['details']) && isset($_POST['courseDetails']) && isset($_FILES['file']['name']) && $_SERVER['REQUEST_METHOD'] === "POST") {

        $target_dir = "../../assets/images/";
        $fileId = uniqid('sresphere');
        $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $newName = $target_dir . $fileId . "." . $fileExt;
        $file = basename($newName);

        if (move_uploaded_file($_FILES['file']['tmp_name'], $newName)) {

            $title = $con->real_escape_string($_POST['title']);
            $details = $con->real_escape_string($_POST['details']);
            $course = $con->real_escape_string($_POST['courseDetails']);

            $create = mysqli_query($con, "INSERT INTO retreat (file, title, days, retreatSubjectId, details,  course, userId, dateTime)  
            values('" . $file . "', '" . $title . "', '" . $_POST['days'] . "', '" . $_POST['retreatSubjectId'] . "', '" . $details . "', '" . $course . "', '" . $_SESSION['id'] . "', now())");
            if ($create) {
                $_SESSION['success'] = "Retreat Created Successfully";
            } else {
                $_SESSION['error'] = "something went wrong pls try again";
            }
            header("location:../retreat-create.php");
        } else {
            $_SESSION['error'] = "file not saved!";
            header("location:../retreat-create.php");
        }
    }
}


// delete file
if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === "GET") {
    verify_csrf();

    $sel = mysqli_query($con, "SELECT file FROM retreat where id = '" . $_GET['id'] . "' ");
    if (mysqli_num_rows($sel) > 0) {
        $row = mysqli_fetch_assoc($sel);
        deleteFile($row['file']);
    }

    $del = mysqli_query($con, "DELETE FROM retreat where id = '" . $_GET['id'] . "' ");

    if ($del) {
        $_SESSION["success"] = "Deleted Successfully!";
        header("location:../retreat.php");
    } else {
        $_SESSION["error"] = "something went wrong!, Please try again later.";
        header("location:../retreat.php");
    }
}


?>
