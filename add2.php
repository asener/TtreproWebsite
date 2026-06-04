<?php
use Magento\Framework\App\Bootstrap;

require __DIR__ . '/app/bootstrap.php';

$bootstrap = Bootstrap::create(BP, $_SERVER);
$objectManager = $bootstrap->getObjectManager();

$state = $objectManager->get('Magento\Framework\App\State');
$state->setAreaCode('frontend');

try {
    // Session başlat
    $session = $objectManager->get(\Magento\Checkout\Model\Session::class);
    
    // Parametreler
    $productId = 1;
    $qty = 2;
    
    // Cart helper
    $cart = $objectManager->get(\Magento\Checkout\Model\Cart::class);
    
    // Ürün repository
    $productRepository = $objectManager->get(\Magento\Catalog\Api\ProductRepositoryInterface::class);
    
    // Ürünü al
    $product = $productRepository->getById($productId);
    
    // Sepete ekle
    $params = [
        'product' => $productId,
        'qty' => $qty
    ];
    
    // Ürünü sepete ekle
    $cart->addProduct($product, $params);
    $cart->save();
    
    // Session'ı güncelle
    $session->setCartWasUpdated(true);
    
    echo "Ürün sepete eklendi!";
    echo "<br>Toplam ürün: " . $cart->getItemsCount();
    
} catch (\Exception $e) {
    echo "Hata: " . $e->getMessage();
}
?>