<?php

$path = "8640.jpg";

$resource = new Imagick($path);
$imageResolution = $resource->getImageResolution();

if (!empty($imageResolution['y'])) { 
$imageResolution['y'] = 
                            round($imageResolution['y'] * 2.54, 2);
}

if (!empty($imageResolution['x'])) {
$imageResolution['x'] = 
                            round($imageResolution['x'] * 2.54, 2);
}

var_dump($imageResolution);


?>