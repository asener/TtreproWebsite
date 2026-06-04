<?php
$specifiedDate = '2023-06-26'; // The specified date in YYYY-MM-DD format

// Create a DateTime object for the specified date
$date = new DateTime($specifiedDate);

// Subtract one day from the specified date
$date->sub(new DateInterval('P2D'));

// Get the date before the specified date
$beforeDate = $date->format('d-m-Y');

echo "The date before $specifiedDate is $beforeDate";


?>