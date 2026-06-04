<?php  
namespace Vendor\Module\Model\Config\Source;  

use Magento\Store\Model\StoreManagerInterface;  

class WebsiteOptions implements \Magento\Framework\Option\ArrayInterface  
{  
    /**  
     * @var StoreManagerInterface  
     */  
    private $storeManager;  

    public function __construct(  
        StoreManagerInterface $storeManager  
    ) {  
        $this->storeManager = $storeManager;  
    }  

    public function toOptionArray()  
    {  
        $options = [];
        
        $new_opt = [];
        $new_opt["value"] = "0";
        $new_opt["label"] = "Ttrepro";
        
        $options[] = $new_opt;
        
        $new_opt = [];
        $new_opt["value"] = "1";
        $new_opt["label"] = "Snellermedia";
        
        $options[] = $new_opt;
        
        $new_opt = [];
        $new_opt["value"] = "2";
        $new_opt["label"] = "Vlaggenactie";
        
        $options[] = $new_opt;
        
        
        
        return $options;  
    }  
}  