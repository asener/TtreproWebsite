<?php

namespace Alisener\Neworderattribute\Model\Quote\Total;

use Magento\Store\Model\ScopeInterface;

class Hardwarepms extends \Magento\Quote\Model\Quote\Address\Total\AbstractTotal {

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

		$enabled = $this -> helperData -> isModuleEnabledHardwarepms();
		$minimumOrderAmount = $this -> helperData -> getMinimumOrderAmountHardwarepms();
		$subtotal = $total -> getTotalAmount('subtotal');
		if ($enabled && $minimumOrderAmount <= $subtotal) {
			// $hardwarepms = $quote->gethardwarepms();
		    $hardwarepms=$this->helperData->getCustomFeeHardwarepms();
			// Try to test with sample value
			//$hardwarepms = 0.01;
            
            $dat = (float)$this->get_hardwarepms_fee($quote->getId());
   
            
            if (strlen($dat) > 0)
            {
                $hardwarepms = $dat;
            
            
                $total -> setTotalAmount('hardwarepms', $hardwarepms);
                $total -> setBaseTotalAmount('hardwarepms', $hardwarepms);
                $total -> setHardwarepms($hardwarepms);
                $total -> setBaseHardwarepms($hardwarepms);
                $quote -> setHardwarepms($hardwarepms);
                $quote -> setBaseHardwarepms($hardwarepms);
                $total -> setGrandTotal($total -> getGrandTotal() + ($hardwarepms * 1.21));
                $total -> setBaseGrandTotal($total -> getBaseGrandTotal() + ($hardwarepms * 1.21));
            }
            
		}
		return $this;
	}

	public function fetch(\Magento\Quote\Model\Quote $quote, \Magento\Quote\Model\Quote\Address\Total $total) {
		$enabled = $this -> helperData -> isModuleEnabledHardwarepms();
		$minimumOrderAmount = $this -> helperData -> getMinimumOrderAmountHardwarepms();
		$subtotal = $quote -> getSubtotal();
		$hardwarepms = $quote -> getHardwarepms();

		$result = [];
		if ($enabled && ($minimumOrderAmount <= $subtotal) && $hardwarepms) {
			$result = [
			'code' => 'hardwarepms',
			'title' => $this -> helperData -> getFeeLabelHardwarepms(),
			'value' => $hardwarepms
			];
		}
		return $result;
	}

	public function getLabel() {
		return __('Geprint PMS controle');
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
	private function get_hardwarepms_fee($id)
	{
		$curl = curl_init();

		curl_setopt_array($curl, array(
		  CURLOPT_URL => "https://ttrepro.nl/code/productionprocess/get_hardware_pms.php?id=".$id,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "GET",
		  CURLOPT_HTTPHEADER => array(
		    "cache-control: no-cache",
		    "postman-token: 1ca0305e-fcf3-8931-1bfc-564cc6735d26"
		  ),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);
		return $response;
	}
}  