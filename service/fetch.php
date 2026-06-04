<?php
function get_email_table_last_id($mysqli)
{
    $srg = "select (auto_increment-1) as lastId
                            from information_schema.tables
                            where table_name = 'infogratic_emailsend'";
    return fetchOne($mysqli,$srg);
}

    function transmissionaddOpdracht ($client,$oLogin,$oOpdracht,$label_name) 
    {
        // addOpdracht geeft als respons het verzendlabel als pdf die hier ook meten wordt opgeslagen
        try {
            $res  = $client->addOpdracht($oLogin,$oOpdracht);
          
            $fp = fopen($label_name,'w');
            fwrite($fp,base64_decode($res->labels));
            fclose($fp);
          
            $tracking_number = $res->zendingnr;
            return $tracking_number;
          
          
          
            }
        catch (SoapFault $error) {
            $output["stat"] = "fail";
            $output["msg"] = $error->getMessage();
          
            return json_encode($output);
        }
    }
function get_price_group_name($id)
{
    $price_group_name = "";
    if ($id == 0)
    {
        $price_group_name   = "Not logged in";
    }
    if ($id == 1)
    {
        $price_group_name   = "New Customer";
    }
    if ($id == 2)
    {
        $price_group_name   = "Gold";
    }
    if ($id == 3)
    {
        $price_group_name   = "VIP Member";
    }                          
    if ($id == 4)
    {
        $price_group_name   = "Probo";
    }                           
    if ($id == 5)
    {
        $price_group_name   = "No Price List";
    }                          
    if ($id == 6)
    {
        $price_group_name   = "Price not set";
    }                          
    if ($id == 7)
    {
        $price_group_name   = "Ttrepro";
    }                           
    if ($id == 8)
    {
        $price_group_name   = "Snellermedia";
    }                            
                           
    return $price_group_name;
}
function add($txt1,$txt2,$mysqli)
{
    $insert_srg = "insert into kyt (txt1,txt2) values ('".$txt1."','".$txt2."')";
    $mysqli->query($insert_srg);
}
function exec_query($mysqli,$srg)
{
    
    
    $result = $mysqli->query($srg);
    if (!$result) {
     

       
       exit();
    }
}
     function get_client_ip() 
       {
              $ipaddress = '';
              if (getenv('HTTP_CLIENT_IP'))
                  $ipaddress = getenv('HTTP_CLIENT_IP');
              elseif(getenv('HTTP_X_FORWARDED_FOR'))
                  $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
              elseif(getenv('HTTP_X_FORWARDED'))
                  $ipaddress = getenv('HTTP_X_FORWARDED');
              else if(getenv('HTTP_FORWARDED_FOR'))
                  $ipaddress = getenv('HTTP_FORWARDED_FOR');
              else if(getenv('HTTP_FORWARDED'))
                  $ipaddress = getenv('HTTP_FORWARDED');
              else if(getenv('REMOTE_ADDR'))
                  $ipaddress = getenv('REMOTE_ADDR');
              else
                  $ipaddress = 'UNKNOWN';

              return $ipaddress;  
       }
       
  function get_spaces_settings($mysqli2,$store_id)
  {
        $srg = "select 
                    (select value from setting where attribute = 'access_key' and store_id = '".$store_id."') as access_key,
                    (select value from setting where attribute = 'secret_key' and store_id = '".$store_id."') as secret_key,
                    (select value from setting where attribute = 'my_space' and store_id = '".$store_id."') as my_space,
                    (select value from setting where attribute = 'space_location' and store_id = '".$store_id."') as space_location
                from setting where store_id = ".$store_id." limit 1";
        $result = fetchAll($mysqli2,$srg);
        return $result[0];
  }    
  function setfiles($quote_id,$mysqli){
      
    
      $srg = "select * from ttrepro_setfiles where quote_id = ".$quote_id;
      $result = fetchAll($mysqli,$srg);
    
      foreach ($result as $res)
      {
          $item_id        = $res["item_id"];
          $file_qty       = $res["file_qty"];
          $front_or_back  = $res["front_or_back"];
          if ($front_or_back == '0'){
            $front_or_back = 'Front';
          }
          if ($front_or_back == '1'){
            $front_or_back = 'Back';
          }
        
          $type_qty       = $res["type_qty"];  
          $double_side    = $res["double_side"];
        
        if ($file_qty > 0){
          $update_srg1 = "update infogratic_uploadfilelist set status = 1 where id = ".$item_id;
          $mysqli->query($update_srg1);
          
          $update_srg2 = "update infogratic_uploadfilelist set file_qty = '".$file_qty."' where id = ".$item_id;
          $mysqli->query($update_srg2);
          
          $update_srg3 = "update infogratic_uploadfilelist set front_or_back = '".$front_or_back."' where id = ".$item_id;
          $mysqli->query($update_srg3);
          
          $update_srg4 = "update infogratic_uploadfilelist set type_qty='".$type_qty."' where id = ".$item_id;
          $mysqli->query($update_srg4);
          
          $update_srg5 = "update infogratic_uploadfilelist set double_side = '".$double_side."' where id = ".$item_id;
          $mysqli->query($update_srg5);
          
          
        }

      }
    
    
  }
  function translate_pp2($str,$translation)
  {
        $snc = "";
        foreach ($translation as $trans){
            $input_str = $trans["input_str"];
            $output_str = $trans["output_str"];
            if ($input_str == $str){
                $snc =  $output_str;
            }
        }
        if ($snc == ''){
            $snc =  $str;
        }
        else{
            $snc = str_replace('"',"'",$snc);
            
        }
        return $snc;
    } 
	function add_to_chat($mysqli,$title,$alttext,$desc,$words)
	{
	    $srg = "select file_name from infogratic_uploadfilelist 
                where nocreditlimit = 0 and pendingpayment = 0 and customerdidntupload =0 and wewilldesign = 0 and waitingforfile = 0 
                      and fileisnotgood = 0 and checkforfile = 0 and printed = 0 and confection = 0 and packaging = 0 and delivery = 0 
                      and deliveredtologistic = 0 and completed = 0 and cancel = 0 and `return` = 0 and file_name like '%.jpg'";
        $result = fetchCol($mysqli,$srg);
        $srg = "SELECT konuskan_id FROM ttrepro_chatroles";
        $chat_roles = fetchCol($mysqli,$srg,"konuskan_id");  
          
        foreach ($result as $res)
        {
            $res = str_replace(".jpg","",$res);
          
            foreach ($chat_roles as $chat_role1)
                {
                $aktif_kul =  $chat_role1;
                     
                    foreach ($chat_roles as $chat_role2)
                    {
                        $aktif_kul2 =  $chat_role2;
                        if ($aktif_kul !== $aktif_kul2)
                        {
                        $srgg = "SELECT COUNT(pr_id) FROM ttrepro_chat  WHERE pr_id = '".$res."' and  konusan_id = ".$aktif_kul." AND alan_id = ".$aktif_kul2;
                        $cnt = (int)fetchOne($mysqli,$srgg);
                            if ($cnt == 0)
                            {
                            $insert_srg = "insert into ttrepro_chat (pr_id,konusan_id,alan_id,msg,trh,`read`) values 
                                             ('".$res."',".$aktif_kul.",".$aktif_kul2.",'',ADDTIME(now(), '06:00:00'),0)";
                                  
                            $arr = [];
                            }

                        }
                    }
                }
        }    
			$update_1 = "update core_config_data set value = '".$title."' where path = 'design/head/default_title'";
            $mysqli->query($update_1);
            
            
			$update_2 = "update core_config_data set value = '".$alttext."' where path = 'design/header/logo_alt'";
            $mysqli->query($update_2);
            
			$update_3 = "update core_config_data set value = '".$desc."' where path = 'design/head/default_description'";
            $mysqli->query($update_3);
            
			$update_4 = "update core_config_data set value = '".$words."' where path = 'design/head/default_keywords'";
            $writeConnection->query($update_4);
            
            $arr["status"] = "ok";
            return $arr;
	}
	
	
	function get_images($mysqli,$entity_id){
		$srg  = "SELECT t1.value,t1.value_id,ifnull((SELECT label FROM catalog_product_entity_media_gallery_value WHERE value_id = t1.value_id AND store_id = 0),'') AS label FROM catalog_product_entity_media_gallery AS t1 WHERE entity_id = ".$entity_id;
		return  fetchAll($mysqli,$srg);
	}
	
    function get_shippingaddress($mysqli,$order_id)
    {
        $shipping_address_id_srg    = "SELECT shipping_address_id FROM sales_flat_order WHERE entity_id = '".$order_id."'";
        $shipping_address_id        = fetchOne($mysqli,$shipping_address_id_srg);

        $shipping_address_srg       = "SELECT * FROM sales_flat_order_address WHERE entity_id = ".$shipping_address_id;
        $shipping_address           = fetchAll($mysqli,$shipping_address_srg);

        $shipping_address           = $shipping_address[0];
        return $shipping_address;
    }
    function get_billingaddress($mysqli,$order_id)
    {
            $billing_address_id_srg = "SELECT billing_address_id FROM sales_flat_order WHERE entity_id = '".$order_id."'";
            $billing_address_id = fetchOne($mysqli,$billing_address_id_srg);
            
            $billing_address_srg = "SELECT * FROM sales_flat_order_address WHERE entity_id = '".$billing_address_id."'";
            $billing_address = fetchAll($mysqli,$billing_address_srg);
            $billingAddress = $billing_address[0];
        return $billingAddress;    
    }
    function get_order_id($mysqli,$res_inc)
    {
        $order_id_srg = "select entity_id from sales_flat_order where increment_id = '".$res_inc."'";
        $order_id = fetchOne($mysqli,$order_id_srg);
        return $order_id;    
           
    }
    function get_order($mysqli,$order_id)
    {
            $order_srg = "select * from sales_flat_order where entity_id = '".$order_id."'";
            $order = fetchAll($mysqli,$order_srg);
            $order = $order[0];
            
        return $order;    
    }
    function updateddelivered($mysqli){
        $srg = "select *  from (select parent_id, (select increment_id from sales_flat_order  where entity_id = t1.parent_id) as increment_id from  sales_flat_order_status_history as t1 where entity_name = 'shipment') as t2 where increment_id in (select order_id2 from infogratic_uploadfilelist where delivery = 1)";
        
        $result = fetchAll($mysqli,$srg);
        foreach ($result as $res){
            $entity_id = $res["parent_id"];
            $increment_id = $res["increment_id"];
            $yeni_state = "processing_deliveredtologist";
		    $sql =  "update sales_flat_order set status = :yeni_state where entity_id = ".$entity_id." and status <> ".$yeni_state;
			$sql2 = "update sales_flat_order_grid set status = :yeni_state  where entity_id = ".$entity_id." and status <> ".$yeni_state;
					
			$mysqli->query($sql);
		    $mysqli->query($sql2);
                    
			$sql3 = "update infogratic_uploadfilelist set 	customerdidntupload = 0, 
																	wewilldesign 		= 0,
																	waitingforfile  	= 0,
																	fileisnotgood   	= 0,
																	checkforfile    	= 0,
																	printed         	= 0,
																	confection      	= 0,
																	packaging       	= 0,
																	delivery        	= 0,
																	deliveredtologistic = 1,
																	completed           = 0	
									
					where order_id2 = '".$increment_id."' and delivery = 1";
			
            $mysqli->query($sql3);
        }
    }

