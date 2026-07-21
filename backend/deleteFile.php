<?php
require_once __DIR__ . '/../../security.php';

function deleteFile($file): void
{
    delete_site_image((string) $file, __DIR__ . '/../../assets/images');
}
