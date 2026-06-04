<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("../../code/productionprocess/connection.php");
include("../../code/productionprocess/fetch.php");

$url = "https://backoffice.trans-mission.nl/webservices/tmsonline.php";

$output = [];


$qi          = $_POST["qid"];
$qty          = (int)$_POST["qty"];
$nrcollo      = $_POST["nrcollo"];
$gewicht      = $_POST["gewicht"];
$lengte       = $_POST["lengte"];
$breedte      = $_POST["breedte"];
$hoogte       = $_POST["hoogte"];
$fee  = (string)trim($_POST["fee"]);



/*

$qi          = 81501;
$qty          = 1;
$nrcollo      = "COL";
$gewicht      = 5;
$lengte       = 40;
$breedte      = 30;
$hoogte       = 5;
$fee  = "4.91";

*/

file_put_contents("afzz1.txt",json_encode($_POST).PHP_EOL,FILE_APPEND);





/*$qid          = 54843;
$qty          = 1;
$nrcollo      = "COL";
$gewicht      = 5;
$lengte       = 100;
$breedte      = 30;
$hoogte       = 30;
$fee          = 10.5;*/        




//$qid = 25637;

$order_id = "";
if (isset($_POST["oid"]))
{
    $order_id = $_POST["oid"];
}
else
{
    $qid_srg = "select quote_id from infogratic_uploadfilelist where id = ".$qi;
    $qid = fetchOne($mysqli,$qid_srg,"quote_id");
    $order_id_srg = "select order_id from sales_order_item where quote_item_id = ".$qid;
    $order_id = fetchOne($mysqli,$order_id_srg,"order_id");
}




$website_name_srg = "select website_name from sales_order_grid where entity_id = ".$order_id;
$website_name = fetchOne($mysqli,$website_name_srg);






$order_srg = "select * from sales_order where entity_id = ".$order_id;
$order = fetchAll($mysqli,$order_srg);
$order = $order[0];

$storeId = (int)$order["store_id"];

$increment_id = $order["increment_id"];

file_put_contents("afzz1.txt","increment_id : ".$increment_id.".__website name : ".$website_name.PHP_EOL,FILE_APPEND);

$ref_no_srg = "select ref_no from sales_order_grid where increment_id = '".$increment_id."'";
$referentie = fetchOne($mysqli,$ref_no_srg,"ref_no");



$billing_address_id = $order["billing_address_id"];   
$billingAddress_srg = "select * from sales_order_address where entity_id = ".$billing_address_id;
$billingAddress = fetchAll($mysqli,$billingAddress_srg);
$billingAddress = $billingAddress[0];


  

$billing_company = $billingAddress["company"];
$billing_company_up = strtoupper($billing_company);
$billing_street  = $billingAddress["street"];

$billing_customer_name =   trim($billingAddress["firstname"]." ".$billingAddress["lastname"]); 
$billing_post_code      = $billingAddress["postcode"];
$billing_city           = $billingAddress["city"];
$billing_country        = $billingAddress["country_id"];
$billing_telephone      = $billingAddress["telephone"];
$billing_house_number   = $billingAddress["house_number"];
$billing_toevoeging     = $billingAddress["toevoeging"];


$billing_house_number = trim($billing_house_number." ".$billing_toevoeging);


$order_customer_mail    = $order["customer_email"];



$shipping_address_id = $order["shipping_address_id"];   
$shippingAddress_srg = "select * from sales_order_address where entity_id = ".$shipping_address_id;
$shippingAddress = fetchAll($mysqli,$shippingAddress_srg);
$shippingAddress = $shippingAddress[0];


$shipping_company        = $shippingAddress["company"];
$shipping_customer_name = trim($shippingAddress["firstname"]." ".$shippingAddress["lastname"]);

$shipping_street         = $shippingAddress["street"];
$shipping_post_code      = $shippingAddress["postcode"];
$shipping_city           = $shippingAddress["city"];
$shipping_country        = $shippingAddress["country_id"];
$shipping_telephone      = $shippingAddress["telephone"];
$shipping_house_number   = $shippingAddress["house_number"];
$shipping_toevoeging   = $shippingAddress["toevoeging"];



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

