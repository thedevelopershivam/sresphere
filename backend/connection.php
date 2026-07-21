<?php

    // $root = "root";
    // $password = "";

    $root = "z99iszaulpmi";
    $password = "Admin@123";

    $host = "localhost";
    $database = "healings";

    $con = mysqli_connect($host, $root, $password, $database);

    if (mysqli_connect_errno()) {
        echo "Failed to connect: " . mysqli_connect_error();
    }

?>