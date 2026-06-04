<?php

namespace MyCompany\LoginAsCustomer\Controller\Index;

use Magento\Framework\App\Action\Action;  
use Magento\Framework\App\Action\Context;  
use Magento\Framework\Controller\ResultFactory; 

use Magento\Customer\Model\Session;  
use Magento\Customer\Api\CustomerRepositoryInterface;  
use Magento\Framework\Exception\NoSuchEntityException;



class Custom extends Action  
{
 
    protected $customerSession;  
    protected $customerRepository;  

    public function __construct(  
        Context $context,  
        Session $customerSession,  
        CustomerRepositoryInterface $customerRepository
         
    ) {  
        parent::__construct($context);  
        $this->customerSession = $customerSession;  
        $this->customerRepository = $customerRepository; 
       
    }
    

private function customer_session_sil($customerId, $sessionDir = '/www/wwwroot/ttrepro.nl/var/session'): array
{
    // Dizini normalize et
    $sessionDir = rtrim($sessionDir, '/\\');
    if (!is_dir($sessionDir)) {
        throw new RuntimeException("Dizin bulunamadı: $sessionDir");
    }

    // Aranacak desenleri oluştur (PHP serialize formatı)
    if (is_int($customerId)) {
        $patterns = [
            '"customer_id";i:' . $customerId . ';',
            '"customer_id";s:' . strlen((string)$customerId) . ':"' . $customerId . '";'
        ];
    } else {
        $customerIdStr = (string)$customerId;
        $patterns = [
            '"customer_id";s:' . strlen($customerIdStr) . ':"' . $customerIdStr . '";',
            '"customer_id";i:' . $customerIdStr . ';'
        ];
    }

    $deletedFiles = [];

    // Dizindeki tüm dosyaları tara (session dosyaları genelde 'sess_' ile başlar)
    $files = glob($sessionDir . '/*');
    foreach ($files as $filePath) {
        if (!is_file($filePath)) {
            continue; // Alt dizin varsa atla
        }

        // Dosyayı oku (büyük dosyalar için riskli olabilir, ancak session dosyaları küçüktür)
        $content = @file_get_contents($filePath);
        if ($content === false) {
            continue; // Okunamayan dosyayı atla
        }

        // Desenlerden herhangi biri varsa sil
        $found = false;
        foreach ($patterns as $pattern) {
            if (strpos($content, $pattern) !== false) {
                $found = true;
                break;
            }
        }


        if ($found) {
        	file_put_contents("silinenler.txt",$filePath.PHP_EOL,FILE_APPEND);
            if (@unlink($filePath)) {
                $deletedFiles[] = $filePath;
            }
        }
    }

    return $deletedFiles;
}
    
    private function send_telegram_message($site,$problem,$msg)
	{
	    $url = "https://fileapi.ttrepro.nl/code/telegram/sendmessage.php";
	    $ch = curl_init( $url );
	    # Setup request to send json via POST.
	    $payload = json_encode( array( "site"=> $site , "msg" =>  $msg , "problem" => $problem) );
	    curl_setopt( $ch, CURLOPT_POSTFIELDS, $payload );
	    curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
	    # Return response instead of printing.
	    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
	    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	    # Send request.
	    $result = curl_exec($ch);
	    curl_close($ch);
	    
	    
	    
	}
   
