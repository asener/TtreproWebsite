<?php

namespace Alisener\Neworderattribute\Model\Invoice\Total;

use Magento\Sales\Model\Order\Invoice\Total\AbstractTotal;

class Extrafee extends AbstractTotal {

	public function collect(\Magento\Sales\Model\Order\Invoice $invoice) {

		$order = $invoice -> getOrder();

		$percent = $invoice -> getSubtotal() / $order -> getSubtotal();

		$invoice -> setExtrafee(0);
		$invoice -> setBaseExtrafee(0);

		$amount = $invoice -> getOrder() -> getExtrafee() * $percent;

		$baseAmount = $invoice -> getOrder() -> getBaseExtrafee() * $percent;

		$invoice -> setExtrafee($amount);

		$invoice -> setBaseExtrafee($baseAmount);

		$invoice -> setGrandTotal($invoice -> getGrandTotal() + $amount);
		$invoice -> setBaseGrandTotal($invoice -> getBaseGrandTotal() + $invoice -> getBaseExtrafee() * $baseAmount);

		return $this;
	}
} 