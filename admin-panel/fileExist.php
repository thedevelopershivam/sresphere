<?php

function fileExist($file, $title)
{
    $path = "./../assets/images/" . $file;
    if (file_exists($path)) { ?>

        <img src="<?php echo "./../assets/images/" . $file; ?>" class="max-w-[80px] max-h-[80px]" alt="<?php echo $title; ?>" title="<?php echo $title; ?>" />
        <?php
    }
    else
    { ?>
        <span class="text-red-500"> File Not Exist </span>
    <?php }
}
?>