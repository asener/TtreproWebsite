<?php

namespace Alisener\Neworderattribute\Block\Adminhtml\Sales;

class Totals extends \Magento\Framework\View\Element\Template {

	protected $_dataHelper;

	protected $_currency;

	public function __construct(\Magento\Framework\View\Element\Template\Context $context,
		\Alisener\Neworderattribute\Helper\Data $dataHelper,
		\Magento\Directory\Model\Currency $currency,
		array $data = []
		) {
		parent :: __construct($context, $data);
		$this -> _dataHelper = $dataHelper;
		$this -> _currency = $currency;
	}

	public function getOrder() {
		return $this -> getParentBlock() -> getOrder();
	}

	public function getSource() {
		return $this -> getParentBlock() -> getSource();
	}

	public function getCurrencySymbol() {
		return $this -> _currency -> getCurrencySymbol();
	}

	public function initTotals() {
		$this -> getParentBlock();
		$this -> getOrder();
		$this -> getSource();

		
		if ($this -> getSource() -> getSoftwarepms()) {
			$total = new \Magento\Framework\DataObject([
				'code' => 'softwarepms',
				'value' => $this -> getSource() -> getSoftwarepms(),
				'label' => $this -> _dataHelper -> getFeeLabelSoftwarepms(),
				]
				);
			$this -> getParentBlock() -> addTotalBefore($total, 'grand_total');
		}
	
		if ($this -> getSource() -> getHardwarepms()) {
			$total = new \Magento\Framework\DataObject([
				'code' => 'hardwarepms',
				'value' => $this -> getSource() -> getHardwarepms(),
				'label' => $this -> _dataHelper -> getFeeLabelHardwarepms(),
				]
				);
			$this -> getParentBlock() -> addTotalBefore($total, 'grand_total');
		}
	
		if ($this -> getSource() -> getExtrafee()) {
			$total = new \Magento\Framework\DataObject([
				'code' => 'extrafee',
				'value' => $this -> getSource() -> getExtrafee(),
				'label' => $this -> _dataHelper -> getFeeLabelExtrafee(),
				]
				);
			$this -> getParentBlock() -> addTotalBefore($total, 'grand_total');
		}
	

		return $this;
	}
}
