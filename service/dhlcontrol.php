<?php

echo if_dhl_delivered('JVGL06070122358399317844');

function if_dhl_delivered($tracking_number)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api-gw.dhlparcel.nl/track-trace?key='.$tracking_number);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');


    $headers = array();
    $headers[] = 'Accept: application/json';
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $delivered = '0';
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
  
    $result = curl_exec($ch);
                      
                      
           
                      
                      
    if (curl_errno($ch)) {
        echo 'Error:' . curl_error($ch);
    }
    curl_close ($ch);



    $array = json_decode($result, true);
    var_dump($array);
  
 
  
    $event_array = $array[0]["events"];
    $event_array2  = $array[0];

    if (isset($array['code']))
    {
        $delivered = 'x';
    }
        else{
            foreach ($event_array as $event_arr)
            {
                $status = $event_arr["status"];
                if ($status == 'DELIVERED'){
                  $delivered = '1';
                }
            }
    }

    return $delivered;
}







?>