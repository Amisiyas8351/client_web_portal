<!doctype html>
<html lang="en">
<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

	<!-- My CSS -->
	<link rel="stylesheet" type="text/css" href="style2.css">

	<title>Welcome to BMGT407!</title>
</head>
<body>
	<?php require_once('navbar.php'); ?>

	<br>

	<div class="container">

		<div class="row" align="center">
			<div class="col">
				<img class="header-img" src="https://cdn0.iconfinder.com/data/icons/HTML5/512/HTML_Logo.png">
			</div>
			<div class="col">
				<img class="header-img" src="https://fuzati.com/wp-content/uploads/2016/12/CSS-Logo.png">
			</div>
			<div class="col">
				<img class="header-img" src="https://seeklogo.com/images/E/ElePHPant_-_Mascot_PHP-logo-4C78D1AC4E-seeklogo.com.jpg">
			</div>
		</div>

		<br>

		<!-- This table will be pulled from our Groups table in the DB -->
		<!-- #1: Tables by scratch -->

		<div class="row" align="center">
			<div class="col">
				<table class="myTable">
					<tr>
						<th>Group No.</th>
						<th>Client</th>
						<th>URL</th>
						<th>Status on Project</th>
					</tr>
					<tr>
						<td>22</td>
						<td>BWFA</td>
						<td>bmgt407.rhsmith.umd.edu</td>
						<td>Finished Website Layout Plan</td>
					</tr>
					<tr>
						<td>25</td>
						<td>MW</td>
						<td>bmgt407.rhsmith.umd.edu</td>
						<td>What time does class meet again?</td>
					</tr>
				</table>

			</div>
		</div>

		<br>
		<!-- #2: Using Bootstrap -->
		<table class="table">
			<thead>
				<tr>
					<th scope="col">Group No.</th>
					<th scope="col">Client</th>
					<th scope="col">URL</th>
					<th scope="col">Status of Benchmark 1</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>22</td>
					<td>BWFA</td>
					<td>bmgt407.rhsmith.umd.edu</td>
					<td>Finished Website Layout Plan</td>
				</tr>
				<tr>
					<td>25</td>
					<td>MW</td>
					<td>bmgt407.rhsmith.umd.edu</td>
					<td>What time does class meet again?</td>
				</tr>
			</tbody>
		</table>


	</div>

	<!-- Optional JavaScript -->
	<!-- jQuery first, then Popper.js, then Bootstrap JS -->
	<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
</body>
</html>