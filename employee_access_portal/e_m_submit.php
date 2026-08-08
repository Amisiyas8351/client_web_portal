<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['employee_email'])) {
    header('Location: e_login.php');
    exit();
}
require_once('../uploading_files/filehelper.php');

$email      = addslashes($_SESSION['employee_email']);
$employee   = getOneRow("SELECT * FROM Employees WHERE employee_email = '$email'");
$employeeID = $employee['employeeID'];


if (isset($_POST['submit'])) {
    $service_id  = $_POST['service_id'];
    $client_id   = $_POST['client_id'];
    $description = addslashes($_POST['description']);

    $pdf   = $_FILES['pdf'];

    // Check file size before uploading
    $maxFileSize = 10 * 1024 * 1024; // 10 MB
    if (!empty($_FILES['pdf']['name'])) {
        if ($_FILES['pdf']['size'] > $maxFileSize) {
            echo "<script>
                    alert('File is too large. Maximum file size is 10 MB.');
                    window.history.back();
                  </script>";
            exit();
        }
    }
   

    $pdfURL  = uploadFile($pdf, '../ManagerSubmissions');


    runQuery("INSERT INTO ReportsForManagerReview (ServiceRequestID, EmployeeNotes, PDF_URL)
              VALUES ('{$service_id}', '{$description}', '{$pdfURL}')");

    header("Location: https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_pending_m_submissions.php");
        exit();
        }

// JOIN 
$serviceRequests = getRows("
    SELECT sr.ServiceRequestID, sr.ClientID, c.FirstName, c.LastName
    FROM ServiceRequests sr
    JOIN Clients c ON sr.ClientID = c.ClientID
    WHERE sr.EmployeeID = '{$employeeID}'
    AND ActionRequiredID != 5 
");

// Get Service ID to Autofill from Dashboard 

$service_id = isset($_GET['service_id']) ? $_GET['service_id'] : '';



?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Submit Report to Manager</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="page17.css">
        <link rel="stylesheet" href="manager_employee_header.css">
        <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100..900&display=swap" rel="stylesheet">

    </head>
    <body>

        <!-- Navbar -->
        <?php include('../employee_navbar.php'); ?>

        <!-- Hero -->
        <div class="image">
            <h1 class="welcome-title">Submit Report to Manager</h1>
            <p class="welcome-message">
                Here you can submit reports for review from a manager.
            </p>
        </div>


        <div class="section">
            <div class="form-container">
                <form action="e_m_submit.php" method="POST" enctype="multipart/form-data" class="payment-form">

                    <!-- Service Request Dropdown -->
                    <div class="form-group">
                        <label for="service-id" class="form-label">Service Request ID*</label>
                        <select id="service-id" name="service_id" class="form-select" required onchange="autofillClient(this)">
                            <option value="">Select Service Request ID</option>
                            <?php foreach ($serviceRequests as $row): ?>
                                <option value="<?= $row['ServiceRequestID'] ?>"
                                        data-client="<?= $row['ClientID'] ?>"
                                        data-clientname="<?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?>">
                                    <?= $row['ServiceRequestID'] ?> — <?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>               <!-- FIX 3: </select> moved to AFTER the loop -->
                    </div>

                    <!-- Client ID — auto-filled by JS -->
                    <div class="form-group">
                        <label class="form-label">Client ID</label>
                        <input type="text" id="client-id-display" class="form-input" placeholder="ClientID" readonly>
                        <input type="hidden" id="client-id" name="client_id">
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="form-label">Notes*</label>
                        <textarea name="description" class="notes-input" required></textarea>
                    </div>

                    <!-- File Uploads -->
                    <div class="form-group">
                        <label class="form-label">Upload a PDF*</label>
                        <input type="file" name="pdf" accept=".pdf" class="form-control-file">
                    </div>

                    <div class="submit-row">
                        <input type="submit" name="submit" value="Submit" class="form-btn">
                    </div>

                </form>


            </div>
        </div>

        <div class="button-group-single">
            <button class="custom-btn" onclick="window.location.href='https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_dashboard.php'">
                Employee Dashboard
            </button>
        </div>

        <!-- Footer -->
        <?php include('../footer.php'); ?>

        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>

        <script>
            function autofillClient(selectEl) {
                const selected = selectEl.options[selectEl.selectedIndex];
                const clientID = selected.getAttribute('data-client') || '';
                document.getElementById('client-id-display').value = clientID;
                document.getElementById('client-id').value = clientID;
            }


            // Autofill Service ID from dashboard link
            window.addEventListener('DOMContentLoaded', () => {
                const preselect = "<?= $service_id ?>";
                if (preselect) {
                    const select = document.getElementById('service-id');
                    select.value = preselect;
                    autofillClient(select); 
                }
            });
        </script>

    </body>
</html>