<?php
require_once  '../vendor/autoload.php';
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


function get_options_value($options,$val){
  $return_value = '';
  foreach ($options as $opt){
     $label = $opt["label"];
     $value = $opt["value"];
      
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

function get_acs_spandoekframe_array($options,$opts,$accessories){
    $return_value = [];
  
    $opts_arr = explode(",",$opts);
  
    foreach ($options as $opt){
     $label = $opt["label"];
     $option_id = $opt["option_id"];
     $value =  $opt["value"];
     if (in_array($label,$accessories)){
       // if (in_array($option_id, $opts_arr))
        //{
           $return_value[$label] = $value;
       // }
     }
        
  }
  return $return_value;
}

function get_dhl_delivery_date($date,$readConnection)
{

    $holidays_srg  = "select content from cms_block where identifier = 'holiday2'";
    $holidays_txt  = $readConnection->fetchOne($holidays_srg);

    $holidays_arr = explode(",",$holidays_txt);

    $tar = explode(" ",$date)[1];

    $a = -1;


    $day_before = date( 'd-m-Y', strtotime( $tar . ' '.$a.' day'));

    Mage::log($day_before,null,"onceki_tarih.txt");

    $day_before_d = date( 'd', strtotime( $tar . ' '.$a.' day'));
    $day_before_m = date( 'm', strtotime( $tar . ' '.$a.' day'));
    $top = $day_before_d."/".$day_before_m;

    if (in_array($top,$holidays_arr))
    {
        $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

        Mage::log($day_before,null,"onceki_tarih.txt");

        $bol = explode("-",$day_before);
        $day_before_d = $bol[0];
        $day_before_m = $bol[1];

        $top = $day_before_d."/".$day_before_m;

        if (in_array($top,$holidays_arr))
        {
            $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

            $bol = explode("-",$day_before);
            $day_before_d = $bol[0];
            $day_before_m = $bol[1];

            $top = $day_before_d."/".$day_before_m;

            if (in_array($top,$holidays_arr))
            {
                $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

                $bol = explode("-",$day_before);
                $day_before_d = $bol[0];
                $day_before_m = $bol[1];

                $top = $day_before_d."/".$day_before_m;

                if (in_array($top,$holidays_arr))
                {
                    $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

                    $bol = explode("-",$day_before);
                    $day_before_d = $bol[0];
                    $day_before_m = $bol[1];

                    $top = $day_before_d."/".$day_before_m;

                    if (in_array($top,$holidays_arr))
                    {
                        $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

                        $bol = explode("-",$day_before);
                        $day_before_d = $bol[0];
                        $day_before_m = $bol[1];

                        $top = $day_before_d."/".$day_before_m;

                        if (in_array($top,$holidays_arr))
                        {
                            $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

                            $bol = explode("-",$day_before);
                            $day_before_d = $bol[0];
                            $day_before_m = $bol[1];

                            $top = $day_before_d."/".$day_before_m;

                            if (in_array($top,$holidays_arr))
                            {
                                $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

                                $bol = explode("-",$day_before);
                                $day_before_d = $bol[0];
                                $day_before_m = $bol[1];

                                $top = $day_before_d."/".$day_before_m;

                                if (in_array($top,$holidays_arr))
                                {
                                    $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

                                    $bol = explode("-",$day_before);
                                    $day_before_d = $bol[0];
                                    $day_before_m = $bol[1];

                                    $top = $day_before_d."/".$day_before_m;

                                    if (in_array($top,$holidays_arr))
                                    {
                                        $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

                                        $bol = explode("-",$day_before);
                                        $day_before_d = $bol[0];
                                        $day_before_m = $bol[1];

                                        $top = $day_before_d."/".$day_before_m;

                                        if (in_array($top,$holidays_arr))
                                        {
                                            $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));

                                            $bol = explode("-",$day_before);
                                            $day_before_d = $bol[0];
                                            $day_before_m = $bol[1];

                                            $top = $day_before_d."/".$day_before_m;
                                        } 
                                    } 

                                } 
                            } 
                        } 
                    } 
                } 
            } 
        }    

    }




    Mage::log($day_before,null,"onceki_tarih.txt");

    $timestamp = strtotime($day_before);
    $day = (int)date('w', $timestamp);

    Mage::log($day,null,"onceki_tarih.txt");
    
    if ($day == 0){
        $onceki = $a - 1;
      $day_before = date( 'd-m-Y', strtotime( $day_before . ' -2 day'));
    }
    if ($day == 6){
      $day_before = date( 'd-m-Y', strtotime( $day_before . ' -1 day'));
    }
  
  
    $timestamp = strtotime($day_before);
    $day = (int)date('w', $timestamp);
  
    $day_str = "";
    if ($day == 1){
        $day_str = "Maandag";
    }
    if ($day == 2){
        $day_str = "Dinsdag";
    }
    if ($day == 3){
        $day_str = "Woensdag";
    }
    if ($day == 4){
        $day_str = "Donderdag";
    }  
    if ($day == 5){
        $day_str = "Vrijdag";
    }
  
    $output_str = $day_str." ".$day_before;

  
    
    return $output_str;
 
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$id =  $_POST["id"];
//$id = 23759;
//$increment_id = "2022006356";



$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$thumbnails = $readConnection->fetchCol("SELECT download_thumbnail_link FROM infogratic_uploadfilelist WHERE id = '".$id."' AND length(download_thumbnail_link) > 5");

foreach ($thumbnails as $thumbnail){
    $short_thumbnail =  explode("/",$thumbnail)[count(explode("/",$thumbnail) ) - 1];
    exec('wget -O thumbnail/'.$short_thumbnail .' '.$thumbnail);
}



$increment_id_srg = "select order_id2 from infogratic_uploadfilelist where id = ".$id;
$increment_id = $readConnection->fetchOne($increment_id_srg);

$order_delivery_date_srg = "select delivery_time from sales_flat_order_grid where increment_id = '".$increment_id."';";
$order_delivery_date = $readConnection->fetchOne($order_delivery_date_srg);

$order_production_day_srg = "select production_day from sales_flat_order_grid where increment_id = '".$increment_id."';";
$order_production_day = $readConnection->fetchOne($order_production_day_srg);



$file_srg = "select * from infogratic_uploadfilelist where order_id2 = '".$increment_id ."' and fname = '0'";
$file_result = $readConnection->fetchAll($file_srg);
if (count($file_result) > 0)
{
    $a = 1;
    foreach($file_result as $file_res)
    {
        $ff_id = $file_res["id"];
        $fnameeee = $increment_id."_".$a."_____".count($file_result);
        $update_srg = "update infogratic_uploadfilelist set fname = '".$fnameeee."' where id = ".$ff_id;
        $writeConnection->query($update_srg);
        $a++;
    }
}

$file_srgg = "select * from infogratic_uploadfilelist where order_id2 = '".$increment_id ."' and file_qty = '0'";
$file_resultt = $readConnection->fetchAll($file_srgg);

if (count($file_resultt) > 0)
{
    foreach($file_resultt as $file_rest)
    {
        $ff_id          = $file_rest["id"];
        $ff_quote_id    = $file_rest["quote_id"];

        $ff_qty_srg = "select qty_ordered from sales_flat_order_item  where quote_item_id = ".$ff_quote_id;
        $ff_qty = (int)$readConnection->fetchOne($ff_qty_srg);

        $update_srg = "update infogratic_uploadfilelist set file_qty = '".$ff_qty."' where id = ".$ff_id;
        //echo $update_srg;
        $writeConnection->query($update_srg);

    }
}




//echo $increment_id;

$order = Mage::getModel('sales/order')->loadByIncrementId($increment_id);
$billingAddress = $order->getBillingAddress();

$billling_postcode = $billingAddress->getPostcode();
$billling_city = $billingAddress->getCity();
$billling_country_id = $billingAddress->getCountryId();

$customer_details_company = $billingAddress->getCompany();
$customer_details_name = $billingAddress->getName();
$customer_details_street = trim($billingAddress->getStreet()[0]." ".$billingAddress->getStreet()[1]);
$customer_details_postcode = $billling_postcode." ".$billling_city." ".$billling_country_id;
$customer_details_phone = $billingAddress->getTelephone();
$customer_details_email = $billingAddress->getEmail();




$delivery_type = $readConnection->fetchOne("SELECT 
                                                  case 
                                                  when shipping_method = 'trans-mission' then 'DHL'
                                                  when shipping_method = 'transmission_transmission' then 'DHL'
                                                  when shipping_method = 'dhl2_dhl2' then 'DHL'
                                                  when shipping_method = 'dhlstandard_dhlstandard' then 'DHL'
                                                  when shipping_method = 'dhlparcel_DOOR' then 'DHL'
                                                  when shipping_method = 'onbezorgdstandard_onbezorgdstandard' then 'onbezorgd'

                                                  when shipping_method = 'flatrate_flatrate' then 'Pickup'
                                                  when shipping_method = 'pickup' then 'Pickup'
                                                  when shipping_method = 'pickupdeemern_pickupdeemern' then 'Pickup'
                                                  
                                                  end

                                                  shipping_method FROM sales_flat_order where increment_id = '".$increment_id."'");


$shippingAddress = $order->getShippingAddress();

$shipping_postcode = $shippingAddress->getPostcode();
$shipping_city = $shippingAddress->getCity();
$shipping_country_id = $shippingAddress->getCountryId();



$delivery_details_company   = $shippingAddress->getCompany();
$delivery_details_name      = $shippingAddress->getName();
$delivery_details_street    = trim($shippingAddress->getStreet()[0]." ".$shippingAddress->getStreet()[1]);
$delivery_details_postcode  = $shipping_postcode." ".$shipping_city." ".$shipping_country_id;
$delivery_details_phone     = $shippingAddress->getTelephone();
$delivery_details_email = $shippingAddress->getEmail();




$ref_no = $readConnection->fetchOne("SELECT ref_no FROM sales_flat_order_grid WHERE increment_id = '".$increment_id."'");

$result = $readConnection->fetchAll("SELECT t1.fname,t1.id FROM infogratic_uploadfilelist AS t1 WHERE t1.id = '".$id."'");

$customer_note = $readConnection->fetchOne("SELECT customer_note FROM sales_flat_order WHERE increment_id = '".$increment_id."'");
//var_dump($result);



$ids = [];
foreach ($result as $res)
{
    $fname = $res["fname"];
    $id = $res["id"];

    //echo $fname;
    //echo "<br>";
//echo $id;   
//echo "<br>"; 
    
  
    if (strpos($fname,"-"))
    {
        //echo "var";

      $bol1 = explode("-",$fname)[0];
      $bol1 = (int)explode("_",$bol1)[1];
      //echo $bol1;
      if ($bol1 > 0){
         $ids[] = $id;
      }
      
      
    }  
    else
    {
         //echo "yok";
      $ids[] = $id;
    }
}

//echo "0<br>";
//var_dump($ids);
//echo "1<br>";

Mage::log($ids,null,"ids.txt");

$mpdf = new \Mpdf\Mpdf();

$x = 0;
foreach ($ids as $idd){

$option_varmi;
  $idd_file_qty;
  
  $html = "";
   $srg = "SELECT t1.quote_id,t1.download_thumbnail_link,t1.fname,t1.file_qty,t2.product_options,t2.name,t1.uzanti1,t2.product_id
            ,CONCAT('ttr',t2.quote_item_id) AS refstr

             FROM infogratic_uploadfilelist AS t1 

                          LEFT JOIN sales_flat_order_item AS t2
                          ON t2.quote_item_id = t1.quote_id
              
              
          WHERE t1.id = ".$idd;


  
    $result2 = $readConnection->fetchAll($srg);
    if (count($result2) > 0){
        $res2 = $result2[0];
        $idd_fname = $res2["fname"];
        $idd_file_qty = (int)$res2["file_qty"];
      
        if ($idd_file_qty == 0)
        {
            $idd_quote_id = $res2["quote_id"];
            
          $srg = "SELECT qty_ordered FROM sales_flat_order_item where quote_item_id = ".$idd_quote_id;
          $idd_file_qty = (int)$readConnection->fetchOne($srg);
        }
      
      
        $idd_product_options = unserialize($res2["product_options"])["options"];
        
        
      

      
        $idd_productname = $res2["name"];
        $idd_refno       = $res2["refstr"];
        $idd_uzanti1     = $res2["uzanti1"];
        $idd_thumbnail = $res2["download_thumbnail_link"];
        $idd_product_id  = $res2["product_id"];
        
      //var_dump($idd_product_options);
      
        $material = get_options_value($idd_product_options,"Materiaal");
        if (strlen($material) == 0)
        {
            $material = $idd_productname;
        }
        
        $width = get_options_value($idd_product_options,"Breedte");
        $height = get_options_value($idd_product_options,"Hoogte");
        $length = get_options_value($idd_product_options,"Lengte");
        $formaat = get_options_value($idd_product_options,"Formaat");
        $production_day = get_options_value($idd_product_options,"Productiedagen");

        if (strlen($production_day) == 0)
        {
            $production_day = $order_production_day;
        }

        if ($production_day == "0")
        {
            $production_day = "sameday";
        }

        $delivery_date = get_options_value($idd_product_options,"leverdatum");
      

        if (strlen($delivery_date) == 0)
        {
          

            $delivery_time = $order_delivery_date;
            $delivery_time = explode(" ",$delivery_time)[0];
            $day_no = date("w", strtotime($delivery_time)); //0 sunday 1 monday 
            $day_number =  date("d", strtotime($delivery_time));
            $month_number = date("m", strtotime($delivery_time));
            $year_number  = date("Y", strtotime($delivery_time));
            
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
                
             $delivery_date = $day_str." ".$day_number."-".$month_number."-".$year_number; 

        }
  




        if ($delivery_type == 'DHL'){
          $delivery_date = get_dhl_delivery_date($delivery_date,$readConnection);
        }
      
      
        $Options       = get_options_value($idd_product_options,"Options");
      
      
      
        $yasakli = ["leverdatum","Productiedagen","Aantal orgineel","Formaat","Breedte","Hoogte"];
        $accessories = $readConnection->fetchCol("SELECT t2.title FROM catalog_product_option AS t1 
                                            LEFT JOIN catalog_product_option_title AS t2
                                            ON t1.option_id = t2.option_id
                                            WHERE t1.product_id = ".$idd_product_id." AND t1.sort_order >= 1000 && t1.sort_order <= 1050");
        $acs_array = [];
      
         $product = Mage::getModel('catalog/product')->load($idd_product_id); 
         $productType = $product->getAttributeText("product_type");
      
      

        if (strlen($Options) == 0)
        {
            $option_varmi = "yok";
       // echo "option_yok<br>";    
          
            //if ($productType !== 'spandoekframe')
            //{
                $yasakli = array_merge($accessories, $yasakli);
            //}
            

          
        }
      else
        {
            $option_varmi = "var";
        //echo "option_var<br>";     
            $yasakli2 = get_option_id($idd_product_options,$Options,$accessories);
            $yasakli = array_merge($yasakli2, $yasakli);
        
            $acs_s =  get_acs_array($idd_product_options,$Options,$accessories);
        }
      
         if ($productType == 'spandoekframe')
         {
            $acs_s = get_acs_spandoekframe_array($idd_product_options,$Options,$accessories);
         }

        $product_arr = [];

      
      
      
        foreach ($idd_product_options as $idd_opt)
        {
            $a_label = $idd_opt["label"];
            $a_value = $idd_opt["value"];
          
          
            
            if (!in_array($a_label,$yasakli)){
                $product_arr[$a_label] = $a_value;
            }
        }
      
    
        
        
      
      
      
        $product_1_str = "";
        $product_2_str = "";
      
        $x = 0;
      
      foreach ($product_arr as $key => $value){
       
        
        
        if ($x >= 0 && $x < 10)
        {
            $name = trim($key);
            $val = trim($value);
            
          // terzinin rahat gorebilmesi icin revize edildi
            $name2= strtolower($name);
            if ($name2 == 'beachepole')
            {
                $product_1_str .= "<b style='font-size:20px;color:red'>".$name." : ".$val."</b><br>";
            }
            else if ($name2 == 'afwerking zijde')
            {
                $product_1_str .= "<b style='font-size:20px;color:red'>".$name." : ".$val."</b><br>";
            }
            else if ($name2 == "tunnel")
            {
                if ($val !== "0")
                {
                    $product_1_str .= "<a>".$name." : ".$val."</a><br>";
                }
                
            }  
            else if ($name2 !== "options")
            {
                $product_1_str .= "<a>".$name." : ".$val."</a><br>";
            } 
 
          
            
        }
        if ($x >= 10 && $x < 20)
        {
            $name = trim($key);
            $val = trim($value);
            $product_2_str .= "<a>".$name." : ".$val."</a><br>";
            
            $name2= strtolower($name); 
          if ($name2 == 'beachepole')
            {
                $product_2_str .= "<b style='font-size:20px;color:red'>".$name." : ".$val."</b><br>";
            }
            else if ($name == 'afwerking zijde')
            {
                $product_2_str .= "<b style='font-size:20px;color:red'>".$name." : ".$val."</b><br>";
            }
            else
            {
              if ($name2 == "tunnel" && $val !== "0")
                {
                    $product_2_str .= "<a>".$name." : ".$val."</a><br>";
                }
                else if ($name2 !== "Options")
                {
                    $product_2_str .= "<a>".$name." : ".$val."</a><br>";
                }
                else
                {
                    $product_2_str .= "<a>".$name." : ".$val."</a><br>";
                }
            }
          
          
        }
        $x++;
      }
      
      

      

      
      $acs_1_str = "";
      $acs_2_str = "";
      $acs_3_str = "";
      
              $y = 0;
      if ($option_varmi == "var")
      {
                foreach ($acs_s as $key => $value){
        if ($y >= 0 && $y < 6)
        {
            $name = trim($key);
            $val = $value;
            
            $valx = $idd_file_qty * $val;
            
            if ($name == 'Lengte')
            {
                $acs_1_str .= "<a>".$name." : ".$val."</a><br>";
            }
            else
            {
                $acs_1_str .= "<a>".$name." : ".$valx."</a><br>";
            }           
            
        
        
        
        }
        if ($y >= 6 && $y < 11)
        {
            $name = $key;
            $val = $value;
            $valx = $idd_file_qty * $val;
            
            if ($name == 'Lengte')
            {
                $acs_2_str .= "<a>".$name." : ".$val."</a><br>";
            }
            else
            {
                $acs_2_str .= "<a>".$name." : ".$valx."</a><br>";
            }
            
            
            
        }
        if ($y >= 11 && $y < 16)
        {
            $name = $key;
            $val = $value;
            $valx = $idd_file_qty * $val;

            
            if ($name == 'Lengte')
            {
                $acs_3_str .= "<a>".$name." : ".$val."</a><br>";
            }
            else
            {
                $acs_3_str .= "<a>".$name." : ".$valx."</a><br>";
            }
            
            
        }
        $y++;
      }
      }

      
      

        
      
      
        $length_str = "";
        if (strlen($width) == 0)
        {
            if (strlen($formaat) > 0)
            {
                $length_str = "<a style='margin-left:20px'>Formaat : ".$formaat."</a><br>";
            }
            
        }
        else
        {
           $length_str = "<a style='margin-left:20px'>Width : ".$width."</a><br>
                          <a style='margin-left:20px'>Height : ".$height."</a><br>";
        }
      
      $order_note_str = $customer_note;
      
              $product_name1_str = "<div  style='margin-left:10px;margin-top:10px'>
                                      ".$product_1_str."
                                    </div>";
              $product_name2_str = "<div  style='margin-left:10px;margin-top:10px'>
                                      ".$product_2_str."
                                    </div>";
      
      
        if (strpos($idd_fname,"-") == false){
            //html bas
              $reference_no   = $ref_no;
           
              $file_name      = $idd_fname.".".$idd_uzanti1;

              $width_str = "<div style='margin-left:10px;margin-top:10px'>
                            ".$length_str."
                            <a style='margin-left:20px'>Material : ".$material."</a><br>
                            <a style='margin-left:20px'>Quantity : ".$idd_file_qty."</a></div>";

              //$order_note_str = "";

              $product_name = $idd_productname;

          
          


          


                 $product_reference = $idd_refno;
          
                  $image_str2_srg = "SELECT download_thumbnail_link FROM infogratic_uploadfilelist WHERE id = ".$idd." AND LENGTH(download_thumbnail_link) > 5";
     
             
          
                 $image_str2 = $readConnection->fetchCol($image_str2_srg);
              
                
          
          
                  $image_count = count($image_str2);
            
                  $image_txt = "";
                  foreach ($image_str2 as $imge)
                  {
                      $imge = "thumbnail/".explode("/",$imge)[count(explode("/",$imge)) - 1];
                     
                    
                      $image_txt = "<img src='".$imge."' style='max-width:".(int)(700 / $image_count)."px;max-height:150px;float:left' />";
                  }


        
 //$mpdf->SetHTMLHeader('<div style="width:100%;height:30px;"><center style="font-size:25px;margin-left:150px;font-weight:bold">'.$idd_fname.'</center></div>');

 $html .= '<div style="width:100%;height:30px;"><center style="font-size:25px;margin-left:150px;font-weight:bold">'.$idd_fname.'</center></div>';

 $html .= '<div style="width:100%;height:20px;padding-top:0px">
                          <div style="width:33%;text-align:center;float:left;"><b style="font-size:20px">Customer Details</b></div>
                          <div style="width:33%;text-align:center;float:left;"><b style="font-size:25px;color:white">.</b></div>
                          <div style="width:33%;text-align:center;float:left"><b style="font-size:20px">Delivery Details</b></div>
                      </div>';

            //$html = "<div style='position:absolute;margin-top:-25px;left:300px;clear:both'><b style='font-size:25px'>".$idd_fname."</b></div>";

            $html .= "";

            $html .= "<div style='width:33.5%;height:120px;border:1px solid black;border-radius:10px;float:left;font-size:12px;line-height:20px;text-align:center;'>
                          <center>".$customer_details_company."</center>
                          <center>".$customer_details_name."</center>
                          <center>".$customer_details_street."</center>
                          <center>".$customer_details_postcode."</center>
                          <center>".$customer_details_phone."</center>

                          <center>".$customer_details_email."</center>

                      </div>";
            $html .= "<div style='width:30%;height:120px;border:1px solid black;border-radius:10px;float:left;margin-left:1%;text-align:center'>
                      <br>  
                      <center><b style='font-size:23px'>".$delivery_type."</b></center>
                      <br>
                      <center><b style='font-size:15px'>".$delivery_date."</b></center>

          </div>";
            $html .= "<div style='width:33.5%;height:120px;border:1px solid black;border-radius:10px;float:left;margin-left:1%;text-align:center;font-size:12px;line-height:20px;'>
                          <center>".$delivery_details_company."</center>
                          <center>".$delivery_details_name."</center>

                          <center>".$delivery_details_street."</center>
                          <center>".$delivery_details_postcode."</center>
                          <center>".$delivery_details_phone."</center>

                          <center>".$delivery_details_email."</center>



                      </div>";




          $html .= "<div style='width:100%;height:40px;border:1px solid black;border-radius:10px;margin-top:10px'>

                      <div style='width:100%;float:left;line-height:33px;font-size:12px;margin-left:10px'>Reference No: ".$reference_no."</div>
                      <div style='width:100%;float:left;line-height:33px;font-size:12px;margin-left:10px'>Production Day: ".$production_day;


            if (substr($file_name, -1) !== ".")
            {
                $html .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;File Name: ".$file_name;
            }          
                    


        $html .=   "</div></div>";


                  $html .= "<div style='margin-top:10px'>
                            <div style='width:30%;height:300px;float:left'>
                                <div style='width:100%;height:100px;margin-bottom:10px;border:1px solid black;border-radius:10px;line-height:20px;font-size:12px'>
                                      ".$width_str."
                                </div>
                                <div style='width:100%;height:190px;border:1px solid black;border-radius:10px'>
                                  <div style='margin-left:10px;font-size:12px;margin-top:10px'>Order Note : </div>
                                  <br>
                                  <b style='font-size:14px;color:red'>".$order_note_str."</b>

                                </div>


                            </div>
                            <div style='width:68%;height:300px;border:1px solid black;float:left;margin-left:1.8%;border-radius:10px'>
                                <div style='width:100%;text-align:center;margin-top:5px;margin-bottom:5px>'><b style='font-size:14px'>".$product_name."</b></div>
                                <div style='width:100%'>
                                    <div style='width:50%;border-right:1px solid black;height:260px;font-size:12px;line-height:20px;float:left'>
                                        ".$product_name1_str."
                                    </div>
                                    <div style='width:49%height:260px;font-size:12px;line-height:20px;float:left'>
                                        ".$product_name2_str."
                                    </div>
                                </div>




                            </div>  

                      </div>";
                    
                    if (substr($file_name,-1) !== ".")
                      {
                    $html .= "<div style='width:100%;height:150px;margin-top:10px'>
                                <div style='width:85%;height:150px;border:1px solid black;border-radius:10px;float:left'>
                                      <div style='width:100%;text-align:center;font-size:12px;margin-bottom:5px;margin-top:5px'><b>Accessories</b></div>

                                      <div style='width:100%;font-size:11px;line-height:20px'>
                                          <div style='width:33%;height:110px;border-right:1px solid black;float:left'>
                                              <div style='margin-left:20px'>".$acs_1_str."</div>
                                          </div>
                                          <div style='width:33%;height:110px;border-right:1px solid black;float:left'>
                                              <div style='margin-left:20px'>".$acs_2_str."</div>
                                          </div>
                                          <div style='width:33%;height:110px;float:left'>
                                              <div style='margin-left:20px'>".$acs_3_str."</div>
                                          </div>
                                      </div>
                                </div>
                                <div style='width:13%;height:150px;border:1px solid black;border-radius:10px;float:left;margin-left:10px'>
                                   <div style='width:50px;margin-left:28px;margin-top:10px;margin-bottom:5px'><b style='margin-left:20px'>Print</b></div>
                                   <div style='width:30px;height:30px;border:1px solid black;margin-left:30px'></div>
                                          <div style='width:80px;margin-left:8px;margin-top:10px;margin-bottom:5px'><b style=''>Afwerking</b></div>
                                   <div style='width:30px;height:30px;border:1px solid black;margin-left:30px'></div>

                                </div>

                    </div>";
                }
                    $barcode = str_replace("ttr","",$product_reference);

                  $html .= "<div style='width:100%;height:200px;overflow:hidden;border:1px solid black;margin-top:10px;border-radius:10px;clear:both'>
                                  <div style='width:100%;height:15px;margin-top:10px;margin-bottom:10px'>
                                      <div style='margin-left:10px;font-size:12px'>Ref : ".$product_reference."</div>
                                  </div>

                                  <div style='width:100%;height:150px;text-align:center'>".$image_txt."</div>
                                  <div style='width:100%;text-align:center'><barcode code='".$idd."' type='C39' /></div>
                                  <div  style='width:100%;height:5px;text-align:center'></div>

                  </div>";
            //html bit
          
          
          //echo $html;
      
        }
        else
        {
              //html dubbelzijdig bas
          
      
         
              $file_name      = $idd_fname.".".$idd_uzanti1;

              $width_str = "<div style='margin-left:10px;margin-top:10px'>
                           ".$length_str."
                            <a style='margin-left:20px'>Material : ".$material."</a><br>
                            <a style='margin-left:20px'>Quantity : ".$idd_file_qty."</a></div>";

              //$order_note_str = "";

              $product_name = $idd_productname;



            $product_reference = $idd_refno;


            $image_str = "<img src='".$idd_thumbnail."' style='max-width:800px;max-height:170px' />";

            $html = "<div style='height:20px;left:300px'><b style='font-size:25px'>".$idd_fname."</b></div>";

            $html .= "<div style='width:100%;height:20px'>
                          <div style='width:33%;text-align:center;float:left;'><b style='font-size:20px'>Customer Details</b></div>
                          <div style='width:33%;text-align:center;float:left;margin-top:-20px'><b style='font-size:25px;color:white'>.</b></div>
                          <div style='width:33%;text-align:center;float:left'><b style='font-size:20px'>Delivery Details</b></div>
                      </div>";

            $html .= "<div style='width:33.5%;height:120px;border:1px solid black;border-radius:10px;float:left;font-size:12px;line-height:20px;text-align:center'>
                          <center>".$customer_details_company."</center>
                          <center>".$customer_details_name."</center>
                          <center>".$customer_details_street."</center>
                          <center>".$customer_details_postcode."</center>
                          <center>".$customer_details_phone."</center>

                          <center>".$customer_details_email."</center>

                      </div>";
            $html .= "<div style='width:30%;height:120px;border:1px solid black;border-radius:10px;float:left;margin-left:1%;text-align:center'>
                      <br>  
                      <center><b style='font-size:23px'>".$delivery_type."</b></center>
                      <br>
                      <center><b style='font-size:15px'>".$delivery_date."</b></center>

          </div>";
            $html .= "<div style='width:33.5%;height:120px;border:1px solid black;border-radius:10px;float:left;margin-left:1%;text-align:center;font-size:12px;line-height:20px;'>
                          <center>".$delivery_details_company."</center>
                          <center>".$delivery_details_name."</center>

                          <center>".$delivery_details_street."</center>
                          <center>".$delivery_details_postcode."</center>
                          <center>".$delivery_details_phone."</center>

                          <center>".$delivery_details_email."</center>



                      </div>";




          $html .= "<div style='width:100%;height:40px;border:1px solid black;border-radius:10px;margin-top:10px'>

                      <div style='width:100%;float:left;line-height:33px;font-size:12px;margin-left:10px'>Reference No: ".$ref_no."</div>
                 


                      <div style='width:100%;float:left;line-height:33px;font-size:12px;margin-left:10px'>Production Day: ".$production_day;
        if (substr($file_name,-1) !== ".")
        {
            $html .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;File Name: ".$file_name;
        }              
                     

         $html .=  "</div></div>";


                  $html .= "<div style='margin-top:10px'>
                            <div style='width:30%;height:300px;float:left'>
                                <div style='width:100%;height:100px;margin-bottom:10px;border:1px solid black;border-radius:10px;line-height:20px;font-size:12px'>
                                      ".$width_str."
                                </div>
                                <div style='width:100%;height:190px;border:1px solid black;border-radius:10px'>
                                  <div style='margin-left:10px;font-size:12px;margin-top:10px'>Order Note : </div>
                                  <br>
                                  <b style='font-size:14px;color:red'>".$order_note_str."</b>

                                </div>


                            </div>
                            <div style='width:68%;height:300px;border:1px solid black;float:left;margin-left:1.8%;border-radius:10px'>
                                <div style='width:100%;text-align:center;margin-top:5px;margin-bottom:5px>'><b style='font-size:14px'>".$product_name."</b></div>
                                <div style='width:100%'>
                                    <div style='width:50%;border-right:1px solid black;height:260px;font-size:12px;line-height:20px;float:left'>
                                        ".$product_name1_str."
                                    </div>
                                    <div style='width:49%height:260px;font-size:12px;line-height:20px;float:left'>
                                        ".$product_name2_str."
                                    </div>
                                </div>




                            </div>  

                      </div>";

                      if (substr($file_name,-1) !== ".")
                      {


                    $html .= "<div style='width:100%;height:150px;margin-top:10px'>
                                <div style='width:85%;height:150px;border:1px solid black;border-radius:10px;float:left'>
                                      <div style='width:100%;text-align:center;font-size:12px;margin-bottom:5px;margin-top:5px'><b>Accessories</b></div>

                                      <div style='width:100%;font-size:11px;line-height:20px'>
                                          <div style='width:33%;height:110px;border-right:1px solid black;float:left'>
                                              ".$acs_1_str."
                                          </div>
                                          <div style='width:33%;height:110px;border-right:1px solid black;float:left'>
                                              ".$acs_2_str."
                                          </div>
                                          <div style='width:33%;height:110px;float:left'>
                                              ".$acs_3_str."
                                          </div>
                                      </div>
                                </div>
                                <div style='width:13%;height:150px;border:1px solid black;border-radius:10px;float:left;margin-left:10px'>
                                   <div style='width:50px;margin-left:28px;margin-top:10px;margin-bottom:5px'><b style='margin-left:20px'>Print</b></div>
                                   <div style='width:30px;height:30px;border:1px solid black;margin-left:30px'></div>
                                          <div style='width:80px;margin-left:8px;margin-top:10px;margin-bottom:5px'><b style=''>Afwerking</b></div>
                                   <div style='width:30px;height:30px;border:1px solid black;margin-left:30px'></div>

                                </div>

                    </div>";
            }
                  $image_str2 = $readConnection->fetchCol("SELECT t2.download_thumbnail_link FROM infogratic_uploadfilelist AS t1 

                              LEFT JOIN infogratic_uploadfilelist AS t2 
                              ON t1.type_qty = t2.type_qty AND t1.quote_id = t2.quote_id
                              WHERE length(t2.download_thumbnail_link) > 0  and t1.id = ".$idd);
          
                  $image_count = count($image_str2);
            
                  $image_txt = "";
                  foreach ($image_str2 as $imge)
                  {
                      $imge = "thumbnail/".explode("/",$imge)[count(explode("/",$imge)) - 1];
                    
                    
               
                      
                      $image_txt .= "<img src='".$imge."' style='max-width:".(int)(700 / $image_count)."px;max-height:150px;float:left' />";
                  }
              
                    $barcode = str_replace("ttr","",$product_reference);

                  $html .= "<div style='width:100%;height:200px;overflow:hidden;border:1px solid black;margin-top:10px;border-radius:10px;clear:both'>
                                  <div style='width:100%;height:15px;margin-top:10px;margin-bottom:10px'>
                                      <div style='margin-left:10px;font-size:12px'>Ref : ".$product_reference."</div>
                                  </div>

                                  <div style='width:100%;height:150px;text-align:center'>".$image_txt."</div>
                                  <div  style='width:100%;text-align:center'><barcode code='".$idd."' type='C39' /></div>
                                  <div  style='width:100%;height:5px;text-align:center'></div>

                  </div>";

          
          //echo $html;
          
          
          
              //html dubbelzijdig bit
        }
        
        
      
      
    }
    
  if ($x == 0){
    $mpdf->WriteHTML($html);
  }
  else{
    $mpdf->AddPage();
 
    $mpdf->WriteHTML($html);
  }
  
  $x++;
  
}
//echo $html;

$file_location = Mage::getBaseDir()."/media/pdf/productionlist_single_".$id.".pdf";

$json_out = [];
$json_out["status"] = "ok";
$json_out["file_loc"] = "https://ttrepro.nl/media/pdf/productionlist_single_".$id.".pdf";
echo json_encode($json_out);




if (file_exists($file_location)){
  unlink($file_location);
}



//$mpdf->Output($file_location,'F');
$mpdf->Output($file_location);



$params = array("f" => "media/pdf/productionlist_single_".$id.".pdf");

$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);

$url = $base_url.'service/dospaces/upload_pfile.php';

httpPost($url,$params);
sleep(2);
//unlink($file_location);

function httpPost($url,$params){ 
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
   curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, false);
    
    $output=curl_exec($ch); 

    curl_close($ch); 
    return $output; 
}



//echo $file_location;
  


//$mpdf->Output();


?>