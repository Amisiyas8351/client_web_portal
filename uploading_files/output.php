<?php 

require_once('dbhelper.php');
$uploads = getRows("SELECT * FROM Uploads");

?>

<!doctype html>
<html lang="en">
<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

	<title>File Upload Output</title>

	<style>
		table, tr, th, td {
			border: 1px solid black;
		}
		th, td {
			padding: 10px;
		}
		img {
			max-width: 100%;
			width: 300px;
		}
	</style>
</head>
<body>
	<?php require_once('navbar.php'); ?>
	<div class="container">
		<div class="row">
			<div class="col">
				<h1>File Upload Output</h1>
				<p>See below how to output both images and PDF files.</p>
			</div>
		</div>
		<div class="row">
			<div class="col">
				<?php 
				// Check if there are uploads in the DB
				if($uploads) { 

				?>

				<table>
					<tr>
						<th>Description</th>
						<th>PDF Link</th>
						<th>Image</th>
					</tr>
					<?php 
					// Begin loop through uploads
					foreach($uploads as $upload) {
						echo "<tr>";
						echo "<td>" . $upload['Description'] . "</td>";
						// Watch the quotes for these:
						echo "<td><a href='" . $upload['PDF_URL'] . "'>View PDF</a></td>";
						echo "<td><img src='" . $upload['Image_URL'] . "'></td>";

						echo "</tr>";
					}

					?>



				</table>

				<?php 
				// Else, if there are no uploads found:
				} else {
					echo "<p>No uploads found.</p>";
				}
				?>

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