<?php 
    session_start();
    if(isset($_SESSION["id"]) && $_SESSION["id"] != "" && $_SESSION["id"] != "undefined" && $_SESSION["role"] === "admin")
    {
        
    }
    else
    {
        header("location: ./backend/logout.php");
    }
?>