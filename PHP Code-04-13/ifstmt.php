<?php 

// Assume this pw was taken from a form
$pw = "1231";

if($pw == "9999") {
	echo "You are logged in as a manager";
} else if ($pw == "1231") {
	echo "You are logged in as an employee";
} else {
	echo "Invalid PW";
}

?>