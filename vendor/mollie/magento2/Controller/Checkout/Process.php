<?php
/**
 * Copyright Magmodules.eu. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Mollie\Payment\Controller\Checkout;

use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Api\OrderRepositoryInterface;
use Mollie\Payment\Model\Mollie as MollieModel;
use Mollie\Payment\Helper\General as MollieHelper;
use Magento\Payment\Helper\Data as PaymentHelper;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Checkout\Model\Session;
use Mollie\Payment\Service\Order\RedirectOnError;

/**
 * Class Process
 *
 * @package Mollie\Payment\Controller\Checkout
 */
class Process extends Action
{

    /**
     * @var Session
     */
    protected $checkoutSession;
    /**
     * @var PaymentHelper
     */
    protected $paymentHelper;
    /**
     * @var MollieModel
     */
    protected $mollieModel;
    /**
     * @var MollieHelper
     */
    protected $mollieHelper;

    /**
     * @var OrderRepositoryInterface
     */
    private $orderRepository;

    /**
     * @var ManagerInterface
     */
    private $eventManager;

    /**
     * @var RedirectOnError
     */
    private $redirectOnError;

    public function __construct(
        Context $context,
        Session $checkoutSession,
        PaymentHelper $paymentHelper,
        MollieModel $mollieModel,
        MollieHelper $mollieHelper,
        OrderRepositoryInterface $orderRepository,
        RedirectOnError $redirectOnError,
        ManagerInterface $eventManager
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->paymentHelper = $paymentHelper;
        $this->mollieModel = $mollieModel;
        $this->mollieHelper = $mollieHelper;
        $this->orderRepository = $orderRepository;
        $this->redirectOnError = $redirectOnError;
        $this->eventManager = $eventManager;

        parent::__construct($context);
    }

    /**
     * Return from mollie after payment
     */
    public function execute()
    {
        $orderIds = $this->getOrderIds();
        if (!$orderIds) {
            $this->mollieHelper->addTolog('error', __('Invalid return, missing order id.'));
            $this->messageManager->addNoticeMessage(__('Invalid return from Mollie.'));
            return $this->_redirect($this->redirectOnError->getUrl());
        }

        try {
            $result = [];
            $paymentToken = $this->getRequest()->getParam('payment_token');
            foreach ($orderIds as $orderId) {
                $result = $this->mollieModel->processTransaction($orderId, 'success', $paymentToken);
                
                file_put_contents("mollie_success1", $orderId."---".json_encode($result).PHP_EOL,FILE_APPEND);
                
                if (!array_key_exists("status", $result))
                {    
                    $lnk =  "checkout/?err=poserr#shipping";
                    return $this->_redirect($lnk);
                }
                else
                {
                    $__status = $result["status"];
                    if ($__status == "failed")
                    {
                        $lnk =  "checkout/?err=poserr#shipping";
                        return $this->_redirect($lnk);
                    }
                    else
                    {
                        $cnt = $this->molliepayment_status($orderId);
                        if ($cnt == 0 || $result["status"] == "open")
                        {
                            $this->post_values($orderId);
                            return $this->_redirect('checkout/onepage/success?utm_nooverride=1');
                        }
                        else
                        {
                            $lnk =  "checkout/cart/?oid=".$orderId;
                            return $this->_redirect($lnk);
                        }
                    }
                }
            }
        } catch (\Exception $e) 
        {
            
            
                foreach ($orderIds as $orderId)
                {
                    $this->post_values($orderId);
                }
            
                //file_put_contents("mollie_error", json_encode($orderIds).PHP_EOL,FILE_APPEND);
            
            
            $this->mollieHelper->addTolog('error', $e->getMessage());
            
            file_put_contents("mollie_hata1", implode(",",$orderIds)."---".$e->getMessage().PHP_EOL,FILE_APPEND);
            //$this->messageManager->addExceptionMessage($e, __('There was an error checking the transaction status.'));
            //return $this->_redirect($this->redirectOnError->getUrl());
            
            //return $this->_redirect('checkout/onepage/success?utm_nooverride=1');
            
            $lnk =  "checkout/cart/?oid=".implode(",", $orderIds);
            return $this->_redirect($lnk);
        }

        if (!empty($result['success'])) {
            try {
                $this->checkoutSession->start();

                $this->eventManager->dispatch('mollie_checkout_success_redirect', [
                    'order_ids' => $orderIds,
                    'request' => $this->getRequest(),
                    'response' => $this->getResponse(),
                ]);

                return $this->_redirect('checkout/onepage/success?utm_nooverride=1');
            } catch (\Exception $e) {
                $this->mollieHelper->addTolog('error', $e->getMessage());
                $this->messageManager->addErrorMessage(__('Something went wrong.'));
                return $this->_redirect($this->redirectOnError->getUrl());
            }
        }

        return $this->handleNonSuccessResult($result, $orderIds);
    }
    private  function fetchOne($mysqli,$srg)
    {
        $snc = "";
        if ($result = $mysqli -> query($srg)) {
            while ($row = $result -> fetch_row()) {
                $snc =  $row[0];
            }
            $result -> free_result();
        }
        return $snc;
    }
    private function molliepayment_status($orderId)
    {
        $link = "https://".$_SERVER['SERVER_NAME']."/code/productionprocess/getdat.php";
        $post_data = "m=getmolliestatus&oid=".$orderId;
        
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL,$link);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $server_output = curl_exec($ch);

