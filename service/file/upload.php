<?php
    require_once('../../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app(); 

    require_once("../../vendor/autoload.php");


    $key = "DO009266L848K2LVEGQM";
    $secret = "2xJfJxpNLGHlUXdk7G/iY/0yHF/7KxblfVRCSb9K1BI";


    function get_file_extension($file_name) {
      return substr(strrchr($file_name,'.'),1);
    }


    $resource = Mage::getSingleton('core/resource');
	  $readConnection = $resource->getConnection('core_read');
	  $writeConnection = $resource->getConnection('core_write');
  
    $srg = "SELECT id,file_link,fname,order_id2 FROM infogratic_uploadfilelist WHERE file_link LIKE '%upandconverts%' AND LENGTH(local_link) < 50  AND order_id2 <> 0  AND fname <> 0";
    $result = $readConnection->fetchAll($srg);

    if (count($result) > 0)
    {
        foreach ($result as $res)
        {
            $id     = $res["id"];
            $file_link = $res["file_link"];  
            $fname  = $res["fname"];
            $order_id2 = $res["order_id2"];
          
            $bol = explode("/",$file_link);
            $short_file_name = $bol[count($bol) - 1];
          
            $file_ext = get_file_extension($short_file_name);
          
          
            exec("wget ".$file_link." --no-check-certificate");
            exec("mv ".$short_file_name." ../../media/pdfdownload/".$fname.".".$file_ext);
            
            $store_id = $readConnection->fetchOne("SELECT store_id FROM sales_flat_order WHERE increment_id = '".$order_id2."'");
          
            echo $store_id;
          
            if ($store_id == "15")
            {
                $space_name = "ttreprospaces";
                $region = "fra1";
            }
            if ($store_id == "16")
            {
                $space_name = "snellermedia";
                $region = "ams3";
            }
          $space = new SpacesConnect($key, $secret, $space_name, $region);
          
          $store_ids = [15,16];
          
          var_dump($store_ids);
          
          if (in_array($store_id,$store_ids))
          {
              $yuklenecek_dosya = "../../media/pdfdownload/".$fname.".".$file_ext;
            
              $up1 = $space->UploadFile($yuklenecek_dosya, "public");
            
              $update_srg = "update infogratic_uploadfilelist set local_link = '".$up1["ObjectURL"]."' where  id = ".$id;
              $writeConnection->query($update_srg);
              echo $id;
              
            
          }
          
        }
    }
    



?>