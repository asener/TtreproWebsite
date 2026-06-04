<?php
require_once  '../vendor/autoload.php';
$increment_id = $_POST["oid"];
//$increment_id = "2022008429";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("../code/productionprocess/connection.php");
include("../code/productionprocess/fetch.php");


$store_id_srg = "select store_id from sales_order where increment_id = '".$increment_id."'";
$store_id = fetchOne($mysqli,$store_id_srg,"store_id");
 





  $order_id_srg = "select entity_id from sales_order where increment_id = '".$increment_id."'";
  $order_id = fetchOne($mysqli,$order_id_srg,"entity_id");

$grid_tarih = fetchOne($mysqli,"select delivery_time from sales_order_grid where increment_id = '".$increment_id."'","delivery_time");



$grid_tarih = explode(" ",$grid_tarih)[0];

$dt = new DateTime($grid_tarih);
$grid_tarih =  $dt->format('d-m-Y');





 
      $srg = "select t2.order_id ,GROUP_CONCAT(t1.refstr) as refstr
                from infogratic_refnumber as t1
                left join sales_order_item as t2 
                on t2.quote_item_id = t1.refnumber  where order_id is not NULL AND order_id IN (SELECT entity_id  FROM sales_order_grid WHERE ref_no IS NULL OR ref_no = '') group by t2.order_id";

     $result = fetchAll($mysqli,$srg);


$kayit_srg = "SELECT COUNT(quote_item_id) FROM sales_order_item WHERE order_id = 
                (SELECT entity_id FROM sales_order WHERE increment_id = '".$increment_id."')";


     foreach ($result as $res) {
                $order_id2 = $res["order_id"];
                $refstr = $res["refstr"];

      
                
     } 
$language = 2;
  
/* bas */



   
/* bit */
  $reference_srg = "SELECT ref_no FROM sales_order_grid  WHERE increment_id = '".$increment_id."'";
  $reference = fetchOne($mysqli,$reference_srg,"ref_no");

  $product_qty_srg = "select count(order_id)  as coid from sales_order_item  where order_id = ".$order_id;
  $product_qty =  fetchOne($mysqli,$product_qty_srg,"coid");
    

  $order = fetchAll($mysqli,"select * from sales_order where entity_id = ".$order_id); 
  if (count($order) > 0)
  {
      $order = $order[0];
  }

  $order_created_at     = $order["created_at"];
  $order_created_at2 = date("d-m-Y h:i:sa", strtotime($order_created_at));
  $order_created_at3 = date("d-m-Y", strtotime($order_created_at));
  
  $shipping_desc  = $order["shipping_description"];
  $shipping_desc = trim(explode("-",$shipping_desc)[0]);


  $shipping_method =  $order["shipping_method"];

  $customer_id          = $order["customer_id"];  
  $customer_email_srg = "select email from customer_entity where entity_id = ".$customer_id;
  $order_customer_mail = fetchOne($mysqli,$customer_email_srg,"email");
 
 
   $billing_address_id = $order["billing_address_id"];   

  $billingAddress_srg = "select * from sales_order_address where entity_id = ".$billing_address_id;
  $billingAddress = fetchAll($mysqli,$billingAddress_srg);
  
  $billing_company = "";
  $billing_street = "";
  $billing_customer_name = "";
  if (count($billingAddress) > 0)
  {
      $billingAddress       = $billingAddress[0];
      $billing_company      = $billingAddress["company"];
      $billing_street       = $billingAddress["street"];
      $billing_house_number = $billingAddress["house_number"];
      $billing_toevoeging   = $billingAddress["toevoeging"];
      
      $billing_street = trim($billing_street." ".$billing_house_number." ".$billing_toevoeging);
      $billing_customer_name =   trim($billingAddress["firstname"]." ".$billingAddress["lastname"]); 
  }
  
  $billing_company_up = strtoupper($billing_company);
  

  if (strpos($billing_company_up,"SNELLERMEDIA") == false)
  {
      $name = 'Ttrepro B.V.';
  }
 else
  {
      $name = 'Snellermedia B.V.';
  }
  
  
  $client_id_atr_srg = "select attribute_id from eav_attribute where attribute_code = 'client_id'";
  $client_id_atr = fetchOne($mysqli,$client_id_atr_srg,"attribute_id");
  
  $client_id_srg = "select value from customer_entity_varchar where entity_id = ".$customer_id." and attribute_id = ".$client_id_atr;
 
  $client_id            = fetchOne($mysqli,$client_id_srg,"value"); 


 
  $shipping_address_id =  $order["shipping_address_id"];  
  
  $shippingAddress_srg = "select * from sales_order_address where entity_id = ".$shipping_address_id;
  $shippingAddress = fetchAll($mysqli,$shippingAddress_srg);

    $company = "";
    $street = "";
    $post_code = "";
    $city = "";
    $country = "";
    $customer_name = "";
  if (count($shippingAddress) > 0)
  {
      $shippingAddress = $shippingAddress[0];
      $company        = $shippingAddress["company"];
      $street         = $shippingAddress["street"];
      $house_number   = $shippingAddress["house_number"];
      $toevoeging     = $shippingAddress["toevoeging"];
      
      $street = trim($street." ".$house_number." ".$toevoeging);
      
      $post_code      = $shippingAddress["postcode"];
      $city           = $shippingAddress["city"];
      $country        = $shippingAddress["country_id"];
      $customer_name = trim($shippingAddress["firstname"]." ".$shippingAddress["lastname"]);
  }
  
  $fark = 0;
  if ($billing_company !== $company){
    $fark = 1;
  }
  if ($billing_street !== $street){
    $fark = 1;
  }

  
  
  $shipping_cost  = $order["shipping_amount"];
  $subtotal       = $order["subtotal"];
  $subtotal       = $subtotal + $shipping_cost;
  $tax_amount     = $order["tax_amount"];
  $grand_total    = $order["grand_total"];



  $delivery_time = $grid_tarih;

