<?php

      require_once('../app/Mage.php'); //Path to Magento
      umask(0);
      Mage::app();

      $resource = Mage::getSingleton('core/resource');
	    $readConnection = $resource->getConnection('core_read');
	    $writeConnection = $resource->getConnection('core_write');

 $linux_upload_url = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess8/infograticproductionprocess80');

      $files = $readConnection->fetchCol("SELECT file_link from infogratic_uploadfilelist 
                                                WHERE (file_link LIKE '%".$linux_upload_url."%' OR download_file_link LIKE '%".$linux_upload_url."%') AND order_id2 = 0");

      foreach ($files as $file)
      {
          $fil = explode("/",$file);
          $fil = $fil[count($fil) - 1];
        
          $postRequest = array(
                'file' => $fil
            );

            $cURLConnection = curl_init('https://'.$linux_upload_url.'/media/pdfdownload/renfile.php');
            curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, $postRequest);
            curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, FALSE);

            $apiResponse = curl_exec($cURLConnection);
            curl_close($cURLConnection);
        
        
        
      }






?>