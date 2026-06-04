<?php

namespace Alisener\Neworderattribute\Block\Adminhtml\Sales\Order\Creditmemo;

class Totals extends \Magento\Framework\View\Element\Template {

	protected $_creditmemo = null;

	protected $_source;

	protected $_dataHelper;

	public function __construct(\Magento\Framework\View\Element\Template\Context $context,
		\Alisener\Neworderattribute\Helper\Data $dataHelper,
		array $data = []
		) {
		$this -> _dataHelper = $dataHelper;
		parent :: __construct($context, $data);
	}

	public function getSource() {
		return $this -> getParentBlock() -> getSource();
	}

	public function getCreditmemo() {
		return $this -> getParentBlock() -> getCreditmemo();
	}

	public function initTotals() {

		$this -> getParentBlock();
		$this -> getCreditmemo();
		$this -> getSource();

		
		if ($this -> getSource() -> getExtrafee()) {
		$total = new \Magento\Framework\DataObject([
			'code' => 'extrafee',
		    'strong' => false,
			'value' => $this -> getSource() -> getExtrafee(),
			'label' => $this -> _dataHelper -> getFeeLabelExtrafee(),
			]
			);
		$this -> getParentBlock() -> addTotalBefore($total, 'grand_total');
		}
	

		return $this;
	}
}
