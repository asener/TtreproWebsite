<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magento\Quote\Model;

use Magento\Authorization\Model\UserContextInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\StateException;
use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Model\Quote\Address\ToOrder as ToOrderConverter;
use Magento\Quote\Model\Quote\Address\ToOrderAddress as ToOrderAddressConverter;
use Magento\Quote\Model\Quote as QuoteEntity;
use Magento\Quote\Model\Quote\Item\ToOrderItem as ToOrderItemConverter;
use Magento\Quote\Model\Quote\Payment\ToOrderPayment as ToOrderPaymentConverter;
use Magento\Sales\Api\Data\OrderInterfaceFactory as OrderFactory;
use Magento\Sales\Api\OrderManagementInterface as OrderManagement;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Class QuoteManagement
 *
 * @SuppressWarnings(PHPMD.CookieAndSessionMisuse)
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.TooManyFields)
 */
class QuoteManagement implements \Magento\Quote\Api\CartManagementInterface
{
    /**
     * @var EventManager
     */
    protected $eventManager;

    /**
     * @var SubmitQuoteValidator
     */
    private $submitQuoteValidator;

    /**
     * @var OrderFactory
     */
    protected $orderFactory;

    /**
     * @var OrderManagement
     */
    protected $orderManagement;

    /**
     * @var CustomerManagement
     */
    protected $customerManagement;

    /**
     * @var ToOrderConverter
     */
    protected $quoteAddressToOrder;

    /**
     * @var ToOrderAddressConverter
     */
    protected $quoteAddressToOrderAddress;

    /**
     * @var ToOrderItemConverter
     */
    protected $quoteItemToOrderItem;

    /**
     * @var ToOrderPaymentConverter
     */
    protected $quotePaymentToOrderPayment;

    /**
     * @var UserContextInterface
     */
    protected $userContext;

    /**
     * @var \Magento\Quote\Api\CartRepositoryInterface
     */
    protected $quoteRepository;

    /**
     * @var \Magento\Customer\Api\CustomerRepositoryInterface
     */
    protected $customerRepository;

    /**
     * @var \Magento\Customer\Model\CustomerFactory
     */
    protected $customerModelFactory;

    /**
     * @var \Magento\Quote\Model\Quote\AddressFactory
     */
    protected $quoteAddressFactory;

    /**
     * @var \Magento\Framework\Api\DataObjectHelper
     */
    protected $dataObjectHelper;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var \Magento\Checkout\Model\Session
     */
    protected $checkoutSession;

    /**
     * @var \Magento\Customer\Model\Session
     */
    protected $customerSession;

    /**
     * @var \Magento\Customer\Api\AccountManagementInterface
     */
    protected $accountManagement;

    /**
     * @var QuoteFactory
     */
    protected $quoteFactory;

    /**
     * @var \Magento\Quote\Model\QuoteIdMaskFactory
     */
    private $quoteIdMaskFactory;

    /**
     * @var \Magento\Customer\Api\AddressRepositoryInterface
     */
    private $addressRepository;

    /**
     * @var array
     */
    private $addressesToSync = [];

    /**
     * @var \Magento\Framework\App\RequestInterface
     */
    private $request;

    /**
     * @var \Magento\Framework\HTTP\PhpEnvironment\RemoteAddress
     */
    private $remoteAddress;

