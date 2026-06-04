<?php
/*use Magento\Framework\App\Bootstrap;
require 'app/bootstrap.php';

// Initialize the Magento application
$bootstrap = Bootstrap::create(BP, $_SERVER);

// Create an instance of the ObjectManager
$objectManager = $bootstrap->getObjectManager();

// Load the customer session
$session = $objectManager->get(\Magento\Customer\Model\Session::class);
$session->clearStorage();
// Destroy the session
$session->destroy();*/





$customerIdToDelete = $_POST["cid"];
$dir = opendir("var/session");

// Iterate through the session files and delete the ones related to the customer's session
while ($file = readdir($dir)) {
    if (strpos($file, 'sess_') === 0) {
        $sessionData = file_get_contents("var/session/" .$file);
        if (strpos($sessionData, 'customer_id|i:' . $customerIdToDelete) !== false) {
            unlink("var/session/" .$file);
        }
    }
}

// Close the directory handle
closedir($dir);

echo 'Customer session files for customer ID: ' . $customerIdToDelete . ' deleted successfully.';

?>