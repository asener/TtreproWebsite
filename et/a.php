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
    $path = $base_path."/et/";
    
    
    require $path .'vendor/autoload.php';
    function getValue($key)
    {
        $storage = json_decode(file_get_contents('storage.json'), true);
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
        $storage       = json_decode(file_get_contents('storage.json'), true);
        $storage[$key] = $value;
        file_put_contents('storage.json', json_encode($storage));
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
    try {
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        
        $select_srg = "select * from exact_que";
        $result = $readConnection->fetchAll($select_srg);
        if (count($result) > 0){
            foreach ($result as $res){
                $type = $res["type"];
                $id   = $res["id"];
                
                if ($type == 'creditlimit'){
                    get_credit_line($id,$connection);
                }
                if ($type == 'invoice'){
                    create_invoice($id,$connection);
                }
            }
        }
    
        
        
        
        
        
        
        
        
        
        
        
        
    } catch (\Exception $e) {
        echo get_class($e) . ' : ' . $e->getMessage();
    }
    
     function get_gla_id(){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $srg = "select content from exact where definition = 'gla'";
        return $readConnection->fetchOne($srg);
    }
    function create_new_account($connection,$customer){
        $account = new Account($connection);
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
        
        set_customer_exact_id($customer['customerid'],$ID);
        
        
    }
    function set_customer_exact_id($customer_id,$guid){
        
    }
    
    
    
    function create_invoice($order_id,$connection)
    {
            $order = Mage::getModel('sales/order')->load($order_id);
            $customer_id = $order->getCustomerId();
            $customerData = Mage::getModel('customer/customer')->load($customer_id);
            $client_id = $customerData->getClientId();
            $Incrementid = $order->getIncrementId();
        
            $GLAccount_id = get_gla_id();
        
            if (strlen($GLAccount_id) == 0){
                //$gl_account_array                = array();
               // $gl_account_array["Code"]        = $invoice_BTW;
               // $gl_account_array["Description"] = $invoice_BTW;
               // $gl_account_array["Type"]        = "21";
                //$gl_account_array["IsBlocked"]   = false;
                //$gl_account_arr["VATCode"] = "853789769B01";
                
                //$GLAccount_id = $this->create_GlAccount($exactApi, $gl_account_array);
            }
        
            $invoiceLines = [];
        
            foreach ($order->getAllItems() as $item) {
                $options2 = $item->getProductOptions();
                $oplage = 1;
                
                foreach ($options2 as $cust_opt){
                    if ( array_key_exists('label', $cust_opt)){
                         $cust_label = trim($cust_opt["label"]);
                        if ($cust_label == 'Aantal orgineel')
                        {
                            $oplage = $cust_opt["value"];
                        }
                        if ($cust_label == 'Oplage')
                        {
                            $oplage = $cust_opt["value"];
                        }
                    }
         
                  
                }
                
                $product_id = $item->getProductId();
                
                $product_name = $item->getName();
                $order_products[] = $product_name;
                $product_sku = $item->getSku();
                $base_price = $item->getOriginalPrice() / ($item->getQtyOrdered() * $oplage);
                $qty = $item->getQtyOrdered() * $oplage;
                
                $product_sku = explode("-",$product_sku)[0];
                
                $product_exact_id = get_product_id($product_sku);
                if (strlen($product_exact_id) == 0){
                    $product_exact_id =  create_new_product($product_sku,$product_name,$connection);
                }
                
                $lines_arr_0              = array();
                $lines_arr_0["Item"]      = $product_exact_id;
                $lines_arr_0["Quantity"]  = $qty;
                $lines_arr_0["UnitPrice"]  = $base_price;
                $lines_arr_0["GLAccount"] = $GLAccount_id;
                $invoiceLines[] = $lines_arr_0;
            }
        
        
        
        
        
        
            $salesInvoice = new \Picqer\Financials\Exact\SalesInvoice($connection);
            $salesInvoice->InvoiceTo = $client_id;
            $salesInvoice->OrderedBy = $client_id;
            $salesInvoice->YourRef = $Incrementid;
            $salesInvoice->SalesInvoiceLines = $invoiceLines;
            $salesInvoice->save();
        
            // Print and email the invoice
            $printedInvoice = new \Picqer\Financials\Exact\PrintedSalesInvoice($connection);
            $printedInvoice->InvoiceID = $salesInvoice->InvoiceID;
            $printedInvoice->SendEmailToCustomer = false;
            //$printedInvoice->SenderEmailAddress = "from@example.com";
            //$printedInvoice->DocumentLayout = "401f3020-35cd-49a2-843a-d904df0c09ff";
            //$printedInvoice->ExtraText = "Some additional text";
            $printedInvoice->save();
        
            $resource = Mage::getSingleton('core/resource');
            $readConnection = $resource->getConnection('core_read');
            $writeConnection = $resource->getConnection('core_write');
        
            $delete_srg = "delete from exact_que where type = 'invoice' and id = '".$order_id."'";
            $writeConnection->query( $delete_srg);
        
        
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
    
    function get_credit_line($order_id,$connection){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        $order = Mage::getModel('sales/order')->loadByIncrementId($order_id);
        $customer_id = $order->getCustomerId();
        $customerData = Mage::getModel('customer/customer')->load($customer_id);
        $client_id = $customerData->getClientId();
        
        $account = new \Picqer\Financials\Exact\Account($connection);
        $acc = $account->find($client_id);
        $limit = (float)$acc->CreditLinePurchase;
        
        $grand_total = (float)$order->getGrandTotal();
        
        if ($limit >= $grand_total){
            sendto_creditok($order_id);
        }
        if ($limit < $grand_total){
            sendto_nocreditlimit($order_id);
        }
        
        $delete_srg = "delete from exact_que where type='creditlimit' and id = '".$order_id."'";
        $writeConnection->query($delete_srg);
        
    }
    
    function sendto_nocreditlimit($order_number){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        $update_srg = "update infogratic_uploadfilelist set nocreditlimit = 1 where order_id2 = '".$order_number."'";
        $writeConnection->query($update_srg);
    }
    function sendto_creditok($order_number){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        $update_srg = "update infogratic_uploadfilelist set waitingforfile = 1 where order_id2 = '".$order_number."' and status = 1";
        $writeConnection->query($update_srg);
        
        $update_srg = "update infogratic_uploadfilelist set customerdidntupload = 1 where order_id2 = '".$order_number."' and status = 0";
        $writeConnection->query($update_srg);
    }
    
    

?>
