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
        $mail->setToEmail('snellertt@gmail.com');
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
    
    
    try {

            $item =  new \Picqer\Financials\Exact\GLAccount($connection);
            $items = $item->get();

        //var_dump($items);
       // exit;

        $customer_guid_atr = 296;
        $srg = "SELECT entity_id FROM (SELECT entity_id, (SELECT VALUE FROM catalog_product_entity_varchar WHERE entity_id = t1.entity_id AND attribute_id = ".$customer_guid_atr.") AS product_exact_id FROM 
        catalog_product_entity AS t1) AS t2 WHERE t2.product_exact_id IS NULL OR t2.product_exact_id = ''  ORDER BY entity_id asc";

   
        $result = $readConnection->fetchCol($srg);
        $p_id = 990;  
      
        $srg = "SELECT sku,
                    (SELECT value FROM catalog_product_entity_varchar WHERE attribute_id = 306 AND entity_id = t1.entity_id) AS product_id,
                    (SELECT VALUE FROM catalog_product_entity_varchar WHERE attribute_id = 71 AND entity_id = t1.entity_id) AS product_name
        
                    FROM catalog_product_entity AS t1 WHERE t1.entity_id IN (".$p_id.")";
          
          $result = $readConnection->fetchAll($srg);  







        foreach ($result as $res){
            //$_product = Mage::getModel('catalog/product')->load($res);
            //$product_sku = $_product->getSku();
            //$product_id = $_product->getId();
            //$product_name = $_product->getName();
           
            $product_id = $res["product_id"];
            $product_name = $res["product_name"];
            
            
            $GLAccount_id  = create_GlAccount($connection,$product_id,$product_name);

            $update_srg = "update catalog_product_entity_varchar set value = '".$GLAccount_id."'  where entity_id = ".$p_id ." and attribute_id = ".$customer_guid_atr;
            echo  $update_srg;
            
            $writeConnection->query($update_srg);
      

          
        }
        
        
        
        
        
    } catch (\Exception $e) {
        echo "Satır Numarası : ".$e->getLine()."<br>".get_class($e) . ' : ' . $e->getMessage();
        $hata_mesaji    = $e->getMessage();
        $satir_numarasi = $e->getLine();
        Mage::log( $e->getMessage(),null,"set_product_gla_id.txt");

        //$update_srg = "update exact_que2 set msg = '' where id = '".$ide."' and type= ".$typee;
        //$writeConnection->query($update_srg );
    }
    function get_customer_journal_code($connection,$customer_id,$customer_name){
        $item = new \Picqer\Financials\Exact\Journal($connection);
        $items = $item->filter("Code eq 'j-".$customer_id."'");
        $items_count = count($items);
        if ($items_count == 1){
            
        }
        
        $Journals->Code = $order_increment_id;
        
        $GLAccount_id  = create_GlAccount($connection,'j-291','Fatih Kaya');
        create_journal($connection,'j-291','c9aa73a9-f879-4912-8002-5f375932c482','');
    }
    
    
    
    function get_gla_id(){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $srg = "select content from exact where definition = 'gla'";
        return $readConnection->fetchOne($srg);
    }
    
    function set_customer_exact_id($customer_id,$guid){
        
    }
    function set_client_id($customerId,$account_id){
        $customer = Mage::getModel('customer/customer')->load($customerId);
        $customer->setCustomerExactId($account_id);
        $customer->save();
        
        
    }
    
    function create_new_account($connection,$customer){
        Mage::log("create_new_account",null,"new.txt");
        
        $account = new \Picqer\Financials\Exact\Account($connection);
        $account->AddressLine1 = $customer['address'];
        $account->AddressLine2 = $customer['address2'];
        $account->City = $customer['city'];
        $account->Code = $customer['customerid'];
        $account->Country = $customer['country'];
        $account->IsSales = 'true';
        $account->Name = $customer['name'];
        $account->Postcode = $customer['zipcode'];
        $account->Status = 'C';
        $snc = $account->save();
        
        set_client_id($customer['customerid'],$snc->ID);
        return $snc->ID;
        
        
    }
    
    function assign_magento_invoice_with_exact($magento_order_increment_id,$exact_order_id){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        $update_srg = "update sales_flat_invoice_grid set exact_invoice_id = '".$exact_order_id."' where order_increment_id = '".$magento_order_increment_id."'";
        $writeConnection->fetchOne($update_srg);
        
        
        
    }
    function getJournals($connection){
        $journals = new \Picqer\Financials\Exact\Journal($connection);
        $result   = $journals->get();
        
        Mage::log($result,null,"journals.txt");
        //foreach ($result as $journal) {
        //  echo 'Journal: ' . $journal->Description . '<br>';
        var_dump($result);
        
        //exit;
        
        //}
    }
    function getAccounts($connection){
        $accounts = new \Picqer\Financials\Exact\Account($connection);
        $result   = $accounts->get();
        
        Mage::log($result,null,"accounts.txt");
        //foreach ($result as $journal) {
        //  echo 'Journal: ' . $journal->Description . '<br>';
        ///var_dump($journal);
        
        //exit;
        
        //}
    }
    
    function create_journal($connection,$order_increment_id,$gla_account_guid,$customer_guid){
        
        
        $Journals = new \Picqer\Financials\Exact\Journal($connection);
        $Journals->Code = $order_increment_id;
        $Journals->GLAccount = $gla_account_guid;
        $Journals->Id = $order_increment_id;
        $Journals->Description = "Order NO : ".$order_increment_id;
        //$Journals->Creator = $customer_guid;
        //$Journals->Status = 20;
        $Journals->Type = 20;
        $jx = $Journals->save();
        
        var_dump($jx);
    }
    
    function get_customer_id($email){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        
        $srg = "select entity_id from customer_entity where email = '".$email."'";
        
        $snc = $readConnection->fetchOne($srg);
        
        return $snc;
    }
    
    function get_invoice_number_from_increment_id($increment_id,$readConnection){
        $srg = "select increment_id from sales_flat_invoice_grid where order_increment_id = '".$increment_id."'";
        return $readConnection->fetchOne($srg);
        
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
        
        $update_srg = "update catalog_product_entity_varchar set value = '".$guid."'  where entity_id = ".$id ." and attribute_id = 288";
        $writeConnection->query($update_srg);
        
        
    }
    function create_new_product($productcode,$name,$connection){
        $item = new \Picqer\Financials\Exact\Item($connection);
        $item->Code = $productcode;
        $item->CostPriceStandard = "100";
        $item->Description = $name;
        $item->IsSalesItem = true;
        //$item->SalesVatCode = 'VH';
        $snc = $item->save();
        $ID = $snc->ID;
        Mage::log($ID,null,"new9.txt");
        set_product_exact_id($productcode,$ID);
        
    }
    
    
    
    function get_product_id($sku){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $sku = explode("-",$sku)[0];
        $srg = "select entity_id from catalog_product_entity where sku = '".$sku."'";
        $id = $readConnection->fetchOne($srg );
        
        $_product = Mage::getModel('catalog/product')->load($id);
        return $_product->getExactProductId();
    }
    

    


    

    
    function create_GlAccount($connection,$customer_id,$customer_name){
        
        $GLAccounts = new \Picqer\Financials\Exact\GLAccount($connection);
        $GLAccounts->Code           = $customer_id;
        $GLAccounts->Description    = $customer_name;
        $GLAccounts->Type           = 90;
        $GLAccounts->IsBlocked      = false;
        // $GLAccounts->VATCode      = $BTW;
        $snc = $GLAccounts->save();
        return $snc->ID();
        
    }
    ?>
