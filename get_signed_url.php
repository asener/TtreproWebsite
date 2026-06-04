<?php
include("vendor/autoload.php");
use SpacesAPI\Spaces;
$api_key = "DO009266L848K2LVEGQM";
$api_secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
$space_name = "otherspaces";


// Connect to a space
$spaces = new Spaces($api_key, $api_secret);
$space = $spaces->space($space_name);

$file_link = "https://otherspaces.ams3.digitaloceanspaces.com/media/pdf/ttrepro/order/2023_08_22_04_31_23pm_IWucLmWUgp2hdoeUJrgc.pdf";

$short_link = str_replace("https://otherspaces.ams3.digitaloceanspaces.com/","",$file_link);
$file = $space->file($short_link);
$fileurl = $file->getSignedURL("1 hours");
echo $fileurl;







?>