<?php
//sleep(2);

use Magento\Framework\App\Bootstrap;
//require __DIR__ . '/app/bootstrap.php';
require 'app/bootstrap.php';

$params = $_SERVER;
$bootstrap = Bootstrap::create(BP, $params);

$objectManager = $bootstrap->getObjectManager();
$registry = $objectManager->get('Magento\Framework\Registry');
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');


$quoteId = $_POST["qid"]; // Replace with the actual quote ID
//$quoteId = 27733;

// Load the quote by ID
$quote = $objectManager->create('Magento\Quote\Model\Quote')->load($quoteId);

// Check if the quote exists
if ($quote->getId()) 
{
    
    
    $quote->setTotalsCollectedFlag(false); // Önceki hesaplamaları sıfırla
    
    $quote->collectTotals();
    // Save the quote
    $quote->save();
    
    
    // Veritabanı tutarlılığı için transaction kullanın
        $resource = $objectManager->get('Magento\Framework\App\ResourceConnection');
        $connection = $resource->getConnection();
        $connection->beginTransaction();
        
        try {
            $quote->save();
            $connection->commit();
        } catch (Exception $e) {
            $connection->rollBack();
            throw $e;
        }
    echo "Quote with ID $quoteId has been resaved.";
} 
else 
{
    echo "Quote with ID $quoteId does not exist.";
}

?>