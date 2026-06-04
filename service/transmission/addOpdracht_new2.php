<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();


$client = new SoapClient('http://portal.trans-mission.nl/webservices/TMSOnline.wsdl', array('soap_version' => SOAP_1_2,'trace' => 1));
$oLogin = new stdClass();
$oLogin->username = 'info@ttrepro.nl';
$oLogin->password = 'TTREP345408';
$oLogin->depot = '4100';
$oLogin->verlader ='345408';



getDefinities ($client,$oLogin);

function getDefinities ($client,$oLogin) {
    // getDefinities geeft als respons de definities van stamtabellen, zendingsoorten, plusdiensten en verzendeenheden
    try {
        $res  = $client->getDefinities($oLogin);
        print_array($res);
        }
    catch (SoapFault $error ) {
          print 'Er is een foutmelding opgetreden: ' . $error->getMessage();
        }
    }

    function print_array($array) {
    print '<pre>';
    print_r($array);
    print '<pre>';
    }
exit;



$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$url = "https://backoffice.trans-mission.nl/webservices/tmsonline.php";

$output = [];

$qi          = $_POST["qid"];
$qty          = (int)$_POST["qty"];
$nrcollo      = $_POST["nrcollo"];
$gewicht      = $_POST["gewicht"];
$lengte       = $_POST["lengte"];
$breedte      = $_POST["breedte"];
$hoogte       = $_POST["hoogte"];


$qid_srg = "select quote_id from infogratic_uploadfilelist where id = ".$qi;
$qid = $readConnection->fetchOne($qid_srg);


/*$qid          = 34006;
$qty          = 1;
$nrcollo      = "COL";
$gewicht      = 5;
$lengte       = 100;
$breedte      = 30;
$hoogte       = 30;*/


//$qid = 25637;
$order_id_srg = "select order_id from sales_flat_order_item where quote_item_id = ".$qid;
Mage::log($order_id_srg,null,"order_id_srg.txt");


$order_id = $readConnection->fetchOne($order_id_srg);






$order = Mage::getModel('sales/order')->load($order_id);

$storeId = (int)$order->getStoreId();

$increment_id = $order->getIncrementId();

$ref_no_srg = "select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'";
$referentie = $readConnection->fetchOne($ref_no_srg);


$billingAddress = $order->getBillingAddress();
$billing_company = $billingAddress->getCompany();
$billing_street  = $billingAddress->getStreet()[0];

$billing_customer_name =   trim($billingAddress->getFirstname() . ' ' . $billingAddress->getLastname()); 
$billing_post_code      = $billingAddress->getPostcode();
$billing_city           = $billingAddress->getCity();
$billing_country        = $billingAddress->getCountryId();
$billing_telephone      = $billingAddress->getTelephone();
$order_customer_mail  = $order->getCustomerEmail();

$shippingAddress = $order->getShippingAddress();
$shipping_company        = $shippingAddress->getCompany();  
$shipping_street         = $shippingAddress->getStreet()[0];
$shipping_post_code      = $shippingAddress->getPostcode();
$shipping_house_number   = $shippingAddress->getHouseNumber();
$shipping_city           = $shippingAddress->getCity();
$shipping_country        = $shippingAddress->getCountryId();
$shipping_telephone      = $shippingAddress->getTelephone();

$fark = 0;
if ($billing_company !== $shipping_company){
    $fark = 1;
}
if ($billing_street !== $shipping_street){
    $fark = 1;
}

$afznaam = ""; 
$afznaam2 = ""; 
$afzstraat = ""; 
$afzhuisnr = ""; 
$afzpostcode = ""; 
$afzplaats = ""; 
$afzland = ""; 
$afztelefoon =  ""; 
$afzemail = "";
Mage::log($fark."----".$storeId,null,"fark.txt");


if ($fark == 0 && $storeId == 15)
{
    $afznaam = "Ttrepro"; 
    $afznaam2 = "B.V."; 
    $afzstraat = "Molensteijn"; 
    $afzhuisnr = "5d"; 
    $afzpostcode = "3454PT"; 
    $afzplaats = "De Meern"; 
    $afzland = "NL"; 
    $afztelefoon = "030 666 4964"; 
    $afzemail = "info@ttrepro.nl";
}
if ($fark == 0 && $storeId == 16)
{
    $afznaam = "Snellermedia"; 
    $afznaam2 = "B.V."; 
    $afzstraat = "Ondiep-Zuidzijde"; 
    $afzhuisnr = "6"; 
    $afzpostcode = "3551BW"; 
    $afzplaats = "Utrecht"; 
    $afzland = "NL"; 
    $afztelefoon = "+31 85 773 1968"; 
    $afzemail = "info@snellermedia.nl";
}