function convert_tar_1($tar)
  {
      $newDate = date("Y/m/d h:i:sa", strtotime($tar));
      return $newDate;
  }
function convert_tar_2($tar)
  {
      if (!is_null($tar))
      {
          $newDate = date("Y/m/d", strtotime($tar));
        return $newDate;
      }
      else{
        return '';
      }
      
  }
 function convert_tar_3($tar)
  {
      $bol = explode(' ',$tar);
      $day =  trim($bol[0]);
      $tarih =  trim($bol[1]); 
        
        $newDate = date("Y/m/d", strtotime($tarih))." ".$day;
      return $newDate;
  }
	 function get_option_value_from_options($serializetext,$option){
		$unserializetext = unserialize($serializetext)["options"];
    	$out = "";	
			foreach ($unserializetext as $opt) {
				if ($opt["label"] == $option){
					$out = $opt["value"];
				}
			}

			if ($out == '' && $option == 'Breedte')
			{
				foreach ($unserializetext as $opt) 
				{
					if ($opt["label"] == 'Formaat'){
								$value1 = $opt["value"];
                  
                        if (strpos($value1,"("))
                        {
                            preg_match('#\((.*?)\)#', $value1, $match);
                            $value1 = $match[1];
                        }
                  
                        $out = explode("x",$value1)[0];
						$out = str_replace("cm", "", $out);

					}
				}
			}
			if ($out == '' && $option == 'Hoogte')
			{
				foreach ($unserializetext as $opt) 
				{
					if ($opt["label"] == 'Formaat')
					{
						$value2 = $opt["value"];
                        if (strpos($value2,"("))
                        {
                            preg_match('#\((.*?)\)#', $value2, $match);
                            $value2 = $match[1];
                        }  
                        $out = explode("x",$value2)[1];
						$out = str_replace("cm", "", $out);
				    }
				}
			}
				return $out;
		

	}
	function set_steps($mysqli){
		$srg = "select distinct(order_id2) as distinct_order_id from (select *, (waitingforfile + fileisnotgood + checkforfile +  printed + confection + packaging + delivery + deliveredtologistic + completed)  as total  from infogratic_uploadfilelist ) as t1 where t1.total > 0 and completed = 0";
		$snc = fetchCol($mysqli,$srg,"distinct_order_id"); 
		
		foreach ($snc as $sn){
			$cases_srg = "select quote_id,case 
			when fileisnotgood       then '10'
            when waitingforfile      then '20'
  		    when checkforfile        then '30'
			when printed             then '40'
			when confection          then '50'
			when packaging 		     then '60'
			when delivery 		     then '70'
			when deliveredtologistic then '80'
			when completed           then '90'";
			
			$cases_srg .= "end as durum from infogratic_uploadfilelist where order_id2 = '".$sn."'";
			
			$cases = fetchAll($mysqli,$cases_srg); 
      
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
				$aktif_state = fetchOne($mysqli,$aktif_state_srg);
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
		 
				$update_srg = "update sales_flat_order set status = :yeni_state where increment_id = '".$sn."' and status '".$yeni_state."'";
				$update_srg2 = "update sales_flat_order_grid set status = :yeni_state where increment_id = '".$sn."' and status <> '".$yeni_state."'";
				$mysqli->query($update_srg);
				$mysqli->query($update_srg2);		
			}
		}
	}

