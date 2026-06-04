<?php  
namespace Vlaggenactie\Fileupload\Controller\Index;  

use Magento\Framework\App\Action\Action;  
use Magento\Framework\App\Action\Context;  
use Magento\Framework\App\ResponseInterface;  

class Upload extends Action  
{  
    protected $resultJsonFactory;  

    public function __construct(  
        Context $context,  
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory  
    ) {  
        parent::__construct($context);  
        $this->resultJsonFactory = $resultJsonFactory;  
    }  

    public function execute()  
    {  
        $result = $this->resultJsonFactory->create();  
        // Dosya yükleme işlemini gerçekleştirin  
        // Dosyanızı kaydedin ve sonucu döndürün  
        
        return $result->setData(['success' => true]);  
    }  
}