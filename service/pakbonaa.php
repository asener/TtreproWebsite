<?php
require_once  '../vendor/autoload.php';
$increment_id = $_POST["oid"];
//$increment_id = "2020001675";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


  //$b_user = trim($_POST["user"]);
  //$b_pass = trim($_POST["pass"]);
  //$b_ip = trim($_POST["ip"]);

  /*$a_username = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess60');
  $a_password = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess61');

        $model = Mage::getModel("ipcontrol/infograticipcontrol");
        $model->setFunctionn("pakbona.php");
        $model->setIpp($b_ip);
        $model->setUsername($b_user);
        $model->setPass($b_pass); 
        $model->setTar(now()); 
        $model->setOrderId($increment_id);
        $model->save();*/




                
 /* if ($b_user !== $a_username)
  {
       
  }

  if ($b_pass !== $a_password)
  {
       
  }*/


Mage::log($increment_id,null,"inc.txt");


$resource = Mage::getSingleton('core/resource');
	$readConnection = $resource->getConnection('core_read');
  $writeConnection = $resource->getConnection('core_write');

  $store_id_srg = "select store_id from sales_flat_order where increment_id = '".$increment_id."'";
  $store_id = $readConnection->fetchOne($store_id_srg);
 



function is_ready($readConnection,$fname){
    return  (int)$readConnection->fetchOne("SELECT COUNT(id) FROM infogratic_uploadfilelist WHERE fname = '".$fname."' AND packaging = 1");
    
}

/*function is_ready($readConnection,$fname){
    return  1;
    
}*/


	$order_id_srg = "select entity_id from sales_flat_order where increment_id = '".$increment_id."'";
	$order_id = $readConnection->fetchOne($order_id_srg);

$grid_tarih = $readConnection->fetchOne("select delivery_time from sales_flat_order_grid where increment_id = '".$increment_id."'");



$grid_tarih = explode(" ",$grid_tarih)[0];

$dt = new DateTime($grid_tarih);
$grid_tarih =  $dt->format('d-m-Y');


  $yasak_srg = "select TRIM(upper(word)) from infogratic_unwantedwords";
  $yasakli = $readConnection->fetchCol($yasak_srg);


 
      $srg = "select t2.order_id ,GROUP_CONCAT(t1.refstr) as refstr
                from infogratic_refnumber as t1
                left join sales_flat_order_item as t2 
                on t2.quote_item_id = t1.refnumber  where order_id is not NULL AND order_id IN (SELECT entity_id  FROM sales_flat_order_grid WHERE ref_no IS NULL OR ref_no = '') group by t2.order_id";

     $result = $readConnection->fetchAll($srg);


$kayit_srg = "SELECT COUNT(quote_item_id) FROM sales_flat_order_item WHERE order_id = 
                (SELECT entity_id FROM sales_flat_order WHERE increment_id = '".$increment_id."')";


     foreach ($result as $res) {
                $order_id2 = $res["order_id"];
                $refstr = $res["refstr"];

      
                
     } 
$language = 2;
  
/* bas */
    $translation_srg = "SELECT * FROM `infogratic_productionprocess3translation` where language = ".$language." and output_str is not NULL";
    
    $translation = $readConnection->fetchAll($translation_srg);

    //var_dump($translation);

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
   
/* bit */
 

