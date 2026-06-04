<?php
      require_once('../../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Title of the document</title>
</head>

<body>
<form method="post" action="">
  
File Name <input type="text" name="file_name"  value="<?php
if( isset($_POST['file_name']))
{
    echo $_POST['file_name'];
}

?> " />
<input type="submit" value="Send" />  

  
  
  
  </form>
<?php
if( isset($_POST['file_name']))
{
    $aranacak_file_name = trim($_POST['file_name']).".jpg";
  
    $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
  
    $download_local_link = $readConnection->fetchOne("select file_link from infogratic_uploadfilelist where file_name = '".$aranacak_file_name."'");
    $quote_id            = $readConnection->fetchOne("select quote_id from infogratic_uploadfilelist where file_name = '".$aranacak_file_name."'"); 
    echo $quote_id;
  
    exec('wget '.$download_local_link);
    exec("convert -units PixelsPerInch ".trim($_POST['file_name']).".pdf -density 75 -background '#FFFFFF' -flatten  -thumbnail 400x400 ".$quote_id.".jpg");  
  
    $target_jpg = Mage::getBaseDir()."/media/customer_thumbnail/".$quote_id.".jpg";
    echo $target_jpg;
  
  
  
    exec("mv ".$quote_id.".jpg ".$target_jpg);
  
  
    $url = "https://dev.ttrepro.nl/service/dospaces/upload_cfile.php";
     $linux_upload_url = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess8/infograticproductionprocess80');
  
    $target_jpg_link = "https://".$linux_upload_url."/media/customer_thumbnail/".$quote_id.".jpg";
    $params = array ('f' => $target_jpg_link);
  
  
  httpPost($url,$params);
    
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
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
      
    $output=curl_exec($ch); 

    curl_close($ch); 
    return $output; 
}


  
  
   
}

?>  
  

  
  
</body>

</html>






