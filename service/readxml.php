<?php
    $xml_loc = $_SERVER['DOCUMENT_ROOT']."/app/etc/local.xml";
    $xmldata = simplexml_load_file($xml_loc);

    var_dump($xmldata->global->resources->default_setup->connection);
echo $xmldata->global->resources->default_setup->connection->host;

?>