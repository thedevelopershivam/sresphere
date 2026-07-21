<?php

function fileExist($file)
{
    $fullPath = "./assets/images/" . $file;
    if(file_exists($fullPath))
    {
        echo  $fullPath;
    }
    else
    {
        echo "./assets/images/logo/sreesphere.png";
    }
}

?>