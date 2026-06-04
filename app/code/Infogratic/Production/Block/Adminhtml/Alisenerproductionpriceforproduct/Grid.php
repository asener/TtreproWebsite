<?php
namespace Infogratic\Production\Block\Adminhtml\Alisenerproductionpriceforproduct;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Infogratic\Production\Model\alisenerproductionpriceforproductFactory
     */
    protected $_alisenerproductionpriceforproductFactory;

    /**
     * @var \Infogratic\Production\Model\Status
     */
    protected $_status;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Infogratic\Production\Model\alisenerproductionpriceforproductFactory $alisenerproductionpriceforproductFactory
     * @param \Infogratic\Production\Model\Status $status
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param array $data
     *
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Infogratic\Production\Model\AlisenerproductionpriceforproductFactory $AlisenerproductionpriceforproductFactory,
        \Infogratic\Production\Model\Status $status,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_alisenerproductionpriceforproductFactory = $AlisenerproductionpriceforproductFactory;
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
        $collection = $this->_alisenerproductionpriceforproductFactory->create()->getCollection();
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
					'customer_email',
					[
						'header' => __('Email'),
						'index' => 'customer_email',
					]
				);
				
				$this->addColumn(
					'product_id',
					[
						'header' => __('Product ID'),
						'index' => 'product_id',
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
							'price_group_name',
							[
								'header' => __('Price Group Name'),
								'index' => 'price_group_name',
								'type' => 'options',
								'options' => \Infogratic\Production\Block\Adminhtml\Alisenerproductionpriceforproduct\Grid::getOptionArray3()
							]
						);

						
				$this->addColumn(
					'customer_name',
					[
						'header' => __('Customer Name'),
						'index' => 'customer_name',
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
        //$this->getMassactionBlock()->setTemplate('Infogratic_Production::alisenerproductionpriceforproduct/grid/massaction_extended.phtml');
        $this->getMassactionBlock()->setFormFieldName('alisenerproductionpriceforproduct');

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
     * @param \Infogratic\Production\Model\alisenerproductionpriceforproduct|\Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
		
        return $this->getUrl(
            'production/*/edit',
            ['id' => $row->getId()]
        );
		
    }

	
		static public function getOptionArray3()
		{
            $data_array=array(); 
			$data_array[0]='Not logged in';
			$data_array[1]='New Customer';
			$data_array[2]='Gold';
			$data_array[3]='VIP Member';
			$data_array[4]='Probo';
			$data_array[5]='No Price List';
			$data_array[6]='Price not set';
			$data_array[7]='Ttrepro';
			$data_array[8]='Snellermedia';
            return($data_array);
		}
		static public function getValueArray3()
		{
            $data_array=array();
			foreach(\Infogratic\Production\Block\Adminhtml\Alisenerproductionpriceforproduct\Grid::getOptionArray3() as $k=>$v){
               $data_array[]=array('value'=>$k,'label'=>$v);
			}
            return($data_array);

		}
		

}