<?php

require_once('../../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$base_path = Mage::getBaseDir('base')."/service/upload/upload-target/";


$uploadfile = $base_path . basename($_FILES['name']);

echo '<pre>';
if (move_uploaded_file($_FILES['tmp_name'], $uploadfile)) {
    echo "File is valid, and was successfully uploaded.\n";
} else {
    echo "Possible file upload attack!\n";
}

echo 'Here is some more debugging info:';
print_r($_FILES);

print "</pre>";




?>