$file_names = $readConnection->fetchCol("SELECT fname FROM infogratic_uploadfilelist WHERE order_id2 = '".$increment_id."' ORDER BY id asc");
$fnames = [];
foreach ($file_names as $f_name){
  if (strpos($f_name,"-") == false){
    $fnames[] = $f_name;
  }
  else{
    $bol1 = explode("-",$f_name)[0];
    $bol1 = (int)explode("_",$f_name)[1];
    if ($bol1 == 1)
    {
      $fnames[] = $f_name;
    }
  }
}






  $reference_srg = "SELECT ref_no FROM sales_flat_order_grid  WHERE increment_id = '".$increment_id."'";
  $reference = $readConnection->fetchOne($reference_srg);

  $product_qty_srg = "select count(order_id)  from sales_flat_order_item  where order_id = ".$order_id;
  $product_qty =  $readConnection->fetchOne($product_qty_srg);


  $order = Mage::getModel('sales/order')->load($order_id);

  $order_created_at     = $order->getCreatedAt();
  $order_created_at2 = date("d-m-Y h:i:sa", strtotime($order_created_at));
  $order_created_at3 = date("d-m-Y", strtotime($order_created_at));
  
  $shipping_desc  = $order->getShippingDescription();
  $shipping_desc = trim(explode("-",$shipping_desc)[0]);


  $shipping_method =  $order->getShippingMethod();


  $order_customer_mail  = $order->getCustomerEmail();
  $customer_id          = $order->getCustomerId();

  if ($store_id == "15")
  {
      $name = 'Ttrepro B.V.';
  }
  if ($store_id == "16")
  {
      $name = 'Snellermedia B.V.';
  }
  

  $customer = Mage::getModel('customer/customer')->load($customer_id);

  $client_id            = $customer->getClientId(); 

  $billingAddress = $order->getBillingAddress();
  $billing_company = $billingAddress->getCompany();
  $billing_street  = $billingAddress->getStreet()[0];

  $billing_customer_name =   trim($billingAddress->getFirstname() . ' ' . $billingAddress->getLastname()); 




  $shippingAddress = $order->getShippingAddress();
  $company        = $shippingAddress->getCompany();  
  $street         = $shippingAddress->getStreet()[0];
  $post_code      = $shippingAddress->getPostcode();
  $city           = $shippingAddress->getCity();
  $country        = $shippingAddress->getCountryId();

  $fark = 0;
  if ($billing_company !== $company){
    $fark = 1;
  }
  if ($billing_street !== $street){
    $fark = 1;
  }

  $customer_name = trim($shippingAddress->getFirstname() . ' ' . $shippingAddress->getLastname());
  
  $shipping_cost  = $order->getShippingAmount();
  $subtotal       = $order->getSubtotal();
$subtotal = $subtotal + $shipping_cost;
  $tax_amount     = $order->getTaxAmount();
  $grand_total    = $order->getGrandTotal();


$tarih_arr = [];
foreach ($order->getAllItems() as $item) {
      $id             = $item->getId();
      $product_name   = $item->getName();
      $product_sku    = $item->getSku();  
      $product_price  = number_format($item->getPrice(),2);  
      $qty            = (int)$item->getQtyOrdered(); 
      $row_total      = number_format($qty  * $product_price,2) ;
      $opts = $item->getProductOptions()["options"];


        

      $options_str = "";
  
      $quote_id_srg = "SELECT quote_item_id FROM sales_flat_order_item WHERE item_id = ".$id ;  
      $quote_id = $readConnection->fetchOne($quote_id_srg);
    
      $base_url = Mage::getBaseUrl();
      $link = $base_url."service/get_date.php?qid=".$quote_id;
  
      $curl = curl_init();
      // Set some options - we are passing in a useragent too here
      curl_setopt_array($curl, [
          CURLOPT_RETURNTRANSFER => 1,
          CURLOPT_URL =>  $link,
          CURLOPT_USERAGENT => 'Codular Sample cURL Request',
          CURLOPT_SSL_VERIFYPEER => FALSE
      ]);
      // Send the request & save response to $resp
      
      $tarih_val = curl_exec($curl);
      $tarih_arr[] = $tarih_val;
}

usort($tarih_arr, function($a, $b) {
    $dateTimestamp1 = strtotime($a);
    $dateTimestamp2 = strtotime($b);

    return $dateTimestamp1 < $dateTimestamp2 ? -1: 1;
});

$delivery_time = $tarih_arr[0];


