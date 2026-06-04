<?php
/**
 * Copyright © Ulmod. All rights reserved.
 * See LICENSE.txt for license details.
 */
namespace Ulmod\OrderReference\Model;

use Ulmod\OrderReference\Api\OrderReferenceManagementInterface;
use Ulmod\OrderReference\Model\Data\OrderReference;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Quote\Api\CartRepositoryInterface;
use Ulmod\OrderReference\Api\Data\OrderReferenceInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Exception\ValidatorException;
use Magento\Store\Model\ScopeInterface;

class OrderReferenceManagement implements OrderReferenceManagementInterface
{
    /**
     * @var CartRepositoryInterface
     */
    protected $quoteRepository;

    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;
    
    /**
     * @param CartRepositoryInterface $quoteRepository
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        CartRepositoryInterface $quoteRepository,
        ScopeConfigInterface $scopeConfig
    ) {
        $this->quoteRepository = $quoteRepository;
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * @param int $cartId
     * @param OrderReferenceInterface $orderReference
     * @return null|string
     * @throws CouldNotSaveException
     * @throws NoSuchEntityException
     */
    public function saveOrderReference(
        $cartId,
        OrderReferenceInterface $orderReference
    ) {
         $quote = $this->quoteRepository->getActive($cartId);
         
        if (!$quote->getItemsCount()) {
              throw new NoSuchEntityException(
                  __('Cart %1 doesn\'t contain products', $cartId)
              );
        }
        
        $reference = $orderReference->getReference();

        $this->validateReference($reference);
        
        try {
             $quote->setData(OrderReference::REFERENCE_FIELD_NAME, strip_tags($reference));
            
             $this->quoteRepository->save($quote);
        } catch (\Exception $e) {
               throw new CouldNotSaveException(
                   __('The order reference could not be saved')
               );
        }

         return $reference;
    }

    /**
     * @param string $reference
     * @throws ValidatorException
     */
    protected function validateReference($reference)
    {
        $maxReferenceLength = $this->scopeConfig->getValue(
            OrderReferenceConfig::XML_PATH_GENERAL_MAX_LENGTH,
            ScopeInterface::SCOPE_STORE
        );
        
        if ($maxReferenceLength && (mb_strlen($reference) > $maxReferenceLength)) {
            throw new ValidatorException(
                __('The order reference entered exceeded the limit')
            );
        }
    }
}
