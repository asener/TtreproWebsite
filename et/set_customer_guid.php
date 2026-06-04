<?php
        require_once($_SERVER['DOCUMENT_ROOT'].'/app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();
    
    $clientId         = '{'. Mage::getStoreConfig('exactonline/exactonline/exactonline', Mage::app()->getStore()).'}';
    $clientSecret         = Mage::getStoreConfig('exactonline/exactonline/exactonline2', Mage::app()->getStore());
    $redirectUri         = Mage::getBaseUrl().Mage::getStoreConfig('exactonline/exactonline/exactonline3', Mage::app()->getStore());
    $division        = Mage::getStoreConfig('exactonline/exactonline/exactonline4', Mage::app()->getStore());
    
    define('__REDIRECT_URL__',$redirectUri);
    define('__CLIENT_ID__',$clientId);
    define('__CLIENT_SECRET__',$clientSecret);
    
    
    
    $base_path = Mage::getBaseDir('base');
    $storage_path =  $base_path."/et/storage.json";
    $path = $base_path."/et/";
    
    
    require $path .'vendor/autoload.php';
    function sendMail(){
        $html="<br>
        <h3>Exact e giriş yapamıyorum. Bu yüzden storage.json i sildim. Tekrar Giriş Yaparsan Sorun Kalmayacak</h3>
        
        ";
        $mail = Mage::getModel('core/email');
        $mail->setToName('Ali Sener');
        $mail->setToEmail('aseer1980@gmail.com');
        $mail->setBody('Mail Text / Mail Content');
        $mail->setSubject('Exact e Tekrar Giriş Yapılması Gerekiyor');
        $mail->setFromEmail('asener1980@gmail.com');
        $mail->setFromName("TTrepro Sistem Uzman RObot");
        $mail->setType('html');// YOu can use Html or text as Mail format
        $mail->setBodyHTML($html);  // your content or message
        try {
            $mail->send();
            
        }
        catch (Exception $e) {
        }
    }
    
    function getValue($key)
    {
        $base_path = Mage::getBaseDir('base');
        $storage_path =  $base_path."/et/storage.json";
        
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
        $base_path = Mage::getBaseDir('base');
        $storage_path =  $base_path."/et/storage.json";
        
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
            sendMail();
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
    $resource = Mage::getSingleton('core/resource');
    $readConnection = $resource->getConnection('core_read');
    $writeConnection = $resource->getConnection('core_write');
    
    $output = [];
    try {
          
      
            $res = $_POST["c"];
            
            $customer = Mage::getModel('customer/customer')->load($res);
            $customer_name = $customer->getName();
            $addressId = $customer->getDefaultBilling();
         
            
            
            if ($addressId){
                $year = date("Y");
                $month = date("m");
                $day   = date("d");
                  
                $clientId = $year.$month.$day.$res;
              
                $address = Mage::getModel('customer/address')->load($addressId);
                $addres_data = $address->getData();

                $customer_arr = [];
                $customer_arr["address"] =  $address->getStreet()[0];
                $customer_arr["address2"] = "";
                $customer_arr["city"] = $address->getCity();
                $customer_arr["customerid"] = $res;
                $customer_arr["country"] = $address->getCountryId();
                $customer_arr["name"] = $address->getCompany();
                $customer_arr["zipcode"] = $address->getPostcode();
                

                $account = new \Picqer\Financials\Exact\Account($connection);
                $account->AddressLine1 = $customer_arr['address'];
                $account->AddressLine2 = $customer_arr['address2'];
                $account->City = $customer_arr['city'];
                $account->Telephone = $address->getTelephone();
                $account->Code = $clientId;
              
              
              
              
                $account->Country = $customer_arr['country'];
                $account->IsSales = 'true';
                $account->Name = $customer_arr['name'];
                $account->Postcode = $customer_arr['zipcode'];
                $account->Status = 'C';
                $snc = $account->save();
                
                set_client_id($res,$snc->ID,$clientId);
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
        
        $update_srg = "update exact_que2 set msg = '' where id = '".$ide."' and type= ".$typee;
        $writeConnection->query($update_srg );
    }

    
    

    function set_client_id($customerId,$account_id,$clientId){
        $customer = Mage::getModel('customer/customer')->load($customerId);
        $customer->setCustomerExactId($account_id);
        $customer->setClientId($clientId);
        $customer->save();
        
        
    }

    
    
    
    
    
    
    ?>