if (strpos($delivery_time,"1970") == true){
  $delivery_time = $grid_tarih;
}
if ($delivery_time == "")
{
    $delivery_time = $grid_tarih;
}



$mpdf = new \Mpdf\Mpdf();
$html = '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Page Title</title>
<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container" style="margin-top:50px">
	<div style="width:250px;height:200px;float:left">';

if ($fark == 0 && $store_id == "15")
{
     $html .=   '<img src="../skin/frontend/sm_market/default/images/yellow/logo.png" />
	              <br>
	               <br>';
}

if ($fark == 0 && $store_id == "16")
{
     $html .=   '<img src="https://snellermedia.ams3.digitaloceanspaces.com/html/skin/frontend/sneller/default/images/sneller-logo.png" />
	              <br>
	               <br>';
}
  
    $html .= '<strong style="font-weight:bold">PAKBON</strong>
    <br>
    <br>
    <b style="font-size:11px">'.$order_created_at2.'</b>
    <br>
    <br>
    
    <table class="table" style="font-size:11px">
        <tbody>
            <tr>
                <td>Bestelling</td>
                <td>:</td>
                <td>'.$increment_id.'</td>
            </tr>
            
            <tr>
                <td>Referentie</td>
                <td>:</td>
                <td>'.$reference.'</td>
            </tr>
            
            <tr>
                <td>Orderdatum</td>
                <td>:</td>
                <td>'.$order_created_at3.'</td>
            </tr>
            
            <tr>
                <td>Bezorgdatum</td>
                <td>:</td>
                <td>'.$delivery_time.'</td>
            </tr>
            
            <tr>
                <td>Klantnummer&nbsp;</td>
                <td>:&nbsp;</td>
                <td>'.$client_id.'</td>
            </tr>';
    
if ($fark == 0){
  $html .= ' <tr>
                <td>Account</td>
                <td>:</td>
                <td>'.$order_customer_mail.'</td>
            </tr>';
} 
           
                  
                  
  $html .= '</tbody>
    </table>
    
    
    
    
    
<strong style="font-weight:bold">Bezorgadres</strong>
 
 <br>
 <br>
	  <strong style="font-size:11px">'.$company.'</strong>
	  <br>
    <b style="font-size:11px">'.$customer_name.'</b>
    <br>
	  <b style="font-size:11px">'.$street.'</b>
	  <br>
	  <b style="font-size:11px">'.$post_code.' '.$city.' '.$country.'</b>
	</div>';
if ($fark == 0 && $store_id == "15")
{
          $html .= '<div style="width:200px;height:200px;float:right;font-size:11px">
	
            <b style="color:red">Bezoekadres: </b>
            <a>TT Repro BV, </a>
            <br>
            <a>Molensteijn 5 D, 3454 PT De Meern</a>
            <br>
            <br>
              <b style="color:red">Telefoon: </b>
            <a>+31 (0) 30 666 49 64</a>
            <br>
            <br>

            <b style="color:red">E-mail: </b>
            <a>info@ttrepro.nl</a>
            <br>
            <br>

            <b style="color:red">ING Bank: </b>
            <a>NL96 INGB 0006 429 489</a>
            <br>
              <b style="color:red">BIC: </b>
            <a>INGBNL2A</a>
            <br>
              <br>
               <b style="color:red">KvK: </b>
            <a>60.161.396</a>
            <br> 

            <b style="color:red">BTW nr: </b>
            <a>NL 853.789.B.01</a>
            <br> 
    
	
	</div>';
}