if ($fark == 1)
{
    $afznaam = $billing_company; 
    $afznaam2 = " "; 
    $afzstraat = $billing_street; 
    $afzhuisnr = ""; 
    $afzpostcode = $billing_post_code; 
    $afzplaats = $billing_city; 
    $afzland = $billing_country; 
    $afztelefoon = $billing_telephone; 
    $afzemail = $order_customer_mail;
	
	
    //$childstore_id_srg = "select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'";
    //$childstore_id = $readConnection->fetchOne($childstore_id_srg);
	
    $childstore_id_srg = "select childstore_order_id from sales_flat_order_grid where increment_id = '".$increment_id."'";
    $childstore_id = $readConnection->fetchOne($childstore_id_srg);
  

	if (strpos($billing_company,"Snellermedia") !== false)
	{
		$reference_id_srg = "select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'";
		$reference_id = $readConnection->fetchOne($reference_id_srg);
		
        
        file_put_contents("afz.txt",$reference_id."--ref---".PHP_EOL,FILE_APPEND);
        //$mysqli2 = new mysqli("87.76.17.86","snellerm_sneller","SaladsTenetsBesotsSkip46","snellerm_sneller");


		//$billing_address_id_srg = "SELECT  billing_address_id FROM sales_flat_order WHERE increment_id = '".$reference_id."'";
		
        $mysqli2 = new mysqli("195.201.203.24","tcechcaawa","w62hPDz5sz","tcechcaawa");
        $billing_address_id_srg = "SELECT  billing_address_id FROM sales_order WHERE increment_id = '".$childstore_id."'";
        $billing_address_id = fetchOne($mysqli2,$billing_address_id_srg);
		
		
		$billingAddress_srg = "SELECT * FROM sales_order_address WHERE entity_id = ".$billing_address_id;
		 
		
		$billingAddress = fetchAll($mysqli2,$billingAddress_srg);
		$billingAddress = $billingAddress[0];

    


        $quote_id_srg = "select quote_id from sales_order where increment_id = '".$childstore_id."'";
        $quote_id = fetchOne($mysqli2,$quote_id_srg);



        $srg = "select sender,sender_firstname,sender_lastname,sender_company,sender_street,sender_postcode,sender_house_number,sender_toevoeging,sender_city,sender_telephone,sender_country_id from quote_settings where quote_id = ".$quote_id;

        $afzender = fetchAll($mysqli2,$srg);

        $__sender               = "";
        $__sender_firstname     = "";
        $__sender_lastname      = "";
        $__sender_company       = "";
        $__sender_street        = "";
        $__sender_postcode      = "";
        $__sender_house_number  = "";
        $__sender_toevoeging    = "";
        $__sender_city          = "";
        $__sender_telephone     = "";
        $__sender_country_id    = "";
        if (count($afzender) >  0)
        {
            $afzender               = $afzender[0];
            $__sender               = $afzender["sender"];
            $__sender_firstname     = $afzender["sender_firstname"];
            $__sender_lastname      = $afzender["sender_lastname"];
            $__sender_company       = $afzender["sender_company"];
            $__sender_street        = $afzender["sender_street"];
            $__sender_postcode      = $afzender["sender_postcode"];
            $__sender_house_number  = $afzender["sender_house_number"];
            $__sender_toevoeging    = $afzender["sender_toevoeging"];
            $__sender_city          = $afzender["sender_city"];
            $__sender_telephone     = $afzender["sender_telephone"];
            $__sender_country_id    = $afzender["sender_country_id"];
        }

        if (strlen($__sender_firstname) > 0 && strlen($__sender_lastname) > 0)
        {
            $afznaam        = $__sender_company; 
            $afznaam2       = $__sender_firstname." ".$__sender_lastname;

            if (strlen($afznaam) == 0)
            {
                $afznaam    = $__sender_firstname;
                $afznaam2   = $__sender_lastname; 
            }
            $afzstraat      = $__sender_street; 
            $afzhuisnr      = trim($__sender_house_number." ".$__sender_toevoeging);
            $afzpostcode    = $__sender_postcode; 
            $afzplaats      = $__sender_city; 
            $afzland        = $__sender_country_id; 
            $afztelefoon    = $__sender_telephone; 
            $afzemail       = $billingAddress["email"];
        }
        else
        {
            $afznaam        = $billingAddress["company"]; 
            $afznaam2       = $billingAddress["firstname"]." ".$billingAddress["lastname"];
        
            if (strlen($afznaam) == 0)
            {
                $afznaam    = $billingAddress["firstname"]; 
                $afznaam2   = $billingAddress["lastname"]; 
            }

            $afzstraat      = $billingAddress["street"]; 
            $afzhuisnr      = $billingAddress["house_number"]; 
            $afzpostcode    = $billingAddress["postcode"]; 
            $afzplaats      = $billingAddress["city"]; 
            $afzland        = $billingAddress["country_id"]; 
            $afztelefoon    = $billingAddress["telephone"]; 
            $afzemail       = $billingAddress["email"];
        }
    }
}





