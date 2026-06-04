<?php
    
    require_once($_SERVER['DOCUMENT_ROOT'].'/app/Mage.php'); //Path to Magento
    umask(0);
    Mage::app();

    

    $base_path = Mage::getBaseDir('base');
    require_once $base_path.'/exact/ExactApi.php';
    
    $clientId         = '{'. Mage::getStoreConfig('exactonline/exactonline/exactonline', Mage::app()->getStore()).'}';
    $clientSecret         = Mage::getStoreConfig('exactonline/exactonline/exactonline2', Mage::app()->getStore());
    $redirectUri         = Mage::getBaseUrl().Mage::getStoreConfig('exactonline/exactonline/exactonline3', Mage::app()->getStore());
    $division        = Mage::getStoreConfig('exactonline/exactonline/exactonline4', Mage::app()->getStore());
    
    $redirectUri = str_replace("index.php/","",$redirectUri);
    try {
        $exactApi = new ExactApi('nl', $clientId, $clientSecret, $division);
        $exactApi->getOAuthClient()->setRedirectUri($redirectUri);
        
        if (!isset($_GET['code'])) {
            $authUrl = $exactApi->getOAuthClient()->getAuthenticationUrl();
            header('Location: ' . $authUrl, TRUE, 302);
            die('Redirect');
        }
       
        
        else
        {
            $exactApi->getOAuthClient()->setRedirectUri($redirectUri);
            $tokenResult = $exactApi->getOAuthClient()->getAccessToken($_GET['code']);
            $exactApi->setRefreshToken($tokenResult['refresh_token']);
        }
        
    }
    catch(ErrorException $e){
        Mage::log($e->getMessage(),null,"exacthata.txt");
    }
?>
