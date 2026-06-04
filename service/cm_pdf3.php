<?php
require_once  '../vendor/autoload.php';
//$increment_id = $_POST["oid"];
$increment_id = '2022007640';
exit;


include("../code/productionprocess/connection.php");
include("../code/productionprocess/fetch.php");


  $discount_srg = "SELECT grand_total FROM sales_creditmemo_grid WHERE order_increment_id = '".$increment_id."'";
  $discount = fetchOne($mysqli,$discount_srg);






  $invoice_number        = fetchOne($mysqli,"SELECT increment_id FROM sales_invoice_grid WHERE order_increment_id = '".$increment_id."'");  
  $credit_invoice_number = fetchOne($mysqli,"SELECT increment_id FROM sales_creditmemo_grid WHERE order_increment_id = '".$increment_id."'");
  $credit_invoice_tarih = fetchOne($mysqli,"SELECT created_at FROM sales_creditmemo_grid WHERE order_increment_id = '".$increment_id."'");


  $order_id_srg = "select entity_id from sales_order where increment_id = '".$increment_id."'";
	$order_id = fetchOne($mysqli,$order_id_srg);

 
  $reference_srg = "SELECT ref_no FROM sales_order_grid  WHERE increment_id = '".$increment_id."'";
  $reference = fetchOne($mysqli,$reference_srg);

  $product_qty_srg = "select count(order_id)  from sales_order_item  where order_id = ".$order_id;

 
  $product_qty =  fetchOne($mysqli,$product_qty_srg);




  $order = Mage::getModel('sales/order')->load($order_id);
  
  $creditMemos = Mage::getResourceModel('sales/order_creditmemo_collection');
  $creditMemos->addFieldToFilter('order_id', $order->getId());
  $creditMemos->setOrder('created_at','DESC');
  $creditMemos->load();

  $grand_total = $order->getGrandTotal();
  $shipping_cost = $order->getShippingAmount();
  




  $order_created_at     = $order->getCreatedAt();
  $order_created_at2 = date("d-m-Y h:i:sa", strtotime($order_created_at));
  $order_created_at3 = date("d-m-Y", strtotime($order_created_at));
  
  $shipping_desc  = $order->getShippingDescription();
  $shipping_desc = trim(explode("-",$shipping_desc)[0]);


  $shipping_method =  $order->getShippingMethod();


  $order_customer_mail  = $order->getCustomerEmail();
  $customer_id          = $order->getCustomerId();

  $name = 'Ttrepro B.V.';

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
  $telephone      = $shippingAddress->getTelephone();

  $fark = 0;
  if ($billing_company !== $company){
    $fark = 1;
  }
  if ($billing_street !== $street){
    $fark = 1;
  }

  $customer_name = trim($shippingAddress->getFirstname() . ' ' . $shippingAddress->getLastname());
  
  $shipping_cost  = fetchOne($mysqli,"SELECT shipping_amount FROM sales_creditmemo WHERE increment_id = (SELECT increment_id FROM sales_creditmemo_grid WHERE order_increment_id = '".$increment_id."')");
  $subtotal       = fetchOne($mysqli,"SELECT subtotal FROM sales_creditmemo WHERE increment_id = (SELECT increment_id FROM sales_creditmemo_grid WHERE order_increment_id = '".$increment_id."')");
  //$subtotal = $subtotal + $shipping_cost;
  $tax_amount     = fetchOne($mysqli,"SELECT tax_amount FROM sales_creditmemo WHERE increment_id = (SELECT increment_id FROM sales_creditmemo_grid WHERE order_increment_id = '".$increment_id."')");
  $grand_total    = fetchOne($mysqli,"SELECT grand_total FROM sales_creditmemo WHERE increment_id = (SELECT increment_id FROM sales_creditmemo_grid WHERE order_increment_id = '".$increment_id."')");










$tarih_arr = [];
$kargosuz = 0;

foreach ($order->getAllItems() as $item) {
      $product_name   = $item->getName();
      $product_sku    = $item->getSku(); 
      if ($product_sku == 'invoiceproduct'){
          $kargosuz = 1;
      }
}



foreach ($order->getAllItems() as $item) 
{
      $product_name   = $item->getName();

      $product_sku    = $item->getSku();  
      $product_price  = number_format($item->getPrice(),2);  
      $qty            = (int)$item->getQtyOrdered(); 
      $row_total      = number_format($item->getRowTotal(),2) ;
      $opts = $item->getProductOptions()["options"];

      $options_str = "";

      foreach ($opts as $opt){
        Mage::log( $opt,null,"inc2.txt");
               $opt_label = $opt["label"];
               $opt_value = $opt["value"];

            if ($opt_label == 'leverdatum'){
              $tarih_val = trim(explode(" ",$opt_value)[1]);
              $tarih_arr[] = $tarih_val;
            }


      }
}

