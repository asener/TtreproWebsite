<?php

namespace Alisener\Neworderattribute\Model\Quote\Total;

use Magento\Store\Model\ScopeInterface;

class Softwarepms extends \Magento\Quote\Model\Quote\Address\Total\AbstractTotal {

	protected $helperData;

	protected $quoteValidator = null;

	public function __construct(\Magento\Quote\Model\QuoteValidator $quoteValidator,
		\Alisener\Neworderattribute\Helper\Data $helperData) {
		$this -> quoteValidator = $quoteValidator;
		$this -> helperData = $helperData;
	}

	public function collect(\Magento\Quote\Model\Quote $quote,
		\Magento\Quote\Api\Data\ShippingAssignmentInterface $shippingAssignment,
		\Magento\Quote\Model\Quote\Address\Total $total
		) {
		parent :: collect($quote, $shippingAssignment, $total);
		if (!count($shippingAssignment -> getItems())) {
			return $this;
		}

		$enabled = $this -> helperData -> isModuleEnabledSoftwarepms();
		$minimumOrderAmount = $this -> helperData -> getMinimumOrderAmountSoftwarepms();
		$subtotal = $total -> getTotalAmount('subtotal');
		if ($enabled && $minimumOrderAmount <= $subtotal) {
			// $softwarepms = $quote->getsoftwarepms();
		    $softwarepms=$this->helperData->getCustomFeeSoftwarepms();
			// Try to test with sample value
		
            
            $dat = (float)$this->get_pms_result($quote->getId());
        
            if (strlen($dat) > 0)
            {
                $softwarepms = $dat;
                $total -> setTotalAmount('softwarepms', $softwarepms);
                $total -> setBaseTotalAmount('softwarepms', $softwarepms);
                $total -> setSoftwarepms($softwarepms);
                $total -> setBaseSoftwarepms($softwarepms);
                $quote -> setSoftwarepms($softwarepms);
                $quote -> setBaseSoftwarepms($softwarepms);
                $total -> setGrandTotal($total -> getGrandTotal() + ($softwarepms * 1.21) );
                $total -> setBaseGrandTotal($total -> getBaseGrandTotal() + ($softwarepms * 1.21));
            }
        }
		return $this;
	}

    private function get_pms_result($id)
    {
        $actual_link = 'https://ttrepro.nl/code/productionprocess/get_software_pms.php?id='.$id;
            
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $actual_link,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }


	public function fetch(\Magento\Quote\Model\Quote $quote, \Magento\Quote\Model\Quote\Address\Total $total) {
		$enabled = $this -> helperData -> isModuleEnabledSoftwarepms();
		$minimumOrderAmount = $this -> helperData -> getMinimumOrderAmountSoftwarepms();
		$subtotal = $quote -> getSubtotal();
		$softwarepms = $quote -> getSoftwarepms();

		$result = [];
		if ($enabled && ($minimumOrderAmount <= $subtotal) && $softwarepms) {
			$result = [
			'code' => 'softwarepms',
			'title' => $this -> helperData -> getFeeLabelSoftwarepms(),
			'value' => $softwarepms
			];
		}
		return $result;
	}

	public function getLabel() {
		return __('Digitale PMS controle');
	}

	protected function clearValues(\Magento\Quote\Model\Quote\Address\Total $total) {
		$total -> setTotalAmount('subtotal', 0);
		$total -> setBaseTotalAmount('subtotal', 0);
		$total -> setTotalAmount('tax', 0);
		$total -> setBaseTotalAmount('tax', 0);
		$total -> setTotalAmount('discount_tax_compensation', 0);
		$total -> setBaseTotalAmount('discount_tax_compensation', 0);
		$total -> setTotalAmount('shipping_discount_tax_compensation', 0);
		$total -> setBaseTotalAmount('shipping_discount_tax_compensation', 0);
		$total -> setSubtotalInclTax(0);
		$total -> setBaseSubtotalInclTax(0);
	}
}  