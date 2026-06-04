<?php

namespace Infogratic\Production\Block\Adminhtml\Alisenerproductionmaterialproductprice\Edit\Tab;

/**
 * Alisenerproductionmaterialproductprice edit form main tab
 */
class Main extends \Magento\Backend\Block\Widget\Form\Generic implements \Magento\Backend\Block\Widget\Tab\TabInterface
{
    /**
     * @var \Magento\Store\Model\System\Store
     */
    protected $_systemStore;

    /**
     * @var \Infogratic\Production\Model\Status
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
        \Infogratic\Production\Model\Status $status,
        array $data = []
    ) {
        $this->_systemStore = $systemStore;
        $this->_status = $status;
        parent::__construct($context, $registry, $formFactory, $data);
    }

    /**
     * Prepare form
     *
     * @return $this
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    protected function _prepareForm()
    {
        /* @var $model \Infogratic\Production\Model\BlogPosts */
        $model = $this->_coreRegistry->registry('alisenerproductionmaterialproductprice');

        $isElementDisabled = false;

        /** @var \Magento\Framework\Data\Form $form */
        $form = $this->_formFactory->create();

        $form->setHtmlIdPrefix('page_');

        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Item Information')]);

        if ($model->getId()) {
            $fieldset->addField('id', 'hidden', ['name' => 'id']);
        }

		
        $fieldset->addField(
            'material_id',
            'text',
            [
                'name' => 'material_id',
                'label' => __('Material Name'),
                'title' => __('Material Name'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'atr_1',
            'text',
            [
                'name' => 'atr_1',
                'label' => __('Atr 1'),
                'title' => __('Atr 1'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'atr_10',
            'text',
            [
                'name' => 'atr_10',
                'label' => __('Atr 10'),
                'title' => __('Atr 10'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'atr_2',
            'text',
            [
                'name' => 'atr_2',
                'label' => __('Atr 2'),
                'title' => __('Atr 2'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'atr_3',
            'text',
            [
                'name' => 'atr_3',
                'label' => __('Atr 3'),
                'title' => __('Atr 3'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'atr_4',
            'text',
            [
                'name' => 'atr_4',
                'label' => __('Atr 4'),
                'title' => __('Atr 4'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'atr_5',
            'text',
            [
                'name' => 'atr_5',
                'label' => __('Atr 5'),
                'title' => __('Atr 5'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'day',
            'text',
            [
                'name' => 'day',
                'label' => __('Day'),
                'title' => __('Day'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'qty',
            'text',
            [
                'name' => 'qty',
                'label' => __('Qty'),
                'title' => __('Qty'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'price',
            'text',
            [
                'name' => 'price',
                'label' => __('Price'),
                'title' => __('Price'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'format2',
            'text',
            [
                'name' => 'format2',
                'label' => __('Format'),
                'title' => __('Format'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'type',
            'text',
            [
                'name' => 'type',
                'label' => __('Type'),
                'title' => __('Type'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'size',
            'text',
            [
                'name' => 'size',
                'label' => __('Size'),
                'title' => __('Size'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'customer_group',
            'text',
            [
                'name' => 'customer_group',
                'label' => __('Customer Group Name'),
                'title' => __('Customer Group Name'),
				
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
