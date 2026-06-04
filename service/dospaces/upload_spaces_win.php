<?php

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

 $linux_upload_url = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess8/infograticproductionprocess80');

$file_name     = $_POST["fn"];
$file_name     = str_replace("https://".$linux_upload_url."/media/pdfdownload/","",$file_name);

$new_file_name = $_POST["nfn"];
$thumbnail_name =  $_POST["tn"];
$new_thumbnail_name =  $_POST["ntn"];

$root_file_name = explode("/",$file_name);
$root_file_name = $root_file_name[count($root_file_name) - 1];

$root_thumbnail_name = explode("/",$thumbnail_name);
$root_thumbnail_name = $root_thumbnail_name[count($root_thumbnail_name) - 1];


Mage::log($_POST,null,"post.txt");



$extension = pathinfo(parse_url($file_name, PHP_URL_PATH), PATHINFO_EXTENSION);
//$new_file_name = str_replace(".jpg",".".$extension,$new_file_name);

$root = $_SERVER["DOCUMENT_ROOT"];


exec("wget ".$file_name);
exec("wget ".$thumbnail_name);

exec("mv ".$root_file_name." ".$new_file_name);
exec("mv ".$root_thumbnail_name." ".$new_thumbnail_name);

exec("mv ".$new_file_name." ../../media/pdfdownload/".$new_file_name);
exec("mv ".$new_thumbnail_name." ../../media/customer_thumbnail/".$new_thumbnail_name);


require_once("../../vendor/autoload.php");



$key = "DO009266L848K2LVEGQM";
$secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
$space_name = "otherspaces";
$region = "ams3";
$space = new SpacesConnect($key, $secret, $space_name, $region);

$thumb_1        = "media/customer_thumbnail/".$new_thumbnail_name;
$file_1_new_loc = "media/pdfdownload/".$new_file_name;

Mage::log($thumb_1,null,"za1.txt");
Mage::log($file_1_new_loc,null,"za2.txt");

$snc1 =  file_check($space,$thumb_1);//thumbnail kontrolü var ise spaces den silecek
$snc2 =  file_check($space,$file_1_new_loc);//file kontrolü var ise spaces den silecek  
 


$output = [];

$up1 = $space->UploadFile("../../".$file_1_new_loc, "public");
if ($up1){
  $statusCode1    = $up1["@metadata"]["statusCode"];
  if ($statusCode1 == 200){
    $output["file_1_status"] = "success";
    $effectiveUri1  = $up1["@metadata"]["effectiveUri"];
    $output["file_1_link"] = $effectiveUri1;
    
  }
}





$up2 = $space->UploadFile("../../".$thumb_1, "public");
if ($up2){
  $statusCode2    = $up2["@metadata"]["statusCode"];
  if ($statusCode2 == 200){
    $output["file_2_status"] = "success";
    $effectiveUri2  = $up2["@metadata"]["effectiveUri"];
    $output["file_2_link"] = $effectiveUri2;
    
  }
}


function file_check($space,$file_loc)
{
    $snc = $space->DoesObjectExist($file_loc);
    $ex = 0;
    if ($snc == true)
    {
        //exec("rm ".$file_loc);
        $space->DeleteObject($file_loc);
        $ex = 1;
          
    }
    
  return $ex;
  
  
  
}

echo json_encode($output);

?>

