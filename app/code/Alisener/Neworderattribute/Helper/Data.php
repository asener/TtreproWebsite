<?php

namespace Alisener\Neworderattribute\Helper;

use Magento\Framework\App\Helper\AbstractHelper;

class Data extends AbstractHelper {

	
	const CONFIG_CUSTOM_IS_ENABLED_SOFTWAREPMS = 'softwarepms_customfee/softwarepms_customfee/softwarepms_status';
	const CONFIG_CUSTOM_FEE_SOFTWAREPMS = 'softwarepms_customfee/softwarepms_customfee/softwarepms_customfeeamount';
	const CONFIG_FEE_LABEL_SOFTWAREPMS = 'softwarepms_customfee/softwarepms_customfee/softwarepms_name';
	const CONFIG_MINIMUM_ORDER_AMOUNT_SOFTWAREPMS = 'softwarepms_customfee/softwarepms_customfee/softwarepms_minimumorderamount';

	public function isModuleEnabledSoftwarepms() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$isEnabled = $this -> scopeConfig -> getValue(self :: CONFIG_CUSTOM_IS_ENABLED_SOFTWAREPMS, $storeScope);
		return $isEnabled;
	}

	public function getCustomFeeSoftwarepms() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$fee = $this -> scopeConfig -> getValue(self :: CONFIG_CUSTOM_FEE_SOFTWAREPMS, $storeScope);
		return $fee;
	}

	public function getFeeLabelSoftwarepms() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$feeLabel = $this -> scopeConfig -> getValue(self :: CONFIG_FEE_LABEL_SOFTWAREPMS, $storeScope);
		return $feeLabel;
	}

	public function getMinimumOrderAmountSoftwarepms() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$MinimumOrderAmount = $this -> scopeConfig -> getValue(self :: CONFIG_MINIMUM_ORDER_AMOUNT_SOFTWAREPMS, $storeScope);
		return $MinimumOrderAmount;
	}
	
	const CONFIG_CUSTOM_IS_ENABLED_HARDWAREPMS = 'hardwarepms_customfee/hardwarepms_customfee/hardwarepms_status';
	const CONFIG_CUSTOM_FEE_HARDWAREPMS = 'hardwarepms_customfee/hardwarepms_customfee/hardwarepms_customfeeamount';
	const CONFIG_FEE_LABEL_HARDWAREPMS = 'hardwarepms_customfee/hardwarepms_customfee/hardwarepms_name';
	const CONFIG_MINIMUM_ORDER_AMOUNT_HARDWAREPMS = 'hardwarepms_customfee/hardwarepms_customfee/hardwarepms_minimumorderamount';

	public function isModuleEnabledHardwarepms() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$isEnabled = $this -> scopeConfig -> getValue(self :: CONFIG_CUSTOM_IS_ENABLED_HARDWAREPMS, $storeScope);
		return $isEnabled;
	}

	public function getCustomFeeHardwarepms() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$fee = $this -> scopeConfig -> getValue(self :: CONFIG_CUSTOM_FEE_HARDWAREPMS, $storeScope);
		return $fee;
	}

	public function getFeeLabelHardwarepms() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$feeLabel = $this -> scopeConfig -> getValue(self :: CONFIG_FEE_LABEL_HARDWAREPMS, $storeScope);
		return $feeLabel;
	}

	public function getMinimumOrderAmountHardwarepms() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$MinimumOrderAmount = $this -> scopeConfig -> getValue(self :: CONFIG_MINIMUM_ORDER_AMOUNT_HARDWAREPMS, $storeScope);
		return $MinimumOrderAmount;
	}
	
	const CONFIG_CUSTOM_IS_ENABLED_EXTRAFEE = 'extrafee_customfee/extrafee_customfee/extrafee_status';
	const CONFIG_CUSTOM_FEE_EXTRAFEE = 'extrafee_customfee/extrafee_customfee/extrafee_customfeeamount';
	const CONFIG_FEE_LABEL_EXTRAFEE = 'extrafee_customfee/extrafee_customfee/extrafee_name';
	const CONFIG_MINIMUM_ORDER_AMOUNT_EXTRAFEE = 'extrafee_customfee/extrafee_customfee/extrafee_minimumorderamount';

	public function isModuleEnabledExtrafee() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$isEnabled = $this -> scopeConfig -> getValue(self :: CONFIG_CUSTOM_IS_ENABLED_EXTRAFEE, $storeScope);
		return $isEnabled;
	}

	public function getCustomFeeExtrafee() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$fee = $this -> scopeConfig -> getValue(self :: CONFIG_CUSTOM_FEE_EXTRAFEE, $storeScope);
		return $fee;
	}

	public function getFeeLabelExtrafee() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$feeLabel = $this -> scopeConfig -> getValue(self :: CONFIG_FEE_LABEL_EXTRAFEE, $storeScope);
		return $feeLabel;
	}

	public function getMinimumOrderAmountExtrafee() {
		$storeScope = \Magento\Store\Model\ScopeInterface :: SCOPE_STORE;
		$MinimumOrderAmount = $this -> scopeConfig -> getValue(self :: CONFIG_MINIMUM_ORDER_AMOUNT_EXTRAFEE, $storeScope);
		return $MinimumOrderAmount;
	}
	

}