$order_production_day_srg = "select production_day from sales_order_grid where increment_id = '".$increment_id."'";
$order_production_day = fetchOne($mysqli,$order_production_day_srg,"production_day");

$holidays = fetchOne($mysqli,"select content from cms_block where identifier like '%holiday%'","content");
$holidays = str_replace("<p>","",$holidays);
$holidays = str_replace("</p>","",$holidays);
$holidays = explode(",",$holidays);

$tatil_gun = ["Zaterdag","Zondag"];
    
if ($order_production_day !== "0")
{
   for ($i = 1 ;$i < 20;$i++)
  {
    $day_before = date( 'Y-m-d', strtotime( $delivery_time . ' -'.$i.' day' ) );
    $dayname = date('D', strtotime($day_before));
      if (!in_array($day_before,$holidays) && !in_array($dayname,$tatil_gun))
      {
          $delivery_time = $day_before;
          $delivery_time = date("d/m/Y", strtotime($delivery_time));
          break;
      }
  } 
}
else
{
     $delivery_time = date("d/m/Y", strtotime($delivery_time));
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


if ($fark == 0 &&  strpos($billing_company_up,"SNELLERMEDIA") == false)
{
     $html .=   '<img src="../pub/media/logo/stores/19/TTREPRO_LOGO.png" />
                <br>
                 <br>';
}

if ($fark == 0 &&  strpos($billing_company_up,"SNELLERMEDIA") == true)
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
if ($fark == 0 && strpos($billing_company_up,"SNELLERMEDIA") == false)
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

if ($fark == 0 && strpos($billing_company_up,"SNELLERMEDIA") == true)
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

$order_items_srg = "select * from sales_order_item where order_id = ".$order_id;
$order_items = fetchAll($mysqli,$order_items_srg);

foreach ($order_items as $item)
{
    
        $id             = $item["item_id"];
        $product_id     = $item["product_id"]; 
        $product_name   = $item["name"];
        
       
        $product_sku    = $item["sku"];  
        $product_price  = number_format($item["price"],2);  
        $qty            = (int)$item["qty_ordered"]; 
        $row_total      = number_format($qty  * $product_price,2) ;
        $quote_item_id  = $item["quote_item_id"];
        $product_options          = $item["product_options2"];

        
    
   
  
    $file_name_srg = "SELECT file_name FROM infogratic_uploadfilelist WHERE quote_id = ".$quote_item_id;    
    $file_name = fetchOne($mysqli,$file_name_srg,"file_name");
    $file_name = explode(".",$file_name)[0];
  
    $files = fetchAll($mysqli,"SELECT id,quote_id,fname,file_qty,download_thumbnail_link FROM infogratic_uploadfilelist WHERE quote_id = ".$quote_item_id);
  
  $ref_srg = "SELECT refstr FROM infogratic_refnumber WHERE refnumber = ".$quote_item_id;
  $ref = fetchOne($mysqli,$ref_srg,"refstr");
  if (is_null($ref) || strlen($ref) == 0){
      $ref = '';
  }
  


          $output = "";
          $labels = [];

          $product_options_array = unserialize($product_options);

            if (@array_key_exists("options", $product_options_array))
            {
              $output_options = $product_options_array["options"];
              foreach ($output_options as $output_option)
              {
                 $__label = $output_option["atr_def"];
                 $__value = $output_option["atr_val"];

                 $__label_up = strtoupper($__label);
                 if ($__label_up !== 'AANTAL ORGINEEL' && $__label_up !== 'PRODUCTIEDAGEN' && $__label_up !== 'QTY'  && $__label_up !== 'LEVERDATUM')
                 {
                    $output .= $__label." : ".$__value."<br>";
                 }

                 
              }
            }
        
            foreach ($files as $file)
            {
                $fquoteid = $file["quote_id"];
                $fname = $file["fname"];
                $file_qty = (int)$file["file_qty"];
    
                if ($file_qty == 0)
                {
                    $srg = "SELECT qty_ordered FROM sales_order_item where quote_item_id = ".$fquoteid;
                    $file_qty = (int)fetchOne($mysqli,$srg,"qty_ordered");
                }
    
    
                $download_thumbnail_link = $file["download_thumbnail_link"];
                $f_id = $file["id"];
      
                $img_srg = "SELECT t2.download_thumbnail_link FROM infogratic_uploadfilelist AS t1 
                                LEFT JOIN infogratic_uploadfilelist AS t2
                                ON t2.quote_id = t1.quote_id AND t2.type_qty = t1.type_qty

                  WHERE t1.type_qty > 0 and t1.order_id2 = '".$increment_id."' AND t1.id = ".$f_id;
                  
    

    
                $imgs = fetchCol($mysqli,$img_srg,"download_thumbnail_link");
        
                $html .= '<tr>
                          <td style="padding:10px;border-top:2px solid gray;text-align:left"  >'.$fname.'</td>
                          <td style="padding:10px;border-top:2px solid gray;text-align:left"  >'.$ref.'</td>
                          <td style="padding:10px;border-top:2px solid gray;text-align:left" colspan="4">  
                          <a>'.$product_name.'</a><br><br><div>'.$output.'</div><br>';
                          
                if (count($imgs) == 0)
                {
                    $img = fetchOne($mysqli,"SELECT download_thumbnail_link FROM infogratic_uploadfilelist WHERE id = ".$f_id,"download_thumbnail_link");
                    
                    if (strlen($img) > 4)
                    {
                        $html .= "<br><img src='".$img."'  style='max-width:400px;max-height:100px' />";
                    }
                }
                          
                if (count($imgs) == 1)
                {
                    if (strlen($imgs[0]) > 4)
                    {
                        $html .= "<br><img src='".$imgs[0]."'  style='max-width:400px;max-height:100px' />";
                    }
                }
                if (count($imgs) > 1)
                {
                    $html .= "<br>";
                    foreach ($imgs as $img)
                    {
                        $html .= "<img src='".$img."'  style='max-width:150px;max-height:100px;margin-right:20px;float:left' />";
                    }
                }
                $knm++;
                $html .= '</td>
                                  <td style="padding:10px;border-top:2px solid gray;text-align:right">'.$file_qty.'</td>


                              </tr>';
          
          
    

    
    
    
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

if ($fark == 0 && strpos($billing_company_up,"SNELLERMEDIA") == false)
{
    $footer_2 = "<div style='width:100%;border-top:2px solid black;font-size:10px;font-weight:bold;text-align:center'><b>Op al onze aanbiedingen, aanvaarding van opdrachten, mededelingen en overeenkomsten zijn de Algemene Leveringsvoorwaarden TT Repro BV van toepassing zoals deze zijn gedeponeerd bij de K.v.K. te Utrecht.</b></div>";
    $mpdf->SetHTMLFooter($footer_2);  
}

if ($fark == 0 && strpos($billing_company_up,"SNELLERMEDIA") == true)
{
    $footer_2 = "<div style='width:100%;border-top:2px solid black;font-size:10px;font-weight:bold;text-align:center'><b>Op al onze aanbiedingen, aanvaarding van opdrachten, mededelingen en overeenkomsten zijn de Algemene Leveringsvoorwaarden Snellermedia B.V. van toepassing zoals deze zijn gedeponeerd bij de K.v.K. te Utrecht.</b></div>";
    $mpdf->SetHTMLFooter($footer_2);  
}



//echo $html;



//$mpdf->Output();

//$mpdf->saveAs("1.pdf");

    $pdf_location = "/www/wwwroot/ttrepro.nl/media/pdf/ppackage_".$increment_id.".pdf";









if (file_exists($pdf_location)){
  unlink($pdf_location);
}


      $out_path = 'https://ttrepro.nl/media/pdf/ppackage_'.$increment_id.'.pdf';
      $mpdf->Output('../media/pdf/ppackage_'.$increment_id.'.pdf','F');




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