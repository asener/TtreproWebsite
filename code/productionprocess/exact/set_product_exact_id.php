<?php
    $clientId         = '{"a80434c6-b029-48ef-87a1-c15632052646"}';
    $clientSecret         = "gN5QGvrwskcN";
    $redirectUri         = "https://tt12.alisener.com.tr/code/productionprocess/exact.php";
    $division        = "3012916";
    
    define('__REDIRECT_URL__',$redirectUri);
    define('__CLIENT_ID__',$clientId);
    define('__CLIENT_SECRET__',$clientSecret);
    
    
    
    $base_path = $_SERVER['DOCUMENT_ROOT'];
    $storage_path =  $base_path."/et/storage.json";
    $path = $base_path."/et/";
    
    
    require $path .'vendor/autoload.php';
    function getValue($key)
    {
        $base_path = $_SERVER['DOCUMENT_ROOT'];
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
        $base_path = $_SERVER['DOCUMENT_ROOT'];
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


    $cikti = [];
    
    try {
            $res = trim($_POST["pr"]);
            
            if ($res > 0){
                
                  $exact_code_srg = "SELECT value  FROM catalog_product_entity_varchar WHERE attribute_id = 306 AND entity_id = ".$res;
                  $exact_code = (int)$readConnection->fetchOne($exact_code_srg);
                  if ($exact_code > 0){
                       
                        $_product = Mage::getModel('catalog/product')->load($res);
                        $product_sku = $_product->getSku();
                    
                        $product_id = $_product->getId();
                   
                        $product_name = $_product->getName();
                    
                        
                        

                        create_new_product($product_sku,$product_name,$connection,$res,$writeConnection);

              
                        create_GlAccount($connection,$exact_code,$product_name,$res,$writeConnection);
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
              
              

            }


        
      
      
      
        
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

    
    function set_product_exact_id($sku,$guid){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        $srg = "select entity_id from catalog_product_entity where sku = '".$sku."'";
        $id = $readConnection->fetchOne($srg );
      
        $product = Mage::getModel('catalog/product')->load($id);
        $product->setExactProductId($guid);
        $product->save();
    }
    function create_new_product($productcode,$name,$connection,$product_id,$writeConnection){
        $item = new \Picqer\Financials\Exact\Item($connection);
        $item->Code = $productcode;
        $item->CostPriceStandard = "100";
        $item->Description = $name;
        $item->IsSalesItem = true;
        $item->ItemGroup = "03676987-a967-42c8-8928-932c659f73d2";//"e8626fda-3c83-4398-8450-67501025b866";
        //$item->SalesVatCode = 'VH';
        $snc = $item->save();
       
      
        $ID = $snc->ID;
          $update_srg = "update catalog_product_entity_varchar set value = '".$ID."' where entity_id = ".$product_id." and attribute_id = 288";
          $writeConnection->query($update_srg);
      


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

          $update_srg = "update catalog_product_entity_varchar set value = '".$glaId."' where entity_id = ".$product_id." and attribute_id = 296";
          $writeConnection->query($update_srg);
    }
    ?>
