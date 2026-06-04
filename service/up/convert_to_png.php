<?php 
$kaynak_url = $_POST["kaynak"];
$hedef_url = $_POST["hedef"];
try {




$image = new Imagick($kaynak_url);
$image->setResolution( 300, 300 );
$image->setImageFormat( "jpg" );
$image->writeImage($hedef_url);
}
catch(Exception $e) {
	file_put_contents("test.txt",$e->getMessage());
    
}


?>