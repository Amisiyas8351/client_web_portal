<?php
require_once('dbhelper.php');
session_start();

// if someone isn't logged in (notice the ! for NOT), don't allow them to see this page. Redirect them to the homepage
if (!isset($_SESSION['username'])) {
	header('Location: index.php');
}

// Checks if submit has been pushed
if(isset($_POST['submit'])) {

	// GET DETAILS FROM FORM
	$username = $_POST['username'];
	$password = $_POST['password'];
	// Using the default PHP hash function method to encrypt my password
	$hash = password_hash($password, PASSWORD_DEFAULT);


	// Before inserting into my DB, I need to check if the user already exists
	// First, I select one row from my DB, where the usernames match
	$checkQuery = "SELECT username FROM Admin WHERE username='{$username}'";
	$userExists = getOneRow($checkQuery);

	// If statment to check if the user exists
	if($userExists) {
		// If the user exists, I want to echo an error message.
		echo "<p>USER ALREADY EXISTS!</p>";
	} else {
		// Else, meaning the user does not exist, I use INSERT to add them into my DB
		// Inserts the username & encrypted password value into my DB
		$query = "INSERT INTO Admin (username, password) VALUES ('{$username}','{$hash}');";
		runQuery($query);

		// Boolean value saying that I have registered, this changes the output of the HTML page
		$registered = TRUE;
	}
}

?>

<!DOCTYPE html>
<html>
<head>
	<title>Directory | Directory</title>
	<link rel="icon" href="images/407_logo.png" sizes="any" type="image/svg+xml">
	<link rel="stylesheet" type="text/css" href="main.css">
</head>
<body>
	<!-- Since the navbar will likely be the same on all pages, we can put it in a separate file and load it into every page -->
	<!-- This way, if we add another page to the navbar, we only have to change it once -->
	<?php require_once('navbar.php') ?>

	<h1 id="welcome">Welcome to BMGT407!</h1>
	<img src="http://www.rhsmith.umd.edu/files/Images/Offices/MarComm/Logos/color-smithlogo.jpg">
	<h2>Register a new user:</h2>

	<?php 
	// Check if I have registered
	if(isset($registered) AND $registered) {
		echo "<h3>{$username} has been registered successfully.</h3>";
	} else {
		// else, displays the register form
	?>
	<form action="register_admin.php" method="POST">
		Username: <input type="text" name="username" required><br><br>
		Password: <input type="password" name="password" required><br><br>
		<button type="submit" name="submit">Submit</button>
	</form>
	<!-- Don't forget to close the curly brace in PHP -->
	<?php  } ?>
</body>
</html>
