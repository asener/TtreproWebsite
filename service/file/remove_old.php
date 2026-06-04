<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');




$id = $_POST["f"];

//$id = 13165;



$tt_thumbnail_location = "../thumbnail/".$id.".jpg";


$output = [];
if (file_exists($tt_thumbnail_location))
{
   unlink($tt_thumbnail_location);
}
if (file_exists($tt_thumbnail_location))
{
    $output["file1delete"] = "fail";
    unlink($tt_thumbnail_location);
}
else
{
    $output["file1delete"] = "ok";
}

require_once("../../vendor/autoload.php");

$key = "DO009266L848K2LVEGQM";
$secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";
$space_name = "otherspaces";
$region = "ams3";
$space = new SpacesConnect($key, $secret, $space_name, $region);

$tt_spaces_file_1_location = "media/thumbnail/".$id.".jpg";
$tt_spaces_file_1_remote = "https://ttreprospaces.fra1.digitaloceanspaces.com/media/thumbnail/".$id.".jpg";

$check1 = $space->DoesObjectExist($tt_spaces_file_1_location);

if ($check1 == true)
{
    $space->DeleteObject($tt_spaces_file_1_location);
}

$check1 = $space->DoesObjectExist($tt_spaces_file_1_location);

if ($check1 == true)
{
    $output["file2delete"] = "fail";
}

if ($check1 == false)
{
    $output["file2delete"] = "ok";
}

$tt_spaces_file2_remote = $readConnection->fetchOne("select concat('x_',fname,'.pdf') download_file_link from infogratic_uploadfilelist WHERE  id = ".$id);
$tt_spaces_file2_remote = "https://ttreprospaces.fra1.digitaloceanspaces.com/media/pdfdownload/".$tt_spaces_file2_remote;
$tt_spaces_file_2_location = str_replace("https://ttreprospaces.fra1.digitaloceanspaces.com/","",$tt_spaces_file2_remote);

$check2 = $space->DoesObjectExist($tt_spaces_file_2_location);

          if ($check2 == true)
          {
              $space->DeleteObject($tt_spaces_file_2_location);
          }
$check2 = $space->DoesObjectExist($tt_spaces_file_2_location);
          if ($check2 == true)
          {
              $output["file3delete"] = "fail";
          }
          if ($check2 == false)
          {
              $output["file3delete"] = "ok";
          }









$upandconverts_file1_remote = "http://upandconverts.com/media/thumbnail/".$id.".jpg";

$check3 = check_remote2($id);
Mage::log($id,null,"sn3.txt");
Mage::log($check3,null,"sn3.txt");

if ($check3 == "ok")
{
    $params = array("f" => $id.".jpg");
    $sn = httpPost("https://upandconverts.com/media/thumbnail/delfile.php",$params);
    
}
$check3 = check_remote2($id);

if ($check3 == "ok")
{
    $output["file4delete"] = "fail";
} elseif
 ($check3 == "false" )
{
    $output["file4delete"] = "ok";
}

$bol = explode("/",$tt_spaces_file_2_location);
$upandconverts_file2 = $bol[count($bol) - 1];




$upandconverts_file2_remote = "http://upandconverts.com/media/pdfdownload/".$upandconverts_file2;
$check4 = check_remote3($upandconverts_file2);
Mage::log($check4,null,"sn4.txt");

    if ($check4 == "ok")
    {
        $postRequest = array('f' => $upandconverts_file2);

        httpPost("https://upandconverts.com/media/pdfdownload/del1.php",$postRequest);
        $check4 = check_remote3($upandconverts_file2);
        if ($check4 == "ok")
        {
            $output["file5delete"] = "fail";
        }
        if ($check4 == "false")
        {
            $output["file5delete"] = "ok";
        }

    }
$check4 = check_remote3($upandconverts_file2);
if ($check4 == "false")
        {
            $output["file5delete"] = "ok";
        }

Mage::log($output,null,"sn1.txt");

if ($output["file1delete"] == "ok" 
    && $output["file2delete"] == "ok" 
    && $output["file3delete"] == "ok" 
    && $output["file4delete"] == "ok"
    && $output["file5delete"] == "ok"
   )
{
    $update_srg = "update infogratic_uploadfilelist 
      set download_file_link = '',download_thumbnail_link = '',download_local_link = ''
    
    
    where id =".$id;
    $writeConnection->query($update_srg);
} 



function check_remote($link)
{
  $ch = curl_init($link);

    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_exec($ch);
    $retcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    // $retcode >= 400 -> not found, $retcode = 200, found.
    curl_close($ch);
    return $retcode;
}

function check_remote2($file_id)
{     
    $params = array("f" => $file_id.".jpg");
    
    $postData = '';
    foreach($params as $k => $v) { 
        $postData .= $k . '='.$v.'&'; 
    } 
    rtrim($postData, '&'); 
    
    $url = "https://upandconverts.com/media/thumbnail/file_control.php";
      
    $ch = curl_init(); 
    curl_setopt($ch,CURLOPT_URL,$url); 
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
    curl_setopt($ch,CURLOPT_HEADER, false); 
    curl_setopt($ch, CURLOPT_POST, count($postData));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    
    $output=curl_exec($ch); 

    curl_close($ch);
    return $output;
}
function check_remote3($file_name)
{     
    $params = array("f" => $file_name);
    
    $postData = '';
    foreach($params as $k => $v) { 
        $postData .= $k . '='.$v.'&'; 
    } 
    rtrim($postData, '&'); 
    
    $url = "https://upandconverts.com/media/pdfdownload/file_control.php";
      
    $ch = curl_init(); 
    curl_setopt($ch,CURLOPT_URL,$url); 
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
    curl_setopt($ch,CURLOPT_HEADER, false); 
    curl_setopt($ch, CURLOPT_POST, count($postData));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    
    $output=curl_exec($ch); 

    curl_close($ch);
    return $output;
}


function httpPost($url,$params) { 
    $postData = '';
    foreach($params as $k => $v) { 
        $postData .= $k . '='.$v.'&'; 
    } 
    rtrim($postData, '&'); 
    
    $ch = curl_init(); 

    curl_setopt($ch,CURLOPT_URL,$url); 
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true); 
    curl_setopt($ch,CURLOPT_HEADER, false); 
    curl_setopt($ch, CURLOPT_POST, count($postData));
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData); 
  curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    
    $output=curl_exec($ch); 

    curl_close($ch); 
    return $output; 
}
echo json_encode($output);



?>