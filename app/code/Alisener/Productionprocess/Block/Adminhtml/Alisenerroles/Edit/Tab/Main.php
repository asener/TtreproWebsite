<?php

namespace Alisener\Productionprocess\Block\Adminhtml\Alisenerroles\Edit\Tab;

/**
 * Alisenerroles edit form main tab
 */
class Main extends \Magento\Backend\Block\Widget\Form\Generic implements \Magento\Backend\Block\Widget\Tab\TabInterface
{
    /**
     * @var \Magento\Store\Model\System\Store
     */
    protected $_systemStore;

    /**
     * @var \Alisener\Productionprocess\Model\Status
     */
    protected $_status;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param \Magento\Framework\Data\FormFactory $formFactory
     * @param \Magento\Store\Model\System\Store $systemStore
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Data\FormFactory $formFactory,
        \Magento\Store\Model\System\Store $systemStore,
        \Alisener\Productionprocess\Model\Status $status,
        array $data = []
    ) {
        $this->_systemStore = $systemStore;
        $this->_status = $status;
        parent::__construct($context, $registry, $formFactory, $data);
    }
	private function get_user_roles()
  {
      $data_array=array(); 
			$data_array[]=['value' => '0','label' => 'Pending Payment'];
			$data_array[]=['value' => '1','label' => 'No Credit Limit'];
			$data_array[]=['value' => '2','label' => 'Select Files'];
			$data_array[]=['value' => '3','label' => 'Waiting for DTP'];
			$data_array[]=['value' => '4','label' => 'Not uploaded/Not accepted'];
			$data_array[]=['value' => '5','label' => 'We will design'];
			$data_array[]=['value' => '6','label' => 'File is Not Good'];
			$data_array[]=['value' => '7','label' => 'Check for file'];
			$data_array[]=['value' => '8','label' => 'Printed'];
			$data_array[]=['value' => '9','label' => 'Confection'];
			$data_array[]=['value' => '10','label' => 'Packaging'];
			$data_array[]=['value' => '11','label' => 'Delivery'];
			$data_array[]=['value' => '12','label' => 'Delivered to Logistic'];
			$data_array[]=['value' => '13','label' => 'Completed'];
			$data_array[]=['value' => '14','label' => 'Exact Pending Invoices'];
			$data_array[]=['value' => '15','label' => 'Admin Actions'];
			$data_array[]=['value' => '16','label' => 'Cancel'];
			$data_array[]=['value' => '17','label' => 'Return'];
			$data_array[]=['value' => '18','label' => 'Search & Print'];
			$data_array[]=['value' => '19','label' => 'View Forms'];
			$data_array[]=['value' => '20','label' => 'Create Invoice'];
			$data_array[]=['value' => '21','label' => 'Customer Exact'];
			$data_array[]=['value' => '22','label' => 'Product Exact'];
			$data_array[]=['value' => '23','label' => 'Shipping Details'];
			$data_array[]=['value' => '24','label' => 'Search File & Download'];
			$data_array[]=['value' => '25','label' => 'Create Credit Invoice'];
			$data_array[]=['value' => '26','label' => 'Set product father-child relations'];
			$data_array[]=['value' => '27','label' => 'Cart Update'];
			$data_array[]=['value' => '28','label' => 'Order Update'];
			$data_array[]=['value' => '29','label' => 'Invoice Update'];
            return($data_array);
  }
    /**
     * Prepare form
     *
     * @return $this
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    protected function _prepareForm()
    {
        /* @var $model \Alisener\Productionprocess\Model\BlogPosts */
        $model = $this->_coreRegistry->registry('alisenerroles');

        $isElementDisabled = false;

        /** @var \Magento\Framework\Data\Form $form */
        $form = $this->_formFactory->create();

        $form->setHtmlIdPrefix('page_');

        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Item Information')]);

        if ($model->getId()) {
            $fieldset->addField('id', 'hidden', ['name' => 'id']);
        }

		$fieldset->addField(
            'id',
            'text',
            [
                'name' => 'id',
                'label' => __('ID'),
                'title' => __('ID'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'username',
            'text',
            [
                'name' => 'username',
                'label' => __('User Name'),
                'title' => __('User Name'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'email',
            'text',
            [
                'name' => 'email',
                'label' => __('Email'),
                'title' => __('Email'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'name',
            'text',
            [
                'name' => 'name',
                'label' => __('Name'),
                'title' => __('Name'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'surname',
            'text',
            [
                'name' => 'surname',
                'label' => __('Surname'),
                'title' => __('Surname'),
				
                'disabled' => $isElementDisabled
            ]
        );
        $user_roles = $this->get_user_roles(); 
        $fieldset->addField(
            'user_roles',
            'multiselect',
            [
                'name' => 'user_roles[]',
                'label' => __('User Roles'),
                'title' => __('User Roles'),
                
				
                'values' => $user_roles,
                //'value'  => array('Pending Payment'),
                'disabled' => $isElementDisabled
            ]
        );
        $fieldset->addField(
            'language',
            'select',
            [
                'label' => __('Language'),
                'title' => __('Language'),
                'name' => 'language',
				
                'options' => \Alisener\Productionprocess\Block\Adminhtml\Alisenerroles\Grid::getOptionArray9(),
                'disabled' => $isElementDisabled
            ]
        );

						

        $fieldset->addField(
            'status',
            'select',
            [
                'label' => __('Status'),
                'title' => __('Status'),
                'name' => 'status',
				
                'options' => \Alisener\Productionprocess\Block\Adminhtml\Alisenerroles\Grid::getOptionArray10(),
                'disabled' => $isElementDisabled
            ]
        );

						

        if (!$model->getId()) {
            $model->setData('is_active', $isElementDisabled ? '0' : '1');
        }

        $form->setValues($model->getData());
        $this->setForm($form);

        return parent::_prepareForm();
    }

    /**
     * Prepare label for tab
     *
     * @return \Magento\Framework\Phrase
     */
    public function getTabLabel()
    {
        return __('Item Information');
    }

    /**
     * Prepare title for tab
     *
     * @return \Magento\Framework\Phrase
     */
    public function getTabTitle()
    {
        return __('Item Information');
    }

    /**
     * {@inheritdoc}
     */
    public function canShowTab()
    {
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function isHidden()
    {
        return false;
    }

    /**
     * Check permission for passed action
     *
     * @param string $resourceId
     * @return bool
     */
    protected function _isAllowedAction($resourceId)
    {
        return $this->_authorization->isAllowed($resourceId);
    }

    public function getTargetOptionArray(){
    	return array(
    				'_self' => "Self",
					'_blank' => "New Page",
    				);
    }
}
