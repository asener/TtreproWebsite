<?php

namespace Alisener\Neworderattribute\Block\Adminhtml\Sales\Order\Invoice;

class Totals extends \Magento\Framework\View\Element\Template {

	protected $_dataHelper;

	protected $_invoice = null;

	protected $_source;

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

	public function getInvoice() {
		return $this -> getParentBlock() -> getInvoice();
	}

	public function initTotals() {
		$this -> getParentBlock();
		$this -> getInvoice();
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
