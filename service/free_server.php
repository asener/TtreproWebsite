<?php

  require_once('../app/Mage.php'); //Path to Magento
  umask(0);
  Mage::app();

  $resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
	$writeConnection = $resource->getConnection('core_write');

 $linux_upload_url = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess8/infograticproductionprocess80');

  $files = file_get_contents("https://".$linux_upload_url."/media/pdfdownload/list.php");
  $files_arr = json_decode($files);





  $delete_srg = "delete from ttrepro_imgserverfilelist";
  $writeConnection->query($delete_srg);

  foreach ($files_arr as $file)
  {
      if (strlen($file) > 3){
          $insert_srg = "insert into ttrepro_imgserverfilelist (filename) values ('".$file."')"; 
          $writeConnection->query($insert_srg);
      }
  }

  $files1 = $readConnection->fetchCol("SELECT file_link FROM infogratic_uploadfilelist WHERE file_link LIKE '%".$linux_upload_url."%'");
  if (count($files1) > 0){
    foreach ($files1 as $f1){
      $fname = explode("/",$f1)[count(explode("/",$f1)) - 1];
      $insert_srg = "insert into ttrepro_imglist (filename) values ('".$fname."')";
      $writeConnection->query($insert_srg);

    }
  }

  $files2 = $readConnection->fetchCol("SELECT download_file_link FROM infogratic_uploadfilelist WHERE download_file_link LIKE '%".$linux_upload_url."%'");
  if (count($files2) > 0){
    foreach ($files2 as $f2){
      $fname = explode("/",$f2)[count(explode("/",$f2)) - 1];
      $insert_srg = "insert into ttrepro_imglist (filename) values ('".$fname."')";
      $writeConnection->query($insert_srg);

    }
  }


  $deletable_files = $readConnection->fetchCol("SELECT filename FROM ttrepro_imgserverfilelist WHERE filename NOT IN (SELECT filename FROM ttrepro_imglist) and filename not in ('list.php','renfile.php','upload.php','upload2.php','delfile.php')");


  //var_dump($deletable_files);
//exit;


  if (count($deletable_files) > 0)
  {
      foreach ($deletable_files as $delfile)
      {
        
        echo "exec('rm ".$delfile."');"."<br>";
        
        
            $postRequest = array(
                'f' => $delfile
            );

            $cURLConnection = curl_init('https://'.$linux_upload_url.'/media/pdfdownload/delfile.php');
            curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, $postRequest);
            curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, FALSE);

            $apiResponse = curl_exec($cURLConnection);
            curl_close($cURLConnection);
      }
  }





?>