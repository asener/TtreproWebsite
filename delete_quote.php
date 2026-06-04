<?php
/**
 * External script to delete a Magento 2 quote by ID
 * 
 * Usage: php delete-quote.php [quote_id]
 */

use Magento\Framework\App\Bootstrap;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\CouldNotDeleteException;

// Include Magento bootstrap
require __DIR__ . '/app/bootstrap.php';

// Check command line argument
if ($argc < 2) {
    echo "Error: Please provide a quote ID\n";
    echo "Usage: php delete-quote.php [quote_id]\n";
    exit(1);
}

$quoteId = (int)$argv[1];

try {
    // Initialize Magento application
    $bootstrap = Bootstrap::create(BP, $_SERVER);
    
    // Create object manager and get quote repository
    $objectManager = $bootstrap->getObjectManager();
    $quoteRepository = $objectManager->create(CartRepositoryInterface::class);
    
    // Load and delete the quote
    $quote = $quoteRepository->get($quoteId);
    $quoteRepository->delete($quote);
    
    echo "Success: Quote ID {$quoteId} has been deleted.\n";
    exit(0);
    
} catch (NoSuchEntityException $e) {
    echo "Error: Quote with ID {$quoteId} does not exist.\n";
    exit(1);
} catch (CouldNotDeleteException $e) {
    echo "Error: Unable to delete quote - " . $e->getMessage() . "\n";
    exit(1);
} catch (\Exception $e) {
    echo "Unexpected error: " . $e->getMessage() . "\n";
    exit(1);
}