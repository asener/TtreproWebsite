<?php
    
    include ("../code/productionprocess/connection.php");
    include ("../code/productionprocess/fetch.php");

    
    
    $clientId         = '{73774671-4257-4458-bcfa-0dbc665a4e11}';
    $clientSecret         = 'Ghi46YMkVz7o';
    $redirectUri         = 'https://ttrepro.nl/et/b.php';
    $division        = '653886';
    
    define('__REDIRECT_URL__',$redirectUri);
    define('__CLIENT_ID__',$clientId);
    define('__CLIENT_SECRET__',$clientSecret);
    
    
    
 
    $storage_path =  "/www/wwwroot/ttrepro.nl/et/storage.json";

    require '/www/wwwroot/ttrepro.nl/vendor/autoload.php';
    
    function getValue($key)
    {
        $storage_path =  "/www/wwwroot/ttrepro.nl/et/storage.json";
        
        $storage = json_decode(file_get_contents($storage_path), true);
        if (array_key_exists($key, $storage)) {
            return $storage[$key];
        }
        return null;
    }
    /**
     * Function to persist some data for the example
     * @param string $key
     * @param string $value
     */
    function setValue($key, $value)
    {
      
        $storage_path =  "/www/wwwroot/ttrepro.nl/et/storage.json";
        
        $storage       = json_decode(file_get_contents($storage_path), true);
        $storage[$key] = $value;
        file_put_contents($storage_path, json_encode($storage));
    }
    /**
     * Function to authorize with Exact, this redirects to Exact login promt and retrieves authorization code
     * to set up requests for oAuth tokens
     */
    function authorize()
    {
        $connection = new \Picqer\Financials\Exact\Connection();
        $connection->setRedirectUrl(__REDIRECT_URL__);
        $connection->setExactClientId(__CLIENT_ID__);
        $connection->setExactClientSecret(__CLIENT_SECRET__);
        $connection->setDivision(3657882);
        
        $connection->redirectForAuthorization();
    }
    /**
     * Callback function that sets values that expire and are refreshed by Connection.
     *
     * @param \Picqer\Financials\Exact\Connection $connection
     */
    function tokenUpdateCallback(\Picqer\Financials\Exact\Connection $connection) {
        // Save the new tokens for next connections
        setValue('accesstoken', $connection->getAccessToken());
        setValue('refreshtoken', $connection->getRefreshToken());
        // Save expires time for next connections
        setValue('expires_in', $connection->getTokenExpires());
    }
    /**
     * Function to connect to Exact, this creates the client and automatically retrieves oAuth tokens if needed
     *
     * @return \Picqer\Financials\Exact\Connection
     * @throws Exception
     */
    function connect()
    {
        $connection = new \Picqer\Financials\Exact\Connection();
        $connection->setRedirectUrl(__REDIRECT_URL__);
        $connection->setExactClientId(__CLIENT_ID__);
        $connection->setExactClientSecret(__CLIENT_SECRET__);
        // Retrieves authorizationcode from database
        if (getValue('authorizationcode')) {
            $connection->setAuthorizationCode(getValue('authorizationcode'));
        }
        // Retrieves accesstoken from database
        if (getValue('accesstoken')) {
            $connection->setAccessToken(getValue('accesstoken'));
        }
        // Retrieves refreshtoken from database
        if (getValue('refreshtoken')) {
            $connection->setRefreshToken(getValue('refreshtoken'));
        }
        // Retrieves expires timestamp from database
        if (getValue('expires_in')) {
            $connection->setTokenExpires(getValue('expires_in'));
        }
        // Set callback to save newly generated tokens
        $connection->setTokenUpdateCallback('tokenUpdateCallback');
        // Make the client connect and exchange tokens
        try {
            $connection->connect();
        } catch (\Exception $e) {
            //sendMail();
            file_put_contents($storage_path, "");
            
            echo 'Could not connect to Exact: ' . $e->getMessage();
        }
        return $connection;
    }
    // If authorization code is returned from Exact, save this to use for token request
    if (isset($_GET['code']) && is_null(getValue('authorizationcode'))) {
        setValue('authorizationcode', $_GET['code']);
    }
    // If we do not have a authorization code, authorize first to setup tokens
    if (getValue('authorizationcode') === null) {
        authorize();
    }
    // Create the Exact client
    $connection = connect();
    // Get the journals from our administration
    $typee;
    $ide;

    
    $output = [];
    try {
                $connection->setDivision(3657882);
      
                $res = $_POST["c"];
     
                $addressId = fetchOne($mysqli,"select default_billing from customer_entity where entity_id = ".$res);
         
            
            
            if ($addressId){
                $year = date("Y");
                $month = date("m");
                $day   = date("d");
                  
                $clientId = $year.$month.$day.$res;
              
                

                $account = new \Picqer\Financials\Exact\Account($connection);
                $account->AddressLine1 = fetchOne($mysqli,"select street from customer_address_entity where entity_id = ".$addressId);
                $account->AddressLine2 = "";
                $account->City = fetchOne($mysqli,"select city from customer_address_entity where entity_id = ".$addressId);
                $account->Telephone = fetchOne($mysqli,"select telephone from customer_address_entity where entity_id = ".$addressId);
                $account->Code = $clientId;
              
              
              
              
                $account->Country = fetchOne($mysqli,"select country_id from customer_address_entity where entity_id = ".$addressId);
                $account->IsSales = 'true';
                $account->Name = fetchOne($mysqli,"select company from customer_address_entity where entity_id = ".$addressId);
                $account->Postcode = fetchOne($mysqli,"select postcode from customer_address_entity where entity_id = ".$addressId);
                $account->Status = 'C';
                $snc = $account->save();
      
                
                set_client_id($res,$snc->ID,$clientId,$mysqli);
                $output["status"] = "ok";
                echo json_encode($output);
            }
            else{
               $output["status"] = "fail";
              echo json_encode($output);
            }
            //exit;


        
        
        
    } catch (\Exception $e) {
        echo "Satır Numarası : ".$e->getLine()."<br>".get_class($e) . ' : ' . $e->getMessage();
      
         $output["status"] = "fail";
         $output["msg"] = $e->getMessage();
      echo json_encode($output);
        
      
        $hata_mesaji    = $e->getMessage();
        $satir_numarasi = $e->getLine();
        
        //$update_srg = "update exact_que2 set msg = '' where id = '".$ide."' and type= ".$typee;
        //$writeConnection->query($update_srg );
    }

    
    

    function set_client_id($customerId,$account_id,$clientId,$mysqli){
        $clientId_atr           = fetchOne($mysqli,"select attribute_id from eav_attribute where attribute_code = 'client_id'");
        $customer_exact_id_atr  = fetchOne($mysqli,"select attribute_id from eav_attribute where attribute_code = 'customer_exact_id'");
        
        $clientId_count = (int)fetchOne($mysqli,"select count(entity_id) from customer_entity_varchar where entity_id = ".$customerId." and attribute_id = ".$clientId_atr);
        $customerexactId_count = (int)fetchOne($mysqli,"select count(entity_id) from customer_entity_varchar where entity_id = ".$customerId." and attribute_id = ".$customer_exact_id_atr);
        if ($clientId_count == 0)
        {
            $insert_srg = "insert into customer_entity_varchar (attribute_id,entity_id,value) values ('".$clientId_atr."','".$customerId."','')";
            $mysqli->query($insert_srg);
        }
        if ($customerexactId_count == 0)
        {
            $insert_srg = "insert into customer_entity_varchar (attribute_id,entity_id,value) values ('".$customer_exact_id_atr."','".$customerId."','')";
            $mysqli->query($insert_srg);
        }
        $update_srg1 = "update customer_entity_varchar set value = '".$clientId."' where attribute_id = '".$clientId_atr."' and entity_id = ".$customerId;
        $mysqli->query($update_srg1);
        
        $update_srg2 = "update customer_entity_varchar set value = '".$account_id."' where attribute_id = '".$customer_exact_id_atr."' and entity_id = ".$customerId;

        $mysqli->query($update_srg2);
        
        
        $update_srg3 = "update customer_grid_flat set client_id = '".$clientId."',customer_exact_id = '".$account_id."' where entity_id = ".$customerId;
        $mysqli->query($update_srg3);
        
    }

    
    
    
    
    
    
    ?>

