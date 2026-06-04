<?php
namespace Vlaggenactie\Offerte\Block\Adminhtml\Vlaggenactieofferte;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Vlaggenactie\Offerte\Model\vlaggenactieofferteFactory
     */
    protected $_vlaggenactieofferteFactory;

    /**
     * @var \Vlaggenactie\Offerte\Model\Status
     */
    protected $_status;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Vlaggenactie\Offerte\Model\vlaggenactieofferteFactory $vlaggenactieofferteFactory
     * @param \Vlaggenactie\Offerte\Model\Status $status
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param array $data
     *
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Vlaggenactie\Offerte\Model\VlaggenactieofferteFactory $VlaggenactieofferteFactory,
        \Vlaggenactie\Offerte\Model\Status $status,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_vlaggenactieofferteFactory = $VlaggenactieofferteFactory;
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
        $collection = $this->_vlaggenactieofferteFactory->create()->getCollection();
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
					'offer_content',
					[
						'header' => __('Offerte Content'),
						'index' => 'offer_content',
					]
				);
				
				$this->addColumn(
					'customer_name',
					[
						'header' => __('Customer Name'),
						'index' => 'customer_name',
					]
				);
				
				$this->addColumn(
					'customer_email',
					[
						'header' => __('Customer Email'),
						'index' => 'customer_email',
					]
				);
				
				$this->addColumn(
					'customer_phone',
					[
						'header' => __('Customer Phone'),
						'index' => 'customer_phone',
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
		

		
		   $this->addExportType($this->getUrl('offerte/*/exportCsv', ['_current' => true]),__('CSV'));
		   $this->addExportType($this->getUrl('offerte/*/exportExcel', ['_current' => true]),__('Excel XML'));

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
        //$this->getMassactionBlock()->setTemplate('Vlaggenactie_Offerte::vlaggenactieofferte/grid/massaction_extended.phtml');
        $this->getMassactionBlock()->setFormFieldName('vlaggenactieofferte');

        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('offerte/*/massDelete'),
                'confirm' => __('Are you sure?')
            ]
        );

        $statuses = $this->_status->getOptionArray();

        $this->getMassactionBlock()->addItem(
            'status',
            [
                'label' => __('Change status'),
                'url' => $this->getUrl('offerte/*/massStatus', ['_current' => true]),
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
        return $this->getUrl('offerte/*/index', ['_current' => true]);
    }

    /**
     * @param \Vlaggenactie\Offerte\Model\vlaggenactieofferte|\Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
		
        return $this->getUrl(
            'offerte/*/edit',
            ['id' => $row->getId()]
        );
		
    }

	

}