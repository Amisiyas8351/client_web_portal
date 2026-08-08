<?php
// Implement the dbhelper
require_once("dbhelper.php");

// PHP Code to write the appropriate edit query & submit it to the DB
if(isset($_POST['edit'])) {
	// Getting the values from the form, note how I get UID from the value of the button
	$UIDToEdit = $_POST['edit'];
	$newName = $_POST['Name'];
	$newYear = $_POST['gradYear'];

	// Write the query
	$query = "UPDATE Students SET Name='{$newName}', Year='{$newYear}'  WHERE UID='{$UIDToEdit}'";

	// Run the query
	runQuery($query);
	// Redirects me to the directory page so I can see the changes
	header("Location: student_detail.php?UID={$UIDToEdit}");

} else {
	// Else, meaning that someone randomly typed this page
	header('Location: index.php');
}



?>