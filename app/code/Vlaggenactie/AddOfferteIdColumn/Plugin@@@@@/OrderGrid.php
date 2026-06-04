<?php  
namespace Vlaggenactie\AddOfferteIdColumn\Plugin;  

use Magento\Framework\View\Element\UiComponent\DataProvider\DataProvider;  

class OrderGrid  
{  
    public function aroundGetMeta(DataProvider $subject, callable $proceed)  
    {  
        $meta = $proceed();  

        // Add offerte_id to the grid  
        $meta['data']['offerte_id'] = [  
            'arguments' => [  
                'data' => [  
                    'config' => [  
                        'label' => __('Offerte ID'),  
                        'componentType' => 'field',  
                        'dataType' => 'text',  
                        'formElement' => 'input',  
                        'visible' => true,  
                        'sortOrder' => 100,  
                        'dataScope' => 'offerte_id',  
                    ],  
                ],  
            ],  
        ];  

        return $meta;  
    }  
}