<?php
      require_once('../app/Mage.php'); //Path to Magento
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
  
    $download_local_link = $readConnection->fetchOne("select download_local_link from infogratic_uploadfilelist where file_name = '".$aranacak_file_name."'");
   exec('wget '.$download_local_link);
    

  
  
   
}

?>  
  

  
  
</body>

</html>






