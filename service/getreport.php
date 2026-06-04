<!DOCTYPE html>
<html lang="en">
<head>
  <title>Report</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container">

<?php
require_once('../app/Mage.php'); //Path to Magento
umask(0);
Mage::app();

$resource = Mage::getSingleton('core/resource');
$readConnection = $resource->getConnection('core_read');
$writeConnection = $resource->getConnection('core_write');

$customer_id = 1734;
$date = "2021-06-01";

$srg = "select increment_id,entity_id, base_grand_total,created_at from sales_flat_order where customer_id = ".$customer_id." and created_at >= '".$date."' and state <> 'canceled' order by created_at asc";

$result = $readConnection->fetchAll($srg);
if (count($result) > 0)
{
	$grand_total = 0;
	echo "<table class='table'>
			<thead>";
	echo 		"<tr>
					<th>Order ID</th>
					<th>Date</th>
					<th>Product Name</th>
					<th>Width</th>
					<th>Height</th>
					<th>Price</th>
					<th>Qty</th>
					<th>PD</th>
					<th>Subtotal</th>
				</tr>
			</thead>
			<tbody>";

	foreach ($result as $res) 
	{
		$increment_id 		= $res["increment_id"];
		$entity_id    		= $res["entity_id"];
		$base_grand_total 	= $res["base_grand_total"];	
		$created_at 		= $res["created_at"];	


		$item_srg = "select * from sales_flat_order_item where order_id = ".$entity_id;
		$itemm = $readConnection->fetchAll($item_srg);
		

		foreach ($itemm as $item){

					$product_options =  $item["product_options"];
					$product_options_array = unserialize($product_options);

					$width = "";
					$height = "";
					$pd = "";
					if (array_key_exists("options",$product_options_array))
					  {
					  	$product_options_array_options = $product_options_array["options"];
					  	$width = get_width($product_options_array_options);
					  	$height = get_height($product_options_array_options);
					  	$pd = get_day($product_options_array_options);
					  	if ($width == '')
					  	{
					  		$width = get_formaat($product_options_array_options);
					  	}
					  	
					  }


					
				

					$product_name    = $item["name"];
					$qty 		     = (int)$item["qty_shipped"];
					$row_total 		 = (float)$item["row_total"];
					$grand_total += $row_total;
					$product_price 	= 	$row_total / $qty;

					

					echo "<tr>
									<td>".$increment_id."</td><td>".$created_at."</td><td>".$product_name."</td><td>".$width."</td><td>".$height."</td><td>".$product_price."</td><td>".$qty."</td><td>".$pd."</td><td>".$row_total ."</td></tr>";
		
}
	}
	echo "<tr><td colspan='8'>Grand Total</td><td>".$grand_total."</td></tr>";

	echo "</tbody></table>";


}

	function get_width($array)
	{
		$str = "";
		foreach ($array as $arr)
		{
			$label = $arr["label"];
			if ($label == 'Breedte')
			{
				$str  = $arr["value"];
			}

		}	
		return $str;
	}
	function get_height($array)
	{
		$str = "";
		foreach ($array as $arr)
		{
			$label = $arr["label"];
			if ($label == 'Hoogte')
			{
				$str  = $arr["value"];
			}

		}	
		return $str;
	}
	function get_formaat($array)
	{
		$str = "";
		foreach ($array as $arr)
		{
			$label = $arr["label"];
			if ($label == 'Formaat')
			{
				$str  = $arr["value"];
			}

		}	
		return $str;
	}
		function get_day($array)
	{
		$str = "";
		foreach ($array as $arr)
		{
			$label = $arr["label"];
			if ($label == 'Productiedagen')
			{
				$str  = $arr["value"];
			}

		}	
		return $str;
	}


?>

</div>

</body>
</html>