        curl_close ($ch);
        file_put_contents("oid.txt", $orderId."---".$server_output.PHP_EOL,FILE_APPEND);
        
        $arr = json_decode($server_output,true);
        $cnt = (int)$arr["cnt"];
        
        file_put_contents("oid.txt",$orderId."----". $cnt.PHP_EOL,FILE_APPEND);
        return $cnt;
        
    }
    private function post_values($order_id)
    {
        $link = "https://".$_SERVER['SERVER_NAME']."/code/productionprocess/getdat.php";
        $post_data = "m=createorder&oid=".$order_id;
        
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL,$link);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $server_output = curl_exec($ch);

        curl_close ($ch);


    }
    /**
     * @return array
     */
    protected function getOrderIds(): array
    {
        if ($orderId = $this->getRequest()->getParam('order_id')) {
            return [$orderId];
        }

        return $this->getRequest()->getParam('order_ids') ?? [];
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


    protected function handleNonSuccessResult(array $result, array $orderIds): ResponseInterface
    {
        $this->checkIfLastRealOrder($orderIds);
        $this->checkoutSession->restoreQuote();
        $this->addResultMessage($result);

        return $this->_redirect($this->redirectOnError->getUrl());
    }

    /**
     * @param array $result
     */
    protected function addResultMessage(array $result)
    {
        if (!isset($result['status'])) {
            $this->messageManager->addErrorMessage(__('Something went wrong.'));
            return;
        }

        if ($result['status'] == 'canceled') {
            $this->messageManager->addNoticeMessage(__('Payment canceled, please try again.'));
            return;
        }

        if ($result['status'] == 'failed' && isset($result['method'])) {
            $this->messageManager->addErrorMessage(__('Payment of type %1 has been rejected. Decision is based on order and outcome of risk assessment.', $result['method']));
            return;
        }

        $this->messageManager->addErrorMessage(__('Something went wrong.'));
    }

    /**
     * @param array $orderIds
     */
    protected function checkIfLastRealOrder(array $orderIds)
    {
        if ($this->checkoutSession->getLastRealOrder()->getId()) {
            return;
        }

        try {
            $order = $this->orderRepository->get(end($orderIds));
            $this->checkoutSession->setLastRealOrderId($order->getIncrementId());
        } catch (NoSuchEntityException $exception) {
            //
        }
    }
}