if ($fark == 0 && $store_id == "16")
{
          $html .= '<div style="width:200px;height:200px;float:right;font-size:11px">
	
               <b style="color:red">Bezoekadres: </b>
                <a>Snellermedia BV, </a>
                <br>
                <a>Ondiep-Zuidzijde 6, 3551BW Utrecht</a>
                <br>
                <br>
                  <b style="color:red">Telefoon: </b>
                <a>+31 (0) 85 773 19 68</a>
                <br>
                <br>

                <b style="color:red">E-mail: </b>
                <a>info@snellermedia.nl</a>
                <br>
                <br>

                <b style="color:red">Bank Knab: </b>
                <a>NL70 KNAB 0280 6797 85</a>
                <br>
                  <b style="color:red">BIC: </b>
                <a>KNABNL2B</a>
                <br>
                  <br>
                   <b style="color:red">KvK: </b>
                <a>61.815.101</a>
                <br> 

                <b style="color:red">BTW nr: </b>
                <a>NL 854.500.686.B.01</a>
                <br> 
    
	
	</div>';
}



	$html .= '</div>

<div class="container" style="height:30px;margin-top:10px">
  <div style="border-top:1px solid gray;border-bottom:1px solid gray">
      <b style="line-height:30px;font-size:12px;height:30px;padding:10px;margin:10px">Order : '.$increment_id .'</b>
  </div>
</div>
<div class="container" style="margin-top:10px">
  <table class="table bordered" style="font-size:11px;text-align:center">
    <thead>
      <tr>
        <th>ID</th>
        <th>Referentie</th>
        <th colspan="4" style="text-align:left;padding:10px">Product</th>
        <th style="text-align:right;padding:10px">Aantal</th>
        
      </tr>
    </thead>
    <tbody>';
 
