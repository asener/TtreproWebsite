<?php
include ("connection.php");
include ("fetch.php");





$customer_register_firstname            = clear_text($_POST["param0"]);
$customer_register_lastname             = clear_text($_POST["param1"]);
$customer_register_telephone            = clear_text($_POST["param2"]);
$customer_register_order_email_adres    = clear_text(strtolower(trim($_POST["param3"])));
$customer_register_company              = clear_text($_POST["param4"]);
$customer_register_invoice_email_adres  = clear_text(strtolower(trim($_POST["param5"])));
$customer_register_kvk                  = clear_text($_POST["param6"]);
$customer_register_btw                  = clear_text($_POST["param7"]);
$customer_register_contact_person       = clear_text($_POST["param8"]);
$customer_register_onderneming          = clear_text($_POST["param9"]);
$customer_register_medewerkers          = clear_text($_POST["param10"]);
$customer_register_website              = clear_text($_POST["param11"]);
$customer_register_functie              = clear_text($_POST["param12"]);
$customer_register_vraag                = clear_text($_POST["param13"]);
$email_confirmation                     = clear_text($_POST["param14"]);



	$forbidden_domain = "qq.com";
	
	if (strpos($customer_register_order_email_adres,$forbidden_domain) !== false)
	{
	    exit;
	}
	
	if (strpos($customer_register_invoice_email_adres,$forbidden_domain) !== false)
	{
	    exit;
	}


if (strlen($customer_register_firstname) == 0)
{
    $customer_register_firstname = ".";
}
if (strlen($customer_register_lastname) == 0)
{
    $customer_register_lastname = ".";
}
if (strlen($customer_register_company) == 0)
{
    $customer_register_company = ".";
}

