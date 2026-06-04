<?php

namespace Alisener\Toeslag\Model\Creditmemo\Total;

use Magento\Sales\Model\Order\Creditmemo\Total\AbstractTotal;

class Toeslag extends AbstractTotal {

	public function collect(\Magento\Sales\Model\Order\Creditmemo $creditmemo) {

		$order = $creditmemo -> getOrder();

		$percent = $creditmemo -> getSubtotal() / $order -> getSubtotal();

		$creditmemo -> setToeslag(0);
		$creditmemo -> setBaseToeslag(0);

		$amount = $creditmemo -> getOrder() -> getToeslag() * $percent;
		$baseAmount = $creditmemo -> getOrder() -> getBaseToeslag() * $percent;

		$creditmemo -> setToeslag($amount);

		$creditmemo -> setBaseToeslag($baseAmount);

		$creditmemo -> setGrandTotal($creditmemo -> getGrandTotal() + $amount);
		$creditmemo -> setBaseGrandTotal($creditmemo -> getBaseGrandTotal() + $baseAmount);

		return $this;
	}
} 