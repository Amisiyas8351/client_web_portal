<?php
require_once('../dbhelper.php');
session_start(); 
if (!isset($_SESSION['managerID'])) {
    header('Location: m_acc_login.php');
    exit();
}

// Count total meeting requests
$countQuery = "SELECT COUNT(*) AS total
               FROM ConsultationAppointments mr
               JOIN Clients c ON mr.ClientID = c.ClientID
               WHERE mr.CompletionStatus != 'complete';";

$countRow        = getOneRow($countQuery);
$meetingReqCount = $countRow ? $countRow['total'] : 0;

// Count unassigned service requests
$pendingCountQuery = "SELECT COUNT(*) AS total
                      FROM ServiceRequests sr
                      JOIN Clients c  ON sr.ClientID  = c.ClientID
                      JOIN Services s ON sr.ServiceID = s.ServiceID
                      WHERE sr.EmployeeID IS NULL;";

$pendingCountRow  = getOneRow($pendingCountQuery);
$pendingReqCount  = $pendingCountRow ? $pendingCountRow['total'] : 0;

// Count reports pending approval 
$reportCountQuery = "SELECT COUNT(*) AS total
                     FROM ReportsForManagerReview
                     WHERE ApprovalStatus = 1;";

$reportCountRow  = getOneRow($reportCountQuery);
$pendingReportCount = $reportCountRow ? $reportCountRow['total'] : 0;

// Top 3 active services 
$activeServicesQuery = "SELECT sr.ServiceRequestID,
                               CONCAT(c.FirstName, ' ', c.LastName) AS ClientName,
                               s.Service_type,
                               sr.StartDate,
                               CONCAT(e.FirstName, ' ', e.LastName) AS AssignedEmployee,
                               sep.ExecutionStage
                        FROM ServiceRequests sr
                        JOIN Clients c    ON sr.ClientID   = c.ClientID
                        JOIN Services s   ON sr.ServiceID  = s.ServiceID
                        JOIN Employees e  ON sr.EmployeeID = e.employeeID
                        LEFT JOIN ServiceExecutionProgress sep ON sr.ExecutionID = sep.ExecutionID
                        WHERE sr.EmployeeID IS NOT NULL AND sr.ExecutionID !=5
                        ORDER BY sr.StartDate DESC
                        LIMIT 3;";

$activeServices = getRows($activeServicesQuery);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

        <title>Manager Dashboard</title>
        <link rel="stylesheet" href="m_dashboard.css" />
        <link rel="stylesheet" href="../employee_access_portal/manager_employee_header.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    </head>

    <body>

        <?php include('../manager_navbar.php'); ?>

        <!-- Hero Banner -->
        <div class="image">
            <h1 class="welcome-title">Manager Dashboard</h1>
            <p class="welcome-message">Manage your services, clients, and employees all in one place.</p>
        </div>

        <div class="container">
            <div class="content-wrapper">

                <!-- Summary Stat Boxes -->
                <div class="stat-boxes-row">
                    <div class="stat-box">
                        <p class="stat-label">Meeting Requests</p>
                        <p class="stat-value"><?php echo $meetingReqCount; ?></p>
                        <a href="m_appointment_requests.php">
                            <button class="custom-btn">View</button>
                        </a>
                    </div>

                    <div class="stat-box">
                        <p class="stat-label">Pending Requests</p>
                        <p class="stat-value"><?php echo $pendingReqCount; ?></p>
                        <a href="m_pending_requests.php">
                            <button class="custom-btn">View</button>
                        </a>
                    </div> 

                    <div class="stat-box">
                        <p class="stat-label">Pending Report Review</p>
                        <p class="stat-value"><?php echo $pendingReportCount; ?></p>
                        <a href="m_approve_reports.php">
                            <button class="custom-btn">View</button>
                        </a>
                    </div>
                </div>

                <!-- Service Assignment Button -->
                <div class="section">
                    <div class="button-group-single">
                        <a href="m_pending_requests.php">
                            <button class="custom-btn">Full Service History</button>
                        </a> 
                    </div>  
                </div> 

                <!-- Service Progress -->
                <div class="section">
                    <h2 class="section-title-left">Active Services</h2>

                    <div class="history-container">
                        <ul class="history-list">

                            <?php if ($activeServices): ?>
                                <?php foreach ($activeServices as $service): ?>
                                <li class="history-item">
                                    <div class="history-content">
                                        <div class="history-details">
                                            <p class="history-service"><?php echo $service['Service_type']; ?></p>
                                            <p class="history-info"><span class="info-label">Employee:</span> <?php echo $service['AssignedEmployee']; ?></p>
                                            <p class="history-info"><span class="info-label">Start Date:</span> <?php echo $service['StartDate'] ? date('F j, Y', strtotime($service['StartDate'])) : 'N/A'; ?></p>
                                            <p class="history-info"><span class="info-label">Status:</span> <?php echo $service['ExecutionStage'] ?: 'Not Started'; ?></p>
                                        </div>
                                         <a href="m_pending_requests.php">
                                            <button class="custom-btn">View</button>
                                        </a> 
                                    </div>
                                </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="history-item">
                                    <p class="history-info">No active services at this time.</p>
                                </li>
                            <?php endif; ?>

                        </ul>
                    </div>
                </div> 
            </div>  
        </div> 

        <!-- Footer -->
        <?php include('../footer.php'); ?>
    </body>
</html>