usort($tarih_arr, function($a, $b) {
    $dateTimestamp1 = strtotime($a);
    $dateTimestamp2 = strtotime($b);

    return $dateTimestamp1 < $dateTimestamp2 ? -1: 1;
});

$delivery_time = $tarih_arr[0];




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

//if ($fark == 0){

$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);
    $html .= '<img src="../skin/frontend/sm_market/default/images/yellow/logo.png" /><br>
	  <br>';
//}





$html .= '
  
    <strong style="font-weight:bold">Credit Factuur</strong>
    <br>
    <br>
    <b style="font-size:11px">'.$credit_invoice_tarih.'</b>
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
                <td>Factuur</td>
                <td>:</td>
                <td>'.$invoice_number.'</td>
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
            </tr>
            
            <tr>
                <td>Account</td>
                <td>:</td>
                <td>'.$order_customer_mail.'</td>
            </tr>
        </tbody>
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
	  <b style="font-size:11px">'.$post_code.' '.$city.','.$country.'</b>
    <br>
    <b style="font-size:11px">'.$telephone.'</b>
	</div> ';

//if ($fark == 0){
    $html .= '
            <div style="width:200px;height:200px;float:right;font-size:11px">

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

//}

$html .= '</div>

<div class="container" style="height:30px;margin-top:10px">
  <div style="border-top:1px solid gray;border-bottom:1px solid gray">
      <b style="line-height:30px;font-size:12px;height:30px;padding:10px;margin:10px">Order : '.$increment_id .'</b>
     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
     
     <b style="line-height:30px;font-size:12px;height:30px;padding:10px;margin:100px">Credit Factuur Nummer : '.$credit_invoice_number .'</b>
  </div>
</div>
<div class="container" style="margin-top:10px">
  <table class="table bordered" style="font-size:11px;text-align:center">
    <thead>
      <tr>
        <th>ID</th>
        <th>Reference</th>
        <th colspan="4" style="text-align:center;padding:10px">Product</th>
        <th style="text-align:center;padding:10px">Aantal</th>
        <th style="text-align:center;padding:10px">Prijs per eenheid</th>
        <th style="text-align:center;padding:10px">Prijs</th>
      </tr>
    </thead>
    <tbody>';
$yasakli = ["Aantal","Aantal orgineel","Oplage per ontwerp","uit standaard formaten of voer zelf je formaat in (B x H cm)","Calculate","Productiedagen","Options","go on","Go on"]; 
$knm = 1;


