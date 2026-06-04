<?php

namespace Alisener\Neworderattribute\Model\Creditmemo\Total;

use Magento\Sales\Model\Order\Creditmemo\Total\AbstractTotal;

class Softwarepms extends AbstractTotal {

	public function collect(\Magento\Sales\Model\Order\Creditmemo $creditmemo) {

		$order = $creditmemo -> getOrder();

		$percent = $creditmemo -> getSubtotal() / $order -> getSubtotal();

		$creditmemo -> setSoftwarepms(0);
		$creditmemo -> setBaseSoftwarepms(0);

		$amount = $creditmemo -> getOrder() -> getSoftwarepms() * $percent;
		$baseAmount = $creditmemo -> getOrder() -> getBaseSoftwarepms() * $percent;

		$creditmemo -> setSoftwarepms($amount);

		$creditmemo -> setBaseSoftwarepms($baseAmount);

		$creditmemo -> setGrandTotal($creditmemo -> getGrandTotal() + $amount);
		$creditmemo -> setBaseGrandTotal($creditmemo -> getBaseGrandTotal() + $baseAmount);

		return $this;
	}
} 