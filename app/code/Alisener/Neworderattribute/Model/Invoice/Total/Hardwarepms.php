<?php

namespace Alisener\Neworderattribute\Model\Invoice\Total;

use Magento\Sales\Model\Order\Invoice\Total\AbstractTotal;

class Hardwarepms extends AbstractTotal {

	public function collect(\Magento\Sales\Model\Order\Invoice $invoice) {

		$order = $invoice -> getOrder();

		$percent = $invoice -> getSubtotal() / $order -> getSubtotal();

		$invoice -> setHardwarepms(0);
		$invoice -> setBaseHardwarepms(0);

		$amount = $invoice -> getOrder() -> getHardwarepms() * $percent;

		$baseAmount = $invoice -> getOrder() -> getBaseHardwarepms() * $percent;

		$invoice -> setHardwarepms($amount);

		$invoice -> setBaseHardwarepms($baseAmount);

		$invoice -> setGrandTotal($invoice -> getGrandTotal() + $amount);
		$invoice -> setBaseGrandTotal($invoice -> getBaseGrandTotal() + $invoice -> getBaseHardwarepms() * $baseAmount);

		return $this;
	}
} 