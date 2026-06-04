<?php
use Magento\Framework\App\Bootstrap;
require __DIR__ . '/app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);

// Magento uygulama durumunu yükleyin
$objectManager = $bootstrap->getObjectManager();
$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

$orderId = 46952; // Ürün eklemek istediğiniz siparişin ID'si
$newProductId = 2371; // Eklemek istediğiniz ürünün ID'si
$newProductQty = 1; // Eklemek istediğiniz ürün miktarı

$orderItem = $objectManager->create('Magento\Sales\Model\Order\Item');
$orderItem->setOrderId($orderId)
    ->setProductId($newProductId)
    ->setQtyOrdered($newProductQty)
    // Diğer gerekli alanları gerektiğine göre ayarlayın
    ->save();

echo "Ürün başarıyla siparişe eklendi.";

