<?php

namespace Infogratic\Production\Cron;

class Emailsend
{
	protected $logger;

	public function __construct(
		\Psr\Log\LoggerInterface $loggerInterface
	) {
		$this->logger = $loggerInterface;
	}

	public function execute() {

		//test command line
        //php bin/magento cron:run --group="infogratic_production_cron_group"
		//$this->logger->debug('Infogratic\Production\Cron\Emailsend');

	}
}