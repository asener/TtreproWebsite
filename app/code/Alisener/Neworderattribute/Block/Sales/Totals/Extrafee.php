<?php

namespace Alisener\Neworderattribute\Block\Sales\Totals;

class Extrafee extends \Magento\Framework\View\Element\Template {

	protected $_dataHelper;

	protected $_order;

	protected $_source;

	public function __construct(\Magento\Framework\View\Element\Template\Context $context,
		\Alisener\Neworderattribute\Helper\Data $dataHelper,
		array $data = []
		) {
		$this -> _dataHelper = $dataHelper;
		parent :: __construct($context, $data);
	}

	public function displayFullSummary() {
		return true;
	}

	public function getSource() {
		return $this -> _source;
	}

	public function getStore() {
		return $this -> _order -> getStore();
	}

	public function getOrder() {
		return $this -> _order;
	}

	public function getLabelProperties() {
		return $this -> getParentBlock() -> getLabelProperties();
	}

	public function getValueProperties() {
		return $this -> getParentBlock() -> getValueProperties();
	}

	public function initTotals() {
		$parent = $this -> getParentBlock();
		$this -> _order = $parent -> getOrder();
		$this -> _source = $parent -> getSource();

		$extrafee = new \Magento\Framework\DataObject([
			'code' => 'extrafee',
			'strong' => false,
			'value' => $this -> _source -> getExtrafee(),
			'label' => $this -> _dataHelper -> getFeeLabelExtrafee(),
			]
			);

		$parent -> addTotal($extrafee, 'extrafee');

		return $this;
	}
} 