<?php 

session_start();

/**
	The cart needs to do two things
	(1) Get the item info
	(2) Put the item in this "cart" type thing


	What is a cart (in PHP terms)? 
	A cart is basically a temporary database that stores info about products... It uses session variables
	
	How will we represent this cart? 
	Slightly complicated, it's essentially a "3D" array... don't cry, it'll be okay
	THINK Excel... pivot tables
	A cart is made up of two "things"--> an "item" object & a quantity number
	Inside the item object, you may have the properties of the item (ex. name, price, etc.)
	Thus, we have 3 dimensions: (1) the cart itself, (2) the "item" and the "quantity", and (3) the various properties of the item.
*/

// First we need to check if the cart object exists, if not we need to create it first
if (!isset($_SESSION['cart'])) {
	$_SESSION['cart'] = array();
}

// Now, we can assume that the cart exists

// First, I'm checking if the button to add to cart has actually been pushed
if (isset($_POST['item'])) {
	// Let's first get the quantity.. easy, just use POST
	$quantity = $_POST['quantity'];

	// Next, let's get the item... It's in a session variable with the SAME NAME as the BUTTON VALUE
	// Pay attention to products_demo.php if you're confused
	// All this does is get the session variable that we created before
	$item = $_SESSION[$_POST['item']]; // kinda trippy, huh? 

	// Now, I'm creating this "second dimension" to add to the cart -- the item and the quantity as one element
	$thingToAdd = array($item, $quantity);

	// Now, we add this "thing" into the cart

	// Before adding, we check if the item already exists-- by looping through the cart
	// If it does, we just increment the quantity
	// If not, then we add it in
	$i = 0;
	foreach ($_SESSION['cart'] as $thingInsideCart) {
		if ($thingInsideCart[0]['Name'] === $_POST['item']) {
			$indexOfExisting = $i;
		}
		$i++;
	}

	// If the index exists
	if(isset($indexOfExisting)) {
		// Increment quantity by the new quantity added
		$_SESSION['cart'][$indexOfExisting][1] += $quantity;
	} else {
		// Add the new item into the cart
		array_push($_SESSION['cart'], $thingToAdd);
	}
	
}

// Checks if the remove button has been pressed
// Removing an item is kinda complicated...
if (isset($_POST['remove'])) {
	// First we need to find the "index" of the item we need to remove
	// We do this by looping until we find it

	// This is some intense stuff, I can explain how this works more in office hours
	// But basically I'm searching for the index by checking when I find the item in the cart, while looping through it
	$i = 0;
	foreach ($_SESSION['cart'] as $thingInsideCart) {
		if ($thingInsideCart[0]['Name'] === $_POST['remove']) {
			$indexToRemove = $i;
		}
		$i++;
	}

	// Once we've found the "index" of what we need to remove, we just remove it, only if it exists
	if(isset($indexToRemove)) {
		array_splice($_SESSION['cart'], $indexToRemove, 1);		
	}
}

// Need to initialize $_SESSION['totalPrice'] to properly calculate this value
$_SESSION['totalPrice'] = 0;

?>

<!-- Wow, took me a long time to get to the html... -->
<!DOCTYPE html>
<html>
<head>
	<title>Cart</title>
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
	<p><a href="index.php">Back to products</a></p>
	<?php 
		// I want to make sure that the cart has been created AND is not empty
		if (isset($_SESSION['cart']) AND !empty($_SESSION['cart'])) {
	?>
	
	<table>
		<tr>
			<th>Item Name</th>
			<th>Image</th>
			<th>Quantity</th>
			<th>Total Price</th>
			<th>Remove item?</th>
		</tr>
		<?php 
			// Yes... another loop
			// This displays all the items that I've added to the cart
		foreach ($_SESSION['cart'] as $thingInCart) {
			echo '<tr>';
			// Remember, thingInCart is the 2nd dimension
			// It's a 2D array, with index 0 being the item, index 1 being the quantity

			echo '<td>'.$thingInCart[0]['Name'].'</td>';

			// PAY ATTENTION TO THE QUOTES HERE
			echo "<td><img src='".$thingInCart[0]['Image']."'></td>";

			// This is the quantity
			echo '<td>'.$thingInCart[1].'</td>';

			// Remember, we want the TOTAL price (i.e. price * quantity, so that's what we'll do)
			// We'll also store this in a variable called $totalPrice
			$_SESSION['totalPrice'] += $thingInCart[0]['Price']*$thingInCart[1];
			echo '<td>$'.$thingInCart[0]['Price']*$thingInCart[1].'</td>';
		?> 
			<!-- Still in this PHP loop, now we want to be able to remove the items from the cart -->
			<td>
				<form action="cart_demo.php" method="POST">
					<button name="remove" value="<?php echo $thingInCart[0]['Name']; ?>" type="submit">Remove From Cart</button>
				</form>
			</td>

		<?php
			echo '</tr>';
		}
			

		?>
	</table>
	<br>
	<p>The total price is: $<?php echo $_SESSION['totalPrice']; ?></p>

	<!-- Create a form with submit button to process the order in our DB-->
	<form action="processOrder.php" method="POST">
		Enter Your Name: <input type="text" name="custName" required><br>
		Enter Your Address: <input type="text" name="address" required><br>
		Enter Your Email: <input type="email" name="email" required><br><br>

		<button name="submit" type="submit">Submit Order & Pay Now</button>
	</form>

	<?php
	// If the cart is empty, display this
		} else {
			echo "<p>The cart is empty. </p>";
		}
	?>
	
</body>
</html>