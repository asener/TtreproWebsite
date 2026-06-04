<?php
    require_once($_SERVER["DOCUMENT_ROOT"].'/app/Mage.php'); //Path to Magento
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
    
    $storage_path =  $base_path."/et/storage.json";
    
    
    
    require $path .'vendor/autoload.php';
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
           // sendMail();
            //file_put_contents($storage_path, "");
            
            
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
   
        $accounts = new \Picqer\Financials\Exact\Account($connection);
       // $result   = $accounts->get();
      
       $result = $accounts->filter("Status eq 'C'");
        $i = 0;
      
        $delete_srg = "delete from infogratic_accounts2";
        $writeConnection->query($delete_srg);
      
        foreach ($result as $res){
      

                             $alanlar = "";
                             $degerler = "";       

                             $ID = $res->ID;
                             $alanlar .= "ID,";       
                             $degerler .= "'".temizle($ID)."',"  ;     

                             $Accountant = $res->Accountant ;
                             $alanlar .= "Accountant,";       
                             $degerler .= "'".temizle($Accountant)."',"  ;

                             $AccountManager = $res->AccountManager ;
                             $alanlar .= "AccountManager,";       
                             $degerler .= "'".temizle($AccountManager)."',"  ;


                             $AccountManagerFullName = $res->AccountManagerFullName ;
                             $alanlar .= "AccountManagerFullName,";       
                             $degerler .= "'".temizle($AccountManagerFullName)."'," ; 

                             $AccountManagerHID = $res->AccountManagerHID ;
                             $alanlar .= "AccountManagerHID,";       
                             $degerler .= "'".temizle($AccountManagerHID)."'," ; 

                             $ActivitySector = $res->ActivitySector ;
                             $alanlar .= "ActivitySector,";       
                             $degerler .= "'".temizle($ActivitySector)."'," ; 

                             $ActivitySubSector = $res->ActivitySubSector ;
                             $alanlar .= "ActivitySubSector,";       
                             $degerler .= "'".temizle($ActivitySubSector)."',"  ;

                             $AddressLine1 = $res->AddressLine1 ;
                             $alanlar .= "AddressLine1,";       
                             $degerler .= "'".temizle($AddressLine1)."',"  ;

                             $AddressLine2 = $res->AddressLine2 ;
                             $alanlar .= "AddressLine2,";       
                             $degerler .= "'".temizle($AddressLine2)."',"  ;

                             $AddressLine3 = $res->AddressLine3 ;
                             $alanlar .= "AddressLine3,";       
                             $degerler .= "'".temizle($AddressLine3)."',"  ;

                             $BankAccounts = $res->BankAccounts ;
                             $alanlar .= "BankAccounts,";       
                             $degerler .= "'".temizle($BankAccounts)."',"  ;

                             $Blocked = $res->Blocked ;
                             $alanlar .= "Blocked,";       
                             $degerler .= "'".temizle($Blocked)."',"  ;

                             $BusinessType = $res->BusinessType ;
                             $alanlar .= "BusinessType,";       
                             $degerler .= "'".temizle($BusinessType)."',"  ;

                             $CanDropShip = $res->CanDropShip ;
                             $alanlar .= "CanDropShip,";       
                             $degerler .= "'".temizle($CanDropShip)."',"  ;

                             $ChamberOfCommerce = $res->ChamberOfCommerce ;
                             $alanlar .= "ChamberOfCommerce,";       
                             $degerler .= "'".temizle($ChamberOfCommerce)."'," ; 


                             $City = $res->City ;
                             $alanlar .= "City,";       
                             $degerler .= "'".temizle($City)."',"  ;

                             $Classification1 = $res->Classification1 ;
                             $alanlar .= "Classification1,";       
                             $degerler .= "'".temizle($Classification1)."',"  ;

                             $Classification2 = $res->Classification2 ;
                             $alanlar .= "Classification2,";       
                             $degerler .= "'".temizle($Classification2)."',"  ;

                             $Classification3 = $res->Classification3 ;
                             $alanlar .= "Classification3,";       
                             $degerler .= "'".temizle($Classification3)."',"  ;

                             $Classification4 = $res->Classification4 ;
                             $alanlar .= "Classification4,";       
                             $degerler .= "'".temizle($Classification4)."',"  ;

                             $Classification5 = $res->Classification5 ;
                             $alanlar .= "Classification5,";       
                             $degerler .= "'".temizle($Classification5)."',"  ;

                             $Classification6 = $res->Classification6 ;
                             $alanlar .= "Classification6,";       
                             $degerler .= "'".temizle($Classification6)."',"  ;

                             $Classification7 = $res->Classification7 ;
                             $alanlar .= "Classification7,";       
                             $degerler .= "'".temizle($Classification7)."',"  ;

                             $Classification8 = $res->Classification8 ;
                             $alanlar .= "Classification8,";       
                             $degerler .= "'".temizle($Classification8)."',"  ;

                             $Code = $res->Code ;
                             $alanlar .= "Code,";       
                             $degerler .= "'".temizle($Code)."',"  ;

                             $CodeAtSupplier = $res->CodeAtSupplier ;
                             $alanlar .= "CodeAtSupplier,";       
                             $degerler .= "'".temizle($CodeAtSupplier)."',"  ;

                             $CompanySize = $res->CompanySize ;
                             $alanlar .= "CompanySize,";       
                             $degerler .= "'".temizle($CompanySize)."',"  ;

                             $ConsolidationScenario = $res->ConsolidationScenario ;
                             $alanlar .= "ConsolidationScenario,";       
                             $degerler .= "'".temizle($ConsolidationScenario)."',"  ;

                             $ControlledDate = $res->ControlledDate ;
                             $alanlar .= "ControlledDate,";       
                             $degerler .= "'".temizle($ControlledDate)."',"  ;

                             $Country = $res->Country ;
                             $alanlar .= "Country,";       
                             $degerler .= "'".temizle($Country)."'," ;

                             $CountryName = $res->CountryName ;
                             $alanlar .= "CountryName,";       
                             $degerler .= "'".temizle($CountryName)."',"  ;

                             $Created = $res->Created ;
                             $alanlar .= "Created,";       
                             $degerler .= "'".temizle($Created)."',"  ;

                             $Creator = $res->Creator ;
                                         $alanlar .= "Creator,";       
                             $degerler .= "'".temizle($Creator)."',"  ;

                             $CreatorFullName = $res->CreatorFullName ;
                                         $alanlar .= "CreatorFullName,";       
                             $degerler .= "'".temizle($CreatorFullName)."',"  ;

                             $CreditLinePurchase = $res->CreditLinePurchase ;
                                         $alanlar .= "CreditLinePurchase,";       
                             $degerler .= "'".temizle($CreditLinePurchase)."'," ; 

                             $CreditLineSales = $res->CreditLineSales ;
                                         $alanlar .= "CreditLineSales,";       
                             $degerler .= "'".temizle($CreditLineSales)."',"  ;

                             $DiscountPurchase = $res->DiscountPurchase ;
                                         $alanlar .= "DiscountPurchase,";       
                             $degerler .= "'".temizle($DiscountPurchase)."',"  ;

                             $DiscountSales = $res->DiscountSales ;
                                         $alanlar .= "DiscountSales,";       
                             $degerler .= "'".temizle($DiscountSales)."',"  ;

                             $Division = $res->Division ;
                                         $alanlar .= "Division,";       
                             $degerler .= "'".temizle($Division)."',"  ;

                             $Email = $res->Email ;
                                         $alanlar .= "Email,";       
                             $degerler .= "'".temizle($Email)."',"  ;

                             $EndDate = $res->EndDate ;
                                         $alanlar .= "EndDate,";       
                             $degerler .= "'".temizle($EndDate)."',"  ;

                             $Fax = $res->Fax ;
                                         $alanlar .= "Fax,";       
                             $degerler .= "'".temizle($Fax)."',"  ;

                             $GLAccountPurchase = $res->GLAccountPurchase ;
                                         $alanlar .= "GLAccountPurchase,";       
                             $degerler .= "'".temizle($GLAccountPurchase)."',"  ;

                             $GLAccountSales = $res->GLAccountSales ;
                                         $alanlar .= "GLAccountSales,";       
                             $degerler .= "'".temizle($GLAccountSales)."',"  ;

                             $GLAP = $res->GLAP ;
                                         $alanlar .= "GLAP,";       
                             $degerler .= "'".temizle($GLAP)."',"  ;

                             $GLAR = $res->GLAR ;
                                         $alanlar .= "GLAR,";       
                             $degerler .= "'".temizle($GLAR)."',"  ;

                             $IntraStatArea = $res->IntraStatArea ;
                                         $alanlar .= "IntraStatArea,";       
                             $degerler .= "'".temizle($IntraStatArea)."',"  ;

                             $IntraStatDeliveryTerm = $res->IntraStatDeliveryTerm ;
                                         $alanlar .= "IntraStatDeliveryTerm,";       
                             $degerler .= "'".temizle($IntraStatDeliveryTerm)."',"  ;

                             $IntraStatSystem = $res->IntraStatSystem ;
                                         $alanlar .= "IntraStatSystem,";       
                             $degerler .= "'".temizle($IntraStatSystem)."',"  ;

                             $IntraStatTransactionA = $res->IntraStatTransactionA ;
                                         $alanlar .= "IntraStatTransactionA,";       
                             $degerler .= "'".temizle($IntraStatTransactionA)."',"  ;

                             $IntraStatTransactionB = $res->IntraStatTransactionB ;
                                         $alanlar .= "IntraStatTransactionB,";       
                             $degerler .= "'".temizle($IntraStatTransactionB)."',"  ;

                             $IntraStatTransportMethod = $res->IntraStatTransportMethod ;
                                         $alanlar .= "IntraStatTransportMethod,";       
                             $degerler .= "'".temizle($IntraStatTransportMethod)."',"  ;

                             $InvoiceAccount = $res->InvoiceAccount ;
                                         $alanlar .= "InvoiceAccount,";       
                             $degerler .= "'".temizle($InvoiceAccount)."',"  ;

                             $InvoiceAccountCode = $res->InvoiceAccountCode ;
                                         $alanlar .= "InvoiceAccountCode,";       
                             $degerler .= "'".temizle($InvoiceAccountCode)."',"  ;

                             $InvoiceAccountName = $res->InvoiceAccountName ;
                                         $alanlar .= "InvoiceAccountName,";       
                             $degerler .= "'".temizle($InvoiceAccountName)."',"  ;

                             $InvoiceAttachmentType = $res->InvoiceAttachmentType ;
                                                 $alanlar .= "InvoiceAttachmentType,";       
                             $degerler .= "'".temizle($InvoiceAttachmentType)."',";    



                             $InvoicingMethod = $res->InvoicingMethod ;
                                         $alanlar .= "InvoicingMethod,";       
                             $degerler .= "'".temizle($InvoicingMethod)."',"  ;

                             $IsAccountant = $res->IsAccountant ;
                                         $alanlar .= "IsAccountant,";       
                             $degerler .= "'".temizle($IsAccountant)."',"  ;

                             $IsAgency = $res->IsAgency ;
                                         $alanlar .= "IsAgency,";       
                             $degerler .= "'".temizle($IsAgency)."',"  ;

                             $IsCompetitor = $res->IsCompetitor ;
                                         $alanlar .= "IsCompetitor,";       
                             $degerler .= "'".temizle($IsCompetitor)."',"  ;

                             $IsMailing = $res->IsMailing ;
                                         $alanlar .= "IsMailing,";       
                             $degerler .= "'".temizle($IsMailing)."',"  ;

                             $IsPilot = $res->IsPilot ;
                                         $alanlar .= "IsPilot,";       
                             $degerler .= "'".temizle($IsPilot)."',"  ;

                             $IsReseller = $res->IsReseller ;
                                         $alanlar .= "IsReseller,";       
                             $degerler .= "'".temizle($IsReseller)."',"  ;

                             $IsSales = $res->IsSales ;
                                         $alanlar .= "IsSales,";       
                             $degerler .= "'".temizle($IsSales)."',"  ;

                             $IsSupplier = $res->IsSupplier ;
                                         $alanlar .= "IsSupplier,";       
                             $degerler .= "'".temizle($IsSupplier)."',"  ;

                             $Language = $res->Language ;
                                         $alanlar .= "Language,";       
                             $degerler .= "'".temizle($Language)."',"  ;

                             $LanguageDescription = $res->LanguageDescription ;
                                         $alanlar .= "LanguageDescription,";       
                             $degerler .= "'".temizle($LanguageDescription)."',"  ;

                             $Latitude = $res->Latitude ;
                                         $alanlar .= "Latitude,";       
                             $degerler .= "'".temizle($Latitude)."',"  ;

                             $LeadSource = $res->LeadSource ;
                                         $alanlar .= "LeadSource,";       
                             $degerler .= "'".temizle($LeadSource)."',"  ;

                             $Logo = $res->Logo ;
                                         $alanlar .= "Logo,";       
                             $degerler .= "'".temizle($Logo)."',"  ;

                             $LogoFileName = $res->LogoFileName ;
                                         $alanlar .= "LogoFileName,";       
                             $degerler .= "'".temizle($LogoFileName)."',"  ;

                             $LogoThumbnailUrl = $res->LogoThumbnailUrl ;
                                         $alanlar .= "LogoThumbnailUrl,";       
                             $degerler .= "'".temizle($LogoThumbnailUrl)."',"  ;

                             $LogoUrl = $res->LogoUrl ;
                                         $alanlar .= "LogoUrl,";       
                             $degerler .= "'".temizle($LogoUrl)."',"  ;

                             $Longitude = $res->Longitude ;
                                         $alanlar .= "Longitude,";       
                             $degerler .= "'".temizle($Longitude)."',"  ;

                             $MainContact = $res->MainContact ;
                                         $alanlar .= "MainContact,";       
                             $degerler .= "'".temizle($MainContact)."',"  ;

                             $Modified = $res->Modified ;
                                         $alanlar .= "Modified,";       
                             $degerler .= "'".temizle($Modified)."'," ; 

                             $Modifier = $res->Modifier ;
                                         $alanlar .= "Modifier,";       
                             $degerler .= "'".temizle($Modifier)."',"  ;

                             $ModifierFullName = $res->ModifierFullName ;
                                         $alanlar .= "ModifierFullName,";       
                             $degerler .= "'".temizle($ModifierFullName)."',"  ;

                             $Name = $res->Name ;
                                         $alanlar .= "Name,";       
                             $degerler .= "'".temizle($Name)."'," ;

                             $PaymentConditionPurchase = $res->PaymentConditionPurchase ;
                                         $alanlar .= "PaymentConditionPurchase,";       
                             $degerler .= "'".temizle($PaymentConditionPurchase)."',"  ;

                             $PaymentConditionPurchaseDescription = $res->PaymentConditionPurchaseDescription ;
                                         $alanlar .= "PaymentConditionPurchaseDescription,";       
                             $degerler .= "'".temizle($PaymentConditionPurchaseDescription)."'," ; 

                             $PaymentConditionSales = $res->PaymentConditionSales ;
                                         $alanlar .= "PaymentConditionSales,";       
                             $degerler .= "'".temizle($PaymentConditionSales)."',"  ;

                             $PaymentConditionSalesDescription = $res->PaymentConditionSalesDescription ;
                                         $alanlar .= "PaymentConditionSalesDescription,";       
                             $degerler .= "'".temizle($PaymentConditionSalesDescription)."',"  ;

                             $Phone = $res->Phone ;
                                         $alanlar .= "Phone,";       
                             $degerler .= "'".temizle($Phone)."',"  ;

                             $PhoneExtension = $res->PhoneExtension ;
                                         $alanlar .= "PhoneExtension,";       
                             $degerler .= "'".temizle($PhoneExtension)."',"  ;

                             $Postcode = $res->Postcode ;
                                         $alanlar .= "Postcode,";       
                             $degerler .= "'".temizle($Postcode)."',"  ;

                             $PriceList = $res->PriceList ;
                                         $alanlar .= "PriceList,";       
                             $degerler .= "'".temizle($PriceList)."',"  ;

                             $PurchaseCurrency = $res->PurchaseCurrency ;
                                         $alanlar .= "PurchaseCurrency,";       
                             $degerler .= "'".temizle($PurchaseCurrency)."',"  ;

                             $PurchaseCurrencyDescription = $res->PurchaseCurrencyDescription ;
                                         $alanlar .= "PurchaseCurrencyDescription,";       
                             $degerler .= "'".temizle($PurchaseCurrencyDescription)."',"  ;

                             $PurchaseLeadDays = $res->PurchaseLeadDays ;
                                         $alanlar .= "PurchaseLeadDays,";       
                             $degerler .= "'".temizle($PurchaseLeadDays)."',"  ;

                             $PurchaseVATCode = $res->PurchaseVATCode ;
                                         $alanlar .= "PurchaseVATCode,";       
                             $degerler .= "'".temizle($PurchaseVATCode)."',"  ;

                             $PurchaseVATCodeDescription = $res->PurchaseVATCodeDescription ;
                                         $alanlar .= "PurchaseVATCodeDescription,";       
                             $degerler .= "'".temizle($PurchaseVATCodeDescription)."',"  ;

                             $RecepientOfCommissions = $res->RecepientOfCommissions ;
                                         $alanlar .= "RecepientOfCommissions,";       
                             $degerler .= "'".temizle($RecepientOfCommissions)."',"  ;

                             $Remarks = $res->Remarks ;
                                         $alanlar .= "Remarks,";       
                             $degerler .= "'".temizle($Remarks)."',"  ;

                             $Reseller = $res->Reseller ;
                                         $alanlar .= "Reseller,";       
                             $degerler .= "'".temizle($Reseller)."',"  ;

                             $ResellerCode = $res->ResellerCode ;
                                         $alanlar .= "ResellerCode,";       
                             $degerler .= "'".temizle($ResellerCode)."',"  ;

                             $ResellerName = $res->ResellerName ;
                                         $alanlar .= "ResellerName,";       
                             $degerler .= "'".temizle($ResellerName)."'," ; 

                             $RSIN = $res->RSIN ;
                                         $alanlar .= "RSIN,";       
                             $degerler .= "'".temizle($RSIN)."',"  ;

                             $SalesCurrency = $res->SalesCurrency ;
                                         $alanlar .= "SalesCurrency,";       
                             $degerler .= "'".temizle($SalesCurrency)."',"  ;

                             $SalesCurrencyDescription = $res->SalesCurrencyDescription ;
                                         $alanlar .= "SalesCurrencyDescription,";       
                             $degerler .= "'".temizle($SalesCurrencyDescription)."',"  ;

                             $SalesTaxSchedule = $res->SalesTaxSchedule ;
                                         $alanlar .= "SalesTaxSchedule,";       
                             $degerler .= "'".temizle($SalesTaxSchedule)."',"  ;

                             $SalesTaxScheduleCode = $res->SalesTaxScheduleCode ;
                                         $alanlar .= "SalesTaxScheduleCode,";       
                             $degerler .= "'".temizle($SalesTaxScheduleCode)."',"  ;

                             $SalesTaxScheduleDescription = $res->SalesTaxScheduleDescription ;
                                         $alanlar .= "SalesTaxScheduleDescription,";       
                             $degerler .= "'".temizle($SalesTaxScheduleDescription)."',"  ;

                             $SalesVATCode = $res->SalesVATCode ;
                                         $alanlar .= "SalesVATCode,";       
                             $degerler .= "'".temizle($SalesVATCode)."',"  ;

                             $SalesVATCodeDescription = $res->SalesVATCodeDescription ;
                                         $alanlar .= "SalesVATCodeDescription,";       
                             $degerler .= "'".temizle($SalesVATCodeDescription)."',"  ;

                             $SearchCode = $res->SearchCode ;
                                         $alanlar .= "SearchCode,";       
                             $degerler .= "'".temizle($SearchCode)."',"  ;

                             $SecurityLevel = $res->SecurityLevel ;
                                         $alanlar .= "SecurityLevel,";       
                             $degerler .= "'".temizle($SecurityLevel)."'," ; 

                             $SeparateInvPerProject = $res->SeparateInvPerProject ;
                                         $alanlar .= "SeparateInvPerProject,";       
                             $degerler .= "'".temizle($SeparateInvPerProject)."',"  ;

                             $SeparateInvPerSubscription = $res->SeparateInvPerSubscription ;
                                         $alanlar .= "SeparateInvPerSubscription,";       
                             $degerler .= "'".temizle($SeparateInvPerSubscription)."'," ; 

                             $ShippingLeadDays = $res->ShippingLeadDays ;
                                         $alanlar .= "ShippingLeadDays,";       
                             $degerler .= "'".temizle($ShippingLeadDays)."',"  ;

                             $ShippingMethod = $res->ShippingMethod ;
                                         $alanlar .= "ShippingMethod,";       
                             $degerler .= "'".temizle($ShippingMethod)."',"  ;

                             $StartDate = $res->StartDate ;
                                         $alanlar .= "StartDate,";       
                             $degerler .= "'".temizle($StartDate)."',"  ;

                             $State = $res->State ;
                                         $alanlar .= "State,";       
                             $degerler .= "'".temizle($State)."',"  ;

                             $StateName = $res->StateName ;
                                         $alanlar .= "StateName,";       
                             $degerler .= "'".temizle($StateName)."',"  ;

                             $Status = $res->Status ;
                                         $alanlar .= "Status,";       
                             $degerler .= "'".temizle($Status)."',"  ;

                             $Type = $res->Type ;
                                              $alanlar .= "Type,";       
                             $degerler .= "'".temizle($Type)."',"  ;     



                             $VATLiability = $res->VATLiability ;
                                         $alanlar .= "VATLiability,";       
                             $degerler .= "'".temizle($VATLiability)."'," ; 

                             $VATNumber = $res->VATNumber ;
                                         $alanlar .= "VATNumber,";       
                             $degerler .= "'".temizle($VATNumber)."'," ; 

                             $Website = $res->Website ;
                                         $alanlar .= "Website";       
                             $degerler .= "'".temizle($Website)."'"; 

                                $insert_srg = "insert into infogratic_accounts2 (".$alanlar.") values (".$degerler.")";       
                                $writeConnection->query($insert_srg);
     
 
    
    
        }
 
 $srg = "select Code from infogratic_accounts2";
  $result = $readConnection->fetchCol($srg);

  $i = 0;
  foreach ($result as $res){
    $customer_id = (int)$readConnection->fetchOne("SELECT entity_id from customer_entity_varchar WHERE attribute_id = 246 AND VALUE = '".$res."'");
    
    if ($customer_id > 0)
    {
        $customer_status_srg = "SELECT value from customer_entity_int where attribute_id = 310  and  entity_id = ".$customer_id;
        echo "customer_status_srg----".$customer_status_srg;
      
      
        $customer_status = $readConnection->fetchOne($customer_status_srg);
        echo "customer status----".$customer_status;
      
        if ($customer_status !== 1){
            $customer = Mage::getModel('customer/customer')->load($customer_id);
            $customer->setCustomerStatus(1);
            $customer->save();
        }

      
      
      
       $i++;
    }
   
  }
  
  //exit;
  // pasif yapılacak
  $srg1 = "SELECT entity_id FROM customer_entity_varchar WHERE attribute_id = 246 
          AND entity_id NOT IN (SELECT entity_id FROM customer_entity WHERE group_id = 9)
          AND  VALUE NOT IN (SELECT CODE FROM infogratic_accounts2)";
  $result1 = $readConnection->fetchCol($srg1);
  foreach ($result1 as $res1){
        $customer_status_srg = "SELECT value from customer_entity_int where attribute_id = 310  and  entity_id = ".$res1;
        echo $customer_status_srg;
  
    
        $customer_status = $readConnection->fetchOne($customer_status_srg);
      
      
        if ($customer_status !== 0){
            $customer = Mage::getModel('customer/customer')->load($res1);
            $customer->setCustomerStatus(0);
            $customer->save();
        }
  }
 
echo "bitti";
    } catch (\Exception $e) {
        echo "Satır Numarası : ".$e->getLine()."<br>".get_class($e) . ' : ' . $e->getMessage();
        $hata_mesaji    = $e->getMessage();
        $satir_numarasi = $e->getLine();
        

    }
 
      function temizle($word){
          $word = trim($word);
          $word = str_replace("'","''",$word);
        return $word;
      }
?>
