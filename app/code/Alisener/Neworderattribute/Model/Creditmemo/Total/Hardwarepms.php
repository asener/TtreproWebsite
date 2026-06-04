<?php

namespace Alisener\Neworderattribute\Model\Creditmemo\Total;

use Magento\Sales\Model\Order\Creditmemo\Total\AbstractTotal;

class Hardwarepms extends AbstractTotal {

	public function collect(\Magento\Sales\Model\Order\Creditmemo $creditmemo) {

		$order = $creditmemo -> getOrder();

		$percent = $creditmemo -> getSubtotal() / $order -> getSubtotal();

		$creditmemo -> setHardwarepms(0);
		$creditmemo -> setBaseHardwarepms(0);

		$amount = $creditmemo -> getOrder() -> getHardwarepms() * $percent;
		$baseAmount = $creditmemo -> getOrder() -> getBaseHardwarepms() * $percent;

		$creditmemo -> setHardwarepms($amount);

		$creditmemo -> setBaseHardwarepms($baseAmount);

		$creditmemo -> setGrandTotal($creditmemo -> getGrandTotal() + $amount);
		$creditmemo -> setBaseGrandTotal($creditmemo -> getBaseGrandTotal() + $baseAmount);

		return $this;
	}
} 