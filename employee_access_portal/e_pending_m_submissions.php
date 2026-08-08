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

$uploads = getRows("SELECT 
    ReportsForManagerReview.*,
    ReportsForManagerReview.EmployeeNotes AS EmployeeNotes,
    ServiceRequests.ServiceRequestID,
    Clients.FirstName,
    Clients.LastName,
    ServiceRequestProgress.RequestStage
    FROM ReportsForManagerReview
    JOIN ServiceRequests ON ReportsForManagerReview.ServiceRequestID = ServiceRequests.ServiceRequestID
    JOIN Clients ON ServiceRequests.ClientID = Clients.ClientID
    JOIN ServiceRequestProgress ON ServiceRequestProgress.RequestStatusID = ReportsForManagerReview.ApprovalStatus
    WHERE ServiceRequests.EmployeeID = '$employeeID'
    ORDER BY ReportsForManagerReview.ReportID DESC
");

function getDecisionBadge($stage) {
    $stage = strtolower($stage);
    if (str_contains($stage, 'approved'))   return 'color:#1a5c2a;';
    if (str_contains($stage, 'denied'))     return 'color:#820c0c;';
    if (str_contains($stage, 'reviewing'))  return 'color:#333;';
    return 'color:#333;';
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pending Manager Submissions</title>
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
            text-align: center;
            vertical-align: middle;
        }
        th {
            background:blue;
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

        </style>
    </head>

    <body>

        <?php include('../employee_navbar.php'); ?>

        <!-- Hero -->
        <div class="image">
            <h1 class="welcome-title">Pending Manager Submissions</h1>
            <p class="welcome-message">
                Please find any report submissions to managers here.
            </p>
        </div>

        <!-- Client submission -->
        <div class="container-2">
            <h2 class="mb-4">Pending Manager Submissions</h2>
                            <!-- Active Services Table -->
                <div class="container-fluid">
                    <div class="table-wrapper">

                        <table class="service-table" id="service-request-Table">    
                            <?php

                                if ($uploads) {
                                    echo "
                                        <tr>
                                        <th>Service ID</th>
                                        <th>Client Name</th>
                                        <th>Employee Notes</th>
                                        <th>Date Submit</th>
                                        <th>Decision</th>
                                        <th>Manager Notes</th>
                                        <th>View Document</th>
                                        </tr>
                                          ";
                                
 
                                    foreach ($uploads as $upload) {
                                        echo "<tr>";
                                        echo "<td class='servicerequest-id'>{$upload['ServiceRequestID']}</td>";
                                        echo "<td class='full-name'>{$upload['FirstName']} {$upload['LastName']}</td>";
                                        echo "<td class='employee_notes'>{$upload['EmployeeNotes']}</td>";
                                        echo "<td class='start-date'>{$upload['DateSubmit']}</td>";
                                        $badgeStyle = getDecisionBadge($upload['RequestStage']);
                                        echo "<td><span style='padding: 4px 10px; border-radius: 12px; font-weight: 700;{$badgeStyle}'>{$upload['RequestStage']}</span></td>";
                                        echo "<td class='manager_notes'>{$upload['ManagerNotes']}</td>";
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
            <button class="custom-btn" onclick="window.location.href='https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_m_submit.php'">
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