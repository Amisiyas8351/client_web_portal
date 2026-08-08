<?php
	// For some reason, this always needs to be before any HTML at the top of the page
	session_start();
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Home | Directory</title>
		<link rel="icon" href="images/407_logo.png" sizes="any" type="image/svg+xml">
		<link rel="stylesheet" type="text/css" href="main.css">
	</head>
	<body>
		<!-- Since the navbar will likely be the same on all pages, we can put it in a separate file and load it into every page -->
		<!-- This way, if we add another page to the navbar, we only have to change it once -->
		<?php require_once('navbar.php') ?>

		<h3>
			<?php
				// if someone is logged in, display it. If not it won't display anything
				if (isset($_SESSION['username'])) {
					echo "<p>user <em>{$_SESSION['username']}</em> is logged in</p>";
				}
			?>
		</h3>

		<h1 id="welcome">Welcome to BMGT407!</h1>
		<!-- USE CLEAR BOTH TO CANCEL THE EFFECTS OF FLOATING IN THE COLUMNS ABOVE -->
		<h2 style="text-decoration:underline;color:black;clear:both">Course Overview</h2>

		<p>
			BMGT 407 is the "capstone" course of the Information Systems (IS) major.
			The goal of the course is to provide the students with opportunity to apply the knowledge and skills that they have acquired in other IS courses through developing IS solutions to solve real-world business problems.
			Each team of students will be expected to work as business consultants with real business clients, going through a complete IS development process, from identifying a client, defining a business problem/opportunity, through actually implementation a working prototype.
			That overarching objective of the course is to provide the students with the insights into the complexity of modern information systems and the challenges of real-world solution implementation.
		</p>

		<img src="images/school.jpg">

		<p> View a complete roster of 407 students on the directory page. </p>
		<p> Please <a href="login.php">login</a> to see additional contact info. </p>

		<p>Created By: Andrew Goldberg, Modified By: Cyrus Saadat</p>
	</body>
</html>