foreach ($creditMemos as $item)
{
    
      $id             = $item->getEntityId();
    
  
      $item_result = fetchAll($mysqli,"SELECT name,sku,price,qty,row_total,order_item_id,product_id FROM sales_creditmemo_item WHERE parent_id = ".$id);
    
      var_dump($item_result);
  

  
  
  
      if (count($item_result) == 0)
      {
        
      }
      else
      {
        
        foreach ($item_result as $item_res){
          
        
          $product_name   = $item_res["name"];
          $product_sku    = $item_res["sku"];
          $product_price  = $item_res["price"];
          $qty            = (int)$item_res["qty"];  
          $row_total      = number_format($item_res["row_total"],2); 
          $order_item_id  = $item_res["order_item_id"];
          $product_id     = $item_res["product_id"];
          $quote_item_id  = $item_res["order_item_id"];
       
        
      
        
        
        
        
          $product_type_srg = "select (select value  from eav_attribute_option_value where option_id = t1.value) as atr_val from catalog_product_entity_int as t1  
                                where entity_id = ".$product_id." and attribute_id = (select attribute_id from eav_attribute where attribute_code = 'product_type')";
          $product_type_snc = fetchOne($mysqli,$product_type_srg);
        
        
     
        
          $opts = unserialize(fetchOne($mysqli,"SELECT product_options2 FROM sales_order_item WHERE item_id = ".$order_item_id));
          if ($opts["options"])
          {
              $opts = $opts["options"];
          }  
        
        

        
          
        
        

           $options_str = "";

     
          $labels = [];
                
            foreach ($opts as $opi) {
                  if (strlen($opi['label']) > 1){
                    $labels[] = $opi['label'];
                  }
            } 
        
        

        
        $quote_srg = "select refstr from infogratic_refnumber where refnumber = ".$quote_item_id;
   
        
        $ref_per = fetchOne($mysqli,$quote_srg);
        
 
        
        
                      if ($product_type_snc !== 'spandoekframe')
        {
                       if (!in_array('Options', $labels)){
                    $dizi = [];
                    for ($i = 1000; $i < 1090;$i++){
                        $dizi[] = $i;
                    }
                    $dizi_ar = implode(",", $dizi);
                    $srg =  "select t1.title from catalog_product_option_title as t1 
                                                left join catalog_product_option as t2 
                                                on t1.option_id = t2.option_id 
                                where t2.sort_order in (".$dizi_ar.") 
                                    and t1.store_id = 0 
                                    and t2.product_id = ".$product_id." 
                                        order by t2.sort_order;";
                         
                         echo $srg;
                         
                    $result = fetchCol($mysqli,$srg,"title");
                    foreach ($result as $res) {
                        $yasakli[] = $res;
                    }
             }
          else{
             
                $opt2s = $item->getProductOptions()["options"];
                $Options;
            
              if ($opt2s)
              {
                
              
                foreach ($opt2s as $opt2){
                  $opt2label =  $opt2["label"];
                  $opt2value =  $opt2["value"];
                  
                  if ($opt2label == 'Options'){
                    $Options = $opt2value;
                  }
                  
                }
              
            
                  for ($i = 1000; $i < 1090;$i++){
                        $dizi[] = $i;
                   }
                    $dizi_ar = implode(",", $dizi);
            
            
            $srg2 = "SELECT title from catalog_product_option_title as t1 
                                                left join catalog_product_option as t2 
                                                on t1.option_id = t2.option_id 
                                where t2.sort_order IN (".$dizi_ar.") 
                                    and t1.store_id = 0 
                                    and t2.product_id = ".$product_id." 
                                    AND t2.option_id NOT IN (".$Options.")
                                        order by t2.sort_order";
            
            
            
                               $result = fetchCol($mysqli,$srg2,"title");
                    foreach ($result as $res) {
                        $yasakli[] = $res;
                    }
            
              }
            
            
          }
        }
        
               foreach ($opts as $op){

                
                           $opt_label = $op["label"];
                           $opt_value = $op["value"];

                        if (strlen($opt_label) > 1){
                            if (!in_array($opt_label,$yasakli)){
                              if ($opt_value !== '0'){
                                  $options_str .= $opt_label.": ".$opt_value.", ";
                              }  


                            }
                        }

                    

                  }
        
        
        
                                        $html .= '       <tr>
                                  <td style="padding:10px;border-top:2px solid gray">'.$knm.'-'.$product_qty.'</td>
                                  <td style="padding:10px;border-top:2px solid gray">'.$ref_per.'</td>
                                  <td style="padding:10px;border-top:2px solid gray" colspan="4">  <a>'.$product_name.'</a>
                                        <br><br>
                                        <a>'.$options_str.'</a>
                                        <br>';
                        $knm++;
                        $thumbnail_srg = "select thumbnail_file_link from infogratic_uploadfilelist where quote_id = (select quote_item_id from sales_order_item where item_id = ".$id.")";
                        $thumbnail = fetchOne($mysqli,$thumbnail_srg);

                        if (strlen($thumbnail) > 0){
                            // $html .=  '<img src="'.$thumbnail.'" style="max-width:300px;max-height:150px" />';
                        }

                        if ($discount_ == 0){
                          $row_total = str_replace(",","",$row_total);

                          $qty = $qty * -1;
                          $product_price = "€ " .number_format(($product_price * -1),2);
                          $row_total = "€ " .number_format(($row_total * -1),2);
                        }
                        else{
                          //$row_total = str_replace(",","",$row_total);
                 




                          $row_total = -1 * ( $grand_total  * $row_total) ;
                          echo $row_total;


                          $product_price = number_format(($row_total / $qty),2);
                          $row_total = number_format($row_total,2) ;

                          $qty = $qty * -1;


                        }
        
                 $html .= '            
                              </td>
                              <td style="padding:10px;border-top:2px solid gray">'.$qty.'</td>

                              <td style="padding:10px;border-top:2px solid gray"><a>'.$product_price.'</a><a1>&nbsp;p/s</a1></td>
                              <td style="padding:10px;border-top:2px solid gray">'.$row_total.'</td>

                          </tr>';
        
        
      }
      }
  
     $knm++;
   
}

        