try
{
  
  $out = "";
  
  if ($customer_register_medewerkers == "0")
  {
    $customer_register_medewerkers = "";
  }
  if ($customer_register_medewerkers == "1")
  {
    $customer_register_medewerkers = "1";
  }
  if ($customer_register_medewerkers == "2")
  {
    $customer_register_medewerkers = "2-5";
  }
  if ($customer_register_medewerkers == "3")
  {
    $customer_register_medewerkers = "6-10";
  }
  if ($customer_register_medewerkers == "4")
  {
    $customer_register_medewerkers = "11-20";
  }
  if ($customer_register_medewerkers == "5")
  {
    $customer_register_medewerkers = "21-50";
  }
  if ($customer_register_medewerkers == "6")
  {
    $customer_register_medewerkers = "51+";
  }
  
  if ($customer_register_onderneming == "0")
  {
    $customer_register_onderneming = "";
  } 
  if ($customer_register_onderneming == "1")
  {
    $customer_register_onderneming = "Beurs & evenement";
  }
  if ($customer_register_onderneming == "2")
  {
    $customer_register_onderneming = "Communicatiebureau / reclamebureau";
  }
  if ($customer_register_onderneming == "3")
  {
    $customer_register_onderneming = "Signmaker";
  }
  if ($customer_register_onderneming == "4")
  {
    $customer_register_onderneming = "Drukkerij/copyshop";
  }
  if ($customer_register_onderneming == "5")
  {
    $customer_register_onderneming = "Webshop";
  }
  if ($customer_register_onderneming == "6")
  {
    $customer_register_onderneming = "Fotograaf/artistiek";
  }
  if ($customer_register_onderneming == "7")
  {
    $customer_register_onderneming = "Architect";
  }
  if ($customer_register_onderneming == "8")
  {
    $customer_register_onderneming = "Interieur & textiel";
  }
  if ($customer_register_onderneming == "9")
  {
    $customer_register_onderneming = "Online marketingbureau";
  }
  if ($customer_register_onderneming == "10")
  {
    $customer_register_onderneming = "Grafisch vormgever";
  }
  if ($customer_register_onderneming == "11")
  {
    $customer_register_onderneming = "Ik zit op school";
  }
  if ($customer_register_onderneming == "12")
  {
    $customer_register_onderneming = "Anders";
  }
  
  if ($customer_register_functie == "0")
  {
    $customer_register_functie = "";  
  } 
  if ($customer_register_functie == "1")
  {
    $customer_register_functie = "Accountmanager";  
  } 
  if ($customer_register_functie == "2")
  {
    $customer_register_functie = "Sales/servicemedewerker";  
  } 
  if ($customer_register_functie == "3")
  {
    $customer_register_functie = "Projectmanager";  
  } 
  if ($customer_register_functie == "4")
  {
    $customer_register_functie = "Eigenaar/directeur";  
  } 
  if ($customer_register_functie == "5")
  {
    $customer_register_functie = "DTP/vormgever";  
  } 
  if ($customer_register_functie == "6")
  {
    $customer_register_functie = "Art director";  
  } 
  if ($customer_register_functie == "7")
  {
    $customer_register_functie = "Fotograaf";  
  } 
  if ($customer_register_functie == "8")
  {
    $customer_register_functie = "Signmonteur";  
  } 
  if ($customer_register_functie == "9")
  {
    $customer_register_functie = "(Online) communicatiemedewerker";  
  } 
  if ($customer_register_functie == "10")
  {
    $customer_register_functie = "Ik ben student";  
  } 
  if ($customer_register_functie == "11")
  {
    $customer_register_functie = "Anders";  
  } 

  if ($customer_register_vraag == "0")
  {
    $customer_register_vraag = "";
  }
  if ($customer_register_vraag == "1")
  {
    $customer_register_vraag = "Mond tot mond reclame";
  }
  if ($customer_register_vraag == "2")
  {
    $customer_register_vraag = "Gevonden via het internet";
  }
  if ($customer_register_vraag == "3")
  {
    $customer_register_vraag = "Gezien op social media";
  }
  if ($customer_register_vraag == "4")
  {
    $customer_register_vraag = "Gezien in vakblad";
  }
  if ($customer_register_vraag == "5")
  {
    $customer_register_vraag = "Via sponsoring van een evenement";
  }
  if ($customer_register_vraag == "6")
  {
    $customer_register_vraag = "Gezien in de media (krant,tv)";
  }
  if ($customer_register_vraag == "7")
  {
    $customer_register_vraag = "Via een beurs";
  }
  if ($customer_register_vraag == "8")
  {
    $customer_register_vraag = "Acquisitie";
  }
  if ($customer_register_vraag == "9")
  {
    $customer_register_vraag = "Anders";
  }
  
  $pass       = randomPassword();
                    
   $json  = '{
	"customer":
	{
		"lastname":"'.$customer_register_lastname.'",
		"firstname":"'.$customer_register_firstname.'",
		"email":"'.$customer_register_order_email_adres.'",
		"customAttributes":[
			
			{
				"attributeCode" : "register_onderneming", "value" : "'.$customer_register_onderneming.'"
			},
			{
				"attributeCode" : "customer_company", "value" : "'.$customer_register_company.'"
			},
			{
				"attributeCode" : "register_vraag", "value" : "'.$customer_register_vraag.'"
			},
			{
				"attributeCode" : "register_functie", "value" : "'.$customer_register_functie.'"
			},
			{
				"attributeCode" : "register_medewerkers", "value" : "'.$customer_register_medewerkers.'"
			}
			,
			{
				"attributeCode" : "register_kvk_nummer", "value" : "'.$customer_register_kvk.'"
			}
			,
			{
				"attributeCode" : "taxvat", "value" : "'.$customer_register_btw.'"
			}
			,
			{
				"attributeCode" : "invoice_email", "value" : "'.$customer_register_invoice_email_adres.'"
			}
			,
			{
				"attributeCode" : "order_email", "value" : "'.$customer_register_order_email_adres.'"
			}
			,
			{
				"attributeCode" : "web_url", "value" : "'.$customer_register_website.'"
			}
			,
			{
				"attributeCode" : "contactperson", "value" : "'.$customer_register_contact_person.'"
			}
			,
			{
				"attributeCode" : "register_telefonnummer", "value" : "'.$customer_register_telephone.'"
			}
			]
	},
	
	
	"password" : "'.$pass.'"
}';

	$curl = curl_init();
	curl_setopt_array($curl, array(
	  CURLOPT_URL => "https://ttrepro.nl/rest/default/V1/customers",
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => "",
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 30,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_SSL_VERIFYHOST => false,
      CURLOPT_SSL_VERIFYPEER =>  false,
	  CURLOPT_CUSTOMREQUEST => "POST",
	  CURLOPT_POSTFIELDS => $json,
	  CURLOPT_HTTPHEADER => array(
	    "cache-control: no-cache",
	    "content-type: application/json",
	    "postman-token: 852f60f2-52fd-b6b9-b840-3c8a24e0a9f8"
	  ),
	));

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);  

file_put_contents("tttt1.txt",$response.PHP_EOL,FILE_APPEND);
//echo $response;

//exit;



$arr = json_decode($response,true);
if (array_key_exists("id",$arr))
{
      $cid = $arr["id"];
	 	
    	$contactperson = $customer_register_contact_person;

			$lnk = "https://fileapi.ttrepro.nl/code/productionprocess/sendaccountmail.php";
			$data = "cid=".$cid;

    	$resp = post_data($lnk,$data);
}
  
  if ($out == "")
  {
     $srg = "SELECT COUNT(entity_id) AS idd FROM customer_entity  WHERE email = ?";
     $customer_count = (int)fetchOne_s($mysqli,$srg,$customer_register_order_email_adres,"idd");
     
     if ($customer_count == 0)
     {
       $output = [];
       $output["stat"] = "fail";
       $output["msg"] = "customer not created";
       echo json_encode($output);
       
     }
     if ($customer_count == 1)
     {
       $output = [];
       $output["stat"] = "ok";
       $output["msg"] = "customer created";
       echo json_encode($output);
       
     }
  }
  else
  {
    echo $out;
  }

  
  
}
catch(Exception $e)
{
	//hata var ise burada yakalanır
	
	
	
	echo "mesaj -> ".$e->getMessage(); //hata çıktısı üretilir
}


function randomPassword() {
    $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 16; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
    return "Aa01".implode($pass); //turn the array into a string
} 

  
function clear_text($str)
{
		$str = preg_replace('/[^\00-\255]+/u', '', $str);
		$str = str_replace("'","’",$str);
		return $str;
}










?>