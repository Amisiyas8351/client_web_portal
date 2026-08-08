<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['employee_email'])) {
    header('Location: e_login.php');
    exit();
}

$email      = addslashes($_SESSION['employee_email']);
$employee   = getOneRow("SELECT * FROM Employees WHERE employee_email = '$email'");
$employeeID = $employee['employeeID'];

$uploads = getRows("SELECT * 
    FROM ReportsForClientReview
    JOIN ServiceRequests ON ReportsForClientReview.ServiceRequestID = ServiceRequests.ServiceRequestID
    JOIN Clients ON ServiceRequests.ClientID = Clients.ClientID
    WHERE ServiceRequests.EmployeeID = '$employeeID'
    ORDER BY ReportsForClientReview.ClientReportID DESC

    ");
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pending Client Submissions</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="page14.css">
        <link rel="stylesheet" href="manager_employee_header.css">
        <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100..900&display=swap" rel="stylesheet">
        <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
            }        
        table, tr, td, th {
            padding: 5px;
            text-align:center;
            font-weight:500;
        }
        th {
            font-family: "Raleway", sans-serif;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 16px;
            text-align: center;
            white-space: nowrap;
            background-color: #3170DE;
            border-bottom: 1px solid #e5e7eb;
        }
        td {
            vertical-align: center;
        }
        status-badge {
                display: inline-block;
              font-size: 0.72rem;
              font-weight: 700;
              padding: 3px 10px;
              border-radius: 20px;
              white-space: nowrap;
              transition: background-color 0.2s ease, color 0.2s ease;
            }

        </style>
    </head>

    <body>

        <?php include('../employee_navbar.php'); ?>

        <!-- Hero -->
        <div class="image">
            <h1 class="welcome-title">Pending Client Submissions</h1>
            <p class="welcome-message">
                Please find any report submissions to clients here.
            </p>
        </div>

        <!-- Client submission -->
        <div class="container-2">
            <h2 class="mb-4">Pending Client Submissions</h2>
                            <!-- Active Services Table -->
                <div class="container-fluid">
                    <div class="table-wrapper">

                        <table class="service-table" id="service-request-Table">    
                            <?php

                                if ($uploads) {
                                    echo "
                                        <th>Service ID</th>
                                        <th>Client Name</th>
                                        <th>Employee Notes</th>
                                        <th>Date Submit</th>
                                        <th>View Document</th>
                                        </tr>
                                          ";
                                
 
                                    foreach ($uploads as $upload) {
                                        echo "<tr>";
                                        echo "<td class='servicerequest-id'>{$upload['ServiceRequestID']}</td>";
                                        echo "<td class='full-name'>{$upload['FirstName']} {$upload['LastName']}</td>";
                                        echo "<td class='description'>{$upload['Description']}</td>";
                                        echo "<td class='start-date'>{$upload['DateSubmit']}</td>";
                                         echo "<td>
                                        <a href='{$upload['PDF_URL']}' target='_blank' class='btn-small view-btn'>
                                            View PDF
                                        </a>
                                    </td>";

                                        echo "</tr>";
                                    }
                                    } else {
                                        echo "<p>No uploads found.</p>";
                                    }
                                    ?>

                        </table>           
                        
                    </div>
                </div>
            </div>

   
<!-- Back button -->
        <div class="button-group">
            <button class="custom-btn" onclick="window.location.href='https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_dashboard.php'">
                Employee Dashboard
            </button>
            <button class="custom-btn" onclick="window.location.href='https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_c_submit.php'">
                Submit New Report
            </button>
        </div>

        <!-- Footer -->
        <?php include('../footer.php'); ?>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    </body>
</html>