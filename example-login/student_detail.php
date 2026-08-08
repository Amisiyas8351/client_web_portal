<?php
	
require_once('dbhelper.php');
session_start();

// if someone isn't logged in (notice the ! for NOT), don't allow them to see this page. Redirect them to the homepage 
// ALSO NEED TO CHECK IF THE USER HAS ACTUALLY PRESSED A BUTTON
if (!isset($_SESSION['username']) OR !isset($_GET['UID'])) {
	header('Location: index.php');
} 

$UIDForDetails = $_GET['UID'];
$query = "SELECT * FROM Students WHERE UID='{$UIDForDetails}'";

	// store all the records from the Student table in a variable, which we will use below to create a table
$student = getOneRow($query);

?>

<!DOCTYPE html>
<html>
<head>
	<title>Student Details - <?php echo $student['Name']; ?></title>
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

	<h2>Details for <?php echo $student['Name']; ?></h2>
	<p>UID: <?php echo $student['UID']; ?></p>
	<p>Password: <?php echo $student['Password']; ?></p>
	<p>Graduation Year: <?php echo $student['Year']; ?></p>
<?php 
	} else {
		// else, meaning the UID is invalid
		echo "<p>Error. Try again.</p>";
	}

?>
</body>
</html>
