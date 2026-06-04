<?php
class Doit0 {
  public $previous_date = "";
  public $returnValue = "";


    function get_pms_text($mysqli,$id)
    {
        $srg = "select * from infogratic_uploadfilelist where id = ".$id;
        $result = $this->fetchAll($mysqli,$srg);
        
        $out = "";
        if (count($result) > 0)
        {
            $result = $result[0];
            $pms_text_area  = trim($result["pms_textarea"]);
            $pms_case       = $result["pms_case"];
            
            if (strlen($pms_text_area) > 0)
            {
                if ($pms_case == "1")
                {
                    $out = "Software PMS : ".$pms_text_area;
                }
                if ($pms_case == "0")
                {
                    $out = "Hardware PMS : ".$pms_text_area;
                }
            }
        }
        return $out;
        
        
    }  
  
  function get_previous_date($order_delivery_time,$holidays) {
    $tatil_gun = ["Sun","Sat"];
    $tarih = "";
    for ($i = 1 ;$i < 20;$i++)
    {
        $date = new DateTime($order_delivery_time);
        // Subtract one day from the specified date
        $date->sub(new DateInterval('P'.$i.'D'));
        // Get the date before the specified date
        $day_before = $date->format('d-m-Y');
        $dayname = date('D', strtotime($day_before));
        if (!in_array($day_before,$holidays) && !in_array($dayname,$tatil_gun))
        {
          $order_delivery_time = $day_before;
          $tarih = date("d-m-Y", strtotime($order_delivery_time));
          
            $day_no = date("w", strtotime($tarih)); //0 sunday 1 monday 
            $day_number =  date("d", strtotime($tarih));
            $month_number = date("m", strtotime($tarih));
            $year_number  = date("Y", strtotime($tarih));
            
            $day_str = $this->get_day_str($day_no);
            
                
             $tarih = $day_str." ".$day_number."-".$month_number."-".$year_number;
           
          
          break;
        }
        
    }
    
    return $tarih;
  }
  
  function get_holidays($mysqli)
  {
    $holidays = $this->fetchOne($mysqli,"select content from cms_block where identifier like '%holiday%'","content");
    $holidays = str_replace("<p>","",$holidays);
    $holidays = str_replace("</p>","",$holidays);
    $holidays = explode(",",$holidays);
    return $holidays;
  }
  
