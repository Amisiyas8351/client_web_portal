<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['managerID'])) {
    header('Location: m_acc_login.php');
    exit();
}

// Save Manager Notes
if (isset($_POST['action']) && $_POST['action'] === 'save_notes') {
    $reportID = addslashes($_POST['report_id']);
    $notes    = addslashes($_POST['manager_notes']);
    $query = "UPDATE ReportsForManagerReview
              SET ManagerNotes = '$notes'
              WHERE ReportID = '{$reportID}';";
    runQuery($query);
    header('Location: m_approve_reports.php?success=notes_saved');
    exit;
}

// Approve
if (isset($_POST['action']) && $_POST['action'] === 'approve') {
    $reportID = addslashes($_POST['report_id']);
    $query = "UPDATE ReportsForManagerReview
              SET ApprovalStatus = 3
              WHERE ReportID = '{$reportID}';";
    runQuery($query);
    header('Location: m_approve_reports.php?success=approved');
    exit;
}

// Deny
if (isset($_POST['action']) && $_POST['action'] === 'deny') {
    $reportID = addslashes($_POST['report_id']);
    $query = "UPDATE ReportsForManagerReview
              SET ApprovalStatus = 2
              WHERE ReportID = '{$reportID}';";
    runQuery($query);
    header('Location: m_approve_reports.php?success=denied');
    exit;
}

// Table 1: Pending reports
$pendingQuery = "SELECT
                     r.ReportID,
                     r.ServiceRequestID,
                     r.PDF_URL,
                     r.DateSubmit,
                     r.ManagerNotes,
                     r.EmployeeNotes,
                     CONCAT(e.FirstName, ' ', e.LastName) AS employee_name,
                     CONCAT(c.FirstName, ' ', c.LastName) AS client_name
                 FROM ReportsForManagerReview r
                 LEFT JOIN ServiceRequests sr ON r.ServiceRequestID = sr.ServiceRequestID
                 LEFT JOIN Employees e        ON sr.EmployeeID      = e.employeeID
                 LEFT JOIN Clients c          ON sr.ClientID        = c.ClientID
                 WHERE r.ApprovalStatus = 1
                 ORDER BY r.DateSubmit DESC;";
$pendingReports = getRows($pendingQuery);

// Table 2: Approved reports
$approvedQuery = "SELECT
                      r.ReportID,
                      r.ServiceRequestID,
                      r.PDF_URL,
                      r.DateSubmit,
                      r.ManagerNotes,
                      r.EmployeeNotes,
                      CONCAT(e.FirstName, ' ', e.LastName) AS employee_name,
                      CONCAT(c.FirstName, ' ', c.LastName) AS client_name
                  FROM ReportsForManagerReview r
                  LEFT JOIN ServiceRequests sr ON r.ServiceRequestID = sr.ServiceRequestID
                  LEFT JOIN Employees e        ON sr.EmployeeID      = e.employeeID
                  LEFT JOIN Clients c          ON sr.ClientID        = c.ClientID
                  WHERE r.ApprovalStatus = 3
                  ORDER BY r.DateSubmit DESC;";
