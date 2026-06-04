<?php

namespace Alisener\Neworderattribute\Model;

use Magento\Checkout\Model\ConfigProviderInterface;

class CustomFeeConfigProvider implements ConfigProviderInterface
{

    protected $dataHelper;

    protected $checkoutSession;

    protected $logger;

    public function __construct(
        \Alisener\Neworderattribute\Helper\Data $dataHelper,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Psr\Log\LoggerInterface $logger

    )
    {
        $this->dataHelper = $dataHelper;
        $this->checkoutSession = $checkoutSession;
        $this->logger = $logger;
    }

    public function getConfig()
    {
        $customFeeConfig = [];
		
        $customFeeConfig['softwarepms_label'] = $this->dataHelper->getFeeLabelSoftwarepms();

        $customFeeConfig['hardwarepms_label'] = $this->dataHelper->getFeeLabelHardwarepms();

        $customFeeConfig['extrafee_label'] = $this->dataHelper->getFeeLabelExtrafee();

        return $customFeeConfig;
    }

}
