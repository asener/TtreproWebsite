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
        $emails_srg = "select email from customer_entity";
        $emails = $readConnection->fetchCol($emails_srg);
        foreach ($emails as $email){
            $attribute_id = 294;
           
            $srg = "select increment_id from sales_flat_order where customer_email = '".$email."'";
            $result = $readConnection->fetchCol($srg);
            //echo count($result);
            
            if (count($result) > 0){
                $acik_limit = 0;
                
                foreach ($result as $res){
                    $item = new \Picqer\Financials\Exact\SalesEntry($connection);
                    $items = $item->filter("EntryNumber eq ".$res);
                    if (count($items) > 0){
                        $status = $items[0]->Status;
                        
                        if ($status == 20){
                            $grand_total_srg = "select grand_total from sales_flat_order where increment_id = '".$res."'";
                            $grand_total = (float)$readConnection->fetchOne($grand_total_srg);
                            echo $res."-----".$grand_total."<br>";
                            $acik_limit =  $acik_limit + $grand_total;
                        }
                        
                    }
                }
                echo $acik_limit;
                $atr_id = 289;
                $limit_srg = "select value from customer_entity_varchar where attribute_id = ".$atr_id." and entity_id = (select entity_id from customer_entity where email = '".$email."')";
                $limit = (float)$readConnection->fetchOne($limit_srg);
                
                $fark = $limit - $acik_limit;
                
                $update_srg = "update customer_entity_varchar set value = '".$fark."' where entity_id = (select entity_id from customer_entity where email = '".$email."') and attribute_id = ".$attribute_id;
                $writeConnection->query($update_srg);
                
            }
        }
        
        
        
        //var_dump($result);

        
        
        
        
        
    } catch (\Exception $e) {
        echo "Satır Numarası : ".$e->getLine()."<br>".get_class($e) . ' : ' . $e->getMessage();
        $hata_mesaji    = $e->getMessage();
        $satir_numarasi = $e->getLine();
        
        $update_srg = "update exact_que2 set msg = '' where id = '".$ide."' and type= ".$typee;
        $writeConnection->query($update_srg );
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
    
    function create_sales_entry($connection,$order_id){
        $resource = Mage::getSingleton('core/resource');
        $readConnection = $resource->getConnection('core_read');
        $writeConnection = $resource->getConnection('core_write');
        
        set_point(0);
        
        $increment_id_srg = "select increment_id from sales_flat_order where entity_id = ".$order_id;
        set_point(1);
        $increment_id = $readConnection->fetchOne($increment_id_srg);
        set_point(2);
        $order = Mage::getModel('sales/order')->load($order_id);
        set_point(3);
        $customer_id    = $order->getCustomerId();
        set_point(4);
        $customer_email = $order->getCustomerEmail();
        set_point(5);
        if (strlen($customer_id) == 0){
            $customer_id  =  get_customer_id($customer_email);
        }
        set_point(6);
        
        $entry_date     = $order->getCreatedAt();
        set_point(7);
        $entry_date     = explode(" ",$entry_date)[0];
        set_point(8);
        
        $customer_name = $order->getCustomerName();
        set_point(9);
        $Timestamp = strtotime($entry_date );
        set_point(10);
        $TotalTimeStamp = strtotime('+ 15 days', $Timestamp);
        set_point(11);
        
        $due_date =  date('Y-m-d', $TotalTimeStamp);
        set_point(12);
        
        
        
        $customerData = Mage::getModel('customer/customer')->load($customer_id);
        set_point(13);
        $client_id = $customerData->getCustomerExactId();
        set_point(14);
        
        $shipping_cost = $order->getShippingAmount();
        set_point(15);
        
        
        if (strlen($client_id) == 0){
            set_point(16);
            
            $billingAddress = $order->getBillingAddress();
            set_point(17);
            $billing_company = $billingAddress->getCompany();
            set_point(18);
            $billing_firstname = $billingAddress->getFirstname();
            set_point(19);
            $billing_lastname = $billingAddress->getLastname();
            set_point(20);
            
            $billing_name = "";
            if (strlen( $billing_company) > 0){
                set_point(21);
                $billing_name = $billing_company;
            }
            else{
                set_point(22);
                $billing_name = $billing_firstname." ". $billing_lastname;
            }
            set_point(23);
            $customer = [];
            $customer["address"]   = $billingAddress->getStreet()[0];
            $customer["address2"]  = "";
            $customer["city"]           = $billingAddress->getCity();
            $customer["country"]        = $billingAddress->getCountryId();
            $customer["zipcode"]        = $billingAddress->getPostcode();
            $customer["name"]           = $billing_name;
            $customer["customerid"]     = $customer_id;
            set_point(24);
            $client_id = create_new_account($connection,$customer);
            set_point(25);
        }
        set_point(26);
        $Incrementid = $order->getIncrementId();
        set_point(27);
        
        
        $BTW = $customerData->getVatNo();
        set_point(28);
        
        $GLAccount_id = $readConnection->fetchOne("select gla_id from exact_salesentry where customer_id = ".$customer_id);
        set_point(29);
        
        if (strlen($GLAccount_id) == 0){
            set_point(30);
            $GLAccount_id  = create_GlAccount($connection,$customer_id,$customer_name);
            set_point(31);
        }
        set_point(32);
        
        $srg = "insert into exact_salesentry (order_id,incerement_id,customer_id,gla_id) values ('".$order_id."','".$Incrementid."','".$customer_id."','".$GLAccount_id."')";
        $writeConnection->query($srg);
        
        
        
        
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
            $base_price = $item->getBasePrice() / ($item->getQtyOrdered() * $oplage);
            $qty = $item->getQtyOrdered() * $oplage;
            
            $product_sku = explode("-",$product_sku)[0];
            
            $product_exact_id = get_product_id($product_sku);
            if (strlen($product_exact_id) == 0){
                $product_exact_id =  create_new_product($product_sku,$product_name,$connection);
            }
            
            $lines_arr_0              = array();
            //$lines_arr_0["Item"]      = $product_exact_id;
            //$lines_arr_0["Customer"]  = $client_id;
            $lines_arr_0["Quantity"]  = $qty;
            $lines_arr_0["AmountFC"]  = $base_price;
            $lines_arr_0["GLAccount"] = $GLAccount_id;
            $lines_arr_0["Description"] = $product_name;
            //$lines_arr_0["VATBaseAmountFC"] = "2";
            $lines_arr_0["VATCode"] = "3";
            //$lines_arr_0["VATPercentage"] = 21;
            
            
            $invoiceLines[] = $lines_arr_0;
        }
        
        if ($shipping_cost > 0){
            
            Mage::log("shipment var",null,"new6.txt");
            
            
            $product_exact_id = get_product_id("shipment");
            Mage::log( $product_exact_id ,null,"new7.txt");
            if (strlen($product_exact_id) == 0){
                $product_exact_id =  create_new_product("shipment","Shipment",$connection);
                Mage::log( $product_exact_id ,null,"new8.txt");
            }
            
            $lines_arr_0              = array();
            //$lines_arr_0["Item"]      = $product_exact_id;
            //$lines_arr_0["Customer"]  = $client_id;
            $lines_arr_0["Quantity"]  = 1;
            $lines_arr_0["AmountFC"]  = $shipping_cost;
            $lines_arr_0["GLAccount"] = $GLAccount_id;
            $lines_arr_0["Description"] = "Shipping";
            $lines_arr_0["VATCode"] = "3";
            // $lines_arr_0["VATCode"] = "02";
            
            
            $invoiceLines[] = $lines_arr_0;
        }
        
        
        //create_journal($connection,$Incrementid,$gla_account_guid,$client_id);
        $journal_code = "92";
        
        $invoice_number = get_invoice_number_from_increment_id($Incrementid,$readConnection);
        
        $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
        $SalesEntry->BatchNumber = 1;
        //$SalesEntry->Currency = "EURO";
        $SalesEntry->Customer    = $client_id;
        // $salesInvoice->OrderedBy    = $client_id;
        $SalesEntry->YourRef      = $invoice_number;
        $SalesEntry->OrderNumber  = $Incrementid;
        $SalesEntry->InvoiceNumber  = $invoice_number;
        $SalesEntry->EntryDate = $entry_date;
        $SalesEntry->DueDate =   $due_date;
        $SalesEntry->ReportingPeriod = "15";
        $SalesEntry->ReportingYear = "2019";
        $SalesEntry->Journal = $journal_code;
        
        $SalesEntry->EntryNumber = $Incrementid;
        $SalesEntry->SalesEntryLines = $invoiceLines;
        $snc = $SalesEntry->save();
        
        //var_dump($ $snc);
        //exit;
        
        
        $exact_invoice_id = $exact_invoice->ID;
        
        $this->assign_magento_invoice_with_exact($Incrementid,$exact_invoice_id);
        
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
        
        $delete_srg = "delete from exact_que2 where typee = 0 and id = '".$order_id."'";
        $writeConnection->query( $delete_srg);
        
        
    }
    
    function filter_salesentry($connection,$order_id,$readConnection,$writeConnection)
    {
        $snc;
        $increment_id_srg = "select increment_id from sales_flat_order where entity_id = ".$order_id;
        $increment_id = $readConnection->fetchOne($increment_id_srg);
        echo $increment_id;
        
        $SalesEntry = new \Picqer\Financials\Exact\SalesEntry($connection);
        $items = $SalesEntry->filter("InvoiceNumber eq ".$increment_id);
        $item_count = count($items);
        
        if ($item_count == 1){
            $delete_srg = "delete from exact_que2 where typee = 0 and id = ".$order_id;
            $writeConnection->query($delete_srg);
            $snc = "true";
        }
        else{
            $snc = "false";
        }
        return $snc;
        
        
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
        
        $delete_srg = "delete from exact_que2 where typee=1 and id = '".$order_id."'";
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
    
    function create_GeneralJournalEntryLines($connection){
        echo "1".PHP_EOL;
        
        $GeneralJournalEntryLines = new \Picqer\Financials\Exact\GeneralJournalEntryLines($connection);
        echo "2".PHP_EOL;
        $GeneralJournalEntryLines->AmountFC = "150";
        echo "3".PHP_EOL;
        $GeneralJournalEntryLines->Quantity = 1;
        $GeneralJournalEntryLines->OurRef = "12345";
        $snc = $GeneralJournalEntryLines->save();
        var_dump($snc);
        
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
