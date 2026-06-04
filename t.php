<?php
$curl = curl_init();
    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => 'https://ttrepro.nl/rest/V1/integration/customer/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"username":"info@vlaggenactie.nl" ,"password":"As5070995"}',
            CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Cookie: PHPSESSID=0ndc8gika7s4rqg9388c2t0k96'
                ),
        )
    );

    $token = curl_exec($curl);
    $token = str_ireplace('"', '', $token);
    curl_close($curl);
    
    echo $token;


?>