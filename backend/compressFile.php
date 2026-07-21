<?php
function compressImageWithGD($source, $destination = "../../", $quality="50")
{
    // Load the image
    $image = imagecreatefromjpeg($source);
    // Save it with the desired quality
    imagejpeg($image, $destination, $quality);
    // Free up memory
    imagedestroy($image);
}

?>