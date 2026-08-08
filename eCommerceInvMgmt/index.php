<?php 

//CART DEMO CODE FOR BMGT407
//CREATED BY CYRUS SAADAT, SPRING 2018

session_start();
require_once('dbhelper.php');

// This is how one would create session variables for all your products from your DB

// First, we need to grab all the items into a 2D array using getRows()
$products = getRows("SELECT * FROM Products");

// Creating an array to hold my items
$_SESSION['items'] = array();
foreach ($products as $product) {
	// A little weird, but this is the easiest way to create session variables for all of your products
	// Note that I created these based on the product name, because that is the primary key
	$_SESSION[$product['Name']] = $product;
	// This next line adds the newly created session variable into the array of items
	array_push($_SESSION['items'], $_SESSION[$product['Name']]);
}

?>

<!DOCTYPE html>
<html>
<head>
	<title>Products</title>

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
	<h1>Here is a list of products: </h1>
	<p><a href="cart_demo.php">View the Cart</a></p>
	<p><a href="inventory.php" target="_blank">View the Inventory</a></p>
	<table>
		<tr>
			<th>Product Name</th>
			<th>Image</th>
			<th>Price</th>
			<th>Add to Cart?</th>
		</tr>
		<?php 
			// "Looping through my products", while echoing out HTML code
			foreach ($_SESSION['items'] as $item) {
				echo '<tr>';
				// NOW I am dynamically printing out info from my products out onto the HTML
				echo "<td>".$item['Name']."</td>";

				// PAY ATTENTION TO THE QUOTES HERE
				echo "<td><img src='".$item['Image']."'></td>";
				echo "<td>$".$item['Price']."</td>";
			?> 
				<!-- Now I've got to create the add to cart button -->
				<!-- This uses the "form" html tag, with a POST request (since I'm "pushing" info to a cart) -->
				<!-- REMEMBER: I'm still in the loop, PHP can be broken up like this -->
				<td>
					<form action="cart_demo.php" method="POST">
						<!-- Make sure this one is required -->
						<input type="number" name="quantity" placeholder="Enter quantity here" required>
						<!-- NOTICE: How I'm placing the value to be placed as the name in the button -->
						<button name="item" value="<?php echo $item['Name']; ?>" type="submit">Add to Cart</button>
					</form>
				</td>
			<?php
				// Making sure I don't forget to close my row & end the loop
				echo '</tr>';
			}

		?>
	</table>



</body>
</html>