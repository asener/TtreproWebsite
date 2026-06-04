<?php

namespace Alisener\Showproductforspecificcustomers\Plugin;

use Magento\Catalog\Model\Product;

class ProductVisibilityPlugin
{
    public function afterGetVisibility(Product $product, $visibility)
    {
      
      // from Mage_Catalog_Model_Product_Visibility:
      // const VISIBILITY_NOT_VISIBLE    = 1;
      // const VISIBILITY_IN_CATALOG     = 2;
      // const VISIBILITY_IN_SEARCH      = 3;
      // const VISIBILITY_BOTH           = 4;
        
        
        // Modify the visibility value as per your requirements
        $product_id = $product->getId();
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $customerSession = $objectManager->get('Magento\Customer\Model\Session');
        
        $resource =  $objectManager->get('Magento\Framework\App\ResourceConnection');
        $connection = $resource->getConnection();
  
        $product_ids_srg = "SELECT product_id FROM catalog_category_product WHERE category_id IN (SELECT entity_id FROM catalog_category_entity WHERE parent_id = 508);";
        
        $product_ids = $connection->fetchCol($product_ids_srg);
        
        
        
        //$product_ids = [2899,2900,2901,2902,2903,2904];
        
        $customVisibility = 4;
        if($customerSession->isLoggedIn()) {
           // customer login action
          
           $customer_id = $customerSession->getCustomer()->getId();
           $sel_customer_id = 5701;
           
            
            if (in_array($product_id,$product_ids) && $customer_id == $sel_customer_id)
            {
                $customVisibility = 4;
              
                
            }
            if (!in_array($product_id,$product_ids) && $customer_id == $sel_customer_id)
            {
                $customVisibility = 4;
                 //echo "2----";
            }
           if (in_array($product_id,$product_ids) && $customer_id != $sel_customer_id)
            {
                $customVisibility = 1;
                  //echo "3----";
            }
             if (!in_array($product_id,$product_ids) && $customer_id != $sel_customer_id)
            {
                $customVisibility = 4;
                  //echo "4----";
            }
            
           
        }
        else
        {
            if (in_array($product_id,$product_ids))
            {
                $customVisibility = 1;
            }
            else
            {
                $customVisibility = 4;
            }
            
            
            //echo "not logged in";
        }
        

        //exit;
        
        //$customVisibility = \Magento\Catalog\Model\Product\Visibility::VISIBILITY_NOT_VISIBLE;
        
   
        
        

        // Return the modified visibility value
        return $customVisibility;
    }
}
