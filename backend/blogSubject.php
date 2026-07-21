<?php


include_once("../sessionCheck.php");
include_once("./connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
}



if(isset($_POST['id']))
{
    if (isset($_POST['subject']) && isset($_POST['id']) && $_SERVER['REQUEST_METHOD'] === "POST") {
        $check = mysqli_query($con, "SELECT subject FROM blogsubject WHERE subject = '" . $_POST['subject'] . "'  ");
        if (mysqli_num_rows($check) > 0) {
            $_SESSION["success"] = "Already exist!";
            header("location:../blog-subject-edit.php?id='" . $_POST['id'] . "'");
        } else {
            $update = mysqli_query($con, "UPDATE blogsubject SET subject = '" . $_POST['subject'] . "' where id = '" . $_POST['id'] . "' ");
    
            if ($update) {
                $_SESSION["success"] = "Updated Successfully!";
                header("location:../blog-subject.php");
            } else {
                $_SESSION["error"] = "something went wrong!, Please try again later.";
                header("location:../blog-subject.php");
            }
        }
    }
}
else
{   
    if(isset($_POST['subject']) && $_SERVER['REQUEST_METHOD'] === "POST")
    
    {
        $check = mysqli_query($con, "SELECT subject FROM blogsubject where subject = '".$_POST['subject']."' ");
        if(mysqli_num_rows($check) > 0 )
        {
            $_SESSION["error"] = "this subject already exist!";
            header("location:../blog-subject-create.php");
        }
        else{
    
            $subject = $con->real_escape_string($_POST['subject']);
            $create = mysqli_query($con, "INSERT INTO blogsubject (subject, userId, dateTime)  values('". $subject."',  '".$_SESSION['id']."', now())" );
        
            if($create)
            {
                $_SESSION['success'] = "Subject Created Successfully";
            }
            else
            {
                $_SESSION['error'] = "something went wrong pls try again";
            }
        
            header("location:../blog-subject-create.php");
        }
    }
}


if (isset($_GET['id']) && $_SERVER['REQUEST_METHOD'] === "GET")
// {
//     $del = mysqli_query($con, "DELETE FROM blogsubject where id = '".$_GET['id']."' ");
    
//     if($del)
//     {
//         $_SESSION["success"] = "Deleted Successfully!";
//         header("location:../blog-subject.php");
//     }
//     else
//     {
//         $_SESSION["error"] = "something went wrong!, Please try again later.";
        
//         header("location:../blog-subject.php");
//     }
// }
// else
// {
//     $_SESSION["error"] = "something went wrong!, Please try again later.";
//     header("location:../blog-subject.php");
// }



?>
