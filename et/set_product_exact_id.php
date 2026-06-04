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

    $cikti = [];
    
    try {
            $connection->setDivision(3657882);
            $res = trim($_POST["pr"]);
            $res = 2597;
            
            $product_name_srg = "select value from catalog_product_entity_varchar where entity_id = ".$res." and attribute_id = 70 limit 1";
            $product_name = fetchOne($mysqli,$product_name_srg);
            $product_name = "Standaard met waterzak en rotator";
            $code = "2800100";
            //$code = $res."100";
            
            
            //$res = 2792;
            
            $snc = create_new_product($code,$product_name,$connection,$res,$mysqli);
            echo $snc;
            
            
            /*if ($res > 0){
                
                  $exact_code_srg = "select value from catalog_product_entity_varchar where entity_id = ".$res." and attribute_id = (select attribute_id from eav_attribute where attribute_code = 'product_exact_code')";
                  $exact_code = fetchOne($mysqli,$exact_code_srg);
                  
                  if (strlen($exact_code) == 0){
                        $product_sku = fetchOne($mysqli,"select sku from catalog_product_entity where entity_id = ".$res);
  
                        $code_srg = "select value from catalog_product_entity_varchar where entity_id = ".$res." and attribute_id = (select attribute_id from eav_attribute where attribute_code = 'exact_code')";
                  $code = fetchOne($mysqli,$code_srg);    
  
  
                        $product_name = fetchOne($mysqli,"select value from catalog_product_entity_varchar where entity_id = ".$res." and attribute_id = 70 limit 1");
                    
                    
                        
                    
                        create_new_product($code,$product_name,$connection,$res,$mysqli);
                     
                        $cikti["status"] = "ok";  
                        $cikti["msg"]    = "added";
                        $jsn = json_encode($cikti);
                        echo $jsn;
                  }
                  else
                  {
                              $cikti["status"] = "fail";  
                              $cikti["msg"]    = "There is no exact_product_code";
                              $jsn = json_encode($cikti);  
                               echo $jsn;
                  }
            }*/
} catch (\Exception $e) {
        //echo "Satır Numarası : ".$e->getLine()."<br>".get_class($e) . ' : ' . $e->getMessage();
        $hata_mesaji    = $e->getMessage();
        $satir_numarasi = $e->getLine();
        
        $cikti["status"] = "fail";  
        $cikti["msg"]    = $e->getMessage(); 
        $jsn = json_encode($cikti);
       echo $jsn;
    }

    function set_point($i){
        echo $i."<br>";
    }

    function create_new_product($productcode,$name,$connection,$product_id,$mysqli){
     
      
        $item = new \Picqer\Financials\Exact\Item($connection);
        $item->Code = $productcode;
        $item->CostPriceStandard = "100";
        $item->Description = $name;
        $item->IsSalesItem = true;
        #$item->ItemGroup = "c99093ce-1133-4b29-9a99-0520fed2b9c1";//"e8626fda-3c83-4398-8450-67501025b866";
        //$item->SalesVatCode = 'VH';
        $snc;
        $snc = $item->save();
   
        file_put_contents("snc.txt",json_encode($snc));
        
        $ID = $snc->ID;
        
        $product_exact_id_atr = fetchOne($mysqli,"select attribute_id from eav_attribute where attribute_code = 'product_exact_code'");

        $product_exact_id_count = (int)fetchOne($mysqli,"select count(entity_id) from catalog_product_entity_varchar where entity_id = ".$product_id." and attribute_id = ".$product_exact_id_atr);
        
        if ($product_exact_id_count == 0)
        {
            $insert_srg = "insert into catalog_product_entity_varchar (attribute_id,store_id,entity_id,value) values 
                                    ('".$product_exact_id_atr."','0','".$product_id."','');";
            $mysqli->query($insert_srg);                        
        }
        
        
        
         $update_srg = "update catalog_product_entity_varchar set value = '".$ID."' where entity_id = ".$product_id." and attribute_id = ".$product_exact_id_atr;
         file_put_contents("sorgu.txt",$update_srg);
         
         
         $mysqli->query($update_srg);
      
        return $ID;

    }

    
    function create_GlAccount($connection,$customer_id,$customer_name,$product_id,$writeConnection){
        
        $GLAccounts = new \Picqer\Financials\Exact\GLAccount($connection);
        $GLAccounts->Code           = $customer_id;
        $GLAccounts->Description    = $customer_name;
        $GLAccounts->Type           = 90;
        $GLAccounts->IsBlocked      = false;
        // $GLAccounts->VATCode      = $BTW;
        $snc = $GLAccounts->save();
        $glaId = $snc->ID();

         // $update_srg = "update catalog_product_entity_varchar set value = '".$glaId."' where entity_id = ".$product_id." and attribute_id = 296";
          //$writeConnection->query($update_srg);
    }
    ?>