file_put_contents("afx.txt","billing company : ".$billing_company_up.PHP_EOL,FILE_APPEND);

if ($fark == 0 && $website_name == 'Ttrepro')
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
//if ($fark == 0 && strpos($billing_company_up,"SNELLERMEDIA") == true)
if ($website_name == 'Snellermedia')
{
    $afznaam = "Snellermedia"; 
    $afznaam2 = "B.V."; 
    $afzstraat = "Overvliet"; 
    $afzhuisnr = "94"; 
    $afzpostcode = "3545NH"; 
    $afzplaats = "Utrecht"; 
    $afzland = "NL"; 
    $afztelefoon = "+31 85 773 1968"; 
    $afzemail = "info@snellermedia.nl";
}

if ($website_name == 'Vlaggenactie')
{
    $afznaam = "Vlaggenactie"; 
    $afznaam2 = "."; 
    $afzstraat = "Overvliet"; 
    $afzhuisnr = "94"; 
    $afzpostcode = "3545NH"; 
    $afzplaats = "Utrecht"; 
    $afzland = "NL"; 
    $afztelefoon = "+31(0)85 200 39 97"; 
    $afzemail = "info@vlaggenactie.nl";
}






file_put_contents("afx.txt","afznaam : ".$afznaam.PHP_EOL,FILE_APPEND);



if ($fark == 1)
{
    $afznaam = $billing_company; 
    $afznaam2 = $billing_customer_name;
    $afzstraat = $billing_street; 
    $afzhuisnr = $billing_house_number; 
    $afzpostcode = $billing_post_code; 
    $afzplaats = $billing_city; 
    $afzland = $billing_country; 
    $afztelefoon = $billing_telephone; 
    $afzemail = $order_customer_mail;
	
	

	
    $childstore_id_srg = "select child_store_id from sales_order_grid where increment_id = '".$increment_id."'";
    $childstore_id = fetchOne($mysqli,$childstore_id_srg,"child_store_id");
  

	if ($website_name == "Snellermedia")
	{
		$reference_id_srg = "select ref_no from sales_order_grid where increment_id = '".$increment_id."'";
		$reference_id = fetchOne($mysqli,$reference_id_srg,"ref_no");
		
        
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
            $afztoevoeging  = $billingAddress["toevoeging"]; 
            
            $afzhuisnr = trim($afzhuisnr." ".$afztoevoeging);
            
            
            $afzpostcode    = $billingAddress["postcode"]; 
            $afzplaats      = $billingAddress["city"]; 
            $afzland        = $billingAddress["country_id"]; 
            $afztelefoon    = $billingAddress["telephone"]; 
            $afzemail       = $billingAddress["email"];
        }
    }
    
    if ($website_name == "Vlaggenactie")
	{
		$reference_id_srg = "select ref_no from sales_order_grid where increment_id = '".$increment_id."'";
		$reference_id = fetchOne($mysqli,$reference_id_srg,"ref_no");
		
        
        $mysqli2 = new mysqli("195.201.203.24","vlaggenactie","bEHrYXc2n6RDkipw","vlaggenactie");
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
            $afztoevoeging  = $billingAddress["toevoeging"]; 
            
            $afzhuisnr = trim($afzhuisnr." ".$afztoevoeging);
            
            
            $afzpostcode    = $billingAddress["postcode"]; 
            $afzplaats      = $billingAddress["city"]; 
            $afzland        = $billingAddress["country_id"]; 
            $afztelefoon    = $billingAddress["telephone"]; 
            $afzemail       = $billingAddress["email"];
        }
    }
    
    
    
}







$shipping_country = str_replace("ë","e",$shipping_country);