    /**
     * @param EventManager $eventManager
     * @param SubmitQuoteValidator $submitQuoteValidator
     * @param OrderFactory $orderFactory
     * @param OrderManagement $orderManagement
     * @param CustomerManagement $customerManagement
     * @param ToOrderConverter $quoteAddressToOrder
     * @param ToOrderAddressConverter $quoteAddressToOrderAddress
     * @param ToOrderItemConverter $quoteItemToOrderItem
     * @param ToOrderPaymentConverter $quotePaymentToOrderPayment
     * @param UserContextInterface $userContext
     * @param \Magento\Quote\Api\CartRepositoryInterface $quoteRepository
     * @param \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository
     * @param \Magento\Customer\Model\CustomerFactory $customerModelFactory
     * @param \Magento\Quote\Model\Quote\AddressFactory $quoteAddressFactory
     * @param \Magento\Framework\Api\DataObjectHelper $dataObjectHelper
     * @param StoreManagerInterface $storeManager
     * @param \Magento\Checkout\Model\Session $checkoutSession
     * @param \Magento\Customer\Model\Session $customerSession
     * @param \Magento\Customer\Api\AccountManagementInterface $accountManagement
     * @param QuoteFactory $quoteFactory
     * @param \Magento\Quote\Model\QuoteIdMaskFactory|null $quoteIdMaskFactory
     * @param \Magento\Customer\Api\AddressRepositoryInterface|null $addressRepository
     * @param \Magento\Framework\App\RequestInterface|null $request
     * @param \Magento\Framework\HTTP\PhpEnvironment\RemoteAddress $remoteAddress
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        EventManager $eventManager,
        SubmitQuoteValidator $submitQuoteValidator,
        OrderFactory $orderFactory,
        OrderManagement $orderManagement,
        CustomerManagement $customerManagement,
        ToOrderConverter $quoteAddressToOrder,
        ToOrderAddressConverter $quoteAddressToOrderAddress,
        ToOrderItemConverter $quoteItemToOrderItem,
        ToOrderPaymentConverter $quotePaymentToOrderPayment,
        UserContextInterface $userContext,
        \Magento\Quote\Api\CartRepositoryInterface $quoteRepository,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Magento\Customer\Model\CustomerFactory $customerModelFactory,
        \Magento\Quote\Model\Quote\AddressFactory $quoteAddressFactory,
        \Magento\Framework\Api\DataObjectHelper $dataObjectHelper,
        StoreManagerInterface $storeManager,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Customer\Api\AccountManagementInterface $accountManagement,
        \Magento\Quote\Model\QuoteFactory $quoteFactory,
        \Magento\Quote\Model\QuoteIdMaskFactory $quoteIdMaskFactory = null,
        \Magento\Customer\Api\AddressRepositoryInterface $addressRepository = null,
        \Magento\Framework\App\RequestInterface $request = null,
        \Magento\Framework\HTTP\PhpEnvironment\RemoteAddress $remoteAddress = null
    ) {
        $this->eventManager = $eventManager;
        $this->submitQuoteValidator = $submitQuoteValidator;
        $this->orderFactory = $orderFactory;
        $this->orderManagement = $orderManagement;
        $this->customerManagement = $customerManagement;
        $this->quoteAddressToOrder = $quoteAddressToOrder;
        $this->quoteAddressToOrderAddress = $quoteAddressToOrderAddress;
        $this->quoteItemToOrderItem = $quoteItemToOrderItem;
        $this->quotePaymentToOrderPayment = $quotePaymentToOrderPayment;
        $this->userContext = $userContext;
        $this->quoteRepository = $quoteRepository;
        $this->customerRepository = $customerRepository;
        $this->customerModelFactory = $customerModelFactory;
        $this->quoteAddressFactory = $quoteAddressFactory;
        $this->dataObjectHelper = $dataObjectHelper;
        $this->storeManager = $storeManager;
        $this->checkoutSession = $checkoutSession;
        $this->accountManagement = $accountManagement;
        $this->customerSession = $customerSession;
        $this->quoteFactory = $quoteFactory;
        $this->quoteIdMaskFactory = $quoteIdMaskFactory ?: ObjectManager::getInstance()
            ->get(\Magento\Quote\Model\QuoteIdMaskFactory::class);
        $this->addressRepository = $addressRepository ?: ObjectManager::getInstance()
            ->get(\Magento\Customer\Api\AddressRepositoryInterface::class);
        $this->request = $request ?: ObjectManager::getInstance()
            ->get(\Magento\Framework\App\RequestInterface::class);
        $this->remoteAddress = $remoteAddress ?: ObjectManager::getInstance()
            ->get(\Magento\Framework\HTTP\PhpEnvironment\RemoteAddress::class);
    }

    /**
     * @inheritdoc
     */
    public function createEmptyCart()
    {
        $storeId = $this->storeManager->getStore()->getStoreId();
        $quote = $this->createAnonymousCart($storeId);

        $quote->setBillingAddress($this->quoteAddressFactory->create());
        $quote->setShippingAddress($this->quoteAddressFactory->create());

        try {
            $quote->getShippingAddress()->setCollectShippingRates(true);
            $this->quoteRepository->save($quote);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__("The quote can't be created."));
        }
        return $quote->getId();
    }

    /**
     * @inheritdoc
     */
    public function createEmptyCartForCustomer($customerId)
    {
        $storeId = $this->storeManager->getStore()->getStoreId();
        $quote = $this->createCustomerCart($customerId, $storeId);

        $this->_prepareCustomerQuote($quote);

        try {
            $this->quoteRepository->save($quote);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__("The quote can't be created."));
        }
        return (int)$quote->getId();
    }

    /**
     * @inheritdoc
     */
    public function assignCustomer($cartId, $customerId, $storeId)
    {
        $quote = $this->quoteRepository->getActive($cartId);
        $customer = $this->customerRepository->getById($customerId);
        $customerModel = $this->customerModelFactory->create();

        if (!in_array($storeId, $customerModel->load($customerId)->getSharedStoreIds())) {
            throw new StateException(
                __("The customer can't be assigned to the cart. The cart belongs to a different store.")
            );
        }
        if ($quote->getCustomerId()) {
            throw new StateException(
                __("The customer can't be assigned to the cart because the cart isn't anonymous.")
            );
        }
        try {
            $customerActiveQuote = $this->quoteRepository->getForCustomer($customerId);

            $quote->merge($customerActiveQuote);
            $customerActiveQuote->setIsActive(0);
            $this->quoteRepository->save($customerActiveQuote);

        // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
        }

        $quote->setCustomer($customer);
        $quote->setCustomerIsGuest(0);
        $quote->setIsActive(1);

        /** @var \Magento\Quote\Model\QuoteIdMask $quoteIdMask */
        $quoteIdMask = $this->quoteIdMaskFactory->create()->load($cartId, 'quote_id');
        if ($quoteIdMask->getId()) {
            $quoteIdMask->delete();
        }

        $this->quoteRepository->save($quote);

        return true;
    }

    /**
     * Creates an anonymous cart.
     *
     * @param int $storeId
     * @return \Magento\Quote\Model\Quote Cart object.
     */
    protected function createAnonymousCart($storeId)
    {
        /** @var \Magento\Quote\Model\Quote $quote */
        $quote = $this->quoteFactory->create();
        $quote->setStoreId($storeId);
        return $quote;
    }

    /**
     * Creates a cart for the currently logged-in customer.
     *
     * @param int $customerId
     * @param int $storeId
     * @return \Magento\Quote\Model\Quote Cart object.
     * @throws CouldNotSaveException The cart could not be created.
     */
    protected function createCustomerCart($customerId, $storeId)
    {
        try {
            $quote = $this->quoteRepository->getActiveForCustomer($customerId);
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            $customer = $this->customerRepository->getById($customerId);
            /** @var \Magento\Quote\Model\Quote $quote */
            $quote = $this->quoteFactory->create();
            $quote->setStoreId($storeId);
            $quote->setCustomer($customer);
            $quote->setCustomerIsGuest(0);
        }
        return $quote;
    }

    /**
     * @inheritdoc
     */
    public function placeOrder($cartId, PaymentInterface $paymentMethod = null)
    {
        ////file_put_contents("debug2.txt","0----".time().PHP_EOL,FILE_APPEND);
        $quote = $this->quoteRepository->getActive($cartId);
        if ($paymentMethod) {
            //file_put_contents("debug2.txt","1----".time().PHP_EOL,FILE_APPEND);
            $paymentMethod->setChecks(
                [
                    \Magento\Payment\Model\Method\AbstractMethod::CHECK_USE_CHECKOUT,
                    \Magento\Payment\Model\Method\AbstractMethod::CHECK_USE_FOR_COUNTRY,
                    \Magento\Payment\Model\Method\AbstractMethod::CHECK_USE_FOR_CURRENCY,
                    \Magento\Payment\Model\Method\AbstractMethod::CHECK_ORDER_TOTAL_MIN_MAX,
                    \Magento\Payment\Model\Method\AbstractMethod::CHECK_ZERO_TOTAL
                ]
                
            );
            //file_put_contents("debug2.txt","2----".time().PHP_EOL,FILE_APPEND);
            $quote->getPayment()->setQuote($quote);
            
            //file_put_contents("debug2.txt","3----".time().PHP_EOL,FILE_APPEND);

            $data = $paymentMethod->getData();
            //file_put_contents("debug2.txt","4----".time().PHP_EOL,FILE_APPEND);
            $quote->getPayment()->importData($data);
            //file_put_contents("debug2.txt","5----".time().PHP_EOL,FILE_APPEND);
        } else {
            //file_put_contents("debug2.txt","6----".time().PHP_EOL,FILE_APPEND);
            $quote->collectTotals();
            //file_put_contents("debug2.txt","7----".time().PHP_EOL,FILE_APPEND);
        }

        if ($quote->getCheckoutMethod() === self::METHOD_GUEST) {
            
            //file_put_contents("debug2.txt","8----".time().PHP_EOL,FILE_APPEND);
            
            $quote->setCustomerId(null);
            //file_put_contents("debug2.txt","9----".time().PHP_EOL,FILE_APPEND);
            $quote->setCustomerEmail($quote->getBillingAddress()->getEmail());
            //file_put_contents("debug2.txt","10----".time().PHP_EOL,FILE_APPEND);
            
            if ($quote->getCustomerFirstname() === null && $quote->getCustomerLastname() === null) {
                //file_put_contents("debug2.txt","11----".time().PHP_EOL,FILE_APPEND);
                
                $quote->setCustomerFirstname($quote->getBillingAddress()->getFirstname());
                //file_put_contents("debug2.txt","12----".time().PHP_EOL,FILE_APPEND);
                
                $quote->setCustomerLastname($quote->getBillingAddress()->getLastname());
                //file_put_contents("debug2.txt","13----".time().PHP_EOL,FILE_APPEND);
                
                if ($quote->getBillingAddress()->getMiddlename() === null) {
                    //file_put_contents("debug2.txt","14----".time().PHP_EOL,FILE_APPEND);
                    $quote->setCustomerMiddlename($quote->getBillingAddress()->getMiddlename());
                    //file_put_contents("debug2.txt","15----".time().PHP_EOL,FILE_APPEND);
                }
            }
            //file_put_contents("debug2.txt","16----".time().PHP_EOL,FILE_APPEND);
            
            $quote->setCustomerIsGuest(true);
            //file_put_contents("debug2.txt","17----".time().PHP_EOL,FILE_APPEND);
            
            $quote->setCustomerGroupId(\Magento\Customer\Api\Data\GroupInterface::NOT_LOGGED_IN_ID);
            //file_put_contents("debug2.txt","18----".time().PHP_EOL,FILE_APPEND);
        }

        $remoteAddress = $this->remoteAddress->getRemoteAddress();
        //file_put_contents("debug2.txt","19----".time().PHP_EOL,FILE_APPEND);
        
        if ($remoteAddress !== false) {
            //file_put_contents("debug2.txt","20----".time().PHP_EOL,FILE_APPEND);
            
            $quote->setRemoteIp($remoteAddress);
            //file_put_contents("debug2.txt","21----".time().PHP_EOL,FILE_APPEND);
            
            $quote->setXForwardedFor(
                $this->request->getServer('HTTP_X_FORWARDED_FOR')
            );
        }
        
        //file_put_contents("debug2.txt","22----".time().PHP_EOL,FILE_APPEND);
        
        $this->eventManager->dispatch('checkout_submit_before', ['quote' => $quote]);
        //file_put_contents("debug2.txt","23----".time().PHP_EOL,FILE_APPEND);
        

        $order = $this->submit($quote);
        //file_put_contents("debug2.txt","24----".time().PHP_EOL,FILE_APPEND);

        if (null == $order) {
            throw new LocalizedException(
                __('A server error stopped your order from being placed. Please try to place your order again.')
            );
        }
            
        //file_put_contents("debug2.txt","25----".time().PHP_EOL,FILE_APPEND);

        $this->checkoutSession->setLastQuoteId($quote->getId());
        //file_put_contents("debug2.txt","26----".time().PHP_EOL,FILE_APPEND);
        
        $this->checkoutSession->setLastSuccessQuoteId($quote->getId());
        //file_put_contents("debug2.txt","27----".time().PHP_EOL,FILE_APPEND);
        
        $this->checkoutSession->setLastOrderId($order->getId());
        //file_put_contents("debug2.txt","28----".time().PHP_EOL,FILE_APPEND);
        
        $this->checkoutSession->setLastRealOrderId($order->getIncrementId());
        //file_put_contents("debug2.txt","29----".time().PHP_EOL,FILE_APPEND);
        
        $this->checkoutSession->setLastOrderStatus($order->getStatus());
        //file_put_contents("debug2.txt","30----".time().PHP_EOL,FILE_APPEND);

        $this->eventManager->dispatch('checkout_submit_all_after', ['order' => $order, 'quote' => $quote]);
        //file_put_contents("debug2.txt","31----".time().PHP_EOL,FILE_APPEND);
        
        return $order->getId();
    }

    /**
     * @inheritdoc
     */
    public function getCartForCustomer($customerId)
    {
        return $this->quoteRepository->getActiveForCustomer($customerId);
    }

    /**
     * Submit quote
     *
     * @param Quote $quote
     * @param array $orderData
     * @return \Magento\Framework\Model\AbstractExtensibleModel|\Magento\Sales\Api\Data\OrderInterface|object|null
     * @throws \Exception
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function submit(QuoteEntity $quote, $orderData = [])
    {
        //file_put_contents("debug2.txt","100--".time().PHP_EOL,FILE_APPEND);
        if (!$quote->getAllVisibleItems()) {
            //file_put_contents("debug2.txt","101--".time().PHP_EOL,FILE_APPEND);
            
            //revision ali
            //$quote->setIsActive(false);
            //file_put_contents("debug2.txt","102--".time().PHP_EOL,FILE_APPEND);
            return null;
        }
        //file_put_contents("debug2.txt","103--".time().PHP_EOL,FILE_APPEND);
        return $this->submitQuote($quote, $orderData);
    }

    /**
     * Convert quote items to order items for quote
     *
     * @param Quote $quote
     * @return array
     */
    protected function resolveItems(QuoteEntity $quote)
    {
        $orderItems = [];
        foreach ($quote->getAllItems() as $quoteItem) {
            $itemId = $quoteItem->getId();

            if (!empty($orderItems[$itemId])) {
                continue;
            }

            $parentItemId = $quoteItem->getParentItemId();
            /** @var \Magento\Quote\Model\ResourceModel\Quote\Item $parentItem */
            if ($parentItemId && !isset($orderItems[$parentItemId])) {
                $orderItems[$parentItemId] = $this->quoteItemToOrderItem->convert(
                    $quoteItem->getParentItem(),
                    ['parent_item' => null]
                );
            }
            $parentItem = isset($orderItems[$parentItemId]) ? $orderItems[$parentItemId] : null;
            $orderItems[$itemId] = $this->quoteItemToOrderItem->convert($quoteItem, ['parent_item' => $parentItem]);
        }
        return array_values($orderItems);
    }

    /**
     * Submit quote
     *
     * @param Quote $quote
     * @param array $orderData
     * @return \Magento\Framework\Model\AbstractExtensibleModel|\Magento\Sales\Api\Data\OrderInterface|object
     * @throws \Exception
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    protected function submitQuote(QuoteEntity $quote, $orderData = [])
    {
        //file_put_contents("debug2.txt","200--".time().PHP_EOL,FILE_APPEND);
        
        $order = $this->orderFactory->create();
        //file_put_contents("debug2.txt","201--".time().PHP_EOL,FILE_APPEND);
        
        $this->submitQuoteValidator->validateQuote($quote);
        //file_put_contents("debug2.txt","202--".time().PHP_EOL,FILE_APPEND);
        if (!$quote->getCustomerIsGuest()) {
            //file_put_contents("debug2.txt","203--".time().PHP_EOL,FILE_APPEND);
            if ($quote->getCustomerId()) {
                //file_put_contents("debug2.txt","204--".time().PHP_EOL,FILE_APPEND);
                $this->_prepareCustomerQuote($quote);
                //file_put_contents("debug2.txt","205--".time().PHP_EOL,FILE_APPEND);
                $this->customerManagement->validateAddresses($quote);
                //file_put_contents("debug2.txt","206--".time().PHP_EOL,FILE_APPEND);
            }
            $this->customerManagement->populateCustomerInfo($quote);
            //file_put_contents("debug2.txt","207--".time().PHP_EOL,FILE_APPEND);
        }
        $addresses = [];
        $quote->reserveOrderId();
        //file_put_contents("debug2.txt","208--".time().PHP_EOL,FILE_APPEND);
        if ($quote->isVirtual()) {
            $this->dataObjectHelper->mergeDataObjects(
                \Magento\Sales\Api\Data\OrderInterface::class,
                $order,
                $this->quoteAddressToOrder->convert($quote->getBillingAddress(), $orderData)
            );
            //file_put_contents("debug2.txt","209--".time().PHP_EOL,FILE_APPEND);
        } else {
            $this->dataObjectHelper->mergeDataObjects(
                \Magento\Sales\Api\Data\OrderInterface::class,
                $order,
                $this->quoteAddressToOrder->convert($quote->getShippingAddress(), $orderData)
            );
            //file_put_contents("debug2.txt","210--".time().PHP_EOL,FILE_APPEND);
            $shippingAddress = $this->quoteAddressToOrderAddress->convert(
                $quote->getShippingAddress(),
                [
                    'address_type' => 'shipping',
                    'email' => $quote->getCustomerEmail()
                ]
            );
            //file_put_contents("debug2.txt","211--".time().PHP_EOL,FILE_APPEND);
            
            $shippingAddress->setData('quote_address_id', $quote->getShippingAddress()->getId());
            //file_put_contents("debug2.txt","212--".time().PHP_EOL,FILE_APPEND);
            
            $addresses[] = $shippingAddress;
            $order->setShippingAddress($shippingAddress);
            //file_put_contents("debug2.txt","213--".time().PHP_EOL,FILE_APPEND);
            $order->setShippingMethod($quote->getShippingAddress()->getShippingMethod());
            //file_put_contents("debug2.txt","214--".time().PHP_EOL,FILE_APPEND);
        }
        $billingAddress = $this->quoteAddressToOrderAddress->convert(
            $quote->getBillingAddress(),
            [
                'address_type' => 'billing',
                'email' => $quote->getCustomerEmail()
            ]
        );
        
        //file_put_contents("debug2.txt","215--".time().PHP_EOL,FILE_APPEND);
        
        $billingAddress->setData('quote_address_id', $quote->getBillingAddress()->getId());
        //file_put_contents("debug2.txt","216--".time().PHP_EOL,FILE_APPEND);
        
        $addresses[] = $billingAddress;
        $order->setBillingAddress($billingAddress);
        //file_put_contents("debug2.txt","217--".time().PHP_EOL,FILE_APPEND);
        
        $order->setAddresses($addresses);
        //file_put_contents("debug2.txt","218--".time().PHP_EOL,FILE_APPEND);
        
        $order->setPayment($this->quotePaymentToOrderPayment->convert($quote->getPayment()));
        //file_put_contents("debug2.txt","219--".time().PHP_EOL,FILE_APPEND);
        
        $order->setItems($this->resolveItems($quote));
        //file_put_contents("debug2.txt","220--".time().PHP_EOL,FILE_APPEND);
        
        if ($quote->getCustomer()) {
            $order->setCustomerId($quote->getCustomer()->getId());
            //file_put_contents("debug2.txt","221--".time().PHP_EOL,FILE_APPEND);
        }
        $order->setQuoteId($quote->getId());
        //file_put_contents("debug2.txt","222--".time().PHP_EOL,FILE_APPEND);
        
        $order->setCustomerEmail($quote->getCustomerEmail());
        //file_put_contents("debug2.txt","223--".time().PHP_EOL,FILE_APPEND);
        
        $order->setCustomerFirstname($quote->getCustomerFirstname());
        //file_put_contents("debug2.txt","224--".time().PHP_EOL,FILE_APPEND);
        
        $order->setCustomerMiddlename($quote->getCustomerMiddlename());
        //file_put_contents("debug2.txt","225--".time().PHP_EOL,FILE_APPEND);
        
        $order->setCustomerLastname($quote->getCustomerLastname());
        //file_put_contents("debug2.txt","226--".time().PHP_EOL,FILE_APPEND);
        
        $this->submitQuoteValidator->validateOrder($order);
        //file_put_contents("debug2.txt","227--".time().PHP_EOL,FILE_APPEND);

        $this->eventManager->dispatch(
            'sales_model_service_quote_submit_before',
            [
                'order' => $order,
                'quote' => $quote
            ]
        );
        
        //file_put_contents("debug2.txt","228--".time().PHP_EOL,FILE_APPEND);
        
        try {
            $order = $this->orderManagement->place($order);
            //file_put_contents("debug2.txt","229--".time().PHP_EOL,FILE_APPEND);
            
            //revision ali
            //$quote->setIsActive(false);
            //file_put_contents("debug2.txt","230--".time().PHP_EOL,FILE_APPEND);
            
            $this->eventManager->dispatch(
                'sales_model_service_quote_submit_success',
                [
                    'order' => $order,
                    'quote' => $quote
                ]
            );
            //file_put_contents("debug2.txt","231--".time().PHP_EOL,FILE_APPEND);
            
            $this->quoteRepository->save($quote);
            //file_put_contents("debug2.txt","232--".time().PHP_EOL,FILE_APPEND);
            
            $quote->setIsActive(false);
        } catch (\Exception $e) {
            $this->rollbackAddresses($quote, $order, $e);
            //file_put_contents("debug2.txt","233--".time().PHP_EOL,FILE_APPEND);
            
            throw $e;
        }
        return $order;
    }

    /**
     * Prepare address for customer quote.
     *
     * @param Quote $quote
     * @return void
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    protected function _prepareCustomerQuote($quote)
    {
        /** @var Quote $quote */
        $billing = $quote->getBillingAddress();
        $shipping = $quote->isVirtual() ? null : $quote->getShippingAddress();

        $customer = $this->customerRepository->getById($quote->getCustomerId());
        $hasDefaultBilling = (bool)$customer->getDefaultBilling();
        $hasDefaultShipping = (bool)$customer->getDefaultShipping();

        if ($shipping && !$shipping->getSameAsBilling()
            && (!$shipping->getCustomerId() || $shipping->getSaveInAddressBook())
        ) {
            if ($shipping->getQuoteId()) {
                $shippingAddress = $shipping->exportCustomerAddress();
            } else {
                $defaultShipping = $this->customerRepository->getById($customer->getId())->getDefaultShipping();
                if ($defaultShipping) {
                    try {
                        $shippingAddress = $this->addressRepository->getById($defaultShipping);
                    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock
                    } catch (LocalizedException $e) {
                        // no address
                    }
                }
            }
            if (isset($shippingAddress)) {
                if (!$hasDefaultShipping) {
                    //Make provided address as default shipping address
                    $shippingAddress->setIsDefaultShipping(true);
                    $hasDefaultShipping = true;
                    if (!$hasDefaultBilling && !$billing->getSaveInAddressBook()) {
                        $shippingAddress->setIsDefaultBilling(true);
                        $hasDefaultBilling = true;
                    }
                }
                //save here new customer address
                $shippingAddress->setCustomerId($quote->getCustomerId());
                $this->addressRepository->save($shippingAddress);
                $quote->addCustomerAddress($shippingAddress);
                $shipping->setCustomerAddressData($shippingAddress);
                $this->addressesToSync[] = $shippingAddress->getId();
                $shipping->setCustomerAddressId($shippingAddress->getId());
            }
        }

        if (!$billing->getCustomerId() || $billing->getSaveInAddressBook()) {
            if ($billing->getQuoteId()) {
                $billingAddress = $billing->exportCustomerAddress();
            } else {
                $defaultBilling = $this->customerRepository->getById($customer->getId())->getDefaultBilling();
                if ($defaultBilling) {
                    try {
                        $billingAddress = $this->addressRepository->getById($defaultBilling);
                    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock
                    } catch (LocalizedException $e) {
                        // no address
                    }
                }
            }
            if (isset($billingAddress)) {
                if (!$hasDefaultBilling) {
                    //Make provided address as default shipping address
                    if (!$hasDefaultShipping) {
                        //Make provided address as default shipping address
                        $billingAddress->setIsDefaultShipping(true);
                    }
                    $billingAddress->setIsDefaultBilling(true);
                }
                $billingAddress->setCustomerId($quote->getCustomerId());
                $this->addressRepository->save($billingAddress);
                $quote->addCustomerAddress($billingAddress);
                $billing->setCustomerAddressData($billingAddress);
                $this->addressesToSync[] = $billingAddress->getId();
                $billing->setCustomerAddressId($billingAddress->getId());
            }
        }
        if ($shipping && !$shipping->getCustomerId() && !$hasDefaultBilling) {
            $shipping->setIsDefaultBilling(true);
        }
    }

    /**
     * Remove related to order and quote addresses and submit exception to further processing.
     *
     * @param Quote $quote
     * @param \Magento\Sales\Api\Data\OrderInterface $order
     * @param \Exception $e
     * @throws \Exception
     */
    private function rollbackAddresses(
        QuoteEntity $quote,
        \Magento\Sales\Api\Data\OrderInterface $order,
        \Exception $e
    ): void {
        try {
            if (!empty($this->addressesToSync)) {
                foreach ($this->addressesToSync as $addressId) {
                    $this->addressRepository->deleteById($addressId);
                }
            }
            $this->eventManager->dispatch(
                'sales_model_service_quote_submit_failure',
                [
                    'order' => $order,
                    'quote' => $quote,
                    'exception' => $e,
                ]
            );
         
            
        } catch (\Exception $consecutiveException) {
            $message = sprintf(
                "An exception occurred on 'sales_model_service_quote_submit_failure' event: %s",
                $consecutiveException->getMessage()
            );
            // phpcs:ignore Magento2.Exceptions.DirectThrow
            throw new \Exception($message, 0, $e);
        }
    }
}