file_put_contents("afz.txt",$increment_id."--afznaam---".$afznaam.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afznaam---".$afznaam2.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzstraat---".$afzstraat.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzhuisnr---".$afzhuisnr.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzpostcode---".$afzpostcode.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzplaats---".$afzplaats.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzland---".$afzland.PHP_EOL,FILE_APPEND);




$shipping_country = str_replace("ë","e",$shipping_country);


if ($shipping_house_number == "")
{
    file_put_contents("hata.txt",$increment_id." de hata var.house number olmadığı icin transmission ie gonderemiyorum");
    
    $hata_email = "asener1980@gmail.com";
    $subject = $increment_id." de hata var.house number olmadığı icin transmission ie gonderemiyorum";
      $mailbody = $subject;
      send_hata_email($hata_email,$subject,$mailbody);
    
    
    exit;
    
}



$geanaam      = $shipping_company; 
$geanaam2     = " "; 
$geastraat    = $shipping_street; 
$geahuisnr    = $shipping_house_number; 
$geapostcode  = $shipping_post_code;
$geaplaats = $shipping_city;
$gealand = $shipping_country;
$geatelefoon = $shipping_telephone; 
$geaemail    = "";




file_put_contents("afz.txt",$increment_id."--afznaam---".$shipping_company.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afznaam---".PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzstraat---".$shipping_street.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzhuisnr---".PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzpostcode---".$shipping_post_code.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzplaats---".$shipping_city.PHP_EOL,FILE_APPEND);
file_put_contents("afz.txt",$increment_id."--afzland---".$shipping_country.PHP_EOL,FILE_APPEND);
// 0 bas

//exit;

$client = new SoapClient('http://portal.trans-mission.nl/webservices/TMSOnline.wsdl', array('soap_version' => SOAP_1_2,'trace' => 1));
$oLogin = new stdClass();
$oLogin->username = 'info@ttrepro.nl';
$oLogin->password = 'TTREP345408';
$oLogin->depot = '4100';
$oLogin->verlader ='345408';

// 0 bit


// 1 bas 

$oOpdracht = new stdClass();

$oOpdracht->type='T';
$oOpdracht->nrorder=$increment_id;
$oOpdracht->instructie='';
$oOpdracht->rembours='';

// 1 bit

// 2 bas
  

$oOpdracht->afznaam=$afznaam;
$oOpdracht->afznaam2=$afznaam2;
$oOpdracht->afzstraat=$afzstraat;
$oOpdracht->afzhuisnr=$afzhuisnr;
$oOpdracht->afzpostcode=$afzpostcode;
$oOpdracht->afzplaats=$afzplaats;
$oOpdracht->afzland=$afzland;
$oOpdracht->afztelefoon=$afztelefoon;
$oOpdracht->afzemail=$afzemail;


// 2 bit



// 3 bas

Mage::log($afznaam."-----".$geanaam,null,"tt1.txt");

$oOpdracht->geanaam=$geanaam;
$oOpdracht->geanaam2=$geanaam2;
$oOpdracht->geastraat=$geastraat;
$oOpdracht->geahuisnr=$geahuisnr;
$oOpdracht->geapostcode=$geapostcode;
$oOpdracht->geaplaats=$geaplaats;
$oOpdracht->gealand=$gealand;
$oOpdracht->geatelefoon=$geatelefoon;
$oOpdracht->geaemail=$geaemail;


// 3 bit



// 4 bas

for ($a = 0 ; $a < $qty;$a++)
{
  Mage::log($a,null,"aa.txt");
  
    $oRegel = new stdClass();

    $oRegel->nrcollo = ($a + 1); // collo volgnummer (tevens regelnummer)
    $oRegel->vrzenh = $nrcollo;
    $oRegel->gewicht = $gewicht;
    $oRegel->lengte = $lengte;
    $oRegel->breedte = $breedte;
    $oRegel->hoogte = $hoogte;
    $oRegel->referentie = $referentie;
    $oRegel->omsverp = '';
    $oRegel->omruilen = 'N';

    $oOpdracht->aRegel[$oRegel->nrcollo]=$oRegel;
}

// 4 bit


$label_name = "transmission_label_".$increment_id.".pdf";
$tracking_number  = addOpdracht($client,$oLogin,$oOpdracht,$label_name);

if ($fark == 1)
{
    if (strpos($billing_company,"Snellermedia") !== false)
    {
        $link = "https://apisn.snellermedia.nl/code/productionprocess/prepare_mail/invoice_mail.php";
        $__post_data = "om=".$childstore_id."&tracking=".$tracking_number."&method=customshipping_customshipping&packagecount=".$qty;
        
        file_put_contents("afz.txt",$__post_data."--afzland---".$afzland.PHP_EOL,FILE_APPEND);
        post_data($link,$__post_data);
    }    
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


function addOpdracht ($client,$oLogin,$oOpdracht,$label_name) 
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
      
        echo json_encode($output);
      exit;
           
        }
    }





 


    $fee  = (string)trim($_POST["fee"]);
    $fee = str_replace(",",".",$fee);

  

    
    $resource = Mage::getSingleton("core/resource");
    $readConnection = $resource->getConnection("core_read");
    $writeConnection = $resource->getConnection("core_write");
    
    $order_id_srg = "select order_id from sales_flat_order_item where quote_item_id = :quote_id";
    $binds = array(
                   'quote_id' => $qid
                   );
    $results = $writeConnection->query($order_id_srg,$binds);
    $order_id = fetchone_manual($results,'order_id');
    
    
    
    $base_shipping_amount_srg = "select base_shipping_amount from sales_flat_order where entity_id = :order_id";
    $binds2 = array('order_id' => $order_id);
        
    $shipping_amount = $writeConnection->query($base_shipping_amount_srg,$binds2);
    $base_shipping_amount = fetchone_manual($shipping_amount,'base_shipping_amount');


    if (strlen($fee) == 0){
        $fee = $base_shipping_amount;
    }


    $order = Mage::getModel('sales/order')->load($order_id);
    
    $fee = (float)$fee;

    $order->setShippingAmount($fee);
    $order->setBaseShippingAmount($fee);

    $shipping_tax_amount = $fee * 0.21;
    $order->setBaseShippingTaxAmount($shipping_tax_amount);
    $order->setShippingTaxAmount($shipping_tax_amount);


    $top_shipping_amount = $fee + $shipping_tax_amount;

    $order->setShippingInclTax($top_shipping_amount);
    $order->setBaseShippingInclTax($top_shipping_amount);
    
    
    $dhl_shipping_description = trim(Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess5/infograticproductionprocess50', Mage::app()->getStore()));

    $order->setShippingDescription($dhl_shipping_description);
    $order->setShippingMethod("transmission_transmission");
   
    if (strlen($fee) == 0){
      $fee = 0;
    }
    
$val3 = $fee;
$base_tax_amount = 0;

                  if ($base_shipping_amount !== $val3){
                        $diff1 = (float)$top_shipping_amount - ((float)$base_shipping_amount * 1.21);
                        
                        Mage::log("6---".$diff1,null,"debug.txt");
                        $diff2 = ((float)$base_shipping_amount * 1.21) - (float)$top_shipping_amount;
                        Mage::log("7---".$diff2,null,"debug.txt");


                        if ($diff1 > 0){
                          Mage::log("7---",null,"debug.txt");
                          $new_grand_total = $order->getGrandTotal() + $diff1;
                          Mage::log("8---".$new_grand_total,null,"debug.txt");
                          
                          $base_subtotal = $order->getBaseSubtotal() + $val3;
                          Mage::log("8a---".$base_subtotal,null,"debug.txt");
                          
                          $base_tax_amount = $base_subtotal * 0.21;
                          
                          
                          $order->setGrandTotal($new_grand_total);
                          $order->setBaseGrandTotal($new_grand_total);
                          $order->setBaseTotalPaid(0); 
                          $order->setTotalPaid(0); 
                          
                          Mage::log("9---".$new_grand_total,null,"debug.txt"); 
                          
                    
                        }

                        if ($diff1 < 0){
                             Mage::log("10---",null,"debug.txt");
                             $new_grand_total = $order->getGrandTotal() - $diff2;
                             Mage::log("11---".$new_grand_total,null,"debug.txt"); 
                             $order->setGrandTotal($new_grand_total);
                             Mage::log("12---".$new_grand_total,null,"debug.txt"); 
                          
                          
                             $base_subtotal = $order->getBaseSubtotal();
                             Mage::log("13---".$base_subtotal,null,"debug.txt"); 
                          
                            Mage::log("14---".$val3,null,"debug.txt"); 
                          
                          
                            $base_subtotal = $order->getBaseSubtotal()+ $val3;
                            Mage::log("15---".$base_subtotal,null,"debug.txt");  
                          
                          
                            // extra baslangic
                             $order->setBaseGrandTotal($new_grand_total);
                             $order->setBaseTotalPaid(0); 
                             $order->setTotalPaid(0); 
                          
                            //extra bitis
                          
                          
                            $base_subtotal = $order->getBaseSubtotal() + $val3;
                               Mage::log("16---".$base_subtotal,null,"debug.txt");
                          
                            $base_tax_amount = $base_subtotal * 0.21;
                          Mage::log("17---".$base_tax_amount,null,"debug.txt");
                        }

                        if ($diff1 == 0)
                        {
                            $base_subtotal = $order->getBaseSubtotal() + $order->getBaseShippingAmount();
                            $base_tax_amount = $base_subtotal * 0.21;
                        }

                  }
                  else{
                          $base_subtotal = $order->getBaseSubtotal() + $order->getBaseShippingAmount();
                          $base_tax_amount = $base_subtotal * 0.21;
                  }
                  $order->setLastShippingAmount($base_shipping_amount);

                  $billing_country_id = $order->getBillingAddress()->getCountryId();
                  

                  if ($billing_country_id == 'NL')
                  {
                        $order->setTaxAmount($base_tax_amount);
                        // $order->setBaseTaxAmount($base_tax_amount);
                        $order->save();
                  }
                  else
                  {
                      $order->setTaxAmount(0);
                      $order->setBaseTaxAmount(0);
                      $order->setShippingTaxAmount(0);
                      $order->save();
                  }
               


    $set_custom_shipping_fee_srg = "update sales_flat_order set last_shipping_amount = '".$base_shipping_amount."' where entity_id = ".$order_id;
    $writeConnection->query($set_custom_shipping_fee_srg);



    $order = Mage::getModel('sales/order')->load($order_id);
   







    $reference_no_srg = "select ref_no from sales_flat_order_grid where increment_id = '".$increment_id."'";
    $reference_no = $readConnection->fetchOne($reference_no_srg);


    

    $shippingAddress = $order->getShippingAddress();
   // Mage::log($shippingAddress,null,"shata.txt");


    


    $storeId = $order->getStore()->getId();
    

   
    
Mage::log("1",null,"knm1.txt");
   
    $url = Mage::getBaseUrl()."service/shipinvoice.php";
    $curl = curl_init();
    
Mage::log("2",null,"knm1.txt");

   $a_username = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess60');
   $a_password = Mage::getStoreConfig('infograticproductionprocess/infograticproductionprocess6/infograticproductionprocess61');

    Mage::log("3",null,"knm1.txt");


   $ip = "";
   if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
      $ip = $_SERVER['HTTP_CLIENT_IP'];
   } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
      $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
   } else {
      $ip = $_SERVER['REMOTE_ADDR'];
   }
