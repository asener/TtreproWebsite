<?php
require_once  '../vendor/autoload.php';
include("../code/productionprocess/connection.php");
include("../code/productionprocess/fetch.php");
include("islem0.php");
$islem0 = new Doit0();



ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$id =  $_POST["id"];
//$id = 84042;



$link = "https://fileapi.ttrepro.nl/setfname.php";
$post_data = "id=".$_POST["id"];
post_data($link,$post_data);



//hazır bayrak kontrolu baslangic

$quote_item_id_srg = "select quote_id from infogratic_uploadfilelist where id = ?";
$quote_item_id = fetchOne_s($mysqli,$quote_item_id_srg,$id,"quote_id");

$product_name_srg = "select name from sales_order_item where quote_item_id = ".$quote_item_id;
$product_name = fetchOne($mysqli,$product_name_srg);


$d_file_link_srg = "select download_file_link from infogratic_uploadfilelist where id = ?";
$d_file_link = fetchOne_s($mysqli,$d_file_link_srg,$id,"download_file_link");

//$csvUrl = "https://docs.google.com/spreadsheets/d/e/2PACX-1vS4-aADiPz0zR1QL_MZ7dAVztlPA9kxengml4_y-3N7oCNTGaoZrJjLT8auCVnRT0KHivbmplrRIkGp/pub?output=csv";
$csvUrl = "https://fileapi.ttrepro.nl/bayraklar.csv";

$csvData = file_get_contents($csvUrl);
$rows = explode(PHP_EOL, $csvData);
foreach ($rows as $row) 
{
    $columns = str_getcsv($row);
    $product  = $columns[0];
    $size  = $columns[1];
    $file_link  = $columns[2];
    $thumbnail_link  = $columns[3];
    
    if ($product == $product_name)
    {
        if (strlen($d_file_link) == 0)
        {
            $problem = "hazir urunde image yok";
            
            $msg = "bon id : ".$id."\n".$problem."\n urun adi : ".$product;
            
            
            send_telegram_message("tt",$problem,$msg);
            
            exit;
        }
    }
    
}

//hazır bayrak kontrolu bitis



