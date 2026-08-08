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

			// NEED ANOTHER SESSION VARIABLE - stores the type of user that is logged in
			$_SESSION['accessLevel'] = 2;

			// redirect them to the homepage
			header('Location: index.php');
		} else {
			// display invalid error message
			$errorMessage = "Invalid username or password.";
		}

	}

?>

<!doctype html>
<html lang="en">
<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

	<title>Login Page</title>
</head>
<body>

	<?php require_once('navbar.php'); ?>

	<div class="container">
		<div class="row">
			<div class="col">
				<h1>Admin Login</h1>
				<br>
				<form action="login_admin.php" method="POST">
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
			</form>
		</div>
	</div>
</div>


<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
</body>
</html>