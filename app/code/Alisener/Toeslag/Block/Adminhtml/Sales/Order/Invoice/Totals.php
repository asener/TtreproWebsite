<?php

namespace Alisener\Toeslag\Block\Adminhtml\Sales\Order\Invoice;

class Totals extends \Magento\Framework\View\Element\Template {

	protected $_dataHelper;

	protected $_invoice = null;

	protected $_source;

	public function __construct(\Magento\Framework\View\Element\Template\Context $context,
		\Alisener\Toeslag\Helper\Data $dataHelper,
		array $data = []
		) {
		$this -> _dataHelper = $dataHelper;
		parent :: __construct($context, $data);
	}

	public function getSource() {
		return $this -> getParentBlock() -> getSource();
	}

	public function getInvoice() {
		return $this -> getParentBlock() -> getInvoice();
	}

	public function initTotals() {
		$this -> getParentBlock();
		$this -> getInvoice();
		$this -> getSource();

		
		if ($this -> getSource() -> getToeslag()) {
		$total = new \Magento\Framework\DataObject([
			'code' => 'toeslag',
			'value' => $this -> getSource() -> getToeslag(),
			'label' => $this -> _dataHelper -> getFeeLabelToeslag(),
			]
			);
		$this -> getParentBlock() -> addTotalBefore($total, 'grand_total');
		}
	

		return $this;
	}
}