$geanaam      = $shipping_company; 
$geanaam2     = $shipping_customer_name; 
$geastraat    = $shipping_street; 
$geahuisnr    = trim($shipping_house_number." ".$shipping_toevoeging);
$geapostcode  = $shipping_post_code;
$geaplaats = $shipping_city;
$gealand = $shipping_country;
$geatelefoon = $shipping_telephone; 
$geaemail    = "";


//echo ("sender * afznaam : ".$afznaam."----afznaam2 : ".$afznaam2."-----afzstraat : ".$afzstraat."-----afzhuisnr : ".$afzhuisnr."------afzpostcode : ".$afzpostcode."-----afzplaats : ".$afzplaats."------afzland : ".$afzland."----afztelefoon : ".$afztelefoon."-----".$geaemail);

//echo PHP_EOL;

//echo ("receiver * afznaam : ".$shipping_company."----afznaam2 : ".$shipping_customer_name."-----afzstraat : ".$shipping_street."-----afzhuisnr : ".$geahuisnr."------afzpostcode : ".$geapostcode."-----afzplaats : ".$geaplaats."------afzland : ".$gealand."----afztelefoon : ".$geatelefoon."-----".$geaemail);


// 0 bas

//exit;

$client = new SoapClient('https://backoffice.trans-mission.nl/webservices/TMSOnline.wsdl', array('soap_version' => SOAP_1_2,'trace' => 1));
$oLogin = new stdClass();
//$oLogin->username = 'info@ttrepro.nl';
$oLogin->username = 'webservicenw@ttrepro.nl';
//$oLogin->password = 'TTREP345408';
//$oLogin->password = '!TTREPo3454pt5d';
$oLogin->password = 'TTRepr0.nl@2024';
$oLogin->depot = '4100';
$oLogin->verlader ='345408';
$oLogin->versleuteld = true;


// 0 bit


// 1 bas 

$oOpdracht = new stdClass();

$oOpdracht->type='T';
$oOpdracht->nrorder=$increment_id;
$oOpdracht->instructie='';
$oOpdracht->rembours='';

// 1 bit

// 2 bas
  
if ($website_name == "Vlaggenactie")
{
    $__fark = 0;
    if ($afznaam == $geanaam)
    {
        //$__fark = $__fark + 1;
    }
    if ($afznaam2 == $geanaam2)
    {
        //$__fark = $__fark + 1;
    }
    if ($afzstraat == $geastraat)
    {
        $__fark = $__fark + 1;
    }
    if ($afzpostcode == $geapostcode)
    {
        $__fark = $__fark + 1;
    }
    if ($afzplaats == $geaplaats)
    {
        $__fark = $__fark + 1;
    }
    
    if ($__fark > 0)
    {
        $afznaam = "Vlaggenactie"; 
        $afznaam2 = "."; 
        $afzstraat = "Overvliet"; 
        $afzhuisnr = "94"; 
        $afzpostcode = "3545NH"; 
        $afzplaats = "Utrecht"; 
        $afzland = "NL"; 
        $afztelefoon = "+31(0)85 200 39 97"; 
        $afzemail = "info@vlaggenactie.nl";
    }
} 

if ($website_name == "Snellermedia")
{
    $__fark = 0;
    if ($afznaam == $geanaam)
    {
        //$__fark = $__fark + 1;
    }
    if ($afznaam2 == $geanaam2)
    {
        //$__fark = $__fark + 1;
    }
    if ($afzstraat == $geastraat)
    {
        $__fark = $__fark + 1;
    }
    if ($afzpostcode == $geapostcode)
    {
        $__fark = $__fark + 1;
    }
    if ($afzplaats == $geaplaats)
    {
        $__fark = $__fark + 1;
    }
    
    if ($__fark > 0)
    {
        $afznaam = "Snellermedia"; 
        $afznaam2 = "B.V."; 
        $afzstraat = "Overvliet"; 
        $afzhuisnr = "94"; 
        $afzpostcode = "3545NH"; 
        $afzplaats = "Utrecht"; 
        $afzland = "NL"; 
        $afztelefoon = "+31 85 773 1968"; 
        $afzemail = "info@snellermedia.nl";
    }
}  
  
  
  
  
  
  

