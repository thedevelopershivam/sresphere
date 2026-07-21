<?php
ob_start();
include_once("./connection.php");



if (
        $_SERVER['REQUEST_METHOD'] === "POST" 
        && isset($_POST['courseName']) 
        && isset($_POST['courseId']) 
        && isset($_POST['price']) 
        && isset($_POST['courseCategory']) 
        && isset($_POST['username']) 
        && isset($_POST['email'])
        && isset($_POST['country'])
        && isset($_POST['number'])
        && isset($_POST['message'])
    ) {

    $msg = $con->real_escape_string($_POST['message']);
    $booking = mysqli_query($con, "INSERT INTO bookaseat (courseName, courseId, courseCategory, price, username, email, mobile, country, message, dateTime) values('" . $_POST['courseName'] . "', '" . $_POST['courseId'] . "', '" . $_POST['courseCategory'] . "', '" . $_POST['price'] . "',  '" . $_POST['username'] . "', '" . $_POST['email'] . "', '" . $_POST['country'] . "', '" . $_POST['number'] . "', '" . $msg . "', now() )");

    if ($booking) {
        echo 1;
    } else {
        echo 0;
    }
}



ob_end_flush();
?>