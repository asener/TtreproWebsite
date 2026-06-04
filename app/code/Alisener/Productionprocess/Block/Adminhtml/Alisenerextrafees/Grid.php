<?php
namespace Alisener\Productionprocess\Block\Adminhtml\Alisenerextrafees;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Alisener\Productionprocess\Model\alisenerextrafeesFactory
     */
    protected $_alisenerextrafeesFactory;

    /**
     * @var \Alisener\Productionprocess\Model\Status
     */
    protected $_status;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Alisener\Productionprocess\Model\alisenerextrafeesFactory $alisenerextrafeesFactory
     * @param \Alisener\Productionprocess\Model\Status $status
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param array $data
     *
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Alisener\Productionprocess\Model\AlisenerextrafeesFactory $AlisenerextrafeesFactory,
        \Alisener\Productionprocess\Model\Status $status,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_alisenerextrafeesFactory = $AlisenerextrafeesFactory;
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
        $collection = $this->_alisenerextrafeesFactory->create()->getCollection();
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
					'name',
					[
						'header' => __('Name'),
						'index' => 'name',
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
							'add_fee_method',
							[
								'header' => __('Add Fee Method'),
								'index' => 'add_fee_method',
								'type' => 'options',
								'options' => \Alisener\Productionprocess\Block\Adminhtml\Alisenerextrafees\Grid::getOptionArray32()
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
		

		
		   $this->addExportType($this->getUrl('productionprocess/*/exportCsv', ['_current' => true]),__('CSV'));
		   $this->addExportType($this->getUrl('productionprocess/*/exportExcel', ['_current' => true]),__('Excel XML'));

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
        //$this->getMassactionBlock()->setTemplate('Alisener_Productionprocess::alisenerextrafees/grid/massaction_extended.phtml');
        $this->getMassactionBlock()->setFormFieldName('alisenerextrafees');

        $this->getMassactionBlock()->addItem(
            'delete',
            [
                'label' => __('Delete'),
                'url' => $this->getUrl('productionprocess/*/massDelete'),
                'confirm' => __('Are you sure?')
            ]
        );

        $statuses = $this->_status->getOptionArray();

        $this->getMassactionBlock()->addItem(
            'status',
            [
                'label' => __('Change status'),
                'url' => $this->getUrl('productionprocess/*/massStatus', ['_current' => true]),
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
        return $this->getUrl('productionprocess/*/index', ['_current' => true]);
    }

    /**
     * @param \Alisener\Productionprocess\Model\alisenerextrafees|\Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
		
        return $this->getUrl(
            'productionprocess/*/edit',
            ['id' => $row->getId()]
        );
		
    }

	
		static public function getOptionArray32()
		{
            $data_array=array(); 
			$data_array[0]='Quantity';
			$data_array[1]='Meter';
			$data_array[2]='Squaremeter';
            return($data_array);
		}
		static public function getValueArray32()
		{
            $data_array=array();
			foreach(\Alisener\Productionprocess\Block\Adminhtml\Alisenerextrafees\Grid::getOptionArray32() as $k=>$v){
               $data_array[]=array('value'=>$k,'label'=>$v);
			}
            return($data_array);

		}
		

}