  function get_shipping_type($mysqli,$order_id)
  {
      $tarihtipi_srg = "SELECT 
	case 
		when shipping_method = 'pickup_pickup' then  'Ophaaldatum' 
		when shipping_method = 'onbezorg_onbezorg' then  'Bezorgdatum'
		when shipping_method = 'onbezorgdstandard_onbezorgdstandard' then  'Bezorgdatum' 
		when shipping_method = 'customshipping_customshipping' then  'Verzenddatum' 
		
		
		END AS cargo_text
FROM sales_order WHERE increment_id = '".$order_id."'";

        
      

        $tarihtipi = $this->fetchOne($mysqli,$tarihtipi_srg);
        return $tarihtipi;
  }
  function get_shippingaddress_data($mysqli,$order_id)
  {
      $shipping_address_id = $this->fetchOne($mysqli,"select shipping_address_id from sales_order where increment_id = '".$order_id."'","shipping_address_id");
     $_shippingAddress_srg    =  "select * from sales_order_address where entity_id = ".$shipping_address_id;

     $_shippingAddress = $this->fetchAll($mysqli,$_shippingAddress_srg);
     

        
    $output = [];    


     if (count($_shippingAddress) > 0)
    {
        $_shippingAddress = $_shippingAddress[0];
        
        $output["company_name"]           = $_shippingAddress["company"];
        $output["customer_name"]          =  trim($_shippingAddress["firstname"]." ".$_shippingAddress["lastname"]);
        $output["street"]                 = $_shippingAddress["street"];
        $output["house_number"]  = $_shippingAddress["house_number"];
        $output["toevoeging"]    = $_shippingAddress["toevoeging"];
        
        $output["il"]             = $_shippingAddress["region"];
        $output["ilce"]           = $_shippingAddress["city"];
        $output["posta_kodu"]     = $_shippingAddress["postcode"];
        $output["telefon"]       = $_shippingAddress["telephone"];
        $output["ulke"]           = $_shippingAddress["country_id"];
        $output["email"]           = $_shippingAddress["email"];
    }
    return $output;
  }
function get_order_delivery_time($mysqli,$order_id)
{
    $grid_tarih = fetchOne($mysqli,"select delivery_time from sales_order_grid where increment_id = '".$order_id."'","delivery_time");
    $order_delivery_time = explode(" ",$grid_tarih)[0];
    return $order_delivery_time;
}

function get_order_created_time($mysqli,$order_id)
{
    $srg = "select created_at from sales_order_grid where increment_id = '".$order_id."'";
    
    
    
    $grid_tarih = fetchOne($mysqli,$srg,"created_at");
  
    //$order_delivery_time = explode(" ",$grid_tarih)[0];
    return $grid_tarih;
}

function get_bon_printed_time($mysqli,$id)
{
    $srg = "select print_time from infogratic_uploadfilelist where id = ".$id;
    $grid_tarih = fetchOne($mysqli,$srg,"print_time");
    return $grid_tarih;
}


function get_order_reference_no($mysqli,$order_id)
{
    $reference_no_srg = "select ref_no from sales_order_grid where increment_id = '".$order_id."'";
    $reference_no = $this->fetchOne($mysqli,$reference_no_srg);
    return $reference_no;
}

function get_delivery_type($mysqli,$increment_id)
{
    $delivery_type = $this->fetchOne($mysqli,"SELECT 
                                                  case
                                                  when shipping_method = 'customshipping_customshipping' then 'DHL'
                                                  when shipping_method = 'trans-mission' then 'DHL'
                                                  when shipping_method = 'transmission_transmission' then 'DHL'
                                                  when shipping_method = 'dhl2_dhl2' then 'DHL'
                                                  when shipping_method = 'dhlstandard_dhlstandard' then 'DHL'
                                                  when shipping_method = 'dhlparcel_DOOR' then 'DHL'
                                                  when shipping_method = 'onbezorgdstandard_onbezorgdstandard' then 'TTR Bezorgen'
                                                  
                                                  when shipping_method = 'onbezorg_onbezorg' then 'TTR Bezorgen'    
                                                  when shipping_method = 'flatrate_flatrate' then 'Pickup'
                                                  when shipping_method = 'pickup_pickup' then 'Pickup'
                                                  when shipping_method = 'pickupdeemern_pickupdeemern' then 'Pickup'
                                                  
                                                  end

                                                  shipping_method FROM sales_order where increment_id = '".$increment_id."'");
    return $delivery_type;                                              
}


function get_order_production_day($mysqli,$order_id)
{
    $order_production_day_srg = "select production_day from sales_order_grid where increment_id = '".$order_id."'";
    $order_production_day = $this->fetchOne($mysqli,$order_production_day_srg);
    return $order_production_day;
}

function get_snellermedia_order_id($mysqli,$order_id)
{
    $sn_increment_id_srg = "select child_store_id from sales_order_grid where increment_id = '".$order_id."'";
    $sn_increment_id = $this->fetchOne($mysqli,$sn_increment_id_srg);
    return $sn_increment_id;
}

function get_risk_text($mysqli,$order_id)
{
    $risk_count = (int)$this->fetchOne($mysqli,"SELECT COUNT(order_number) FROM infogratic_risknumber WHERE order_number = '".$order_id."' and active = 1");    
    $risk_code = ""; 
    if ($risk_count > 0){
        return  "&#174;".$siparis_id."&#174;"; 
    } 
}


function get_options_value($options,$val){
  $return_value = '';
  foreach ($options as $opt){
     $label = $opt["atr_def"];
     $value = $opt["atr_val"];
      
     if ($val == $label) {
        $return_value = $value;
     }
  }
  
  return $return_value;
}

function get_option_id($options,$opts,$accessories){
  $return_value = [];
  
  $opts_arr = explode(",",$opts);
  
  
  
  foreach ($options as $opt){
     $label = $opt["label"];
     $option_id = $opt["option_id"];
     if (in_array($label,$accessories)){
        //if (!in_array($option_id, $opts_arr))
       // {
           $return_value[] = $label;
        //}
     }
        
  }
  
  return $return_value;
}
  
  function fetchAll($mysqli,$srg)
{
    if (strlen($srg) > 0)
    {
        try {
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
       catch(Exception $e)
       {
    	//hata var ise burada yakalanır
        }
    }
   

}
  
  function get_acs_array($options,$opts,$accessories){
    $return_value = [];
  
    $opts_arr = explode(",",$opts);
  
    foreach ($options as $opt){
     $label = $opt["label"];
     $option_id = $opt["option_id"];
     $value =  $opt["value"];
     if (in_array($label,$accessories)){
        if (in_array($option_id, $opts_arr))
        {
           $return_value[$label] = $value;
        }
     }
        
  }
  return $return_value;
}


function get_day_str($day_no)
{
    $day_str = "";
            if ($day_no == 0)
            {
               $day_str = "Zondag";
            }
            if ($day_no == 1)
            {
               $day_str = "Maandag";
            }
            if ($day_no == 2)
            {
               $day_str = "Dinsdag";
            }
            if ($day_no == 3)
            {
               $day_str = "Woensdag";
            }
            if ($day_no == 4)
            {
               $day_str = "Donderdag";
            }
            if ($day_no == 5)
            {
               $day_str = "Vrijdag";
            }    
            if ($day_no == 6)
            {
               $day_str = "Zaterdag";
            }    
    return $day_str;
}


function get_date_by_text($delivery_date)
{
            $delivery_time = $delivery_date;
            $delivery_time = explode(" ",$delivery_time)[0];
            $day_no = date("w", strtotime($delivery_time)); //0 sunday 1 monday 
            $day_number =  date("d", strtotime($delivery_time));
            $month_number = date("m", strtotime($delivery_time));
            $year_number  = date("Y", strtotime($delivery_time));
            
            $day_str = $this->get_day_str($day_no);
            
                
             $delivery_date = $day_str." ".$day_number."-".$month_number."-".$year_number;
            return $delivery_date;
    }

    function get_product_file_thumbnail($mysqli,$item_id)
    {
        $quote_item_id_srg = "select quote_id FROM infogratic_uploadfilelist where id = ".$item_id;
        $quote_item_id = fetchOne($mysqli,$quote_item_id_srg);
        
        $product_sku_srg = "select sku from sales_order_item where quote_item_id = ".$quote_item_id;
        $product_sku = fetchOne($mysqli,$product_sku_srg);
        
        
        //$csvUrl = "https://docs.google.com/spreadsheets/d/e/2PACX-1vSkexo2_JZrOkp4kW07VOmxKc8mJWmq63aLs-zBjjqh_h7qt9jCcBqaIRQS7y19Y-Bz4a5IqzOqXGSt/pub?output=csv";
        $csvUrl = "https://fileapi.ttrepro.nl/bayraklar.csv";
        $csvData = file_get_contents($csvUrl);
        // Process the CSV data
        $rows = explode(PHP_EOL, $csvData);
        foreach ($rows as $row) 
        {
            $columns = str_getcsv($row);
            $sku                = trim($columns[0]);
            $file_link          = trim($columns[1]);
            $thumbnail_link     = trim($columns[2]);
    
            if ($sku == $product_sku)
            {
                $update_srg = "update infogratic_uploadfilelist 
                                        set file_link = '".$file_link."', 
                                            local_link = '".$file_link."',
                                            download_local_link = '".$file_link."',
                                            download_file_link = '".$file_link."',
                                            
                                            thumbnail_file_link = '".$thumbnail_link."',
                                            download_thumbnail_link = '".$thumbnail_link."',
                                            waitingforfile = 0,
                                            checkforfile = 1
                                            
                                
                                where quote_id = ".$quote_item_id;
                                
                                
                $update_srg = "update infogratic_uploadfilelist 
                                        set file_link = '".$file_link."', 
                                            local_link = '".$file_link."',
                                            
                                            thumbnail_file_link = '".$thumbnail_link."',
                                            download_thumbnail_link = '".$thumbnail_link."',
                                            waitingforfile = 0,
                                            checkforfile = 1
                                            
                                
                                where quote_id = ".$quote_item_id;                
                                
                file_put_contents("srg.txt",$update_srg.PHP_EOL,FILE_APPEND); 
                
                $mysqli->query($update_srg);
            }

        }
        
        
        
    }

    
  function fetchOne($mysqli,$srg)
  {
       $val = "";
        if ($result = $mysqli -> query($srg)) {
            while ($row = $result -> fetch_row()) {
                $val = $row[0];
                
            }
            $result -> free_result();
        }
        return $val ;
   }
  
  
}


?>