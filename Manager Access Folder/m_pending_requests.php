<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['managerID'])) {
    header('Location: m_acc_login.php');
    exit();
}

// Handle assigning an employee to a service request
if (isset($_POST['assign_employee'])) {
    $serviceRequestID = $_POST['service_request_id'];
    $employeeID       = $_POST['employee_id'];

    if (!empty($employeeID)) {
        $assignQuery = "UPDATE ServiceRequests
                        SET EmployeeID = '{$employeeID}'
                        WHERE ServiceRequestID = '{$serviceRequestID}';";
        runQuery($assignQuery);
    }

    header('Location: m_pending_requests.php');
    exit();
}

// Fetch employees for dropdown
$employees_query = "SELECT employeeID, CONCAT(FirstName, ' ', LastName) AS EmployeeName
                    FROM Employees
                    ORDER BY FirstName ASC;";
$employees = getRows($employees_query);

// Fetch UNASSIGNED service requests
$pending_query = "SELECT sr.ServiceRequestID, sr.ClientID,
                         CONCAT(c.FirstName, ' ', c.LastName) AS ClientName,
                         c.Email,
                         s.Service_type,
                         sr.StartDate,
                         sr.Notes
                  FROM ServiceRequests sr
                  JOIN Clients c  ON sr.ClientID = c.ClientID
                  JOIN Services s ON sr.ServiceID = s.ServiceID
                  WHERE sr.EmployeeID IS NULL
                  ORDER BY sr.StartDate DESC;";
$pending_records = getRows($pending_query);

// Fetch ASSIGNED service requests
$history_query = "SELECT sr.ServiceRequestID, sr.ClientID,
                         CONCAT(c.FirstName, ' ', c.LastName) AS ClientName,
                         s.Service_type,
                         sr.StartDate,
                         CONCAT(e.FirstName, ' ', e.LastName) AS AssignedEmployee,
                         x.ExecutionStage,
                         ss.Cost,
                         a.ActionRequiredStage
                  FROM ServiceRequests sr
                  JOIN Clients c   ON sr.ClientID   = c.ClientID
                  JOIN Services s  ON sr.ServiceID  = s.ServiceID
                  JOIN Employees e ON sr.EmployeeID = e.employeeID
                  LEFT JOIN ActionRequired a ON sr.ActionRequiredID = a.ActionRequiredID
                  LEFT JOIN ServiceExecutionProgress x ON sr.ExecutionID= x.ExecutionID
                  LEFT JOIN ServiceStatus ss ON sr.ServiceRequestID = ss.ServiceRequestID
                  ORDER BY sr.StartDate DESC;";
$history_records = getRows($history_query);
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
          integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2"
          crossorigin="anonymous">
    <title>Pending Service Requests</title> 
    <link rel="stylesheet" href="../employee_access_portal/manager_employee_header.css">
    <link rel="stylesheet" href="m_pending_requests.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
          rel="stylesheet">
