<?php
include("code/productionprocess/connection.php");
include("code/productionprocess/fetch.php");

/**
 * If your external file is in root folder
 */
require __DIR__ . '/app/bootstrap.php';
use Magento\Framework\App\Bootstrap;

/**
 * If your external file is NOT in root folder
 * Let's suppose, your file is inside a folder named 'xyz'
 *
 * And, let's suppose, your root directory path is
 * /var/www/html/magento2
 */
// $rootDirectoryPath = '/var/www/html/magento2';
// require $rootDirectoryPath . '/app/bootstrap.php';

$params = $_SERVER;

$bootstrap = Bootstrap::create(BP, $params);

$objectManager = $bootstrap->getObjectManager();
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');






     $order_repository = $objectManager->get('Magento\Sales\Api\OrderRepositoryInterface');
     $invoice_service = $objectManager->get('Magento\Sales\Model\Service\InvoiceService');
     $transaction_factory = $objectManager->get('Magento\Framework\DB\TransactionFactory');
 
        $inc = $_POST["inc"]; // add your order id
    // $inc = "2023010157";
     $order_id = fetchOne($mysqli,"select entity_id from sales_order where increment_id = '".$inc."'");
     $order = $order_repository->get($order_id);
     
        $order_tax_amount_srg = "select tax_amount from sales_order where increment_id = '".$inc."'";
        $order_tax_amount = fetchOne($mysqli,$order_tax_amount_srg);
        
        $order_toeslag_srg = "select toeslag from sales_order where increment_id = '".$inc."'";
        $order_toeslag = fetchOne($mysqli,$order_toeslag_srg);
        
        $order_extrafee_srg = "select extrafee from sales_order where increment_id = '".$inc."'";
        $order_extrafee = fetchOne($mysqli,$order_extraafee_srg);
        
     
     if ($order->canInvoice())
     {
        $invoice = $invoice_service->prepareInvoice($order);
        $invoice->setRequestedCaptureCase(\Magento\Sales\Model\Order\Invoice::CAPTURE_OFFLINE);
        // two ways for CAPTURE_OFFLINE or CAPTURE_ONLINE
        $invoice->register();
        $invoice->getOrder()->setCustomerNoteNotify(false);
        $invoice->getOrder()->setIsInProcess(true);
        $order->addCommentToStatusHistory(__('Invoice Comment Part'), false);
        $transactionSave = $transaction_factory->create();
        $transactionSave->addObject($invoice)->addObject($invoice->getOrder());
        $transactionSave->save();
        
        
        
        
        
        
        print_r(' Your Invoice Generated Successfully for This Order ID :- '.$order_id);
     }
     else
     {
        print_r(' Your Invoice is not Generated for This order ID :- '.$order_id);
     }
              
     $update_srg = "update sales_order set status = 'processing_deliveredtologistic' where increment_id = ?";
     insert_query_s($mysqli,$update_srg,$inc);


     $update_srg = "update sales_order_grid set status = 'processing_deliveredtologistic' where increment_id = ?";
     insert_query_s($mysqli,$update_srg,$inc);
?>