Mage::log("4",null,"knm1.txt");
    
    curl_setopt_array($curl, array(
                                   CURLOPT_URL => $url,
                                   CURLOPT_RETURNTRANSFER => true,
                                   CURLOPT_ENCODING => "",
                                   CURLOPT_MAXREDIRS => 10,
                                   CURLOPT_TIMEOUT => 30,
                                   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                   CURLOPT_CUSTOMREQUEST => "POST",
                                   CURLOPT_POSTFIELDS => "order_id=".$order_id."&ip=".$ip."&user=".$a_username."&pass=".$a_password,
                                   CURLOPT_SSL_VERIFYPEER => FALSE 
                                   ));
    
    $response = curl_exec($curl);
    $err = curl_error($curl);
    
    curl_close($curl);
    
    if ($err) {
        //echo "cURL Error #:" . $err;
        
        $output["stat"] = "fail";
        $output["msg"] = $err;
        echo json_encode($output);
      
      
      
    } else {
        //echo $response;
    }
   
    Mage::log("5",null,"knm1.txt");
    
    
    $url = Mage::getBaseUrl()."service/shiptransmission.php";
    $curl = curl_init();
    
    
    curl_setopt_array($curl, array(
                                   CURLOPT_URL => $url,
                                   CURLOPT_RETURNTRANSFER => true,
                                   CURLOPT_ENCODING => "",
                                   CURLOPT_MAXREDIRS => 10,
                                   CURLOPT_TIMEOUT => 30,
                                   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                   CURLOPT_CUSTOMREQUEST => "POST",
                                   CURLOPT_POSTFIELDS => "order_id=".$order_id."&ip=".$ip."&user=".$a_username."&pass=".$a_password."&tracking_no=".$tracking_number."&carrier_code=custom&ship_title=Transmission&comment=",
                                   CURLOPT_HTTPHEADER => array(
                                                               "Postman-Token: d57b5640-250c-40bc-b2d8-2bf3badec8f4",
                                                               "cache-control: no-cache"
                                                               ),
                                    CURLOPT_SSL_VERIFYPEER => FALSE
                                   ));


    
    $response = curl_exec($curl);
    $err = curl_error($curl);
    
    curl_close($curl);
    
    if ($err) {
       // echo "cURL Error #:" . $err;
        
        $output["stat"] = "fail";
        $output["msg"] = $err;
        echo json_encode($output);
      
    } else {
       // echo $response;
    }
    
    
        $binds = array(
                   'increment_id' => $increment_id
                   );



    $update_srg = "update infogratic_uploadfilelist set customerdidntupload     = 0,
    wewilldesign            = 0,
    waitingforfile          = 0,
    fileisnotgood           = 0,
    checkforfile            = 0,
    
    printed                 = 0,
    confection              = 0,
    packaging               = 0,
    delivery                = 0,
    deliveredtologistic     = 1,
    completed               = 0
    where order_id2 = :increment_id and delivery = 1;";
    

    $writeConnection->query($update_srg,$binds);


    
    
    $aktif_state_srg = "select state from sales_flat_order where entity_id = :order_id;";
    $binds = array(
                   'order_id' => $order_id
                   );
    $results = $writeConnection->query($aktif_state_srg,$binds);
    $aktif_state = fetchone_manual($results,'state');
    
    $aktif_state = explode("_",$aktif_state)[0];
    $yeni_state = $aktif_state."_deliveredtologist";
    
    
    $update_srg = "update sales_flat_order set status = :yeni_state where entity_id = :order_id and status <> :yeni_state;";
    $binds = array(
                   'order_id'   => $order_id,
                   'yeni_state' => $yeni_state
                   );
    $writeConnection->query($update_srg,$binds);
    
    $update_srg2 = "update sales_flat_order_grid set status = :yeni_state where entity_id = :order_id and status <> :yeni_state";
    $binds = array(
                   'order_id'   => $order_id,
                   'yeni_state' => $yeni_state
                   );
    $writeConnection->query($update_srg2,$binds);
    
    $insert_srg = "insert into exact_que2 (id,typee) values (:order_id,0)";
    $binds = array(
                   'order_id'   => $order_id
                   );
    $writeConnection->query($insert_srg,$binds);
    
    
    
    
    function fetchone_manual($results,$name){
        $snc = "";
        while($result = $results->fetch()) {
            $snc = $result[$name];
        }
        return $snc;
    }

    