$shipping_text = "";
if ($shipping_desc == 'Dhl'){
  $shipping_text = "Dhl standaard levering (volgende werkdag geleverd)";
}
else{
  $shipping_text = $shipping_desc;
}

$shipping_cost_pr;
$subtotal_pr;
$tax_amount_pr;
$grand_total_pr;


if ($discount_ == 0){
  $shipping_cost_pr = "- €  ".number_format($shipping_cost,2);
  $subtotal_pr = '- € '.number_format($subtotal + $shipping_cost,2);
  $tax_amount_pr = '- € '.number_format($tax_amount,2);
  $grand_total_pr = '- € '.number_format($grand_total,2);
}
else{
  $subtotal = str_replace(",","",$subtotal);
  $grand_total = str_replace(",","",$grand_total);

  $shipping_cost_pr =  '- € '.number_format(($grand_total  * $shipping_cost),2);
  $subtotal_pr =  '- € '.number_format(($grand_total * $subtotal),2);
  $tax_amount_pr =  '- € '.number_format(($grand_total * $tax_amount),2);
  $grand_total_pr = '- € '.number_format($discount_,2);

}


if ($kargosuz == 0)
{
        $html .= '<tr style="border-top:2px solid black">
              <td colspan="8" style="text-align:left;border-top:2px solid black;padding-top:10px;border-bottom:2px solid black;padding-bottom:10px">
              <b>'.$shipping_text.'</b></td>
              <td style="border-top:2px solid black;padding-top:10px;border-bottom:2px solid black;padding-bottom:10px">'.$shipping_cost_pr.'</td>
        </tr>';

}
        
//$subtotal_pr  =  "-  € 5.00";

  $html .= '       <tr>
       <td colspan="5"></td>
          <td colspan="3" style="text-align:left;padding:5px;background-color:palegreen"><b>Totaal excl. btw</b></td>
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><b>'.$subtotal_pr .'</b></td>
        </tr>
        
        <tr>
          <td colspan="5"></td>
          <td colspan="3"  style="text-align:left;padding:5px;background-color:palegreen"><a>BTW (21%)</a></td>
    
          <td style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>'.$tax_amount_pr.'</a></td>
        </tr>
        
        <tr>
          <td colspan="5"></td>
          <td colspan="3"  style="text-align:left;padding:5px;background-color:palegreen">Totaal incl. btw </td>
          <td  style="text-align:left;padding:5px;background-color:palegreen;text-align:right"><a>'.$grand_total_pr.'</a></td>
        </tr>
    </tbody>
  </table>

</div>



</body>
</html>
	
		
	';


echo $html;

//exit;
$mpdf->WriteHTML($html);

//if ($fark == 0){
    $footer_2 = "<div style='width:100%;border-top:2px solid black;font-size:10px;font-weight:bold;text-align:center'><b>Op al onze aanbiedingen, aanvaarding van opdrachten, mededelingen en overeenkomsten zijn de Algemene Leveringsvoorwaarden TT Repro BV van toepassing zoals deze zijn gedeponeerd bij de K.v.K. te Utrecht.</b></div>";
    $mpdf->SetHTMLFooter($footer_2);
//}

//$mpdf->Output();

//$mpdf->saveAs("1.pdf");
$mpdf->Output('../media/pdf/creditfactuur_'.$credit_invoice_number.'.pdf','F');

echo "https://ttrepro.nl/media/pdf/creditfactuur_".$credit_invoice_number.".pdf";
///exit;




$customer_email = $order_customer_mail;


send_order_mail($mysqli,$increment_id,$customer_email,$name,$customer_name,$delivery_time,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,$billing_customer_name,$credit_invoice_number,$invoice_number);

echo "send";



$emails = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess/infograticproductionprocess', Mage::app()->getStore());

$email_dizi = explode(",",$emails);

foreach($email_dizi as $email_d){
              send_order_mail($mysqli,$increment_id,$email_d,$name,$customer_name,$delivery_time,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,$billing_customer_name,$credit_invoice_number,$invoice_number);



}




