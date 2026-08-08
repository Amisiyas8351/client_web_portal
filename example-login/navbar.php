<!-- Since the navbar will likely be the same on all pages, we can put it in a separate file and load it into every page -->
<!-- This way, if we add another page, we only have to change this once -->
<ul class="navbar">
	<li> <a class="navbar-link" href="index.php"> Home </a> </li>

	<!-- Show the directory link if logged in -->
	<?php 
		if(isset($_SESSION['username'])) {
			echo '<li> <a class="navbar-link" href="directory.php"> Directory</a> </li>';
			echo '<li> <a class="navbar-link" href="register_admin.php"> Create New User</a> </li>';
			echo '<li> <a class="navbar-link" href="logout.php"> Logout </a> </li>';
		//else, meaning if I am not logged in
		} else {
			echo '<li> <a class="navbar-link" href="login.php"> Login </a> </li>';
		}
	?>
	
</ul>