function create_pakbona($increment_id,$domain)
{
    $link = "https://apittrepro.ttrepro.nl/code/create_packbona/index.php";
    $post_data = "inc=".$increment_id."&domain=".$domain;
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $server_output = curl_exec($ch);

    curl_close ($ch);
}
function add_email_que($link,$post_data)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $server_output = curl_exec($ch);

    curl_close ($ch);
}
function post_data($link,$post_data)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $server_output = curl_exec($ch);

    curl_close ($ch);

    return $server_output;
}
function get_delivery_time ($increment_id,$mysqli){
    return fetchOne($mysqli,"SELECT delivery_time FROM sales_flat_order_grid WHERE increment_id = '".$increment_id."'");
  }
function is_ready($mysqli,$fname){
    return  (int)fetchOne($mysqli,"SELECT COUNT(id) FROM infogratic_uploadfilelist WHERE fname = '".$fname."' AND packaging = 1");

}


function fetchAll($mysqli,$srg)
{
    $result =  $mysqli -> query($srg);
    $arr = array();
    if ($result)
    {
        while($message = $result->fetch_assoc()){
            $arr[] = $message;
        }
    }
    return $arr;
}

function fetchCol($mysqli,$srg,$str)
{
    $arr = fetchAll($mysqli,$srg);

    $arr1 = [];
    foreach ($arr as $ar)
    {
        $arr1[] = $ar[$str];
    }

    return $arr1;
}

function fetchOne($mysqli,$srg)
{
    $snc = "";
    if ($result = $mysqli -> query($srg)) {
        while ($row = $result -> fetch_row()) {
            $snc =  $row[0];
        }
        $result -> free_result();
    }
    return $snc;
}
    function translate_pp($str,$translation){
        $snc = "";
        foreach ($translation as $trans){
            $input_str = $trans["input_str"];
            $output_str = $trans["output_str"];
            if ($input_str == $str){
                $snc =  $output_str;
            }
        }
        if ($snc == ''){
            return $str;
        }
        else{
            $snc = str_replace('"',"'",$snc);
            return $snc;
        }
    }
?>