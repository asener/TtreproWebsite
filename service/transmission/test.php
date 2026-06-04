<?php
    $wdsl = 'https://api.trans-mission.nl/api?wsdl';
    $username =  'webservicenw@ttrepro.nl';
    $password = '!TTRepr0.nl@2024';
    
     $client = new SoapClient($wsdl, [ 
         'location' => $wdsl,
         'uri' => $wdsl, // SOAP servisi için uygun URI  
        'trace' => 1,  
        'trace' => 1,      // Hata ayıklama için izleme modunu aç  
        'exceptions' => true // Hataları istisna olarak fırlat  
    ]);  
    
    // Kimlik bilgilerini başlık olarak ayarlama  
    $header = new SoapHeader($wdsl, 'AuthHeader', [  
        'Username' => $username,  
        'Password' => $password  
    ]); 
    
    // Başlığı SOAP istemcisine ekleme  
    $snc = $client->__setSoapHeaders($header);  
    
    var_dump($snc);
    
    // API'ye istek gönderme  
    $response = $client->SomeSOAPFunction(); // Kullanmak istediğiniz SOAP fonksiyonunu buraya ekleyin  
    exit;


    
    $client = new SoapClient('https://api.trans-mission.nl/webservices/TMSOnline.wsdl', array('soap_version' => SOAP_1_2,'trace' => 1));
$oLogin = new stdClass();
//$oLogin->username = 'info@ttrepro.nl';
$oLogin->username = 'webservicenw@ttrepro.nl';
//$oLogin->password = 'TTREP345408';
//$oLogin->password = '!TTREPo3454pt5d';
$oLogin->password = '!TTRepr0.nl@2024';
$oLogin->depot = '4100';
$oLogin->verlader ='345408';

?>