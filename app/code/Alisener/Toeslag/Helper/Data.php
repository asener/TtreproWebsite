<?php

namespace Alisener\Toeslag\Helper;

use Magento\Framework\App\Helper\AbstractHelper;

class Data extends AbstractHelper {

	
	const CONFIG_CUSTOM_IS_ENABLED_TOESLAG = 'toeslag_customfee/toeslag_customfee/toeslag_status';
	const CONFIG_CUSTOM_FEE_TOESLAG = 'toeslag_customfee/toeslag_customfee/toeslag_customfeeamount';
	const CONFIG_FEE_LABEL_TOESLAG = 'toeslag_customfee/toeslag_customfee/toeslag_name';
	const CONFIG_MINIMUM_ORDER_AMOUNT_TOESLAG = 'toeslag_customfee/toeslag_customfee/toeslag_minimumorderamount';

	public function isModuleEnabledToeslag() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$isEnabled = $this -> scopeConfig -> getValue(self :: CONFIG_CUSTOM_IS_ENABLED_TOESLAG, $storeScope);
		return $isEnabled;
	}

	public function getCustomFeeToeslag() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$fee = $this -> scopeConfig -> getValue(self :: CONFIG_CUSTOM_FEE_TOESLAG, $storeScope);
		return $fee;
	}

	public function getFeeLabelToeslag() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$feeLabel = $this -> scopeConfig -> getValue(self :: CONFIG_FEE_LABEL_TOESLAG, $storeScope);
		return $feeLabel;
	}

	public function getMinimumOrderAmountToeslag() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$MinimumOrderAmount = $this -> scopeConfig -> getValue(self :: CONFIG_MINIMUM_ORDER_AMOUNT_TOESLAG, $storeScope);
		return $MinimumOrderAmount;
	}
	

}
