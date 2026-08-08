<?php
	
require_once('dbhelper.php');
session_start();

// if someone isn't logged in (notice the ! for NOT), don't allow them to see this page. Redirect them to the homepage 
// ALSO NEED TO CHECK IF THE USER HAS ACTUALLY PRESSED A BUTTON
if (!isset($_SESSION['username']) OR !isset($_GET['editUID'])) {
	header('Location: index.php');
} 

$UIDtoEdit = $_GET['editUID'];
$query = "SELECT * FROM Students WHERE UID='{$UIDtoEdit}'";

	// store all the records from the Student table in a variable, which we will use below to create a table
$student = getOneRow($query);

?>

<!DOCTYPE html>
<html>
<head>
	<title>Edit Student - <?php echo $student['Name']; ?></title>
	<link rel="icon" href="images/407_logo.png" sizes="any" type="image/svg+xml">
	<link rel="stylesheet" type="text/css" href="main.css">
</head>
<body>
	<!-- Since the navbar will likely be the same on all pages, we can put it in a separate file and load it into every page -->
	<!-- This way, if we add another page to the navbar, we only have to change it once -->
	<?php require_once('navbar.php') ?>

<?php 
	// First, we need to check if the UID is valid
	if($student) {
?>

	<h1>Editing Student - <?php echo $student['Name']; ?> </h2>


	<!-- Here I have my form tag, while I've used GET to create this page -->
	<!-- I need to now use POST to submit any edited information -->
	<form action="processEditStudent.php" method="POST">
		<!-- NOTICE: -->
		<!-- The value has the PHP I received from my SELECT query -->
		Name: <input type="text" name="Name" value="<?php echo $student['Name']; ?>">
		Year: <input type="number" max="9999" name="gradYear" value="<?php echo $student['Year']; ?>">
		<button name="edit" type="submit" value="<?php echo $UIDtoEdit; ?>">Submit Changes</button>
	</form>

<?php 
	} else {
		// else, meaning the UID is invalid
		echo "<p>Error. Please try again.</p>";
	}
	
?>

</body>
</html>