</head>
<body>

    <?php include('../manager_navbar.php'); ?>

    <!-- Hero Banner -->
    <div class="image">
        <h1 class="welcome-title">Service Requests</h1>
        <p class="welcome-message">View all service requests and approve or deny incoming client service requests.</p>
    </div>

    <div class="container">
        <div class="content-wrapper">

            <div class="section">
                <h2 class="section-title-left"> Pending Service Requests</h2>
                <div class="table-wrapper">
                    <table class="requests-table">
                        <thead>
                            <tr>
                                <th>RequestID</th>
                                <th>ClientID</th>
                                <th>Client Name</th>
                                <th>Email</th>
                                <th>Service Requested</th>
                                <th>Date</th>
                                <th>Notes</th>
                                <th>Assign Employee</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($pending_records): ?>
                                <?php foreach ($pending_records as $row): ?>
                                    <tr>
                                        <form action="m_pending_requests.php" method="POST">
                                            <input type="hidden" name="service_request_id"
                                                   value="<?php echo $row['ServiceRequestID']; ?>">

                                            <td><?php echo $row['ServiceRequestID']; ?></td>
                                            <td><?php echo $row['ClientID']; ?></td>
                                            <td><?php echo $row['ClientName']; ?></td>
                                            <td><?php echo $row['Email']; ?></td>
                                            <td><?php echo $row['Service_type']; ?></td>
                                            <td><?php echo $row['StartDate'] ? date('F j, Y', strtotime($row['StartDate'])) : 'N/A'; ?></td>

                                            <!-- Notes button -->
                                            <td>
                                                <button type="button"
                                                    style="background-color:#6b7280; color:white; border:none; border-radius:6px; padding:7px 14px; font-family:'Raleway',sans-serif; font-weight:600; cursor:pointer; font-size:0.85rem;"
                                                    onmouseover="this.style.backgroundColor='#374151'"
                                                    onmouseout="this.style.backgroundColor='#6b7280'"
                                                    onclick="openNotesModal(
                                                        '<?php echo addslashes($row['ClientName']); ?>',
                                                        '<?php echo addslashes($row['Notes'] ?? ''); ?>'
                                                    )">Notes</button>
                                            </td>

                                            <!-- Assign employee -->
                                            <td>
                                                <select class="table-select" name="employee_id" required>
                                                    <option value="" disabled selected>Select Employee</option>
                                                    <?php if ($employees): ?>
                                                        <?php foreach ($employees as $emp): ?>
                                                            <option value="<?php echo $emp['employeeID']; ?>">
                                                                <?php echo $emp['EmployeeName']; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>

                                            <td>
                                                <button type="submit" name="assign_employee" class="btn-assign">
                                                    Assign
                                                </button>
                                            </td>
                                        </form>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr class="empty-row">
                                    <td colspan="8">No pending service requests at this time.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="section">
                <h2 class="section-title-left">Service History</h2>
                <div class="table-wrapper">
                    <table class="requests-table">
                        <thead>
                            <tr>
                                <th>RequestID</th>
                                <th>ClientID</th>
                                <th>Client Name</th>
                                <th>Service Requested</th>
                                <th>Start Date</th>
                                <th>Employee</th>
                                <th>Execution Status</th>
                                <th>Cost</th>
                                <th>Action Required</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($history_records): ?>
                                <?php foreach ($history_records as $row): ?>
                                    <tr>
                                        <td><?php echo $row['ServiceRequestID']; ?></td>
                                        <td><?php echo $row['ClientID']; ?></td>
                                        <td><?php echo $row['ClientName']; ?></td>
                                        <td><?php echo $row['Service_type']; ?></td>
                                        <td><?php echo $row['StartDate'] ? date('M. d, Y', strtotime($row['StartDate'])) : 'N/A'; ?></td>
                                        <td><?php echo $row['AssignedEmployee']; ?></td>
                                        <td><?php echo $row['ExecutionStage'] ? $row['ExecutionStage'] : 'Not Started'; ?></td>
                                        <td>$<?php echo $row['Cost'] ? number_format($row['Cost'], 2) : '0.00'; ?></td>
                                        <td><?php echo $row['ActionRequiredStage'] ? $row['ActionRequiredStage'] : 'None'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr class="empty-row">
                                    <td colspan="9">No service history yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Back to Dashboard -->
            <div class="button-group-single">
                <a href="m_dashboard.php">
                    <button class="custom-btn">Back to Dashboard</button>
                </a>
            </div>

        </div>
    </div>

    <?php include('../footer.php'); ?>

    <!-- Notes Modal — placed here so body styles are fully loaded before render -->
    <div id="notesModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
        <div style="background:#ffffff; border-radius:8px; padding:32px; width:100%; max-width:520px; box-shadow:0 8px 24px rgba(0,0,0,0.18); font-family:'Raleway',sans-serif;">
            <p style="font-size:1.2rem; font-weight:600; margin-bottom:6px; color:#000;">Client Notes</p>
            <p id="modalClientName" style="font-size:0.85rem; color:#6b7280; margin-bottom:20px;"></p>

            <p style="font-size:0.85rem; font-weight:600; color:#374151; margin-bottom:6px;">Notes</p>
            <div id="modalClientNotes" style="background:#f3f4f6; border:1px solid #e5e7eb; border-radius:6px; padding:10px 12px; font-size:0.875rem; color:#374151; margin-bottom:18px; min-height:60px;"></div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeNotesModal()"
                    style="background:#6b7280; color:white; border:none; border-radius:6px; padding:9px 22px; font-family:'Raleway',sans-serif; font-weight:600; cursor:pointer; font-size:0.9rem;">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        var notesModal = document.getElementById('notesModal');

        function openNotesModal(clientName, clientNotes) {
            document.getElementById('modalClientName').textContent  = clientName;
            document.getElementById('modalClientNotes').textContent = clientNotes || 'No notes from client.';
            notesModal.style.display = 'flex';
        }

        function closeNotesModal() {
            notesModal.style.display = 'none';
        }

        // Click backdrop to close
        notesModal.addEventListener('click', function(e) {
            if (e.target === this) closeNotesModal();
        });
    </script>
</body>
</html>