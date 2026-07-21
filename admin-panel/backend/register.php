<?php
include_once("./connection.php");
session_start();

function setHeader($err = "something went wrong pls try again!" )
{
    return header("location:../login.php?error=$err");;
}


// echo $password = password_hash($password, PASSWORD_DEFAULT);

if (strlen($_POST['password']) >= 8) {

    if (isset($_POST['email']) && isset($_POST['password']) && $_SERVER['REQUEST_METHOD'] == "POST") {


        $password = $_POST['password'];
        $password = str_replace("-", "", $password);
        $password = str_replace("+", "", $password);
        $password = str_replace(",", "", $password);
        $password = str_replace('"', "", $password);
        $password = str_replace('>', "", $password);
        $password = str_replace('<', "", $password);
        $password = str_replace('.', "", $password);
        $password = str_replace('=', "", $password);
        $password = str_replace('/', "", $password);
        $password = str_replace(' ', "", $password);
        $password = str_replace('&', "", $password);
        $password = str_replace('%', "", $password);
        $password = str_replace('$', "", $password);
        $password = str_replace('#', "", $password);
        $password = str_replace('@', "", $password);
        $password = str_replace('!', "", $password);
        $password = str_replace('~', "", $password);
        $password = str_replace(':', "", $password);
        $password = str_replace('|', "", $password);
        

        $login = mysqli_query($con,"SELECT id, email, username, password, role FROM users where email = '" . $_POST['email'] . "'");

        if(mysqli_num_rows($login) > 0)
        {
            $row = mysqli_fetch_assoc($login);
            if(password_verify($password, $row["password"])){
                $_SESSION['id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['email'] = $row['email'];


                if($row['role'] === "admin")
                {
                    header("location:../dashboard.php?success=login successful");
                }
                else{
                    header("location:../logout.php");
                }

            }
            else{
                setHeader("Maybe username or password are wrong!");    
            }
        }
        else
        {
            setHeader();
        }

    }
} else {
    setHeader();
}


?>