    public function execute()  
    {  
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
        $connection = $resource->getConnection();
  
        $code_ = $this->getRequest()->getParam('code');
        $code_array = explode("_",$code_);
        
        $code = $code_array[0];
        
        $off_id = 0;
        if (count($code_array) > 1)
        {
        	$off_id = $code_array[1];
        	file_put_contents("hatavar2.txt",$code.PHP_EOL,FILE_APPEND);
        	file_put_contents("hatavar2.txt",$off_id.PHP_EOL,FILE_APPEND);
        }
        
        
        
        	
        
        $sql = 'SELECT customer_id FROM `customer_hash` where hash = :code';  
        $binds = ['code' => $code];  
        $customerId = $connection->fetchOne($sql, $binds);  
        
        
        //$this->send_telegram_message("tt","offerte de hata var. Musteri olusmamis",$customerId);
        
        //$customerId = $this->getRequest()->getParam('customer_id'); // URL'den müşteri ID'sini alma 
        //echo $customerId;
        //exit;
        //$customerId = 14100;

        if ($customerId) {  
            try {  
                $this->customer_session_sil($customerId);
                // Müşteri bilgilerini al  
                $customer = $this->customerRepository->getById($customerId);  

                // Müşteri bilgilerini oturumda ayarlayın  
                $this->customerSession->setCustomerDataAsLoggedIn($customer);
                
                //sonradan eklenen
                $this->customerSession->regenerateId();
            
                // 3. Tüm session verilerini zorla diske yaz
                session_write_close();
                // Session'ı tekrar başlat. session_write_close'tan sonra yapılacak işlemler için gerekli.
                session_start();
                
                if ($this->_objectManager->get(\Magento\Framework\Stdlib\CookieManagerInterface::class)->getCookie('mage-cache-sessid')) 
                {
                    $metadata = $this->_objectManager->get(\Magento\Framework\Stdlib\Cookie\CookieMetadataFactory::class)->createCookieMetadata();
                    $metadata->setPath('/');
                    $this->_objectManager->get(\Magento\Framework\Stdlib\CookieManagerInterface::class)->deleteCookie('mage-cache-sessid', $metadata);
                }
                
                
                //sonradan eklenen
                

                // Başarılı işlem mesajı  
                $this->messageManager->addSuccessMessage('customer logged in');  
            } catch (NoSuchEntityException $e) {  
                // Müşteri bulunamadığında hata  
                $this->messageManager->addErrorMessage('customer not found');  
            } catch (\Exception $e) {  
                // Diğer hatalar  
                $this->messageManager->addErrorMessage('an error occured');  
            }  
        } else 
        {  
        	if ($off_id > 0)
        	{
        		$msg = $off_id." id li offerte de sorun var. Offerte olusmus ama musteri hashi yok";
        		$this->send_telegram_message("tt","offerte de hata var. Musteri olusmamis",$msg);
        		file_put_contents("hatavar2.txt",$msg.PHP_EOL,FILE_APPEND);
        	}
        	
        	
        	
            $this->messageManager->addErrorMessage("Geçersiz müşteri ID'si.");  
        }  
        
        
        if (count($code_array) == 1)
        {
            return $this->_redirect("customer/account"); // Yönlendirmek istediğiniz URL  
        }
        else
        {
            $off_id = $code_array[1];
            return $this->_redirect("offerte?is=detail&id=".$off_id);
        }

         
        
    } 
}



/*
namespace MyCompany\LoginAsCustomer\Controller\Index;  

use Magento\Customer\Model\CustomerRegistry;  
use Magento\Framework\App\Action\HttpGetActionInterface;  
use Magento\Framework\App\ResponseInterface;  
use Magento\Framework\Controller\ResultInterface;  
use Magento\Framework\Exception\NoSuchEntityException;  

class LoginAsCustomer extends \Magento\Framework\App\Action\Action implements HttpGetActionInterface  
{  
  
    private $customerRegistry;  

 
    public function __construct(  
        \Magento\Framework\App\Action\Context $context,  
        CustomerRegistry $customerRegistry  
    ) {  
        parent::__construct($context);  
        $this->customerRegistry = $customerRegistry;  
    }  


    public function execute()  
    {  
        $customerId = $this->getRequest()->getParam('customer_id');  
        try {  
            $customer = $this->customerRegistry->retrieveByCustomerId($customerId);  
            $this->_customerSession->setCustomerDataAsLoggedIn($customer);  
            return $this->_redirect('customer/account');  
        } catch (NoSuchEntityException $e) {  
            $this->messageManager->addErrorMessage(__('Customer not found.'));  
            return $this->_redirect('customer/index');  
        }  
    }  
}*/