<?php
	// NOTE: YOU MAY LOGIN WITH username "user1" or "user2" and password "password"
require_once('dbhelper.php');
session_start();

	// if someone isn't logged in (notice the ! for NOT), don't allow them to see this page. Redirect them to the homepage
if (!isset($_SESSION['username'])) {
	header('Location: index.php');
}

$query = "SELECT * FROM Students";

	// store all the records from the Student table in a variable, which we will use below to create a table
$records = getRows($query);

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

	<h2>Student Directory </h2>

	<!-- TABLE WITH VALUES FROM THE DATABASE -->
	<!-- What I'm trying to do here is create a table that allows you to view details for each student -->
	<div id="programmedTable">
		<table>
			<tr>
				<th>UID</th>
				<th>Name</th>
				<!-- Table Header for the "Details" Column -->
				<th>Details?</th>
				<!-- Table header for "Edit" Column -->
				<th>Edit?</th>
			</tr>
			<?php 

					// Classic foreach loop to loop through Students table and display info
			foreach($records as $record) {
				echo "<tr>";
				echo "<td>{$record['UID']}</td>";
				echo "<td>{$record['Name']}</td>";
			?>

			<!-- NOTE: I ENDED PHP HERE to make it easier to display my <form> for the details button -->
				<td>
					<form action="student_detail.php" method="GET">
						<button type="submit" name="UID" value="<?php echo $record['UID'];?>">Details</button>
					</form>
				</td>
			<!-- Literally the same code, except this goes to the edit page -->
				<td>
					<form action="edit_student.php" method="GET">
						<button type="submit" name="editUID" value="<?php echo $record['UID'];?>">Edit</button>
					</form>
				</td>


			<?php
			// CONTINUE PHP from the loop, close my row
				echo "</tr>";
			// End the loop
			}

			?>
		</table>

		<br>
		<h2>Another Student Directory -- Using Indirect GET Requests</h2>
		<table>
			<tr>
				<th>UID</th>
				<th>Name</th>
				<!-- Table Header for the "Details" Column -->
				<th>Details?</th>
				<!-- Table header for "Edit" Column -->
				<th>Edit?</th>
			</tr>
			<?php 

			foreach($records as $record) {
				echo "<tr>";
				echo "<td>{$record['UID']}</td>";
				echo "<td>{$record['Name']}</td>";
			?>
			<!-- THIS IS THE INDIRECT GET REQUEST -->
			<!-- Notice the URL string -->
				<td><a href="student_detail.php?UID=<?php echo $record['UID']; ?>">Details</a></td>
				<td><a href="edit_student.php?editUID=<?php echo $record['UID']; ?>">Edit</a></td>
			<?php 
				echo "</tr>";
			}
			?>

		</table>
	</div>
</body>
</html>
