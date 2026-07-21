<?php
    require_once __DIR__ . '/../../security.php';
    app_session_start();
    session_unset();
    session_destroy();


    header("location:../login.php");
    exit;
