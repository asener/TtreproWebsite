<?php
namespace Infogratic\Production\Block\Adminhtml\Alisenerproductionmaterialproductprice;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Infogratic\Production\Model\alisenerproductionmaterialproductpriceFactory
     */
    protected $_alisenerproductionmaterialproductpriceFactory;

    /**
     * @var \Infogratic\Production\Model\Status
     */
    protected $_status;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Infogratic\Production\Model\alisenerproductionmaterialproductpriceFactory $alisenerproductionmaterialproductpriceFactory
     * @param \Infogratic\Production\Model\Status $status
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param array $data
     *
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Infogratic\Production\Model\AlisenerproductionmaterialproductpriceFactory $AlisenerproductionmaterialproductpriceFactory,
        \Infogratic\Production\Model\Status $status,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_alisenerproductionmaterialproductpriceFactory = $AlisenerproductionmaterialproductpriceFactory;
        $this->_status = $status;
        $this->moduleManager = $moduleManager;
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('postGrid');
        $this->setDefaultSort('id');
        $this->setDefaultDir('DESC');
        $this->setSaveParametersInSession(true);
        $this->setUseAjax(false);
        $this->setVarNameFilter('post_filter');
    }

    /**
     * @return $this
     */
    protected function _prepareCollection()
    {
        $collection = $this->_alisenerproductionmaterialproductpriceFactory->create()->getCollection();
        $this->setCollection($collection);

        parent::_prepareCollection();

        return $this;
    }

    /**
     * @return $this
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    protected function _prepareColumns()
    {
        $this->addColumn(
            'id',
            [
                'header' => __('ID'),
                'type' => 'number',
                'index' => 'id',
                'header_css_class' => 'col-id',
                'column_css_class' => 'col-id'
            ]
        );


		
				$this->addColumn(
					'material_id',
					[
						'header' => __('Material Name'),
						'index' => 'material_id',
					]
				);
				
				$this->addColumn(
					'atr_1',
					[
						'header' => __('Atr 1'),
						'index' => 'atr_1',
					]
				);
				
				$this->addColumn(
					'atr_10',
					[
						'header' => __('Atr 10'),
						'index' => 'atr_10',
					]
				);
				
				$this->addColumn(
					'atr_2',
					[
						'header' => __('Atr 2'),
						'index' => 'atr_2',
					]
				);
				
				$this->addColumn(
					'atr_3',
					[
						'header' => __('Atr 3'),
						'index' => 'atr_3',
					]
				);
				
				$this->addColumn(
					'atr_4',
					[
						'header' => __('Atr 4'),
						'index' => 'atr_4',
					]
				);
				
				$this->addColumn(
					'atr_5',
					[
						'header' => __('Atr 5'),
						'index' => 'atr_5',
					]
				);
				
				$this->addColumn(
					'day',
					[
						'header' => __('Day'),
						'index' => 'day',
					]
				);
				
				$this->addColumn(
					'qty',
					[
						'header' => __('Qty'),
						'index' => 'qty',
					]
				);
				
				$this->addColumn(
					'price',
					[
						'header' => __('Price'),
						'index' => 'price',
					]
				);
				
				$this->addColumn(
					'format2',
					[
						'header' => __('Format'),
						'index' => 'format2',
					]
				);
				
				$this->addColumn(
					'type',
					[
						'header' => __('Type'),
						'index' => 'type',
					]
				);
				
				$this->addColumn(
					'size',
					[
						'header' => __('Size'),
						'index' => 'size',
					]
				);
				
				$this->addColumn(
					'customer_group',
					[
						'header' => __('Customer Group Name'),
						'index' => 'customer_group',
					]
				);
				


		
        //$this->addColumn(
            //'edit',
            //[
                //'header' => __('Edit'),
                //'type' => 'action',
                //'getter' => 'getId',
                //'actions' => [
                    //[
                        //'caption' => __('Edit'),
                        //'url' => [
                            //'base' => '*/*/edit'
                        //],
                        //'field' => 'id'
                    //]
                //],
                //'filter' => false,
                //'sortable' => false,
                //'index' => 'stores',
                //'header_css_class' => 'col-action',
                //'column_css_class' => 'col-action'
            //]
        //);
		

		
		   $this->addExportType($this->getUrl('production/*/exportCsv', ['_current' => true]),__('CSV'));
		   $this->addExportType($this->getUrl('production/*/exportExcel', ['_current' => true]),__('Excel XML'));

        $block = $this->getLayout()->getBlock('grid.bottom.links');
        if ($block) {
            $this->setChild('grid.bottom.links', $block);
        }

        return parent::_prepareColumns();
    }

	
    /**
     * @return $this
     */
    protected function _prepareMassaction()
    {

        $this->setMassactionIdField('id');
        //$this->getMassactionBlock()->setTemplate('Infogratic_Production::alisenerproductionmaterialproductprice/grid/massaction_extended.phtml');
        $this->getMassactionBlock()->setFormFieldName('alisenerproductionmaterialproductprice');

        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('production/*/massDelete'),
                'confirm' => __('Are you sure?')
            ]
        );

        $statuses = $this->_status->getOptionArray();

        $this->getMassactionBlock()->addItem(
            'status',
            [
                'label' => __('Change status'),
                'url' => $this->getUrl('production/*/massStatus', ['_current' => true]),
                'additional' => [
                    'visibility' => [
                        'name' => 'status',
                        'type' => 'select',
                        'class' => 'required-entry',
                        'label' => __('Status'),
                        'values' => $statuses
                    ]
                ]
            ]
        );


        return $this;
    }
		

    /**
     * @return string
     */
    public function getGridUrl()
    {
        return $this->getUrl('production/*/index', ['_current' => true]);
    }

    /**
     * @param \Infogratic\Production\Model\alisenerproductionmaterialproductprice|\Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
		
        return $this->getUrl(
            'production/*/edit',
            ['id' => $row->getId()]
        );
		
    }

	

}