$oOpdracht->afznaam=$afznaam;
$oOpdracht->afznaam2=$afznaam2;
$oOpdracht->afzstraat=$afzstraat;
$oOpdracht->afzhuisnr=$afzhuisnr;
$oOpdracht->afzpostcode=$afzpostcode;
$oOpdracht->afzplaats=$afzplaats;
$oOpdracht->afzland=$afzland;
$oOpdracht->afztelefoon=$afztelefoon;
$oOpdracht->afzemail=$afzemail;

file_put_contents("case1.txt","sender * afznaam : ".$afznaam."----afznaam2 : ".$afznaam2."-----afzstraat : ".$afzstraat."-----afzhuisnr : ".$afzhuisnr."------afzpostcode : ".$afzpostcode."-----afzplaats : ".$afzplaats."------afzland : ".$afzland."----afztelefoon : ".$afztelefoon."-----".$geaemail.PHP_EOL,FILE_APPEND);

// 2 bit



// 3 bas

if ($geanaam == "" && $geanaam2 !== "")
{
    $geanaam = $geanaam2;
    $geanaam2 = "";
   
}



$oOpdracht->geanaam=$geanaam;
$oOpdracht->geanaam2=$geanaam2;
$oOpdracht->geastraat=$geastraat;
$oOpdracht->geahuisnr=$geahuisnr;
$oOpdracht->geapostcode=$geapostcode;
$oOpdracht->geaplaats=$geaplaats;
$oOpdracht->gealand=$gealand;
$oOpdracht->geatelefoon=$geatelefoon;
$oOpdracht->geaemail=$geaemail;

$shipping_company_up = strtoupper($shipping_company);

file_put_contents("case.txt","shipping company :".$shipping_company_up."-----billing company : ".$billing_company_up."----".$increment_id."--0:".$geanaam."_1:".$geanaam2.PHP_EOL,FILE_APPEND);
//exit;

file_put_contents("case1.txt","receiver * geanaam : ".$geanaam."----geanaam2 : ".$geanaam2."-----geastraat : ".$geastraat."-----geahuisnr : ".$geahuisnr."------geapostcode : ".$geapostcode."-----geaplaats : ".$geaplaats."------gealand : ".$gealand."----geatelefoon : ".$geatelefoon."-----".$geaemail.PHP_EOL,FILE_APPEND);

//exit;



if (strpos($billing_company_up,"SNELLERMEDIA") !== false && (strpos($geanaam,"TTREPRO") !== false || strpos($geanaam2,"TTREPRO") !== false))
{
    file_put_contents("hatxx.txt","hata var--".$increment_id);
    exit;
}



// 3 bit



// 4 bas

