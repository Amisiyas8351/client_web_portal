<?php 
require_once('dbhelper.php');

// If no POST request is made, kick them out
if(empty($_POST) OR !isset($_POST['submit'])) {
	header('Location: index.php');
} else {


session_start();
// This will be a processing page solely for entering in customer info
// along with order info and decreasing from the inventory

// Couple things need to happen here
// (1) Create the customer in our DB (if they are not already logged in)
// (2) Create the order, which includes the orderID, customerID, and totalPrice
// (3) Add the items to our joining table, ProductsInOrder
// (4) Decrease the inventory by the quantity ordered
// (5) Clear the cart & redirect to PayPal

// Step (1)
// First check if customer exists, if they do, grab their ID
$name = $_POST['custName'];
$address = $_POST['address'];
$email = $_POST['email'];

$custID = getOneRow("SELECT CustomerID FROM Customer WHERE Name='{$name}' AND Email='{$email}'")['CustomerID'];

// If not, create the customer
if(!$custID) {
	$query = "INSERT INTO Customer (Name, Address, Email) VALUES ('{$name}', '{$address}', '{$email}')";
	runQuery($query);
	$custID = getOneRow("SELECT CustomerID FROM Customer WHERE Name='{$name}' AND Email='{$email}'")['CustomerID'];
}

// Step (2)
// We need to insert into the orders table and grab the orderID of what was just inserted
// We have a session variable for total price
$totalPrice = $_SESSION['totalPrice'];
// This is the PHP date function for the current date
$date = date("Y-m-d");

runQuery("INSERT INTO Orders (CustomerID, TotalPrice, DateOrdered) VALUES ('{$custID}', '{$totalPrice}', '$date')");
// We need to make the assumption that one customer will only make one order that has the same price on the same date... sometimes it be like that
$orderID = getOneRow("SELECT OrderID FROM Orders WHERE CustomerID='{$custID}' AND DateOrdered='{$date}' AND TotalPrice='{$totalPrice}'")['OrderID'];

// Step (3): Adding the products that were ordered to ProductsInOrder
// We will do this by looping through the cart, adding the product name & quantity into the ProductsInOrder table, foreach item that was ordered
foreach ($_SESSION['cart'] as $thingInCart) {
	$productName = $thingInCart[0]['Name'];
	$quantity = $thingInCart[1];
	runQuery("INSERT INTO ProductsInOrder (OrderID, ProductName, Quantity) VALUES ('{$orderID}','{$productName}', '{$quantity}')");
}

// Step (4): The "inventory management", decreasing the inventory by what was ordered
foreach ($_SESSION['cart'] as $thingInCart) {
	$productName = $thingInCart[0]['Name'];
	$quantity = $thingInCart[1];
	runQuery("UPDATE Products SET QuantityInStock=QuantityInStock-{$quantity} WHERE Name='{$productName}'");
}

// Step (5): CLear cart & redirect to paypal
// To clear cart: 
$_SESSION['cart'] = null;
// redirect
header('Location: https://paypal.me/BMGT407/'.$_SESSION['totalPrice']);


}

?>