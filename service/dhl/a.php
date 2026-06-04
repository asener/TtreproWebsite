<?php
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://api-gw.dhlparcel.nl/authenticate/api-key');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "{ \"userId\": \"280fdc81-e57c-4ba3-b3c1-c4be98f6ecda\", \"key\": \"4cf4506b-bb0f-4a46-a745-d1a1d4e0dfeb\"}");
        
        curl_setopt($ch, CURLOPT_POST, 1);
        
        $headers = array();
        $headers[] = 'Accept: application/json';
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        
        $result = curl_exec($ch);
        var_dump($result);
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close ($ch);



?>