$knm = 1;
foreach ($order->getAllItems() as $item) {
      $id             = $item->getId();
      $product_id     = $item->getProductId(); 
      $product_name   = $item->getName();
      $product_sku    = $item->getSku();  
      $product_price  = number_format($item->getPrice(),2);  
      $qty            = (int)$item->getQtyOrdered(); 
      $row_total      = number_format($qty  * $product_price,2) ;
  $opts = $item->getProductOptions();


  
  $options_str = "";
    
      $base_url = Mage::getBaseUrl();
      $link = $base_url."service/get_date.php?qid=".$item->getQuoteItemId();
  
      $curl = curl_init();
      // Set some options - we are passing in a useragent too here
      curl_setopt_array($curl, [
          CURLOPT_RETURNTRANSFER => 1,
          CURLOPT_URL =>  $link,
          CURLOPT_USERAGENT => 'Codular Sample cURL Request',
          CURLOPT_SSL_VERIFYPEER => FALSE
      ]);
      // Send the request & save response to $resp
      $tarih_val = curl_exec($curl);
  
    $file_name_srg = "SELECT file_name FROM infogratic_uploadfilelist WHERE quote_id = ".$item->getQuoteItemId();    
    $file_name = $readConnection->fetchOne($file_name_srg);
    $file_name = explode(".",$file_name)[0];
  
    $files = $readConnection->fetchAll("SELECT id,quote_id,fname,file_qty,download_thumbnail_link FROM infogratic_uploadfilelist WHERE quote_id = ".$item->getQuoteItemId());
  
  $ref_srg = "SELECT refstr FROM infogratic_refnumber WHERE refnumber = ".$item->getQuoteItemId();
  $ref = $readConnection->fetchOne($ref_srg);
  if (is_null($ref) || strlen($ref) == 0){
      $ref = '';
  }
  

     $product_type_srg = "select (select value  from eav_attribute_option_value where option_id = t1.value) as atr_val from catalog_product_entity_int as t1  where entity_id = ".$item->getProduct()->getId()." and attribute_id = (select attribute_id from eav_attribute where attribute_code = 'product_type')";
     $product_type_snc = $readConnection->fetchOne($product_type_srg);

          $output = "";
          $labels = [];

          $billing_company_up = strtoupper($billing_company);

          //echo $billing_company_up;

          //$ara = strpos($billing_company_up,"SNELLERMEDIA");

          $ara = contains("SNELLERMEDIA",$billing_company_up);
          
          
          if ($ara)
          {
            //echo "snellermedia";

            //echo $item->getQuoteItemId();

            $product_options_srg = "select product_options from sales_flat_order_item where quote_item_id = ".$item->getQuoteItemId();
            $product_options = $readConnection->fetchOne($product_options_srg);
            $product_options_array = unserialize($product_options);

            if (array_key_exists("options", $product_options_array))
            {
              $output_options = $product_options_array["options"];
              foreach ($output_options as $output_option)
              {
                 $__label = $output_option["label"];
                 $__value = $output_option["value"];

                 $__label_up = strtoupper($__label);
                 if ($__label_up !== 'AANTAL ORGINEEL' && $__label_up !== 'PRODUCTIEDAGEN')
                 {
                    $output .= $__label." : ".$__value."<br>";
                 }

                 
              }


              if (strpos($output,"leverdatum") == -1)
              {
                  $output .= "leverdatum : ".$delivery_time; 
              }

            }
          }
          else
          {
            $base_url = Mage::getBaseUrl();
            $link = $base_url."/service/get_option.php";
          

       


            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $link);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, true);

            $data = array(
                'qid' => $item->getQuoteItemId()
            );

            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    
            $output = curl_exec($ch);
            $info = curl_getinfo($ch);
            curl_close($ch);

          

            $base_url = Mage::getBaseUrl();
            $link = $base_url."service/get_date.php?qid=".$quote_id;
        
            $curl = curl_init();
            // Set some options - we are passing in a useragent too here
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => 1,
                CURLOPT_URL =>  $link,
                CURLOPT_USERAGENT => 'Codular Sample cURL Request',
                CURLOPT_SSL_VERIFYPEER => FALSE
            ]);
            // Send the request & save response to $resp
            $leverdatum = curl_exec($curl);
            Mage::log($leverdatum."----".$increment_id,null,"l1.txt");

            $output .= "leverdatum : ".$leverdatum;
          }

        
  
          
  Mage::log($quote_id."----".$increment_id,null,"l1.txt");
  
        


      
      if ($product_sku == "invoiceproduct")
      {
          $output = "";
          $_options = $opts["options"];
          foreach ($_options as $_option)
          {
              $_label = $_option["label"];
              $_value = $_option["value"];
              if ($_label == "Breedte" || $_label == "Hoogte")
              {
                $output .=  $_label.":".$_value."cm<br>"; 
              }
              else
              {
                $output .=  $_label.":".$_value."<br>";   
              }
              
          }
      }
  

  foreach ($files as $file){
    $fquoteid = $file["quote_id"];
    $fname = $file["fname"];
    $file_qty = (int)$file["file_qty"];
    
    if ($file_qty == 0)
    {
        $srg = "SELECT qty_ordered FROM sales_flat_order_item where quote_item_id = ".$fquoteid;
        $file_qty = (int)$readConnection->fetchOne($srg);
    }
    
    
    $download_thumbnail_link = $file["download_thumbnail_link"];
    $f_id = $file["id"];
      
    $img_srg = "SELECT t2.download_thumbnail_link FROM infogratic_uploadfilelist AS t1 
                  LEFT JOIN infogratic_uploadfilelist AS t2
                  ON t2.quote_id = t1.quote_id AND t2.type_qty = t1.type_qty

                  WHERE t1.type_qty > 0 and t1.order_id2 = '".$increment_id."' AND t1.id = ".$f_id;
                  
    

    
     $imgs = $readConnection->fetchCol($img_srg);

    
    
          if (in_array($fname,$fnames))
          {
            if (is_ready($readConnection,$fname) == 1){
              
                        //echo "ready";
                        //echo $output;
                        //exit;

                        $html .= '<tr>
                          <td style="padding:10px;border-top:2px solid gray;text-align:left"  >'.$fname.'</td>
                          <td style="padding:10px;border-top:2px solid gray;text-align:left"  >'.$ref.'</td>
                          <td style="padding:10px;border-top:2px solid gray;text-align:left" colspan="4">  
                          <a>'.$product_name.'</a><br><br><div>'.$output.'</div><br>';
                          
                          if (count($imgs) == 0){
                            $img = $readConnection->fetchOne("SELECT download_thumbnail_link FROM infogratic_uploadfilelist WHERE id = ".$f_id);
                            if (strlen($img) > 4){
                                $html .= "<br><img src='".$img."'  style='max-width:400px;max-height:100px' />";
                            }
                          }
                          
                          if (count($imgs) == 1){
                            if (strlen($imgs[0]) > 4){
                                $html .= "<br><img src='".$imgs[0]."'  style='max-width:400px;max-height:100px' />";
                            }
                          }
                          if (count($imgs) > 1){
                              $html .= "<br>";
                              foreach ($imgs as $img){
                                  $html .= "<img src='".$img."'  style='max-width:150px;max-height:100px;margin-right:20px;float:left' />";
                              }
                                
                          }
                          
                          
                 
                        $knm++;


                        $html .= '            
                                  </td>
                                  <td style="padding:10px;border-top:2px solid gray;text-align:right">'.$file_qty.'</td>


                              </tr>';
          }
          }
    

    
    
    
  }
  
  
  


  


  
    }
       



