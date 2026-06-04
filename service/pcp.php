<?php

$response = file_get_contents("https://start.exactonline.nl//api/v1/2436090/crm/Accounts?%24filter=ID%20eq%20guid'31ee089f-6816-4226-988a-e5ccf4509a98'&%24select=Accountant%2CCreditLinePurchase%2CCreditLineSales");

var_dump($response);
