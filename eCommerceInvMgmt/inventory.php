<?php 

//CART DEMO CODE FOR BMGT407
//CREATED BY CYRUS SAADAT, SPRING 2018

session_start();
require_once('dbhelper.php');

// NOTE: Normally we'd need to login & check to make sure an admin is viewing this page, which I did not do

// Get everything in products
$products = getRows("SELECT * FROM Products");


?>

<!DOCTYPE html>
<html>
<head>
	<title>Inventory</title>

	<style>
	/* Adding styles for the table & images I am using */
	table, th, td {
		border: solid black 1px;
	}
	table {
		border-collapse: collapse;
	}
	th, td {
		padding: 5px;
		text-align: left;
		vertical-align: middle;
	}
	img {
		max-width: 100px;
	}
	</style>
</head>
<body>
	<!-- You may not be using a table, I am just for the sake of this example -->
	<!-- Incorporate the PHP code within your own HTML, using what we've learned in class & in examples -->
	<h1>Inventory Page</h1>
	<table>
		<tr>
			<th>Name</th>
			<th>Price</th>
			<th>Quantity in Stock</th>
		</tr>
		<?php 
			// "Looping through my products", while echoing out HTML code
			foreach ($products as $product) {
				echo '<tr>';
				// NOW I am dynamically printing out info from my products out onto the HTML
				echo "<td>".$product['Name']."</td>";
				echo "<td>$".$product['Price']."</td>";
				echo "<td>".$product['QuantityInStock']."</td>";
				echo '</tr>';
			}

		?>
	</table>



</body>
</html>