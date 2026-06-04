<?php
namespace Vlaggenactie\Offerteitems\Block\Adminhtml\Vlaggenactieofferteitems;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Vlaggenactie\Offerteitems\Model\vlaggenactieofferteitemsFactory
     */
    protected $_vlaggenactieofferteitemsFactory;

    /**
     * @var \Vlaggenactie\Offerteitems\Model\Status
     */
    protected $_status;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Vlaggenactie\Offerteitems\Model\vlaggenactieofferteitemsFactory $vlaggenactieofferteitemsFactory
     * @param \Vlaggenactie\Offerteitems\Model\Status $status
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param array $data
     *
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Vlaggenactie\Offerteitems\Model\VlaggenactieofferteitemsFactory $VlaggenactieofferteitemsFactory,
        \Vlaggenactie\Offerteitems\Model\Status $status,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_vlaggenactieofferteitemsFactory = $VlaggenactieofferteitemsFactory;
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
        $this->setDefaultSort('entity_id');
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
        $collection = $this->_vlaggenactieofferteitemsFactory->create()->getCollection();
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
            'entity_id',
            [
                'header' => __('ID'),
                'type' => 'number',
                'index' => 'entity_id',
                'header_css_class' => 'col-id',
                'column_css_class' => 'col-id'
            ]
        );


		
				$this->addColumn(
					'offerte_id',
					[
						'header' => __('Offerte ID'),
						'index' => 'offerte_id',
					]
				);
				
				$this->addColumn(
					'product_name',
					[
						'header' => __('Product Name'),
						'index' => 'product_name',
					]
				);
				
				$this->addColumn(
					'options',
					[
						'header' => __('Options'),
						'index' => 'options',
					]
				);
				
				$this->addColumn(
					'qty',
					[
						'header' => __('Quantity'),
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
					'tar',
					[
						'header' => __('Created Date'),
						'index' => 'tar',
						'type'      => 'datetime',
					]
				);

					
				$this->addColumn(
					'quote_item_id',
					[
						'header' => __('Quote Item ID'),
						'index' => 'quote_item_id',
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
                        //'field' => 'entity_id'
                    //]
                //],
                //'filter' => false,
                //'sortable' => false,
                //'index' => 'stores',
                //'header_css_class' => 'col-action',
                //'column_css_class' => 'col-action'
            //]
        //);
		

		
		   $this->addExportType($this->getUrl('offerteitems/*/exportCsv', ['_current' => true]),__('CSV'));
		   $this->addExportType($this->getUrl('offerteitems/*/exportExcel', ['_current' => true]),__('Excel XML'));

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

        $this->setMassactionIdField('entity_id');
        //$this->getMassactionBlock()->setTemplate('Vlaggenactie_Offerteitems::vlaggenactieofferteitems/grid/massaction_extended.phtml');
        $this->getMassactionBlock()->setFormFieldName('vlaggenactieofferteitems');

        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('offerteitems/*/massDelete'),
                'confirm' => __('Are you sure?')
            ]
        );

        $statuses = $this->_status->getOptionArray();

        $this->getMassactionBlock()->addItem(
            'status',
            [
                'label' => __('Change status'),
                'url' => $this->getUrl('offerteitems/*/massStatus', ['_current' => true]),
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
        return $this->getUrl('offerteitems/*/index', ['_current' => true]);
    }

    /**
     * @param \Vlaggenactie\Offerteitems\Model\vlaggenactieofferteitems|\Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
		
        return $this->getUrl(
            'offerteitems/*/edit',
            ['entity_id' => $row->getId()]
        );
		
    }

	

}