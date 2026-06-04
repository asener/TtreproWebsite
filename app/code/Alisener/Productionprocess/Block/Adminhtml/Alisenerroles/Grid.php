<?php
namespace Alisener\Productionprocess\Block\Adminhtml\Alisenerroles;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Alisener\Productionprocess\Model\alisenerrolesFactory
     */
    protected $_alisenerrolesFactory;

    /**
     * @var \Alisener\Productionprocess\Model\Status
     */
    protected $_status;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Alisener\Productionprocess\Model\alisenerrolesFactory $alisenerrolesFactory
     * @param \Alisener\Productionprocess\Model\Status $status
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param array $data
     *
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Alisener\Productionprocess\Model\AlisenerrolesFactory $AlisenerrolesFactory,
        \Alisener\Productionprocess\Model\Status $status,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_alisenerrolesFactory = $AlisenerrolesFactory;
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
        $collection = $this->_alisenerrolesFactory->create()->getCollection();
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
					'username',
					[
						'header' => __('User Name'),
						'index' => 'username',
					]
				);
				
				$this->addColumn(
					'email',
					[
						'header' => __('Email'),
						'index' => 'email',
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
					'surname',
					[
						'header' => __('Surname'),
						'index' => 'surname',
					]
				);
				

						$this->addColumn(
							'language',
							[
								'header' => __('Language'),
								'index' => 'language',
								'type' => 'options',
								'options' => \Alisener\Productionprocess\Block\Adminhtml\Alisenerroles\Grid::getOptionArray9()
							]
						);

						

						$this->addColumn(
							'status',
							[
								'header' => __('Status'),
								'index' => 'status',
								'type' => 'options',
								'options' => \Alisener\Productionprocess\Block\Adminhtml\Alisenerroles\Grid::getOptionArray10()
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
        //$this->getMassactionBlock()->setTemplate('Alisener_Productionprocess::alisenerroles/grid/massaction_extended.phtml');
        $this->getMassactionBlock()->setFormFieldName('alisenerroles');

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
     * @param \Alisener\Productionprocess\Model\alisenerroles|\Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
		
        return $this->getUrl(
            'productionprocess/*/edit',
            ['id' => $row->getId()]
        );
		
    }

	
		static public function getOptionArray9()
		{
            $data_array=array(); 
			$data_array[0]='Turkish';
			$data_array[1]='English';
			$data_array[2]='Dutch';
            return($data_array);
		}
		static public function getValueArray9()
		{
            $data_array=array();
			foreach(\Alisener\Productionprocess\Block\Adminhtml\Alisenerroles\Grid::getOptionArray9() as $k=>$v){
               $data_array[]=array('value'=>$k,'label'=>$v);
			}
            return($data_array);

		}
		
		static public function getOptionArray10()
		{
            $data_array=array(); 
			$data_array[0]='Active';
			$data_array[1]='Passive';
            return($data_array);
		}
		static public function getValueArray10()
		{
            $data_array=array();
			foreach(\Alisener\Productionprocess\Block\Adminhtml\Alisenerroles\Grid::getOptionArray10() as $k=>$v){
               $data_array[]=array('value'=>$k,'label'=>$v);
			}
            return($data_array);

		}
		

}