<?php

namespace Alisener\Neworderattribute\Model\Invoice\Total;

use Magento\Sales\Model\Order\Invoice\Total\AbstractTotal;

class Softwarepms extends AbstractTotal {

	public function collect(\Magento\Sales\Model\Order\Invoice $invoice) {

		$order = $invoice -> getOrder();

		$percent = $invoice -> getSubtotal() / $order -> getSubtotal();

		$invoice -> setSoftwarepms(0);
		$invoice -> setBaseSoftwarepms(0);

		$amount = $invoice -> getOrder() -> getSoftwarepms() * $percent;

		$baseAmount = $invoice -> getOrder() -> getBaseSoftwarepms() * $percent;

		$invoice -> setSoftwarepms($amount);

		$invoice -> setBaseSoftwarepms($baseAmount);

		$invoice -> setGrandTotal($invoice -> getGrandTotal() + $amount);
		$invoice -> setBaseGrandTotal($invoice -> getBaseGrandTotal() + $invoice -> getBaseSoftwarepms() * $baseAmount);

		return $this;
	}
} 