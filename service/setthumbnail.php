<?php
    require_once('../app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

try{
$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');



$quuote_id = $_POST["qu"];
$srg = "select * from infogratic_uploadfilelist where quote_id = ".$quuote_id;
$result = $readConnection->fetchAll($srg);
if (count($result) > 0){
  $res = $result[0];
  $file_link = $res["file_link"];
  $file_name = $res["file_name"];
  $uzanti1 = $res["uzanti1"];
  $order_id2 = $res["order_id2"];
  

  
  $kisa_file_link = explode("/",$file_link);
  $kisa_file_link = $kisa_file_link[count($kisa_file_link) -1];
  $thumbnail_name = $quuote_id.".jpg";
  
  $base_path = Mage::getBaseDir('base');
  $thumbnail_yolu = $base_path."/media/customer_thumbnail/".$quuote_id.".jpg"; 
  $thumbnail2_yolu = $base_path."/service/".$quuote_id.".jpg"; 
  
  $file_link = str_replace("https://uploadfiles.io/","https://ca-east.uploadfiles.io/get/",$file_link);
  
  
  
  
      $ilk_resim = $quuote_id."-0.jpg";

  
      $multi_command = "wget '".$file_link."' && ".
      $multi_command .= "convert '".$kisa_file_link."' -background '#FFFFFF' -flatten -thumbnail 400x400 '".$thumbnail_name."'";
      exec($multi_command);
  
      rename($ilk_resim,$thumbnail_name);
     
      rename($thumbnail2_yolu,$thumbnail_yolu);
      unlink($kisa_file_link);
  
     //$api_link = "http://mehmetkurt.com.tr/Api/Thumb";
  /*    $api_link = "http://www.mehmetkurt.com.tr/api/thumb/CreateThumb";
     
      $send_data = [];
      $send_data["DownloadUrls"] = [$file_link];
      $send_data["Width"] = 300;
      $send_data["Height"] = 300;
      $send_data["AspectRatio"] = "false";
      
   Mage::log($send_data,null,"meh2.txt");
                                                                       
      $data_string = json_encode($send_data);                                                                                   

      $ch = curl_init($api_link);                                                                      
      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");                                                                     
      curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      
      curl_setopt($ch, CURLOPT_HTTPHEADER, array(                                                                          
          'Content-Type: application/json',                                                                                
          'Content-Length: ' . strlen($data_string))                                                                       
      );                                                                                                                   

      $result = curl_exec($ch);
      curl_close($ch);
      
      $result_array = json_decode($result);
      $thumbnail = $result_array->Data[0]->ThumbUrl;
  
  
      if ($thumbnail){
         $thumbnail_son = explode("/",$thumbnail);
         $thumbnail_son = $thumbnail_son[ count($thumbnail_son) - 1];
        
         exec("wget '".$thumbnail."'");
         rename($thumbnail_son,$thumbnail_yolu);
        
        $base_url = Mage::getBaseUrl(); 
        $command_1 = "update infogratic_uploadfilelist set thumbnail_file_link = '".$base_url."media/customer_thumbnail/".$quuote_id.".jpg' where quote_id = ".$quuote_id;
        $writeConnection->query($command_1);
      } */

         
       

      $base_url = Mage::getBaseUrl(); 
        $command_1 = "update infogratic_uploadfilelist set thumbnail_file_link = '".$base_url."media/customer_thumbnail/".$quuote_id.".jpg' where quote_id = ".$quuote_id;
        $writeConnection->query($command_1);
  
  




       
      


   
  
   } 
      
  
  
  
	set_steps();	
		}

		catch(Exception $e) {
			Mage::log($e->getMessage(),null,"xhata.txt");
			
		}


function resize($newWidth, $targetFile, $originalFile) {

		$info = getimagesize($originalFile);
		$mime = $info['mime'];
	
		switch ($mime) {
				case 'image/jpeg':
						$image_create_func = 'imagecreatefromjpeg';
						$image_save_func = 'imagejpeg';
						$new_image_ext = 'jpg';
						break;
	
				case 'image/png':
						$image_create_func = 'imagecreatefrompng';
						$image_save_func = 'imagepng';
						$new_image_ext = 'png';
						break;
	
				case 'image/gif':
						$image_create_func = 'imagecreatefromgif';
						$image_save_func = 'imagegif';
						$new_image_ext = 'gif';
						break;
	
				default: 
						throw new Exception('Unknown image type.');
		}
	
		$img = $image_create_func($originalFile);
		list($width, $height) = getimagesize($originalFile);
	
		$newHeight = ($height / $width) * $newWidth;
		$tmp = imagecreatetruecolor($newWidth, $newHeight);
		imagecopyresampled($tmp, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
	
		if (file_exists($targetFile)) {
				unlink($targetFile);
		}
		$image_save_func($tmp, "$targetFile.$new_image_ext");
	}



	 function set_steps(){
		
		$resource = Mage::getSingleton('core/resource');
		$readConnection = $resource->getConnection('core_read');
		$writeConnection = $resource->getConnection('core_write');
	
		$srg = "select distinct(order_id2) from (select *, (waitingforfile + fileisnotgood + checkforfile +  printed + confection + packaging + delivery + deliveredtologistic + completed)  as total  from infogratic_uploadfilelist ) as t1 where t1.total > 0";
		$snc = $readConnection->fetchCol($srg); 
		
		foreach ($snc as $sn){
			$cases_srg = "select quote_id,case 
			when fileisnotgood       then '10'
      when waitingforfile      then '20'
  		when checkforfile        then '30'
			when printed             then '40'
			when confection          then '50'
			when packaging 		       then '60'
			when delivery 		       then '70'
			when deliveredtologistic then '80'
			when completed           then '90'";
			
			$cases_srg .= "end as durum from infogratic_uploadfilelist where order_id2 = '".$sn."'";
			
			$cases = $readConnection->fetchAll($cases_srg); 
      
      
     
	
			$fileisnotgoodpoint = 10;
      $waitingforfile     = 20;
			$checkforfilepoint  = 30;
			$printed            = 40;
			$confection         = 50;
			$packaging          = 60;
			$delivery           = 70;
			$deliveredtologistic = 80;
			$completed           = 90;
	
			$points = [];
			foreach ($cases as $case){
				$points[] = $case["durum"];
			}
			$min_point = min($points);  
			
			if ($min_point > 0){
				
	
				$aktif_state_srg = "select state from sales_flat_order where increment_id = ".$sn;
				$aktif_state = $readConnection->fetchOne($aktif_state_srg);
				$aktif_state = explode("_",$aktif_state)[0];
				
				$yeni_state = "";
				if ($min_point == 10){
					$yeni_state = $aktif_state."_fileisnotgood";
				}
        if ($min_point == 20){
					$yeni_state = $aktif_state."_waitingforfile";
				}
        
				if ($min_point == 30){
					$yeni_state = $aktif_state."_checkforfile";
				}
				if ($min_point == 40){
					$yeni_state = $aktif_state."_fileprinted";
				}
				if ($min_point == 50){
					$yeni_state = $aktif_state."_confection";
				}
				if ($min_point == 60){
					$yeni_state = $aktif_state."_packaging";
				}
				if ($min_point == 70){
					$yeni_state = $aktif_state."_delivery";
				}
				if ($min_point == 80){
					$yeni_state = $aktif_state."_deliveredtologist";
				}
				if ($min_point == 90){
					$yeni_state = $aktif_state."_completed";
				}
		 
				$update_srg = "update sales_flat_order set status = :yeni_state where increment_id = :sn and status <> :yeni_state";
				$update_srg2 = "update sales_flat_order_grid set status = :yeni_state where increment_id = :sn and status <> :yeni_state";
				$binds = array(
							'yeni_state' => $yeni_state,
							'sn'		 => $sn
						);
				$writeConnection->query($update_srg,$binds);
				$writeConnection->query($update_srg2,$binds);		
			
			}
			
	
	
		}
	}


?>