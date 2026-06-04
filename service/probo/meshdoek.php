<?php



$json = '{
	"error_email_addresses": ["info@ttrepro.nl"],
	"callback_urls": ["https://ttrepro.nl/service/probo/response.php"],
	"deliveries": [{
			"address": {
				"company_name": "Companyx",
				"first_name": "Johnx",
				"last_name": "Doex",
				"street": "Straatnaamx",
				"house_number": "1",
				"addition": "A",
				"postal_code": "1000AA",
				"city": "Amsterdam",
				"country": "NL",
				"phone": "31612345678",
				"email": "info@test.nl"
			}
		}
	],
	"products": [
      
                  
                  {"code": "mesh",
                  "options":[
                              {"code":"width","value":"469"},
                              {"code":"height","value":"275"},
                              {"code":"amount","value":"1"},
                              {"code": "finishing-all-sides"},
                              {"code": "cut"}
                            ]
                  }
       
           
		
	]
}
';

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.proboprints.com/price",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => $json,
  CURLOPT_HTTPHEADER => array(
    "Authorization: Basic ZDkzZGZiZTFmNmYwNGRlZTg1OGRjOGNhMWQ4MDNjZDg6MzU4YzFBOGIwMzE1NGIyNEFkRGMxZDBkMGUwNTI2OTM=",
    "Content-Type: application/json"
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

?>
