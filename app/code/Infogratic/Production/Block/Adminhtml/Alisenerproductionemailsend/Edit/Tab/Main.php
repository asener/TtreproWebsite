<?php

namespace Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Edit\Tab;

/**
 * Alisenerproductionemailsend edit form main tab
 */
class Main extends \Magento\Backend\Block\Widget\Form\Generic implements \Magento\Backend\Block\Widget\Tab\TabInterface
{
    protected $_wysiwygConfig;

    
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
     * @param \Magento\Cms\Model\Wysiwyg\Config $wysiwygConfig
     * @param \Magento\Store\Model\System\Store $systemStore
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Cms\Model\Wysiwyg\Config $wysiwygConfig,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Data\FormFactory $formFactory,
        \Magento\Store\Model\System\Store $systemStore,
        \Infogratic\Production\Model\Status $status,
        array $data = []
    ) {
    	$this->_wysiwygConfig = $wysiwygConfig;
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
        $model = $this->_coreRegistry->registry('alisenerproductionemailsend');

        $isElementDisabled = false;

        /** @var \Magento\Framework\Data\Form $form */
        $form = $this->_formFactory->create();

        $form->setHtmlIdPrefix('page_');

        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Item Information')]);

        if ($model->getId()) {
            $fieldset->addField('id', 'hidden', ['name' => 'id']);
        }

		

        $fieldset->addField(
            'type',
            'select',
            [
                'label' => __('Type'),
                'title' => __('Type'),
                'name' => 'type',
				
                'options' => \Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray24(),
                'disabled' => $isElementDisabled
            ]
        );

						

        $fieldset->addField(
            'storeid',
            'select',
            [
                'label' => __('Store ID'),
                'title' => __('Store ID'),
                'name' => 'storeid',
				
                'options' => \Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray25(),
                'disabled' => $isElementDisabled
            ]
        );

						
        /*$fieldset->addField(
            'message',
            'text',
            [
                'name' => 'message',
                'label' => __('Message'),
                'title' => __('Message'),
				
                'disabled' => $isElementDisabled
            ]
        );*/
					

        $dateFormat = $this->_localeDate->getDateFormat(
            \IntlDateFormatter::MEDIUM
        );
        $timeFormat = $this->_localeDate->getTimeFormat(
            \IntlDateFormatter::MEDIUM
        );

        $fieldset->addField(
            'tar',
            'date',
            [
                'name' => 'tar',
                'label' => __('Date'),
                'title' => __('Date'),
                    'date_format' => $dateFormat,
                    //'time_format' => $timeFormat,
				
                'disabled' => $isElementDisabled
            ]
        );


						
        /*$fieldset->addField(
            'stat',
            'text',
            [
                'name' => 'stat',
                'label' => __('Status'),
                'title' => __('Status'),
				
                'disabled' => $isElementDisabled
            ]
        );*/
					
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
            'mailbody',
            'editor',
            [
                'name' => 'mailbody',
                'label' => __('Mail Body'),
                'title' => __('Mail Body'),
                'rows' => '5',
                'cols' => '30',
                'wysiwyg' => true,
                'config' => $this->_wysiwygConfig->getConfig(),
                'required' => true
				
                //'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'subject',
            'text',
            [
                'name' => 'subject',
                'label' => __('Subject'),
                'title' => __('Subject'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'increment_id',
            'text',
            [
                'name' => 'increment_id',
                'label' => __('Increment ID'),
                'title' => __('Increment ID'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
       $field =  $fieldset->addField(
            'pdf_path',
            'text',
            [
                'name' => 'pdf_path',
                'label' => __('Pdf Path'),
                'title' => __('Pdf Path'),
				
                'disabled' => $isElementDisabled
            ]
        );

       $field->setAfterElementHtml('<script>
				//<![CDATA[
				 
				 var id = document.getElementById("page_pdf_path").value;
				 document.getElementById("page_pdf_path").style.display = "none";

				 var parent_element = document.getElementById("page_pdf_path").parentElement;
				 var parent_element_html = parent_element.innerHTML;
			

				 parent_element_html += "<a style=cursor:pointer  onclick=show_pdf()>Show Pdf File</a>";	

				 parent_element.innerHTML =  parent_element_html;
					
				 function show_pdf()
				 {
				 	var id = document.getElementById("page_pdf_path").value;

				 

				 	var width = screen.width - 100;
				 	var height = screen.height - 200;

				 	window.open(id,"_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=50,left=50,width=" + width + ",height=" + height);
				 	
				 }	
				 
				//]]>
				</script>');
					
       /* $fieldset->addField(
            'file_path',
            'text',
            [
                'name' => 'file_path',
                'label' => __('File Path'),
                'title' => __('File Path'),
				
                'disabled' => $isElementDisabled
            ]
        );*/
					

        $fieldset->addField(
            'success',
            'select',
            [
                'label' => __('Success'),
                'title' => __('Success'),
                'name' => 'success',
				
                'options' => \Infogratic\Production\Block\Adminhtml\Alisenerproductionemailsend\Grid::getOptionArray35(),
                'disabled' => $isElementDisabled
            ]
        );

						
        $fieldset->addField(
            'transactionid',
            'text',
            [
                'name' => 'transactionid',
                'label' => __('Transaction ID'),
                'title' => __('Transaction ID'),
				
                'disabled' => $isElementDisabled
            ]
        );
					
        $fieldset->addField(
            'messageid',
            'text',
            [
                'name' => 'messageid',
                'label' => __('Message ID'),
                'title' => __('Message ID'),
				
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
