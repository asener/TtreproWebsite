<?php

namespace Alisener\Toeslag\Model\Invoice\Total;

use Magento\Sales\Model\Order\Invoice\Total\AbstractTotal;

class Toeslag extends AbstractTotal {

	public function collect(\Magento\Sales\Model\Order\Invoice $invoice) {

		$order = $invoice -> getOrder();

		$percent = $invoice -> getSubtotal() / $order -> getSubtotal();

		$invoice -> setToeslag(0);
		$invoice -> setBaseToeslag(0);

		$amount = $invoice -> getOrder() -> getToeslag() * $percent;

		$baseAmount = $invoice -> getOrder() -> getBaseToeslag() * $percent;

		$invoice -> setToeslag($amount);

		$invoice -> setBaseToeslag($baseAmount);

		$invoice -> setGrandTotal($invoice -> getGrandTotal() + $amount);
		$invoice -> setBaseGrandTotal($invoice -> getBaseGrandTotal() + $invoice -> getBaseToeslag() * $baseAmount);

		return $this;
	}
} 