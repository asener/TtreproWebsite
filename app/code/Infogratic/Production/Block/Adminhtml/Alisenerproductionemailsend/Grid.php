<?php
namespace Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend;

class Grid extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magento\Framework\Module\Manager
     */
    protected $moduleManager;

    /**
     * @var \Infogratic\Production\Model\alisenerproductionemailsendFactory
     */
    protected $_alisenerproductionemailsendFactory;

    /**
     * @var \Infogratic\Production\Model\Status
     */
    protected $_status;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Infogratic\Production\Model\alisenerproductionemailsendFactory $alisenerproductionemailsendFactory
     * @param \Infogratic\Production\Model\Status $status
     * @param \Magento\Framework\Module\Manager $moduleManager
     * @param array $data
     *
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Infogratic\Production\Model\AlisenerproductionemailsendFactory $AlisenerproductionemailsendFactory,
        \Infogratic\Production\Model\Status $status,
        \Magento\Framework\Module\Manager $moduleManager,
        array $data = []
    ) {
        $this->_alisenerproductionemailsendFactory = $AlisenerproductionemailsendFactory;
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
        $collection = $this->_alisenerproductionemailsendFactory->create()->getCollection();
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
							'type',
							[
								'header' => __('Type'),
								'index' => 'type',
								'type' => 'options',
								'options' => \Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray24()
							]
						);

						

						$this->addColumn(
							'storeid',
							[
								'header' => __('Store ID'),
								'index' => 'storeid',
								'type' => 'options',
								'options' => \Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray25()
							]
						);

							$this->addColumn(
							'owner',
							[
								'header' => __('Owner'),
								'index' => 'owner',
								'type' => 'options',
								'options' => \Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray26()
							]
						);
                        
                        
                        
				/*$this->addColumn(
					'message',
					[
						'header' => __('Message'),
						'index' => 'message',
					]
				);*/
				
				$this->addColumn(
					'tar',
					[
						'header' => __('Date'),
						'index' => 'tar',
						'type'      => 'datetime',
					]
				);

					
				/*$this->addColumn(
					'stat',
					[
						'header' => __('Status'),
						'index' => 'stat',
					]
				);*/
				
				$this->addColumn(
					'email',
					[
						'header' => __('Email'),
						'index' => 'email',
					]
				);
				
				/*$this->addColumn(
					'mailbody',
					[
						'header' => __('Mail Body'),
						'index' => 'mailbody',
					]
				);*/
				
				$this->addColumn(
					'subject',
					[
						'header' => __('Subject'),
						'index' => 'subject',
					]
				);
				
				$this->addColumn(
					'increment_id',
					[
						'header' => __('Increment ID'),
						'index' => 'increment_id',
					]
				);
				
				$this->addColumn(
					'pdf_path',
					[
						'header' => __('Pdf Path'),
						'index' => 'pdf_path',
					]
				);
				/*
				$this->addColumn(
					'file_path',
					[
						'header' => __('File Path'),
						'index' => 'file_path',
					]
				);*/
				

						$this->addColumn(
							'success',
							[
								'header' => __('Success'),
								'index' => 'success',
								'type' => 'options',
								'options' => \Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray35()
							]
						);

						
				$this->addColumn(
					'transactionid',
					[
						'header' => __('Transaction ID'),
						'index' => 'transactionid',
					]
				);
				
				$this->addColumn(
					'messageid',
					[
						'header' => __('Message ID'),
						'index' => 'messageid',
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
        //$this->getMassactionBlock()->setTemplate('Infogratic_Production::alisenerproductionemailsend/grid/massaction_extended.phtml');
        $this->getMassactionBlock()->setFormFieldName('alisenerproductionemailsend');

        //$this->getMassactionBlock()->addItem(
          //  'delete',
           // [
             //   'label' => __('Delete'),
               // 'url' => $this->getUrl('production/*/massDelete'),
                //'confirm' => __('Are you sure?')
            //]
        //);
        $this->getMassactionBlock()->addItem(
            'sendmail',
            [
                'label' => __('Send Emails'),
                'url' => $this->getUrl('production/*/massSendemails'),
                'confirm' => __('Are you sure?')
            ]
        );

        $statuses = $this->_status->getOptionArray();

        //$this->getMassactionBlock()->addItem(
          //  'status',
            //[
              //  'label' => __('Change status'),
               // 'url' => $this->getUrl('production/*/massStatus', ['_current' => true]),
               // 'additional' => [
                 //   'visibility' => [
                   //     'name' => 'status',
                   //     'type' => 'select',
                    //    'class' => 'required-entry',
                    //    'label' => __('Status'),
                    //    'values' => $statuses
                   // ]
                //]
            //]
        //);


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
     * @param \Infogratic\Production\Model\alisenerproductionemailsend|\Magento\Framework\Object $row
     * @return string
     */
    public function getRowUrl($row)
    {
		
        return $this->getUrl(
            'production/*/edit',
            ['id' => $row->getId()]
        );
		
    }

	
		static public function getOptionArray24()
		{
            $data_array=array(); 
			$data_array[0]='Order';
			$data_array[1]='Shipping';
			$data_array[2]='Credit';
			$data_array[3]='New Account';
			$data_array[4]='Forgotten Email';
			$data_array[5]='Invoices';
			$data_array[6]='Credits';
			$data_array[7]='Extra Account';
			$data_array[8]='Welcome Mail';
			$data_array[9]='Customer Question';
			$data_array[10]='Childstore Order Can be shipped';
			$data_array[11]='Payment Reminder';
			$data_array[12]='Process Start';
            return($data_array);
		}
		static public function getValueArray24()
		{
            $data_array=array();
			foreach(\Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray24() as $k=>$v){
               $data_array[]=array('value'=>$k,'label'=>$v);
			}
            return($data_array);

		}
		
		static public function getOptionArray25()
		{
            $data_array=array(); 
			$data_array[0]='Ttrepro';
			$data_array[1]='Snellermedia';
            return($data_array);
		}
		static public function getValueArray25()
		{
            $data_array=array();
			foreach(\Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray25() as $k=>$v){
               $data_array[]=array('value'=>$k,'label'=>$v);
			}
            return($data_array);
		}
		static public function getOptionArray26()
		{
            $data_array=array(); 
			$data_array[0]='Main';
			$data_array[1]='Copy';
            return($data_array);
		}
		static public function getValueArray26()
		{
            $data_array=array();
			foreach(\Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray25() as $k=>$v){
               $data_array[]=array('value'=>$k,'label'=>$v);
			}
            return($data_array);
		}
        
        
        
		static public function getOptionArray35()
		{
            $data_array=array(); 
			$data_array[0]='Pending';
			$data_array[1]='Success';
            $data_array[2]='Fail';
            $data_array[3]='No need to send';
            return($data_array);
		}
		static public function getValueArray35()
		{
            $data_array=array();
			foreach(\Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray35() as $k=>$v){
               $data_array[]=array('value'=>$k,'label'=>$v);
			}
            return($data_array);

		}
		

}