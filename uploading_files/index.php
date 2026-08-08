<?php 

// Implementing the needed files
require_once('dbhelper.php');
require_once('filehelper.php');

// Check to see if submit button has been pushed:
if (isset($_POST['submit'])) {

	// First, get the description- easy, use POST
	$description = $_POST['description'];

	// Now, we use $_FILES to get the actual file that was uploaded
	// Same as POST, we reference this through the HTML name
	$pdf = $_FILES['pdf'];
	$image = $_FILES['image'];

	// We don't want to store the files themselves in the DB
	// We only want the URLs. This is why we use the functions in filehelper.php
	// Filehelper.php has one function to use- uploadFile()
	// uploadFile() takes in three parameters: the file itself, target folder, and new filename (if desired)
	// uploadFile() will then return the URL for you to INSERT into your DB

	// For both the PDF and image, I need to specify the file, then the directory (which is myFiles)
	$pdfURL = uploadFile($pdf, 'myfiles');
	$imgURL = uploadFile($image, 'myfiles');

	// Then insert this data into the Uploads table in my DB
	runQuery("INSERT INTO Uploads (Description, PDF_URL, Image_URL) VALUES ('{$description}', '{$pdfURL}', '{$imgURL}')");

	// Creates a success message that shows up at the bottom of the form
	$success = TRUE;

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

	<title>File Upload Input</title>

	<style>
		input {
			margin-bottom: 10px;
		}
	</style>
</head>
<body>
	<?php require_once('navbar.php'); ?>
	<div class="container">
		<div class="row">
			<div class="col">
				<h1>File Upload Demo</h1>
				<p>This demo will show you how to upload and display both images & PDFs.</p>
			</div>
		</div>
		<div class="row">
			<div class="col">
				<!-- Form with action as the same page, method POST -->
				<!-- NOTE: For file upload you need the enctype attribute as shown below -->
				<form action="index.php" method="POST" enctype="multipart/form-data">

					<!-- Creating my inputs -->
					Description: <input type="text" name="description" required><br>

					<!-- Use input type="file" for file uploads -->
					Upload a PDF here: <input type="file" name="pdf" required><br>
					Upload an image here: <input type="file" name="image" required><br>

					<!-- Submit button -->
					<input type="submit" name="submit" value="Submit">
				</form>
				<?php 
					// If file upload was successful, tells user
					if(isset($success) AND $success) {
						echo "<p>Files uploaded successfully";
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