function send_order_mail($mysqli,$increment_id,$email,$name,$customer_name,$date,$shippingAddress,$order_id,$reference,$shipping_method,$country,$telephone,
                         $billing_customer_name,$credit_invoice_number,$invoice_number){
    
    $pdf_path = Mage::getBaseDir('base') . '/media/pdf/creditfactuur_'.$credit_invoice_number.'.pdf';
    $mail = new Zend_Mail('utf-8');



$base_url = Mage::getBaseUrl();
$base_url = str_replace("index.php/","",$base_url);

 $mailBody   = '<div style="width: 100%;
    height: 60px;
    background-color: #0090e3;">
                    <a style="    box-sizing: border-box;
    color: white;
    background-color: #fc5100;
    text-decoration: none;
    padding: 10px;
    line-height: 60px;
    margin-left: 20px;">Ttrepro B.V.</a>
                  </div>';
  
            $mailBody = '<style>.tooltip {
            position: relative;
            display: inline-block;
            border-bottom: 1px dotted black;
          }

          .tooltip .tooltiptext {
            visibility: hidden;
            width: 120px;
            background-color: red;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px 0;

            /* Position the tooltip */
            position: absolute;
            z-index: 1;
          }

          .tooltip:hover .tooltiptext {
            visibility: visible;
          }
          </style>
        <div width:100%><img alt="Ttrepro Digital Printing" src="'.$base_url.'skin/frontend/sm_market/default/images/yellow/logo.png"></div>';

  
     $order_content = Mage::app()->getLayout()->createBlock('cms/block')->setBlockId('credit_invoice_text')->toHtml();
  
   

  
  
    $sirket_adi        = $shippingAddress->getCompany();  
    $adresi_ve_ev_no         = $shippingAddress->getStreet()[0];
    $posta_kodu      = $shippingAddress->getPostcode();
    $sehir_adi           = $shippingAddress->getCity();

  $customer_name = trim($shippingAddress->getFirstname() . ' ' . $shippingAddress->getLastname());


 
  
    $posta_kodu_sehir_adi = trim($posta_kodu." ".$sehir_adi);

    $base_url = Mage::getBaseUrl();
    $base_url = str_replace("index.php/","",$base_url); 

    $order_link = $base_url."sales/order/view/order_id/".$order_id."/";
    $bestellingnummer_link = "<a href='".$order_link."'> ordernummer ".$increment_id."</a>";
  
    $my_account_link    = "<a href='".$order_link."'>Mijn TT Repro</a>";
    $bestelstatus_link  = "<a href='".$order_link."'>Bekijk je bestelstatus</a>";
  
    $order_content = str_replace("{ordernumm}",$increment_id,$order_content);
    $order_content = str_replace("{invoicenumm}",$invoice_number,$order_content);
  
    $order_content = str_replace("{customer_name}",$billing_customer_name,$order_content);
    $order_content = str_replace("{date}",$date,$order_content);
    $order_content = str_replace("{bestellingnummer}",$bestellingnummer_link,$order_content);
    $order_content = str_replace("{Mijn account}",$my_account_link,$order_content);
    $order_content = str_replace("{Bekijk je bestelstatus}",$bestelstatus_link,$order_content);
  
  
    $order_content = str_replace("{sirket adi}",$sirket_adi,$order_content);
    $order_content = str_replace("{musterismi ve soy ismi}",$customer_name,$order_content);
    $order_content = str_replace("{adresi ve ev numarasi}",$adresi_ve_ev_no,$order_content);
    $order_content = str_replace("{posta kodu sehir ismi}",$posta_kodu_sehir_adi,$order_content);
    $order_content = str_replace("{country}",$country,$order_content);
    $order_content = str_replace("{telephone}",$telephone,$order_content);
  
    $mailBody  .= $order_content;
  
  
    $store = Mage::app()->getStore();
    $store_name = 'Ttrepro B.V.';
  
    $subject = $store_name." - Credit factuur.: ".$credit_invoice_number." for order: ".$increment_id;
  
     $pdf_path = Mage::getBaseDir()."/media/pdf/creditfactuur_".$credit_invoice_number.".pdf";
     $file_path = "creditfactuur_".$credit_invoice_number; 
      
        $model = Mage::getModel("emailsend/infograticemailsend");
        $model->setEmail($email);
        $model->setMailbody($mailBody);
        $model->setSubject($subject);
        $model->setIncrementId($increment_id); 
        $model->setPdfPath($pdf_path); 
        $model->setFilePath($file_path);
        $model->setStat(1);
        $model->setType(3);
        $snc = $model->save();
    
        $snc_id = $snc->id;
        $store_id = $readConnection->fetchOne("select store_id from sales_order where increment_id = '".$increment_id."'");  
  
        if ($store_id == "15")
        {
            $writeConnection->query("update infogratic_emailsend set storeid = 1 where id = ".$snc_id);
        }
        
        if ($store_id == "16")
        {
            $writeConnection->query("update infogratic_emailsend set storeid = 2 where id = ".$snc_id);
        }
        
  
  
        //file_get_contents($base_url."emailsend/index/emailsend");

}









?>