$shipping_text = "";
if ($shipping_desc == 'Dhl'){
  $shipping_text = "Dhl standaard levering (volgende werkdag geleverd)";
}
else{
  $shipping_text = $shipping_desc;
}
        
  $html .= '

    </tbody>
  </table>

</div>



</body>
</html>
	
		
	';



$mpdf->WriteHTML($html);

if ($fark == 0 && $store_id == "15")
{
    $footer_2 = "<div style='width:100%;border-top:2px solid black;font-size:10px;font-weight:bold;text-align:center'><b>Op al onze aanbiedingen, aanvaarding van opdrachten, mededelingen en overeenkomsten zijn de Algemene Leveringsvoorwaarden TT Repro BV van toepassing zoals deze zijn gedeponeerd bij de K.v.K. te Utrecht.</b></div>";
    $mpdf->SetHTMLFooter($footer_2);  
}

if ($fark == 0 && $store_id == "16")
{
    $footer_2 = "<div style='width:100%;border-top:2px solid black;font-size:10px;font-weight:bold;text-align:center'><b>Op al onze aanbiedingen, aanvaarding van opdrachten, mededelingen en overeenkomsten zijn de Algemene Leveringsvoorwaarden Snellermedia B.V. van toepassing zoals deze zijn gedeponeerd bij de K.v.K. te Utrecht.</b></div>";
    $mpdf->SetHTMLFooter($footer_2);  
}



//echo $html;



//$mpdf->Output();

//$mpdf->saveAs("1.pdf");
if ($store_id == "15")
{
    $pdf_location = Mage::getBaseDir()."/media/pdf/package_".$increment_id.".pdf";
}

if ($store_id == "16")
{
    $pdf_location = Mage::getBaseDir()."/media/pdf_snellermedia/snellermedia_package_".$increment_id.".pdf";
}




Mage::log($pdf_location,null,"l1.txt");

if (file_exists($pdf_location)){
  unlink($pdf_location);
}

$out_path = "";
if ($store_id == "15")
{
      $out_path = $base_url.'media/pdf/package_'.$increment_id.'.pdf';
      $mpdf->Output('../media/pdf/package_'.$increment_id.'.pdf','F');
}

if ($store_id == "16")
{
      $out_path = $base_url.'media/pdf_snellermedia/snellermedia_package_'.$increment_id.'.pdf';
      $mpdf->Output('../media/pdf_snellermedia/snellermedia_package_'.$increment_id.'.pdf','F');
}


//$mpdf->Output();

$output = [];
$output["stat"] = "ok";
$output["out_path"] = $out_path;
echo json_encode($output);



//$mpdf->Output('package_'.$increment_id.'.pdf','D');

function contains($needle, $haystack)
{
    return strpos($haystack, $needle) !== false;
}



?>