for ($a = 0 ; $a < $qty;$a++)
{
  
  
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

/*
$aPlus = new stdClass();
$aPlus->TMSKode = 1100;
$aPlus->Omschrijving = "Voor 11:00 uur afleveren";
$aPlus->LandKode = 3;
                   
$oOpdracht->aPlus[]= $aPlus;*/        


// 4 bit


$label_name = "ttransmission_label_".$increment_id.".pdf";
$tracking_number  = addOpdracht($client,$oLogin,$oOpdracht,$label_name);




if ($website_name == "Snellermedia")
{
    $link = "https://apisn.snellermedia.nl/code/productionprocess/prepare_mail/invoice_mail.php";
    file_put_contents("afx.txt",$link.PHP_EOL,FILE_APPEND);
    $__post_data = "om=".$childstore_id."&tracking=".$tracking_number."&method=customshipping_customshipping&packagecount=".$qty;
    
    post_data($link,$__post_data);
}

if ($website_name == "Vlaggenactie")
{
    $link = "https://api.vlaggenactie.nl/code/productionprocess/prepare_mail/invoice_mail.php";
    $__post_data = "om=".$childstore_id."&tracking=".$tracking_number."&method=customshipping_customshipping&packagecount=".$qty;
    post_data($link,$__post_data);
}









 


   
    $fee = str_replace(",",".",$fee);

  

    
    $base_shipping_amount = $order["base_shipping_amount"];


    if (strlen($fee) == 0){
        $fee = $base_shipping_amount;
    }

    $fee = (float)$fee;

    $update_srg = "update sales_order set shipping_amount = '".$fee."',base_shipping_amount = '".$fee."' where entity_id = ".$order_id;
    $mysqli->query($update_srg);
    
    
    $shipping_tax_amount = $fee * 0.21;
    
    
    $update_srg = "update sales_order set base_shipping_tax_amount = '".$shipping_tax_amount."',shipping_tax_amount = '".$shipping_tax_amount."' where entity_id = ".$order_id;
    $mysqli->query($update_srg);
    
    
    $top_shipping_amount = $fee + $shipping_tax_amount;
    
    $update_srg = "update sales_order set shipping_incl_tax = '".$top_shipping_amount."',base_shipping_incl_tax = '".$top_shipping_amount."' where entity_id = ".$order_id;
    $mysqli->query($update_srg);




    
    
    
    $dhl_shipping_description = "Dhl standaard levering (volgende werkdag geleverd)";
    
    $update_srg = "update sales_order set shipping_description = '".$dhl_shipping_description."',shipping_method = 'transmission_transmission' where entity_id = ".$order_id;
    $mysqli->query($update_srg);


   
    if (strlen($fee) == 0){
      $fee = 0;
    }
    
$val3 = $fee;
$base_tax_amount = 0;

                  if ($base_shipping_amount !== $val3){
                        $diff1 = (float)$top_shipping_amount - ((float)$base_shipping_amount * 1.21);
                        
                       
                       
                        $diff2 = ((float)$base_shipping_amount * 1.21) - (float)$top_shipping_amount;
                       

                        if ($diff1 > 0){
                          $__grand_total = fetchOne($mysqli,"select grand_total from sales_order where entity_id = ".$order_id);
                          $new_grand_total = $__grand_total + $diff1;
                          
                          
                          $__base_subtotal = fetchOne($mysqli,"select base_subtotal from sales_order where entity_id = ".$order_id);
                          $base_subtotal = $__base_subtotal + $val3;
                          
                          $base_tax_amount = $base_subtotal * 0.21;
                          
                          
                          $update_srg = "update sales_order  set grand_total = '".$new_grand_total."',base_grand_total = '".$new_grand_total."',base_total_paid = 0,total_paid = 0 where entity_id = ".$order_id;
                          
                          $mysqli->query($update_srg); 
                     
                         
                          
                          
                    
                        }

                        if ($diff1 < 0){
                            
                            $__grand_total = fetchOne($mysqli,"select grand_total from sales_order where entity_id = ".$order_id,"grand_total"); 
                            $new_grand_total = $__grand_total - $diff2;
                              
                            $update_srg = "update sales_order  set grand_total = '".$new_grand_total."',base_grand_total = '".$new_grand_total."',total_paid = 0,base_total_paid = 0 where entity_id = ".$order_id;
                            $mysqli->query($update_srg);
                          
                            $__base_subtotal = fetchOne($mysqli,"select base_subtotal from sales_order where entity_id = ".$order_id,"base_subtotal"); 
                            $base_subtotal = $__base_subtotal + $val3;
                            $base_tax_amount = $base_subtotal * 0.21;
                          
                        }

                        if ($diff1 == 0)
                        {
                            
                            $__base_subtotal = fetchOne($mysqli,"select base_subtotal from sales_order where entity_id = ".$order_id,"base_subtotal"); 
                            $__base_shipping_amount = fetchOne($mysqli,"select base_shipping_amount from sales_order where entity_id = ".$order_id,"base_subtotal");
                            
                            $base_subtotal = $__base_subtotal + $__base_shipping_amount;
                            $base_tax_amount = $base_subtotal * 0.21;
                        }

                  }
                  else{
                          $__base_subtotal = fetchOne($mysqli,"select base_subtotal from sales_order where entity_id = ".$order_id,"base_subtotal"); 
                          $__base_shipping_amount = fetchOne($mysqli,"select base_shipping_amount from sales_order where entity_id = ".$order_id,"base_subtotal");    
                          $base_subtotal = $__base_subtotal + $__base_shipping_amount;
                          $base_tax_amount = $base_subtotal * 0.21;
                  }
    
                  
                  $set_custom_shipping_fee_srg = "update sales_order set last_shipping_amount = '".$base_shipping_amount."' where entity_id = ".$order_id;
                  $mysqli->query($set_custom_shipping_fee_srg);


                  
                  

                  if ($billing_country == 'NL')
                  {
                        $set_custom_shipping_fee_srg = "update sales_order set tax_amount = '".$base_tax_amount."',base_tax_amount = '".$base_tax_amount."' where entity_id = ".$order_id;
                        $mysqli->query($set_custom_shipping_fee_srg);
                  }
                  else
                  {
                    $set_custom_shipping_fee_srg = "update sales_order set tax_amount = 0,base_tax_amount = 0,shipping_tax_amount = 0 where entity_id = ".$order_id;
                    $mysqli->query($set_custom_shipping_fee_srg);
                  }
               


    $set_custom_shipping_fee_srg = "update sales_order set last_shipping_amount = '".$base_shipping_amount."' where entity_id = ".$order_id;
    $mysqli->query($set_custom_shipping_fee_srg);



    $reference_no_srg = "select ref_no from sales_order_grid where increment_id = '".$increment_id."'";
    $reference_no = fetchOne($mysqli,$reference_no_srg,"ref_no");

    $a_username = "asener1980@gmail.com";
    $a_password = "Alis_5070995";

    $url = "https://ttrepro.nl/service/shiptransmission.php";
    $curl = curl_init();
    
    
    curl_setopt_array($curl, array(
                                   CURLOPT_URL => $url,
                                   CURLOPT_RETURNTRANSFER => true,
                                   CURLOPT_ENCODING => "",
                                   CURLOPT_MAXREDIRS => 10,
                                   CURLOPT_TIMEOUT => 30,
                                   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                   CURLOPT_CUSTOMREQUEST => "POST",
                                   CURLOPT_POSTFIELDS => "order_id=".$order_id."&user=".$a_username."&pass=".$a_password."&tracking_no=".$tracking_number."&carrier_code=custom&ship_title=Transmission&comment=",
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
    where order_id2 = '".$increment_id."' and delivery = 1;";
    

    $mysqli->query($update_srg);


    
    
    $aktif_state_srg = "select state from sales_order where entity_id = '".$order_id."'";
    $aktif_state = fetchOne($mysqli,$aktif_state_srg,'state');
    
    $aktif_state = explode("_",$aktif_state)[0];
    $yeni_state = $aktif_state."_deliveredtologistic";
    
    
    $update_srg = "update sales_order set status = '".$yeni_state."' where entity_id = '".$order_id."' and status <> '".$yeni_state."';";
    $mysqli->query($update_srg);
    
    $update_srg2 = "update sales_order_grid set status = '".$yeni_state."' where entity_id = '".$order_id."' and status <> :yeni_state";
    
    $mysqli->query($update_srg2);
    
    $insert_srg = "insert into exact_que2 (id,typee) values ('".$order_id."',0)";

    $mysqli->query($insert_srg);
    
    
        file_put_contents("afx.txt","bson : ".$billing_company_up.PHP_EOL,FILE_APPEND);
//if ($website_name == "Ttrepro")
//{
    
    $link = "https://fileapi.ttrepro.nl/code/productionprocess/prepare_mail/invoice_mail.php";
    file_put_contents("afx.txt",$link.PHP_EOL,FILE_APPEND);
    $__post_data = "om=".$increment_id."&tracking=".$tracking_number."&method=customshipping_customshipping&packagecount=".$qty;
    file_put_contents("afx.txt",$__post_data.PHP_EOL,FILE_APPEND);    
    post_data($link,$__post_data);
//}

    


    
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

/*
    [aPlusDef] => Array
        (
            [0] => stdClass Object
                (
                    [TMSKode] => AFLZHA
                    [Omschrijving] => Afleveren zonder handtekening
                    [LandKode] => 3
                )

            [1] => stdClass Object
                (
                    [TMSKode] => AFSTPA
                    [Omschrijving] => Afstapel.met hulp-afval retour
                    [LandKode] => 3
                )

            [2] => stdClass Object
                (
                    [TMSKode] => ADAB
                    [Omschrijving] => Alleen op Dit Adres Bezorgen
                    [LandKode] => 3,19
                )

            [3] => stdClass Object
                (
                    [TMSKode] => FFBL
                    [Omschrijving] => Bellen voor Aflevering
                    [LandKode] => 2,3
                )

            [4] => stdClass Object
                (
                    [TMSKode] => SEAL-A
                    [Omschrijving] => Insealen bij afhalen
                    [LandKode] => 3
                )

            [5] => stdClass Object
                (
                    [TMSKode] => LQ
                    [Omschrijving] => Limited Quantities (ADR)
                    [LandKode] => 2,3,4,30
                )

            [6] => stdClass Object
                (
                    [TMSKode] => 1400
                    [Omschrijving] => Na 14:00 uur afleveren
                    [LandKode] => 3
                )

            [7] => stdClass Object
                (
                    [TMSKode] => 1600
                    [Omschrijving] => Na 16:00 uur afleveren
                    [LandKode] => 3
                )

            [8] => stdClass Object
                (
                    [TMSKode] => SMS
                    [Omschrijving] => SMS Bericht met ETA
                    [LandKode] => 3
                )

            [9] => stdClass Object
                (
                    [TMSKode] => B10-12
                    [Omschrijving] => Tussen 10 en 12 uur afhandelen
                    [LandKode] => 3
                )

            [10] => stdClass Object
                (
                    [TMSKode] => B11-13
                    [Omschrijving] => Tussen 11 en 13 uur afhandelen
                    [LandKode] => 3
                )

            [11] => stdClass Object
                (
                    [TMSKode] => B12-14
                    [Omschrijving] => Tussen 12 en 14 uur afhandelen
                    [LandKode] => 3
                )

            [12] => stdClass Object
                (
                    [TMSKode] => B13-15
                    [Omschrijving] => Tussen 13 en 15 uur afhandelen
                    [LandKode] => 3
                )

            [13] => stdClass Object
                (
                    [TMSKode] => B14-16
                    [Omschrijving] => Tussen 14 en 16 uur afhandelen
                    [LandKode] => 3
                )

            [14] => stdClass Object
                (
                    [TMSKode] => B15-17
                    [Omschrijving] => Tussen 15 en 17 uur afhandelen
                    [LandKode] => 3
                )

            [15] => stdClass Object
                (
                    [TMSKode] => TM0800
                    [Omschrijving] => Voor 08:00 uur afleveren
                    [LandKode] => 3
                )

            [16] => stdClass Object
                (
                    [TMSKode] => 930
                    [Omschrijving] => Voor 09:30 uur afleveren
                    [LandKode] => 3,19
                )

            [17] => stdClass Object
                (
                    [TMSKode] => 1100
                    [Omschrijving] => Voor 11:00 uur afleveren
                    [LandKode] => 3
                )

            [18] => stdClass Object
                (
                    [TMSKode] => 1500
                    [Omschrijving] => Voor 15:00 uur afleveren
                    [LandKode] => 3
                )

            [19] => stdClass Object
                (
                    [TMSKode] => WERKBG
                    [Omschrijving] => Werkpleklevering beg. grond
                    [LandKode] => 3
                )

            [20] => stdClass Object
                (
                    [TMSKode] => WERKET
                    [Omschrijving] => Werkpleklevering op etage
                    [LandKode] => 3
                )

        )

*/
