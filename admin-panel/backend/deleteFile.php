<?php 

function deleteFile($file)
{
    if (file_exists("../../assets/images/" . $file)) {
        unlink("../../assets/images/" . $file);
    }

}

?>