<?php

include_once("../sessionCheck.php");
include_once("./connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
}

// Check if course name exists (GET Request)
if ($_SERVER['REQUEST_METHOD'] === "GET" && isset($_GET['checkVal'])) {
    $checkVal = $con->real_escape_string($_GET['checkVal']);
    $check = mysqli_query($con, "SELECT courseName FROM course WHERE courseName = '$checkVal'");
    echo (mysqli_num_rows($check) > 0) ? 1 : 0;
    exit;
}

// Update course (POST Request with ID)
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['id'])) {
    $id = $con->real_escape_string($_POST['id']);
    $oldFile = $_POST['old_file'];

    if (isset($_FILES['file']['name']) && $_FILES['file']['name'] !== '' && !valid_image_upload($_FILES['file'])) {
        $_SESSION['error'] = 'Please upload an image up to 5 MB (JPG, PNG, GIF, WebP, or AVIF).';
        header('Location: ../course-edit.php?id=' . (int) $id);
        exit;
    }
    if (isset($_FILES['file']['name']) && $_FILES['file']['name'] !== '') {
        // Delete the old file
        if (file_exists("../../assets/images/$oldFile")) {
            unlink("../../assets/images/$oldFile");
        }

        // Handle file upload
        $target_dir = "../../assets/images/";
        $fileId = uniqid('sresphere');
        $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $newName = $target_dir . $fileId . ".$fileExt";
        if (move_uploaded_file($_FILES['file']['tmp_name'], $newName)) {
            $oldFile = $con->real_escape_string(basename($newName));
        }
    }

    // Sanitize inputs
    $courseName = $con->real_escape_string($_POST['courseName']);
    $courseSummary = $con->real_escape_string($_POST['courseSummary']);
    $details = $con->real_escape_string($_POST['details']);
    $meetingLink = $con->real_escape_string($_POST['meetingLink']);
    $price = $con->real_escape_string($_POST['price']);
    $duration = $con->real_escape_string($_POST['duration']);
    $timing = $con->real_escape_string($_POST['timing']);
    $metaKeywords = $con->real_escape_string($_POST['metaKeywords']);
    $metaTitle = $con->real_escape_string($_POST['metaTitle']);
    $metaDescription = $con->real_escape_string($_POST['metaDescription']);
    $status = $con->real_escape_string($_POST['status']);

    // Update query
    $query = "UPDATE course SET 
        file = '$oldFile', 
        courseName = '$courseName', 
        courseSummary = '$courseSummary', 
        details = '$details', 
        meetingLink = '$meetingLink', 
        price = '$price', 
        duration = '$duration', 
        timing = '$timing', 
        metaKeywords = '$metaKeywords', 
        metaTitle = '$metaTitle', 
        metaDescription = '$metaDescription', 
        status = '$status' 
        WHERE id = '$id'";

    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "Updated Successfully!";
    } else {
        $_SESSION['error'] = "Something went wrong! Please try again.";
    }
    header("Location: ../courses.php");
    exit;
}

// Create new course (POST Request)
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['courseName'])) {
    $courseName = $con->real_escape_string($_POST['courseName']);

    // Check for duplicate course name
    $check = mysqli_query($con, "SELECT courseName FROM course WHERE courseName = '$courseName'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = "This course name already exists!";
        header("Location: ../courses-create.php");
        exit;
    }

    // Handle file upload
    $file = '';
    if (isset($_FILES['file']['name']) && $_FILES['file']['name'] !== '' && !valid_image_upload($_FILES['file'])) {
        $_SESSION['error'] = 'Please upload an image up to 5 MB (JPG, PNG, GIF, WebP, or AVIF).';
        header('Location: ../courses-create.php');
        exit;
    }
    if (isset($_FILES['file']['name']) && $_FILES['file']['name'] !== '') {
        $target_dir = "../../assets/images/";
        $fileId = uniqid('sresphere');
        $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $newName = $target_dir . $fileId . ".$fileExt";
        if (move_uploaded_file($_FILES['file']['tmp_name'], $newName)) {
            $file = $con->real_escape_string(basename($newName));
        }
    }

    // Sanitize inputs
    $courseSummary = $con->real_escape_string($_POST['courseSummary']);
    $details = $con->real_escape_string($_POST['details']);
    $meetingLink = $con->real_escape_string($_POST['meetingLink']);
    $price = $con->real_escape_string($_POST['price']);
    $duration = $con->real_escape_string($_POST['duration']);
    $timing = $con->real_escape_string($_POST['timing']);
    $metaKeywords = $con->real_escape_string($_POST['metaKeywords']);
    $metaTitle = $con->real_escape_string($_POST['metaTitle']);
    $metaDescription = $con->real_escape_string($_POST['metaDescription']);
    $status = $con->real_escape_string($_POST['status']);
    $userId = $_SESSION['id'];

    // Insert query
    $query = "INSERT INTO course (file, courseName, courseSummary, details, meetingLink, price, duration, timing, metaKeywords, metaTitle, metaDescription, userId, status, dateTime) 
              VALUES ('$file', '$courseName', '$courseSummary', '$details', '$meetingLink', '$price', '$duration', '$timing', '$metaKeywords', '$metaTitle', '$metaDescription', '$userId', '$status', NOW())";

    if (mysqli_query($con, $query)) {
        $_SESSION['success'] = "Successfully created!";
    } else {
        $_SESSION['error'] = "Something went wrong! Please try again.";
    }
    header("Location: ../courses-create.php");
    exit;
}

// Delete course (GET Request with ID)
if ($_SERVER['REQUEST_METHOD'] === "GET" && isset($_GET['id'])) {
    verify_csrf();
    $id = $con->real_escape_string($_GET['id']);
    $check = mysqli_query($con, "SELECT file FROM course WHERE id = '$id'");

    if ($check && $checkRow = mysqli_fetch_assoc($check)) {
        $file = $checkRow['file'];
        if (file_exists("../../assets/images/$file")) {
            unlink("../../assets/images/$file");
        }
    }

    $del = mysqli_query($con, "DELETE FROM course WHERE id = '$id'");
    if ($del) {
        $_SESSION['success'] = "Deleted Successfully!";
    } else {
        $_SESSION['error'] = "Something went wrong!";
    }
    header("Location: ../courses.php");
    exit;
}

?>
