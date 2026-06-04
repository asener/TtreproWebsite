<?php
namespace Infogratic\Production\Controller\Adminhtml\alisenerproductionemailsend;

use Magento\Backend\App\Action;

/**
 * Class MassDelete
 */
class MassSendemails extends \Magento\Backend\App\Action
{
    /**
     * @return \Magento\Backend\Model\View\Result\Redirect
     */
    public function execute()
    {
        $itemIds = $this->getRequest()->getParam('alisenerproductionemailsend');
        if (!is_array($itemIds) || empty($itemIds)) {
            $this->messageManager->addError(__('Please select item(s).'));
        } else {
            try {
                foreach ($itemIds as $itemId) {
                    $data = "m=sendspecificmail&id=".$itemId;
                    $link = "https://".$_SERVER['SERVER_NAME']."/code/productionprocess/getdat.php";

                    $writer = new \Zend\Log\Writer\Stream(BP . '/var/log/test.log');
                    $logger = new \Zend\Log\Logger();
                    $logger->addWriter($writer);
                    $logger->info($data);



                    //file_put_contents(("10001.txt"), $data);

                     $this->post_data($link,$data);


                }
                $this->messageManager->addSuccess(
                    __('A total of %1 record(s) have been sent.', count($itemIds))
                );
            } catch (\Exception $e) {
                $this->messageManager->addError($e->getMessage());
            }
        }
        return $this->resultRedirectFactory->create()->setPath('production/*/index');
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
}
