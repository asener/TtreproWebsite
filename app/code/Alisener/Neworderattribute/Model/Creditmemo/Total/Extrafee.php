<?php

namespace Alisener\Neworderattribute\Model\Creditmemo\Total;

use Magento\Sales\Model\Order\Creditmemo\Total\AbstractTotal;

class Extrafee extends AbstractTotal {

	public function collect(\Magento\Sales\Model\Order\Creditmemo $creditmemo) {

		$order = $creditmemo -> getOrder();

		$percent = $creditmemo -> getSubtotal() / $order -> getSubtotal();

		$creditmemo -> setExtrafee(0);
		$creditmemo -> setBaseExtrafee(0);

		$amount = $creditmemo -> getOrder() -> getExtrafee() * $percent;
		$baseAmount = $creditmemo -> getOrder() -> getBaseExtrafee() * $percent;

		$creditmemo -> setExtrafee($amount);

		$creditmemo -> setBaseExtrafee($baseAmount);

		$creditmemo -> setGrandTotal($creditmemo -> getGrandTotal() + $amount);
		$creditmemo -> setBaseGrandTotal($creditmemo -> getBaseGrandTotal() + $baseAmount);

		return $this;
	}
} 