function XMLtoArray($XML)
{
    $xml_parser = xml_parser_create();
    xml_parse_into_struct($xml_parser, $XML, $vals);
    xml_parser_free($xml_parser);
    // wyznaczamy tablice z powtarzajacymi sie tagami na tym samym poziomie
    $_tmp='';
    foreach ($vals as $xml_elem) {
        $x_tag=$xml_elem['tag'];
        $x_level=$xml_elem['level'];
        $x_type=$xml_elem['type'];
        if ($x_level!=1 && $x_type == 'close') {
            if (isset($multi_key[$x_tag][$x_level]))
                $multi_key[$x_tag][$x_level]=1;
            else
                $multi_key[$x_tag][$x_level]=0;
        }
        if ($x_level!=1 && $x_type == 'complete') {
            if ($_tmp==$x_tag)
                $multi_key[$x_tag][$x_level]=1;
            $_tmp=$x_tag;
        }
    }
    // jedziemy po tablicy
    foreach ($vals as $xml_elem) {
        $x_tag=$xml_elem['tag'];
        $x_level=$xml_elem['level'];
        $x_type=$xml_elem['type'];
        if ($x_type == 'open')
            $level[$x_level] = $x_tag;
        $start_level = 1;
        $php_stmt = '$xml_array';
        if ($x_type=='close' && $x_level!=1)
            $multi_key[$x_tag][$x_level]++;
        while ($start_level < $x_level) {
            $php_stmt .= '[$level['.$start_level.']]';
            if (isset($multi_key[$level[$start_level]][$start_level]) && $multi_key[$level[$start_level]][$start_level])
                $php_stmt .= '['.($multi_key[$level[$start_level]][$start_level]-1).']';
            $start_level++;
        }
        $add='';
        if (isset($multi_key[$x_tag][$x_level]) && $multi_key[$x_tag][$x_level] && ($x_type=='open' || $x_type=='complete')) {
            if (!isset($multi_key2[$x_tag][$x_level]))
                $multi_key2[$x_tag][$x_level]=0;
            else
                $multi_key2[$x_tag][$x_level]++;
            $add='['.$multi_key2[$x_tag][$x_level].']';
        }
        if (isset($xml_elem['value']) && trim($xml_elem['value'])!='' && !array_key_exists('attributes', $xml_elem)) {
            if ($x_type == 'open')
                $php_stmt_main=$php_stmt.'[$x_type]'.$add.'[\'content\'] = $xml_elem[\'value\'];';
            else
                $php_stmt_main=$php_stmt.'[$x_tag]'.$add.' = $xml_elem[\'value\'];';
            eval($php_stmt_main);
        }
        if (array_key_exists('attributes', $xml_elem)) {
            if (isset($xml_elem['value'])) {
                $php_stmt_main=$php_stmt.'[$x_tag]'.$add.'[\'content\'] = $xml_elem[\'value\'];';
                eval($php_stmt_main);
            }
            foreach ($xml_elem['attributes'] as $key=>$value) {
                $php_stmt_att=$php_stmt.'[$x_tag]'.$add.'[$key] = $value;';
                eval($php_stmt_att);
            }
        }
    }
    return $xml_array;
}

$output["stat"] = "ok";
  
echo json_encode($output);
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
function send_hata_email($email,$subject,$mailbody)
{
    $url = 'https://api.elasticemail.com/v2/email/send';
    $post = [];
    $post["from"] = 'info@ttrepro.nl';
    $post["fromName"] = 'Ttrepro B.V.';

    $post["apikey"] = 'BE49F205AAD68F716C56E676A972407D8452080EEEA0E57A19BFE726BAEABEF6123C3A52B729B3DFC1593AA09A68BE2B'; 
    $post["subject"] = $subject;
    $post["bodyHtml"] = $mailbody;
    $post["bodyText"] = 'Text Body';
    $post["to"] = $email;
    $post["isTransactional"] = false;
   
        
        $ch = curl_init();
            
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $post,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_SSL_VERIFYPEER => false
        ));
        
        $result=curl_exec ($ch);
        curl_close ($ch);
  
    
}