try{

$__srg = "select * from infogratic_uploadfilelist where id = ? and print_time is not NULL and productionbona_printed = 1";
$__result = fetchAll_s($mysqli,$__srg,$id);



if (count($__result) > 0)
{
    //echo "kayit var";
    

   exit;
}

$update_srg = "update infogratic_uploadfilelist set print_time = now() where id = ".$_POST["id"];


$mysqli->query($update_srg);






$islem0->get_product_file_thumbnail($mysqli,$id);




$thumbnails = fetchCol($mysqli,"SELECT download_thumbnail_link FROM infogratic_uploadfilelist WHERE id = '".$_POST["id"]."' AND length(download_thumbnail_link) > 5","download_thumbnail_link");
$thumbnails2 = fetchCol($mysqli,"SELECT thumbnail_file_link FROM infogratic_uploadfilelist WHERE id = '".$_POST["id"]."' AND length(thumbnail_file_link) > 5","thumbnail_file_link");

//thumbnail_file_link
//download_thumbnail_link

$tfl = fetchOne($mysqli,"select thumbnail_file_link from infogratic_uploadfilelist where id = '".$_POST["id"]."'");
$dtl = fetchOne($mysqli,"select download_thumbnail_link from infogratic_uploadfilelist where id = '".$_POST["id"]."'");

$dtl2 = fetchOne($mysqli,"select download_file_link from infogratic_uploadfilelist where id = '".$_POST["id"]."'");

if (strlen($dtl2) > 0)
{
    
    if (!strpos($dtl2,"x_20"))
    {
        //echo $dtl2;
        
        $hata_email = "asener1980@gmail.com";
          $subject = $id." id li dosya da sikinti var. kontrol ett";
          $mailbody = $subject;
          send_hata_email($hata_email,$subject,$mailbody);
          //send_hata_email("fkaya@ttrepro.nl",$subject,$mailbody);
          //send_hata_email("erhandemir2018@gmail.com",$subject,$mailbody);
          exit;
    }
}




    $pakbona_link = "https://ttrepro.nl/media/pdf/pproductionlist_single_".$_POST["id"].".pdf";

        $hata_email = "asener1980@gmail.com";
      $subject = $id." id li bon print ediliyor.d_link : ".$dtl2;
      $mailbody = $subject;
      $mailbody .= "<br><br>";
      $mailbody .= "<img src='".$tfl."' /><br><br>";
      
      $mailbody .= "<img src='".$dtl."' /><br><br>";
      $mailbody .= "<a href='".$pakbona_link."'>Download pakbona</a>";
      
      
      
      send_hata_email($hata_email,$subject,$mailbody);
      
      $hata_email = "ttreprogizem@gmail.com";
      $subject = $id." id li bon print ediliyor.d_link : ".$dtl2;
      $mailbody = $subject;
      $mailbody .= "<br><br>";
      $mailbody .= "<img src='".$tfl."' /><br><br>";
      
      $mailbody .= "<img src='".$dtl."' /><br><br>";
      $mailbody .= "<a href='".$pakbona_link."'>Download pakbona</a>";
      
      
      
      send_hata_email($hata_email,$subject,$mailbody);



$bsname = basename($dtl2);

if ($dtl2 == "https://otherspaces.ams3.digitaloceanspaces.com/file/1001/x_0_version_0.pdf" || $bsname == "x_0_version_0.pdf" || strpos($bsname,"x_0_"))
{
    $hata_email = "asener1980@gmail.com";
      $subject = $id." id li bona da sıkıntı var kontrol et";
      $mailbody = $subject;
      send_hata_email($hata_email,$subject,$mailbody);
      //send_hata_email("fkaya@ttrepro.nl",$subject,$mailbody);
      //send_hata_email("erhandemir2018@gmail.com",$subject,$mailbody);
      exit;
}




if (strlen($tfl) > 0 && strlen($dtl) == 0)
{
    $update_srg = "update infogratic_uploadfilelist set checkforfile = 0,waitingforfile = 1 where id = '".$_POST["id"]."'";
    $mysqli->query($update_srg);
    exit;
}








foreach ($thumbnails as $thumbnail){
    $short_thumbnail =  explode("/",$thumbnail)[count(explode("/",$thumbnail) ) - 1];
    exec('wget -O thumbnail/'.$short_thumbnail .' '.$thumbnail);
}

foreach ($thumbnails2 as $thumbnail2){
    $short_thumbnail2 =  explode("/",$thumbnail2)[count(explode("/",$thumbnail2) ) - 1];
    exec('wget -O thumbnail/'.$short_thumbnail2 .' '.$thumbnail2);
}


$increment_id_srg = "select order_id2 from infogratic_uploadfilelist where id = ".$_POST["id"];
$increment_id = fetchOne($mysqli,$increment_id_srg,"order_id2");


//$child_store_id = $islem0->get_snellermedia_order_id($mysqli,$increment_id);

$child_store_id = fetchOne($mysqli,"select child_store_id from sales_order_grid where increment_id = '".$increment_id."'");
$website_name = fetchOne($mysqli,"select website_name from sales_order_grid where increment_id = '".$increment_id."'");



$order_delivery_date = $islem0->get_order_delivery_time($mysqli,$increment_id);
$order_production_day = $islem0->get_order_production_day($mysqli,$increment_id);

$order_created_date     = $islem0->get_order_created_time($mysqli,$increment_id);
$bon_printed_time       = $islem0->get_bon_printed_time($mysqli,$id);


$file_srg = "select * from infogratic_uploadfilelist where order_id2 = '".$increment_id ."' and fname = '0'";
$file_result = fetchAll($mysqli,$file_srg);
if (count($file_result) > 0)
{
    $a = 1;
    foreach($file_result as $file_res)
    {
        $ff_id = $file_res["id"];
        $fnameeee = $increment_id."_".$a."_____".count($file_result);
        $update_srg = "update infogratic_uploadfilelist set fname = '".$fnameeee."' where id = ".$ff_id;
       // $mysqli->query($update_srg);
        $a++;
    }
}

$file_srgg = "select * from infogratic_uploadfilelist where order_id2 = '".$increment_id ."' and file_qty = '0'";
$file_resultt = fetchAll($mysqli,$file_srgg);




if (count($file_resultt) > 0)
{
    foreach($file_resultt as $file_rest)
    {
        $ff_id          = $file_rest["id"];
        $ff_quote_id    = $file_rest["quote_id"];

        $ff_qty_srg = "select qty_ordered from sales_order_item  where quote_item_id = ".$ff_quote_id;
        $ff_qty = (int)fetchOne($mysqli,$ff_qty_srg);

        $update_srg = "update infogratic_uploadfilelist set file_qty = '".$ff_qty."' where id = ".$ff_id;
        //echo $update_srg;
        $mysqli->query($update_srg);

    }
}


$order_id_srg = "select entity_id from sales_order where increment_id = '".$increment_id."'";
$order_id = fetchOne($mysqli,$order_id_srg);



//echo $increment_id;


$billingAddress = fetchAll($mysqli,"select * from sales_order_address where address_type = 'billing' and parent_id = ".$order_id);
$billling_postcode = "";
$billling_city = "";
$billling_country_id = "";
$customer_details_company = "";
$customer_details_name = "";
$customer_details_postcode = "";
$customer_details_phone = "";
$customer_details_email = "";

if (count($billingAddress) > 0)
{
    $billingAddress             = $billingAddress[0];
    $billling_postcode          = $billingAddress["postcode"];
    $billling_city              = $billingAddress["city"];
    $billling_country_id        = $billingAddress["country_id"];
    $customer_details_company   = $billingAddress["company"];
    $customer_details_name      = trim($billingAddress["firstname"]." ".$billingAddress["lastname"]);
    $customer_details_street    = trim($billingAddress["street"]." ".$billingAddress["house_number"]." ".$billingAddress["toevoeging"]);
    $customer_details_postcode  = $billling_postcode." ".$billling_city." ".$billling_country_id;
    $customer_details_phone     = $billingAddress["telephone"];
    $customer_details_email     = $billingAddress["email"];
    
}

if ($website_name == "Vlaggenactie")
{
    $customer_details_company   = "Vlaggenactie";
    $customer_details_name      = "Vlaggenactie";
    $customer_details_street    = "Overvliet 94";
    $customer_details_postcode  = "3545NH Utrecht NL";
    $customer_details_phone     = "+31 (0) 85 773 19 68";
    $customer_details_email     = "info@vlaggenactie.nl"; 
    
    $billling_postcode          = "3545NH"; 
    $billling_city              = "Utrecht";
    $billling_country_id        = "NL";
}

if ($website_name == "Snellermedia")
{
    $customer_details_company   = "Snellermedia";
    $customer_details_name      = "Snellermedia";
    $customer_details_street    = "Overvliet 94";
    $customer_details_postcode  = "3545NH Utrecht NL";
    $customer_details_phone     = "+31 (0) 85 773 19 68";
    $customer_details_email     = "info@snellermedia.nl"; 
    
    $billling_postcode          = "3545NH"; 
    $billling_city              = "Utrecht";
    $billling_country_id        = "NL";
}






$delivery_type = $islem0->get_delivery_type($mysqli,$increment_id);



$shippingAddressData = $islem0->get_shippingaddress_data($mysqli,$increment_id);





$shipping_postcode          = $shippingAddressData["posta_kodu"];
$shipping_city              = $shippingAddressData["ilce"];
$shipping_country_id        = $shippingAddressData["ulke"];
$delivery_details_company   = $shippingAddressData["company_name"];
$delivery_details_name      = $shippingAddressData["customer_name"];
$delivery_details_street    = trim($shippingAddressData["street"]." ".$shippingAddressData["house_number"]." ".$shippingAddressData["toevoeging"]);

$delivery_details_phone     = $shippingAddressData["telefon"];
$delivery_details_email     = $shippingAddressData["email"];
//revize edilecek



$delivery_details_postcode  = $shipping_postcode." ".$shipping_city." ".$shipping_country_id;


if (is_null($shippingAddressData["house_number"]) || is_null($billingAddress["house_number"]))
{
     $hata_email = "asener1980@gmail.com";
      $subject = $increment_id." isimli order da house number bilgisi eksik";
      $mailbody = $subject;
      send_hata_email($hata_email,$subject,$mailbody);
      send_hata_email("fkaya@ttrepro.nl",$subject,$mailbody);
      //send_hata_email("erhandemir2018@gmail.com",$subject,$mailbody);
      
      $json_out = [];
    $json_out["status"] = "fail";
    $json_out["file_loc"] = "";
    echo json_encode($json_out);



    $msg = $increment_id." isimli order da house number bilgisi eksik";
    send_telegram_message("tt","house number eksik",$msg);
          exit;
}


$ref_no = $islem0->get_order_reference_no($mysqli,$increment_id);
$result_srg = "SELECT t1.fname,t1.id FROM infogratic_uploadfilelist AS t1 WHERE t1.id = '".$_POST["id"]."'";


$result = fetchAll($mysqli,$result_srg);

$customer_note = fetchOne($mysqli,"SELECT customer_note FROM sales_order WHERE increment_id = '".$increment_id."'");
//var_dump($result);

 $ids = [];
foreach ($result as $res)
{
    $fname = $res["fname"];
    $_id = $res["id"];

    if (strpos($fname,"-"))
    {
        //echo "var";

      $bol1 = explode("-",$fname)[0];
      
      
      
      $bol1 = (int)explode("_",$bol1)[1];
      //echo $bol1;
      if ($bol1 > 0){
         $ids[] = $_id;
      }
      
      
    }  
    else
    {
         //echo "yok";
      $ids[] = $_id;
    }
}
$mpdf = new \Mpdf\Mpdf();

$x = 0;
foreach ($ids as $idd){

$option_varmi;
  $idd_file_qty;
  
  $html = "";
   $srg = "SELECT t1.quote_id,t1.download_thumbnail_link,t1.thumbnail_file_link,t1.fname,t1.file_qty,t2.product_options,t2.name,t1.uzanti1,t2.product_id
            ,CONCAT('ttr',t2.quote_item_id) AS refstr

             FROM infogratic_uploadfilelist AS t1 

                          LEFT JOIN sales_order_item AS t2
                          ON t2.quote_item_id = t1.quote_id
              
              
          WHERE t1.id = ".$idd;



    $result2 = fetchAll($mysqli,$srg);
    if (count($result2) > 0){
        $res2 = $result2[0];
        $idd_fname = $res2["fname"];
        $idd_file_qty = (int)$res2["file_qty"];
      
        if ($idd_file_qty == 0)
        {
            $idd_quote_id = $res2["quote_id"];
            
          $srg = "SELECT qty_ordered FROM sales_order_item where quote_item_id = ".$idd_quote_id;
          $idd_file_qty = (int)fetchOne($mysqli,$srg);
        }
      
        $__quote_id = $res2["quote_id"];
        
        
        $__options_srg = "SELECT product_options2 FROM sales_order_item WHERE quote_item_id = ".$__quote_id;
        $__options = fetchOne($mysqli,$__options_srg);
        
        $product_name_srg = "SELECT name FROM sales_order_item WHERE quote_item_id = ".$__quote_id;
        $product_name = fetchOne($mysqli,$product_name_srg);
        
        
      //  echo $__options; 
        $idd_product_options = [];
        
        if (strlen($__options) > 0)
        {
            $__options = unserialize($__options);
            if (array_key_exists("options",$__options))
            {
                $idd_product_options = $__options["options"];
            }
        }
        

        
   

      
        $idd_productname = $res2["name"];
        $idd_refno       = $res2["refstr"];
        $idd_uzanti1     = $res2["uzanti1"];
        $idd_thumbnail = $res2["download_thumbnail_link"];
        $idd_customer_thumbnail = $res2["thumbnail_file_link"];
        $idd_product_id  = $res2["product_id"];
        
        $material = $islem0->get_options_value($idd_product_options,"Materiaal");
        if (strlen($material) == 0)
        {
            $material = $idd_productname;
        }
        
    
        
        $width      = $islem0->get_options_value($idd_product_options,"Breedte");
        $height     = $islem0->get_options_value($idd_product_options,"Hoogte");
        $length     = $islem0->get_options_value($idd_product_options,"Lengte");
        $formaat    = $islem0->get_options_value($idd_product_options,"Formaat");
     

        $production_day = $order_production_day;
     
        if ($production_day == "0")
        {
            $production_day = "sameday";
        }
        
        $delivery_date = $islem0->get_order_delivery_time($mysqli,$increment_id);
        
        
        if ($production_day !== "sameday" && ($delivery_type == "DHL" || $delivery_type == "TTR Bezorgen"))
        {
            $holidays       = $islem0->get_holidays($mysqli);
            $delivery_date  = $islem0->get_previous_date($delivery_date,$holidays);
            
        }
        else
        {
            $delivery_date = $islem0->get_date_by_text($delivery_date);
        }
      
      
        $Options       = $islem0->get_options_value($idd_product_options,"Options");
      
      
      
        $yasakli = ["leverdatum","Productiedagen","Aantal orgineel","Formaat","Breedte","Hoogte","Qty","qid","pname","product_id","durum"];
        $accessories = fetchCol($mysqli,"SELECT t2.title FROM catalog_product_option AS t1 
                                            LEFT JOIN catalog_product_option_title AS t2
                                            ON t1.option_id = t2.option_id
                                            WHERE t1.product_id = ".$idd_product_id." AND t1.sort_order >= 1000 && t1.sort_order <= 1050","title");
        $acs_array = [];
      
       
         
      
      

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
            $yasakli2 = $islem0->get_option_id($idd_product_options,$Options,$accessories);
            $yasakli = array_merge($yasakli2, $yasakli);
        
            $acs_s =  $islem0->get_acs_array($idd_product_options,$Options,$accessories);
        }
      

        $product_arr = [];

  
      
      
        foreach ($idd_product_options as $idd_opt)
        {
            $a_label = $idd_opt["atr_def"];
            $a_value = $idd_opt["atr_val"];
          
          
            
            if (!in_array($a_label,$yasakli)){
                //$product_arr[$a_label] = $a_value;
                
                $arr = [];
                $arr["label"] = $a_label;
                $arr["value"] = $a_value;
                
                $product_arr[] = $arr;
            }
        }
      
        if ($product_name == "Bouwhekdoek")
        {
            $arr = [];
            $arr["label"] = "Formaat";
            $arr["value"] = "335x175cm";
            $product_arr[] = $arr;
            
            
            $arr = [];
            $arr["label"] = "Afwerking voor alle zijden / per zijde";
            $arr["value"] = "Voor alle zijden gelijk";
            $product_arr[] = $arr;
            
            $arr = [];
            $arr["label"] = "Gewenste afwerking";
            $arr["value"] = "Zomen en ringen";
            $product_arr[] = $arr;
           
            $arr = [];
            $arr["label"] = "Positie ringen";
            $arr["value"] = "Om de 50 cm";
            $product_arr[] = $arr;
            
           


            
        }
        
       
      
      
      
        $product_1_str = "";
        $product_2_str = "";
      
        $x = 0;
      
      

      
      foreach ($product_arr as $prr){
       
        
        
        if ($x >= 0 && $x < 10)
        {
            $name = trim($prr["label"]);
            $val = trim($prr["value"]);
            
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
            $name = trim($prr["label"]);
            $val = trim($prr["value"]);
            //$product_2_str .= "<a>".$name." : ".$val."</a><br>";
            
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
          
            
            if (strlen($height) > 0)
            {
                $length_str = "<a style='margin-left:20px'>Hoogte : ".$height."</a><br>";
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
            
            
                $width_str = "<div style='margin-left:10px;margin-top:10px'>
                            ".$length_str."
                            <a style='margin-left:20px'>Material : ".$material."</a><br>
                            <a style='margin-left:20px'>Quantity : ".$idd_file_qty."</a></div>";
                            
                         

                //$order_note_str = "";

                $product_name = $idd_productname;

                $product_reference = $idd_refno;
          
                $image_str2_srg = "SELECT download_thumbnail_link,thumbnail_file_link FROM infogratic_uploadfilelist WHERE id = ".$idd." AND LENGTH(download_thumbnail_link) > 5";
        
             
          
                 $image_str2 = fetchAll($mysqli,$image_str2_srg);
              
   
                
          
          
                  $image_count = count($image_str2);
            
                  $image_txt = "";
                  foreach ($image_str2 as $imge)
                  {
                      $imge2 = $imge["thumbnail_file_link"];
                      $imge2 = "thumbnail/".explode("/",$imge2)[count(explode("/",$imge2)) - 1];
                     
                      $image_txt .= "<div style='width:100%;height:150px;clear:both'>";    
                        
                      $image_txt .= "<div style='border:2px dotted black; width:49.2%;height:150px;float:left;'>
                                        <div style='width:100px;height:10px;background-color:#fff;position:absolute;margin-top:-19px'><a>Customer :</a></div>
                                        <div style='width:100%;height:146px'><center><img src='".$imge2."' style='max-width:100%;max-height:146px;float:left' /></center></div>
                                    </div>";
                                    
                      $imge = $imge["download_thumbnail_link"];
                      $imge = "thumbnail/".explode("/",$imge)[count(explode("/",$imge)) - 1];
                     
                    
                      $image_txt .= "<div style='border:2px dotted red; width:49.2%;height:150px;float:right'>
                                            <div style='width:100px;height:10px;background-color:#fff;position:absolute;margin-top:-19px'>
                                                <a>Designer :</a>
                                            </div>
                                            <div style='width:100%;height:146px'>
                                            <center><img src='".$imge."' style='max-width:100%;max-height:146px;float:left' /></center></div>
                                    </div>";
                        
                        
                        
                        
                      $image_txt .= "</div>"; 
                  }
            
            //echo $image_txt;

        
 //$mpdf->SetHTMLHeader('<div style="width:100%;height:30px;"><center style="font-size:25px;margin-left:150px;font-weight:bold">'.$idd_fname.'</center></div>');

 $html .= '<div style="width:100%;height:30px;"><center style="font-size:25px;margin-left:150px;font-weight:bold">'.$idd_fname.'</center></div>';
 
 //echo $html;

 $html .= '<div style="width:100%;height:20px;padding-top:0px">
                          <div style="width:33%;text-align:center;float:left;"><b style="font-size:20px">Customer Details</b></div>
                          <div style="width:33%;text-align:center;float:left;"><b style="font-size:25px;color:white">.</b></div>
                          <div style="width:33%;text-align:center;float:left"><b style="font-size:20px">Delivery Details</b></div>
                      </div>';

            //$html = "<div style='position:absolute;margin-top:-25px;left:300px;clear:both'><b style='font-size:25px'>".$idd_fname."</b></div>";

            $html .= "";

            $html .= "<div style='width:100%;clear:both;height:125px'>";
            
            $html .= "<div style='width:33.5%;height:120px;border:1px solid black;border-radius:10px;float:left;font-size:11px;line-height:20px;text-align:center;'>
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
          
          
          
            $html .= "<div style='width:33.5%;height:120px;border:1px solid black;border-radius:10px;float:left;margin-left:1%;text-align:center;font-size:11px;line-height:20px;'>
                          <center>".$delivery_details_company."</center>
                          <center>".$delivery_details_name."</center>

                          <center>".$delivery_details_street."</center>
                          <center>".$delivery_details_postcode."</center>
                          <center>".$delivery_details_phone."</center>

                          <center>".$delivery_details_email."</center>
                      </div>";

            $html .= "</div>";


          $html .= "<div style='width:100%;height:50px;border:1px solid black;border-radius:10px;margin-top:5px'>

                      <div style='width:100%;float:left;line-height:23px;font-size:12px;margin-left:10px'>Reference No: ".$reference_no."</div>
                      <div style='width:100%;float:left;line-height:23px;font-size:12px;margin-left:10px'>Production Day: ".$production_day;

            $fname_srg = "select fname from infogratic_uploadfilelist where id = ".$_POST["id"];
            $fname = fetchOne($mysqli,$fname_srg);
            
            $file_name_srg = "select download_file_link from uploadfilelist_action where fname = '".$fname."' order by id desc limit 1";
            $file_name = fetchOne($mysqli,$file_name_srg);
            
            $file_name = explode("/",$file_name);
            $file_name = $file_name[count($file_name)   - 1];
            
            if (strlen($file_name) > 0)
            {
                $html .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;File Name: ".$file_name;
            }          
                    


        $html .=   "</div></div>";


                  $html .= "<div style='margin-top:10px'>
                            <div style='width:30%;height:280px;float:left'>
                                <div style='width:100%;height:100px;margin-bottom:10px;border:1px solid black;border-radius:10px;line-height:20px;font-size:12px'>
                                      ".$width_str."
                                </div>
                                <div style='width:100%;height:180px;border:1px solid black;border-radius:10px'>
                                  <div style='margin-left:10px;font-size:12px;margin-top:10px'>Order Note : </div>
                                  <br>
                                  <b style='font-size:14px;color:red'>".$order_note_str."</b>

                                </div>


                            </div>
                            <div style='width:68%;height:280px;border:1px solid black;float:left;margin-left:1.8%;border-radius:10px'>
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
                    
                    if (strlen($file_name) > 0)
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
                

                  $html .= "<div style='width:100%;height:225px;overflow:hidden;border:1px solid black;margin-top:0px;border-radius:10px;clear:both;'>
                                  <div style='width:100%;height:15px;margin-top:10px;margin-bottom:10px'>
                                      <div style='margin-left:10px;font-size:12px'>Ref : ".$product_reference."</div>
                                  </div>

                                  <div style='width:100%;height:150px;text-align:center;'>".$image_txt."</div>
                                  <div style='width:100%;text-align:center;height:20px;'><barcode code='".$idd."' type='C39' /></div>
                                  <div style='width:100%;height:5px;text-align:left;margin-left:20px'>";
                                  
                if (strlen($child_store_id) > 0)
                {
                   // $mysqlisn = new mysqli("195.201.203.24","tcechcaawa","w62hPDz5sz","tcechcaawa");
                    //$sn_child_store_id_srg = "select child_store_id from sales_order_grid where increment_id = '".$child_store_id."'";
                    //$sn_child_store_id = fetchOne($mysqlisn,$sn_child_store_id_srg);
                    
                    
                    
                    
                    //$html .= "<b>sn : ".$child_store_id."   ".$sn_child_store_id."</b>";
                    
                    $html .= "<b>website : ".$website_name."     order id :".$child_store_id."</b>";
                    
                }   
                $pms_text = $islem0->get_pms_text($mysqli,$id);
                if (strlen($pms_text) > 0)
                {
                    $html .= "<br>".$pms_text;
                }
                
                                  
                $html .= "</div>

                  </div>";
            //html bit
          
          $html .= "<div style='width:100%;height:30px;clear:both'><b>Order created date : </b><a>".$order_created_date."</a>   <b>Bon printed time : </b><a>".$bon_printed_time."</a></div>";
          
         // echo $html;
      
     // exit;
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
            
            $image_str = "<div style='width:100%;height:170px'>";

            $image_str .= "<div style='border:2px dotted red;width:50%;height:170px;' align='center'>
                            <div style='width:100px;height:30px;background-color:#fff;position:absolute;margin-top:-10px'><a>Customer</a></div>
                                <center><img src='".$idd_customer_thumbnail."' style='max-width:100%;max-height:170px' /></center>
                         </div>";

            $image_str .= "<div style='border:2px dotted red;width:50%;height:170px;' align='center'>
                            <div style='width:100px;height:30px;background-color:#fff;position:absolute;margin-top:-10px'><a>Designer</a></div>
                                <center><img src='".$idd_thumbnail."' style='max-width:100%;max-height:170px' /></center>
                         </div>";
                         
                         
            $image_str .= "</div>";
                         
                         
                         
                     
                         

            $html = "<div style='height:20px;left:300px'><b style='font-size:25px'>".$idd_fname." (dubbelzijdig)</b></div>";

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
                            <div style='width:30%;height:280px;float:left'>
                                <div style='width:100%;height:100px;margin-bottom:10px;border:1px solid black;border-radius:10px;line-height:20px;font-size:12px'>
                                      ".$width_str."
                                </div>
                                <div style='width:100%;height:180px;border:1px solid black;border-radius:10px'>
                                  <div style='margin-left:10px;font-size:12px;margin-top:10px'>Order Note : </div>
                                  <br>
                                  <b style='font-size:14px;color:red'>".$order_note_str."</b>

                                </div>


                            </div>
                            <div style='width:68%;height:280px;border:1px solid black;float:left;margin-left:1.8%;border-radius:10px'>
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
                  
                  $srg1 = "SELECT t2.download_thumbnail_link as t2_download_link,t2.thumbnail_file_link FROM infogratic_uploadfilelist AS t1 

                              LEFT JOIN infogratic_uploadfilelist AS t2 
                              ON t1.type_qty = t2.type_qty AND t1.quote_id = t2.quote_id
                              WHERE length(t2.download_thumbnail_link) > 0  and t1.id = ".$idd;
                             
                
                $srg1 = "SELECT download_thumbnail_link as t2_download_link,thumbnail_file_link FROM infogratic_uploadfilelist where id = ".$idd;
                              
                              
                              
                  
                  $image_str2 = fetchAll($mysqli,$srg1);
          
                  $image_count = count($image_str2);
            
                  $image_txt = "<div style='width:100%;height:150px'>";
                  foreach ($image_str2 as $imge)
                  {
                      $imgee = $imge["t2_download_link"];
                      $imgee = "thumbnail/".explode("/",$imgee)[count(explode("/",$imgee)) - 1];
                    
                    
                       $imge2 =  $imge["thumbnail_file_link"];
                       $imge2 = "thumbnail/".explode("/",$imge2)[count(explode("/",$imge2)) - 1];
                    
                
                    $image_txt .= "<div style='border:2px dotted black;width:49%;height:150px;float:left'> 
                                        <div style='width:100px;height:30px;background-color:#fff;position:absolute;margin-top:-10px'><a>Customer</a></div>
                                            <div style='max-width:100%;height:144px'><center><img src='".$imge2."' style='max-width:50%;max-height:144px;' /></center></div>
                                   </div>";
                
                      
                      $image_txt .= "<div style='border:2px dotted red;width:49%;height:150px;float:left'> 
                                        <div style='width:100px;height:30px;background-color:#fff;position:absolute;margin-top:-10px'><a>Designer</a></div>
                                        <div style='max-width:100%;height:144px'><center><img src='".$imgee."' style='max-width:50%;max-height:144px;' /></center></div>
                                        
                                    </div>";
                  }
                  $image_txt .= "</div>";
            
              
                  
                  
                  $html .= "<div style='width:100%;height:225px;overflow:hidden;border:1px solid black;margin-top:0px;border-radius:10px;clear:both;'>
                                  <div style='width:100%;height:15px;margin-top:10px;margin-bottom:10px'>
                                      <div style='margin-left:10px;font-size:12px'>Ref : ".$product_reference."</div>
                                  </div>

                                  <div style='width:100%;height:155px;text-align:center'>".$image_txt."</div>
                                  
                                  <div  style='width:100%;text-align:center;height:20px'><barcode code='".$idd."' type='C39' /></div>
                                  <div  style='width:100%;height:5px;text-align:left;margin-left:20px'>";
                                  
                if (strlen($child_store_id) > 0)
                {
                    //$mysqlisn = new mysqli("195.201.203.24","tcechcaawa","w62hPDz5sz","tcechcaawa");
                    //$sn_child_store_id_srg = "select child_store_id from sales_order_grid where increment_id = '".$child_store_id."'";
                    //$sn_child_store_id = fetchOne($mysqlisn,$sn_child_store_id_srg);
                    
                    //$html .= "<b>sn : ".$child_store_id."   ".$sn_child_store_id."</b>";
                    
                     $html .= "<b>website : ".$website_name."     order id :".$child_store_id."</b>";
                    
                }  
                    
                    $pms_text = $islem0->get_pms_text($mysqli,$id);
                if (strlen($pms_text) > 0)
                {
                    $html .= "<br>".$pms_text;
                }
                    
                    $html .= "</div>

                  </div>";

          $html .= "<div style='width:100%;height:30px;clear:both'><b>Order created date : </b><a>".$order_created_date."</a>   <b>Bon printed time : </b><a>".$bon_printed_time."</a></div>";
          //echo $html;
          
          
          
              //html dubbelzijdig bit
        }
        
        
      
      
    }
    
    
    

    
//echo $html;
//exit;

file_put_contents("h1.txt",$html);

  if ($x == 0){
    $mpdf->WriteHTML($html);
  }
  else{
      //  echo $html;
    $mpdf->AddPage();
 
    $mpdf->WriteHTML($html);
  }
  
  $x++;
  
}
//echo $html;

$file_location = "/www/wwwroot/ttrepro.nl/media/pdf/pproductionlist_single_".$_POST["id"].".pdf";




$json_out = [];
$json_out["status"] = "ok";
$json_out["file_loc"] = "https://ttrepro.nl/media/pdf/pproductionlist_single_".$_POST["id"].".pdf";
echo json_encode($json_out);



if (file_exists($file_location)){
  unlink($file_location);
}



//$mpdf->Output($file_location,'F');
$mpdf->Output($file_location);
$params = array("f" => "media/pdf/pproductionlist_single_".$_POST["id"].".pdf");
//var_dump($params);


$url = 'https://ttrepro.nl/service/dospaces/upload_pfile.php';

//httpPost($url,$params);
//sleep(2);
//unlink($file_location);

//$mpdf->Output();


}

catch(Exception $e) {
  echo 'Message: ' .$e->getMessage();
}


function send_telegram_message($site,$problem,$msg)
{
    $url = "https://fileapi.ttrepro.nl/code/telegram/sendmessage.php";
    $ch = curl_init( $url );
    # Setup request to send json via POST.
    $payload = json_encode( array( "site"=> $site , "msg" =>  $msg , "problem" => $problem) );
    curl_setopt( $ch, CURLOPT_POSTFIELDS, $payload );
    curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    # Return response instead of printing.
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    # Send request.
    $result = curl_exec($ch);
    curl_close($ch);
    
    
    
}
?>