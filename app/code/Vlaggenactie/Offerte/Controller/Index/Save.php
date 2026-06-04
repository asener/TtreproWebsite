<?php  

namespace Vlaggenactie\Offerte\Controller\Index;  

use Magento\Framework\App\Action\Action;  
use Magento\Framework\App\Action\Context;  
use Magento\Framework\App\ResponseInterface;  
use Magento\Framework\View\Result\PageFactory;  
use Magento\Framework\App\RequestInterface;  
use Magento\Framework\Controller\ResultFactory;  

class Save extends Action  
{  
    protected $resultPageFactory;  

    public function __construct(  
        Context $context,  
        PageFactory $resultPageFactory  
    ) {  
        $this->resultPageFactory = $resultPageFactory;  
        parent::__construct($context);  
    }  

    public function execute()  
    {  
        //$post = $this->getRequest()->getPostValue();  
        $data = $this->getRequest()->getContent(); 
        
        //file_put_contents("pst.txt",json_encode($post).PHP_EOL,FILE_APPEND);
        //file_put_contents("pst.txt",$data.PHP_EOL,FILE_APPEND);
        
        $post = json_decode($data,true);
        file_put_contents("offerte_json.txt",$data.PHP_EOL,FILE_APPEND);
        
        
        $msg = "";
        
        if (!empty($post)) {  
            // Veritabanına kaydetme işlemi  
            // Elde edilen verileri kullanabilirsiniz  
            $content            = $post['offerte_content'];  
            $customerName       = $post['customer_name'];  
            $customerLastName   = $post['customer_lastname']; 
            $customerEmail      = $post['customer_email'];  
            $customerPhone      = $post['customer_phone'];
            $customerReference  = $post['reference'];
            $code               = $post["code"];
            $mode               = trim($post["mode"]);

            // Burada veritabanına ekleme işlemi yapılmalıdır  
            // Örnek olarak, Repository veya Model kullanarak kaydedebilirsiniz.  

            // Başarı mesajı  
            
            $tableName = "vlaggenactie_offerte"; 

            // Prepare the SQL statement  
            $sql = "INSERT INTO " . $tableName . " (offer_content, customer_name, customer_email,customer_phone,customer_reference,code,customer_lastname,created_date,stat) 
            VALUES (:column1, :column2, :column3, :column4,:column5,:column6,:column7,now(),0)";  
        
            // Bind parameters - ensure that data is properly sanitized  
            $binds = [  
                'column1' => $content,  
                'column2' => $customerName,  
                'column3' => $customerEmail,
                'column4' => $customerPhone,
                'column5' => $customerReference,
                'column6' => $code,
                'column7' => $customerLastName
            ];  
            
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
            $resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
            $connection = $resource->getConnection();
        
            // Execute the insert query  
            try {  
                $connection->beginTransaction();  
                $connection->query($sql, $binds);  
                $connection->commit();  
                $msg = "success";
                
                $link = "https://fileapi.ttrepro.nl/code/productionprocess/offerte_request_mail.php";
                $offerte_id_srg = "select id from vlaggenactie_offerte where customer_email = '".$customerEmail."' order by id desc limit 1";
                $offerte_id = $connection->fetchOne($offerte_id_srg);
                
                $post_data = "id=".$offerte_id;
                
                
                
                
                if (strlen($mode) == 0)
                {
                    $this->post_data($link,$post_data);
                }
                
                
                $customers_srg = "select * from customer_entity where email = '".$customerEmail."'";
                
                    file_put_contents("offerte_json.txt",$customers_srg.PHP_EOL,FILE_APPEND);
                    
                    
       
                $customers = $connection->fetchAll($customers_srg);
                
                 file_put_contents("offerte_json.txt","customer say".count($customers).PHP_EOL,FILE_APPEND);

                if (count($customers) == 0)
                {
                    $customer_name = trim($customerName);
                    $customer_lastname = trim($customerLastName);
                    
                
                    
                    $billing_firstName = $customer_name;
                    $billing_surname = $customer_lastname;
                    
                    if (strlen($billing_surname) == 0)
                    {
                        $billing_surname = ".";
                    }
                
                    
                
                    $billing_email      = $customerEmail;         
                    
                    
                    $pass       = $this->randomPassword();
                    
                   
                    
                    
                        	$json = '{"customer" : 
                    				{
                    					"lastname" : "'.$billing_surname.'",
                    	      			"firstname" : "'.$billing_firstName.'",
                    	      			"email" : "'.$billing_email.'",
                    	      			"addresses" : []
                    	   },
                    	   "password" : "'.$pass.'"
                    	}';
                    	
                    	echo $json;
                    	
                    	
                    	$curl = curl_init();
                    	curl_setopt_array($curl, array(
                    	  CURLOPT_URL => "https://ttrepro.nl/rest/default/V1/customers",
                    	  CURLOPT_RETURNTRANSFER => true,
                    	  CURLOPT_ENCODING => "",
                    	  CURLOPT_MAXREDIRS => 10,
                    	  CURLOPT_TIMEOUT => 30,
                    	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    	  CURLOPT_SSL_VERIFYHOST => false,
                          CURLOPT_SSL_VERIFYPEER =>  false,
                    	  CURLOPT_CUSTOMREQUEST => "POST",
                    	  CURLOPT_POSTFIELDS => $json,
                    	  CURLOPT_HTTPHEADER => array(
                    	    "cache-control: no-cache",
                    	    "content-type: application/json",
                    	    "postman-token: 852f60f2-52fd-b6b9-b840-3c8a24e0a9f8"
                    	  ),
                    	));
                    
                    $response = curl_exec($curl);
                    $err = curl_error($curl);
                    curl_close($curl);
                        echo "musteri yaratildi";
                    }
                    else
                    {
                        echo "customer zaten var";
                    }


                
                
                
            } catch (\Exception $e) {  
                $connection->rollBack();  
               // throw new \Magento\Framework\Exception\LocalizedException(__('Unable to insert data: ' . $e->getMessage()));  
                $msg = 'Unable to insert data: ' . $e->getMessage();
            }  
            
            
            
            
            
            
        } else { 
            $msg = "Please fill in all fields.";
              
        }  
            
        echo $msg;
    }
    private function randomPassword() 
    {
        $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 16; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return "Aa01".implode($pass); //turn the array into a string
    }

    
    
    
    private function post_data($link,$post_data)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,$link);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $server_output = curl_exec($ch);

    curl_close ($ch);

    return $server_output;
}
}