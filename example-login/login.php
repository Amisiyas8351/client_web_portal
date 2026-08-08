<?php
	// NOTE: YOU MAY LOGIN WITH username "user1" or "user2" and password "password"

	require_once('dbhelper.php');
	// start a session, so that we can use the $_SESSION array to store information across pages about a logged in user
	session_start();

	//if already logged in, redirect to homepage
	if(isset($_SESSION['username'])) {
		header('Location: index.php');
	}

	 // check if the form was submitted by checking to see if PHP automatically set the $_POST variable
	 // if the form was submitted, we want to run the code to verify their login.
	 // if not, none of the code inside this block runs --> we skip it and don't do anything
	if (isset($_POST['submit'])) {

		$usernameFromForm = $_POST['username'];
		$passwordFromForm = $_POST['password'];

		// construct your query--> note that this does not actually do anything! We need to run the query below.
		$query = "SELECT username, password FROM Admin WHERE username = '{$usernameFromForm}'";

		// runs the query and returns the one record. We know there should only be one person with a given username
		$record = getOneRow($query);

		// Checks if the username from the form & hashed password matches what is in the DB
		// password_verify is the default php function for checking if a password matches its hash
		if ($record['username'] == $usernameFromForm AND password_verify($passwordFromForm, $record['password'])) {
			// they are authenticated --> store the session variable to log them in
			$_SESSION['username'] = $usernameFromForm;

			// redirect them to the homepage
			header('Location: index.php');
		} else {
			// display invalid error message
			$errorMessage = "Invalid username or password.";
		}

	}

?>

<!DOCTYPE html>
<html>
	<head>
		<title>Login | Directory</title>
		<link rel="icon" href="images/407_logo.png" sizes="any" type="image/svg+xml">
		<link rel="stylesheet" type="text/css" href="main.css">
	</head>
	<body>
		<!-- Since the navbar will likely be the same on all pages, we can put it in a separate file and load it into every page -->
		<!-- This way, if we add another page to the navbar, we only have to change it once -->
		<?php require_once('navbar.php') ?>

		<h1 id="welcome">Welcome to BMGT407!</h1>
		<img src="http://www.rhsmith.umd.edu/files/Images/Offices/MarComm/Logos/color-smithlogo.jpg" style="width: 500px;">

		<h2>Please Login Below: </h2>
		<p>Default username is user1, password is password</p>

		<form action="login.php" method="POST">
			<fieldset>
				<?php
					// if there is an errorMessage (from above), display it
					if (isset($errorMessage)){
						echo "<p>".$errorMessage."</p>";
					}
				?>
				<div>
					<input type="text" placeholder="Enter your username" name="username" required>
					<br>
					<input type="password" name="password" placeholder="Enter your password" required>
					<br><br>
				</div>
				<div>
					<button type="submit" name="submit">Login</button>
				</div>
			</fieldset>
		</form>
	</body>
</html>