$approvedReports = getRows($approvedQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
          integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2"
          crossorigin="anonymous">
    <title>Review Service Reports</title>
    <!-- References m_appointment_requests.css for consistent styling -->
    <link rel="stylesheet" href="m_appointment_requests.css" />
    <link rel="stylesheet" href="../employee_access_portal/manager_employee_header.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

    <?php include('../manager_navbar.php'); ?>

    <!-- Hero Banner -->
    <div class="image">
        <h1 class="welcome-title">Review Service Reports</h1>
        <p class="welcome-message">Here you can find reports submitted by employees for your review and approval.</p>
    </div>

    <!--  Notes Modal   -->
    <div id="notesModal" class="notes-modal-overlay">
        <div class="notes-modal-box">
            <p class="notes-modal-title">Report Notes</p>
            <p class="notes-modal-client" id="modalClientName"></p>

            <p class="notes-section-label">Employee Notes</p>
            <div class="notes-client-text" id="modalEmployeeNotes">No notes from employee.</div>

            <form method="POST" action="m_approve_reports.php">
                <input type="hidden" name="action"    value="save_notes">
                <input type="hidden" name="report_id" id="modalReportId">

                <p class="notes-section-label">
                    Manager Notes
                    <span style="font-weight:400; color:#9ca3af;">(visible to employee)</span>
                </p>
                <textarea name="manager_notes" id="modalManagerNotes"
                          class="notes-manager-textarea"
                          placeholder="Type your notes here..."></textarea>

                <div class="notes-modal-buttons">
                    <button type="submit" class="btn-save-notes">Save Notes</button>
                    <button type="button" class="btn-close-modal" onclick="closeNotesModal()">Close</button>
                </div>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="content-wrapper">

            <h1 class="main-title">Review Service Reports</h1>

            <!-- Success messages -->
            <?php if (isset($_GET['success'])): ?>
                <p style="color:green; font-family:Raleway; font-weight:600; margin-bottom:16px;">
                    <?php
                        if ($_GET['success'] === 'approved')    echo "Report approved successfully.";
                        if ($_GET['success'] === 'denied')      echo "Report sent back for further analysis.";
                        if ($_GET['success'] === 'notes_saved') echo "Manager notes saved successfully.";
                    ?>
                </p>
            <?php endif; ?>

            <!-- Table 1: Pending Reports -->
            <div class="section">
                <h2 class="sub-title">Pending Service Reports</h2>
                <div class="offering-container">
                    <table class="services-table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Client</th>
                                <th>Service Request ID</th>
                                <th>Service Report</th>
                                <th>Date Submitted</th>
                                <th>Notes</th>
                                <th>Decision</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($pendingReports): ?>
                                <?php foreach ($pendingReports as $row): ?>
                                <tr>
                                    <td><?php echo $row['employee_name'] ?: 'N/A'; ?></td>
                                    <td><?php echo $row['client_name']   ?: 'N/A'; ?></td>
                                    <td><?php echo $row['ServiceRequestID']; ?></td>
                                    <td>
                                        <?php if (!empty($row['PDF_URL'])): ?>
                                            <a href="<?php echo $row['PDF_URL']; ?>" target="_blank">
                                                <button type="button" class="custom-btn edit-btn">View Report</button>
                                            </a>
                                        <?php else: ?>
                                            <span style="color:#9ca3af; font-size:0.85rem;">No file</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $row['DateSubmit'] ? date('F j, Y', strtotime($row['DateSubmit'])) : 'N/A'; ?></td>
                                    <td>
                                        <button class="btn-notes"
                                            onclick="openNotesModal(
                                                '<?php echo $row['ReportID']; ?>',
                                                '<?php echo addslashes($row['employee_name'] ?: 'N/A'); ?>',
                                                '<?php echo addslashes($row['EmployeeNotes'] ?? ''); ?>',
                                                '<?php echo addslashes($row['ManagerNotes'] ?? ''); ?>'
                                            )">Notes</button>
                                    </td>
                                    <td>
                                        <div class="action-cell">
                                            <form method="POST" action="m_approve_reports.php"
                                                  onsubmit="return confirm('Approve this report?');">
                                                <input type="hidden" name="action"    value="approve">
                                                <input type="hidden" name="report_id" value="<?php echo $row['ReportID']; ?>">
                                                <button type="submit" class="btn-approve">Approve</button>
                                            </form>
                                            <form method="POST" action="m_approve_reports.php"
                                                  onsubmit="return confirm('Send back for further analysis?');">
                                                <input type="hidden" name="action"    value="deny">
                                                <input type="hidden" name="report_id" value="<?php echo $row['ReportID']; ?>">
                                                <button type="submit" class="btn-deny">Deny</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align:center; color:#6b7280;">
                                        No pending reports at this time.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Table 2: Approved Reports -->
            <div class="section">
                <h2 class="sub-title">Approved Reports</h2>
                <div class="offering-container">
                    <table class="services-table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Client</th>
                                <th>Service Request ID</th>
                                <th>Service Report</th>
                                <th>Date Submitted</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($approvedReports): ?>
                                <?php foreach ($approvedReports as $row): ?>
                                <tr>
                                    <td><?php echo $row['employee_name'] ?: 'N/A'; ?></td>
                                    <td><?php echo $row['client_name']   ?: 'N/A'; ?></td>
                                    <td><?php echo $row['ServiceRequestID']; ?></td>
                                    <td>
                                        <?php if (!empty($row['PDF_URL'])): ?>
                                            <a href="<?php echo $row['PDF_URL']; ?>" target="_blank">
                                                <button type="button" class="custom-btn edit-btn">View Report</button>
                                            </a>
                                        <?php else: ?>
                                            <span style="color:#9ca3af; font-size:0.85rem;">No file</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $row['DateSubmit'] ? date('F j, Y', strtotime($row['DateSubmit'])) : 'N/A'; ?></td>
                                    <td>
                                        <button class="btn-notes"
                                            onclick="openNotesModal(
                                                '<?php echo $row['ReportID']; ?>',
                                                '<?php echo addslashes($row['employee_name'] ?: 'N/A'); ?>',
                                                '<?php echo addslashes($row['EmployeeNotes'] ?? ''); ?>',
                                                '<?php echo addslashes($row['ManagerNotes'] ?? ''); ?>'
                                            )">Notes</button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; color:#6b7280;">
                                        No approved reports yet.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Back Button -->
            <div class="button-group-single" style="margin-top:30px;">
                <a href="m_dashboard.php">
                    <button class="custom-btn">Back to Dashboard</button>
                </a>
            </div>

        </div>
    </div>

    <?php include('../footer.php'); ?>

    <script>
        function openNotesModal(reportId, employeeName, employeeNotes, managerNotes) {
            document.getElementById('modalReportId').value           = reportId;
            document.getElementById('modalClientName').textContent   = employeeName;
            document.getElementById('modalEmployeeNotes').textContent = employeeNotes || 'No notes from employee.';
            document.getElementById('modalManagerNotes').value       = managerNotes || '';
            document.getElementById('notesModal').classList.add('open');
        }

        function closeNotesModal() {
            document.getElementById('notesModal').classList.remove('open');
        }

        // Click backdrop to close
        document.getElementById('notesModal').addEventListener('click', function(e) {
            if (e.target === this) closeNotesModal();
        });
    </script>

</body>
</html>