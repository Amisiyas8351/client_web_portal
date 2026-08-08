<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['employee_email'])) {
    header('Location: e_login.php');
    exit();
}

// Employee info 
$email      = addslashes($_SESSION['employee_email']);
$employee   = getOneRow("SELECT * FROM Employees WHERE employee_email = '$email'");
$employeeID = $employee['employeeID'];
$today = date('Y-m-d');

// ExecutionID 
if (isset($_POST['service_id']) && isset($_POST['execution_id'])) {
    $service_id = $_POST['service_id'];
    $status_id  = $_POST['execution_id'];
    runQuery("UPDATE ServiceRequests SET ExecutionID = '$status_id' WHERE ServiceRequestID = '$service_id'");
    header("Location: " . $_SERVER['PHP_SELF'] . "?updated=1");
    exit;
}

// RequestStatusID 
if (isset($_POST['service_id']) && isset($_POST['request_status_id'])) {
    $service_id        = $_POST['service_id'];
    $request_status_id = $_POST['request_status_id'];
    runQuery("UPDATE ServiceRequests SET RequestStatusID = '$request_status_id' WHERE ServiceRequestID = '$service_id'");
    header("Location: " . $_SERVER['PHP_SELF'] . "?updated=1");
    exit;
}


// Main data query
$query = "
    SELECT *
    FROM ServiceRequests
    JOIN Clients ON ServiceRequests.ClientID = Clients.ClientID
    JOIN Services ON ServiceRequests.ServiceID = Services.ServiceID
    JOIN ServiceExecutionProgress ON ServiceRequests.ExecutionID = ServiceExecutionProgress.ExecutionID
    JOIN ServiceRequestProgress ON ServiceRequestProgress.RequestStatusID = ServiceRequests.RequestStatusID
    JOIN ActionRequired ON ActionRequired.ActionRequiredID = ServiceRequests.ActionRequiredID
    WHERE ServiceRequests.EmployeeID = '$employeeID'
    AND ServiceRequestProgress.RequestStage != 'Denied'
    AND ActionRequired.ActionRequiredStage != 'Payment Made'
    AND (ServiceRequests.EndDate IS NULL OR ServiceRequests.EndDate >= '$today')
    ORDER BY ServiceRequests.StartDate ASC
";
$records = getRows($query);

$statuses        = getRows("SELECT * FROM ServiceExecutionProgress");
$requestStatuses = getRows("SELECT * FROM ServiceRequestProgress");
$actionRequireds = getRows("SELECT * FROM ActionRequired");

// Manager reports submitted and removed when denied
$managerSubmissions = getRows("SELECT ServiceRequestID FROM ReportsForManagerReview 
    WHERE ServiceRequestID IN (SELECT ServiceRequestID FROM ServiceRequests WHERE EmployeeID = '$employeeID')
    AND ApprovalStatus != 2");
$managerSubmitted = array_column($managerSubmissions, 'ServiceRequestID');

$clientSubmissions = getRows("SELECT ServiceRequestID FROM ReportsForClientReview 
    WHERE ServiceRequestID IN (SELECT ServiceRequestID FROM ServiceRequests WHERE EmployeeID = '$employeeID')");
$clientSubmitted = array_column($clientSubmissions, 'ServiceRequestID');

// Only show client submit button if manager has approved
$managerApproved = getRows("SELECT ServiceRequestID FROM ReportsForManagerReview 
    WHERE ServiceRequestID IN (SELECT ServiceRequestID FROM ServiceRequests WHERE EmployeeID = '$employeeID')
    AND ApprovalStatus = 3");
$managerApprovedIDs = array_column($managerApproved, 'ServiceRequestID');

// Badge color helpers
function getApprovalColor($stage) {
    $stage = strtolower($stage);
    if (str_contains($stage, 'approved'))       return 'badge-light-green';
    if (str_contains($stage, 'reviewing'))      return 'badge-light-gray';
    if (str_contains($stage, 'denied'))       return 'badge-red';
    return 'badge-light-gray';
}

function getExecutionColor($stage) {
    $stage = strtolower($stage);
    if (str_contains($stage, 'complete'))           return 'badge-light-green';
    if (str_contains($stage, 'analysis'))           return 'badge-light-purple';
    if (str_contains($stage, 'final review'))       return 'badge-purple';
    if (str_contains($stage, 'awaiting'))           return 'badge-light-red';
    if (str_contains($stage, 'pending'))            return 'badge-light-gray';
    if (str_contains($stage, 'not specified'))      return 'badge-light-gray';
    return 'badge-light-gray';
}

function getActionColor($stage) {
    $stage = strtolower($stage);
    if (str_contains($stage, 'no action'))          return 'badge-light-gray';
    if (str_contains($stage, 'payment made'))       return 'badge-light-green';
    if (str_contains($stage, 'make payment'))       return 'badge-light-red';
    if (str_contains($stage, 'schedule'))           return 'badge-light-yellow';
    return 'badge-light-gray';
}


// Document Uploads
$uploadsRaw = getRows("
    SELECT *
    FROM ClientUploads
    JOIN Clients ON ClientUploads.ClientID = Clients.ClientID
    JOIN ServiceRequests ON ClientUploads.ServiceRequestID = ServiceRequests.ServiceRequestID
    WHERE ServiceRequests.EmployeeID = '$employeeID'
    ORDER BY ClientUploads.DateUploaded DESC
");
$uploadsByService = [];
foreach ($uploadsRaw as $upload) {
    $uploadsByService[$upload['ServiceRequestID']][] = $upload;
}

// ActionRequiredID
if (isset($_POST['service_id']) && isset($_POST['action_required_id'])) {
    $service_id         = $_POST['service_id'];
    $action_required_id = $_POST['action_required_id'];
    runQuery("UPDATE ServiceRequests SET ActionRequiredID = '$action_required_id' WHERE ServiceRequestID = '$service_id'");

    // If "Payment Made", also set EndDate and update Orders PaymentID
    if ($action_required_id == 5) {
        runQuery("UPDATE ServiceRequests SET EndDate = '$today' WHERE ServiceRequestID = '$service_id'");
        runQuery("UPDATE Orders SET PaymentID = 1 WHERE ServiceRequestID = '$service_id'");
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?updated=1");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Employee Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="page14.css">
        <link rel="stylesheet" href="manager_employee_header.css">
        <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100..900&display=swap" rel="stylesheet">
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.75rem;
        table-layout: auto;
    }

    table, tr, td, th {
        padding: 3px;
    }

    td, th {
        vertical-align: middle;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .accordion-button {
        background-color: #14304d;
        color: #fff;
        padding: 14px 20px;
    }

    .accordion-button:not(.collapsed) {
        background-color: #14304d;
        color: #fff;
        box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.2);
    }


    .select-wrapper {
        width: 100%;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        position: relative;
    }

    .select-wrapper select {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        font-size: 0.7rem;
        text-overflow: ellipsis;
        overflow: hidden;
        white-space: nowrap;
    }
    .client-header {
        font-weight: 700;
        font-size: 1.1rem;
        margin-right: 8px;
        padding-right: 12px;
        color: #fff;
        border-right: 2px solid rgba(255,255,255,0.3);
        text-transform: uppercase;
    }

    .accordion-button::after {
        filter: brightness(0) invert(0.7);
    }

    .badge-light-gray {
        background-color: #d0d0d0;
        color: #333;
    }

    .badge-purple {
        background-color: #3d1f6e;
        color: #c9b8e8;
    }

    .badge-light-purple {
        background-color: #c9b8e8;
        color: #3d1f6e;
    }

    .badge-light-green {
        background-color: #b8e6c1;
        color: #1a5c2a;
    }

    .badge-red {
        background-color: #820c0c;
        color: #f29999;
    }

    .badge-light-red {
        background-color: #f29999;
        color: #820c0c;
    }

    .badge-light-yellow {
        background-color: #ffee8c;
        color: #4a4615;
    }
</style>
    </head>
    <body>

        <!-- Navbar -->
        <?php include('../employee_navbar.php'); ?>

        <!-- Hero -->
        <div class="image">
            <h1 class="welcome-title">Employee Dashboard</h1>
            <p class="welcome-message">
                Welcome to the Employee Dashboard. Here you can look up your Employee ID, update service progress for clients, and submit reports for review all in one location.
            </p>
        </div>

          <!-- Left sidebar -->
        <div class="d-flex w-100 align-items-start">
          <aside class=" border-end p-3 flex-shrink-0" style="width: 280px;">            <h3 class="fw-bold text-center mb-3">Client Relations</h3>
            <ol class="list-group list-group">
              <li class="list-group-item d-flex align-items-start">
                <div class="ms-2 me-auto"> 
                  <div class="fw-bold"><a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_client_directory.php" class="text-decoration-none link-body-emphasis">Client Directory</a></div>
                  View full client directory
                </div>
              </li>
              <li class="list-group-item d-flex align-items-start">
                <div class="ms-2 me-auto">
                  <div class="fw-bold"><a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_c_submit.php" class="text-decoration-none link-body-emphasis">Submit Report for Review</a></div>
                  Send report to client for final review
                </div>
              </li>
              <li class="list-group-item d-flex align-items-start">
                <div class="ms-2 me-auto">
                  <div class="fw-bold"><a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_pending_c_submissions.php" class="text-decoration-none link-body-emphasis">Reports Pending Review</a></div>
                  View reports sent to clients and pending review
                </div>
              </li>
              <li class="list-group-item d-flex align-items-start">
                <div class="ms-2 me-auto">
                  <div class="fw-bold"><a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_uploaded_documents.php" class="text-decoration-none link-body-emphasis">Uploaded Documents</a></div>
                  View documents uploaded from clients
                </div>
              </li>
            <h3 class="fw-bold text-center mb-3 mt-4">Manager Communication</h3>
            <ol class="list-group list-group">
              <li class="list-group-item d-flex align-items-start">
                <div class="ms-2 me-auto">
                  <div class="fw-bold"><a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_m_submit.php" class="text-decoration-none link-body-emphasis">Submit Report for Review</a></div>
                  Send report to manager for review
                </div>
              </li>
              <li class="list-group-item d-flex align-items-start">
                <div class="ms-2 me-auto">
                  <div class="fw-bold"><a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_pending_m_submissions.php" class="text-decoration-none link-body-emphasis">Reports Pending Review</a></div>
                  View reports sent to managers and pending review
                </div>
              </li>
            </ol>
            <h3 class="fw-bold text-center mb-3 mt-4">Services</h3>
            <ol class="list-group list-group">
              <li class="list-group-item d-flex align-items-start">
                <div class="ms-2 me-auto"> 
                  <div class="fw-bold"><a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_service_directory.php" class="text-decoration-none link-body-emphasis">Service Directory</a></div>
                  View full service request directory
                </div>
              </li>
              <li class="list-group-item d-flex align-items-start">
                <div class="ms-2 me-auto"> 
                  <div class="fw-bold"><a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_pending_orders.php">Client Payments</a></div>
                  View processing payments
                </div>
              </li>
            </ol>
          </aside>

          <!-- Main content -->
          <main class="flex-grow-1 p-4 bg-light" style="min-width: 0; overflow: hidden;">
        <!-- Employee Info -->
            <div class="section-header">
                <h2 class="section-title text-center">Employee Profile</h2>
            </div>
            <div class="container-1">
                <p><span class="profile-label">Name:</span> 
                    <span class="profile-body">
                        <?php echo $employee['FirstName'] . ' ' . $employee['LastName']; ?></span></p>
                <p><span class="profile-label">Employee ID:</span> 
                    <span class="profile-body"><?php echo $employee['employeeID']; ?></span></p>
                <p><span class="profile-label">Email:</span> 
                    <span class="profile-body"><?php echo $employee['employee_email']; ?></span></p>
                <p><span class="profile-label">Date Started:</span> 
                    <span class="profile-body"><?php echo $employee['DateStarted']; ?></span></p>
                <p><span class="profile-label">Service Expertise:</span> 
                    <span class="profile-body"><?php echo $employee['employee_specialization']; ?></span></p>
            </div>
            <div class="section-header">
                        <h2 class="section-title text-center">Your Active Services and Clients</h2>
            </div>
            <div class="accordion" id="clientAccordion">

    <?php if ($records): ?>
    <?php foreach ($records as $index => $record): ?>
    <div class="accordion-item">

        <!-- HEADER -->

        <h2 class="accordion-header" id="heading<?= $index ?>">
            <button class="accordion-button collapsed" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapse<?= $index ?>"
                    aria-expanded="false"
                    aria-controls="collapse<?= $index ?>">
                <div class="d-flex flex-wrap gap-3 w-100 align-items-center">
                    <span class="client-header"><?= $record['FirstName'] . ' ' . $record['LastName'] ?></strong></span>
                    <span><strong>SR<?= $record['ServiceRequestID'] ?>: <?= $record['Service_type'] ?></strong></span>
                    <span><strong>Start Date:</strong> <?= $record['StartDate'] ?></span>
                    <span class="badge <?= getApprovalColor($record['RequestStage']) ?>">
                        <strong><?= $record['RequestStage'] ?></strong></span>
                    <span class="badge <?= getExecutionColor($record['ExecutionStage']) ?>">
                        <strong><?= $record['ExecutionStage'] ?></strong></span>
                    <span class="badge <?= getActionColor($record['ActionRequiredStage']) ?>"><strong><?= $record['ActionRequiredStage'] ?></strong></span>
                </div>
            </button>
        </h2>

        <!-- BODY (dropdowns) -->
        <div id="collapse<?= $index ?>" class="accordion-collapse collapse"
             aria-labelledby="heading<?= $index ?>"
             data-bs-parent="#clientAccordion">
            <div class="accordion-body">
                <div class="row g-3">
                    <div class="col-12">

                    </div>

                    <!-- Update Approval Status -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Update Approval Status</label>
                        <form method="POST">
                            <input type="hidden" name="service_id" value="<?= $record['ServiceRequestID'] ?>">
                            <select name="request_status_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <?php foreach ($requestStatuses as $rs): ?>
                                    <option value="<?= $rs['RequestStatusID'] ?>"
                                        <?= ($rs['RequestStatusID'] == $record['RequestStatusID']) ? 'selected' : '' ?>>
                                        <?= $rs['RequestStage'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </div>

                    <!-- Update Execution Status -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Update Execution Status</label>
                        <form method="POST">
                            <input type="hidden" name="service_id" value="<?= $record['ServiceRequestID'] ?>">
                            <select name="execution_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= $status['ExecutionID'] ?>"
                                        <?= ($status['ExecutionID'] == $record['ExecutionID']) ? 'selected' : '' ?>>
                                        <?= $status['ExecutionStage'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </div>

                    <!-- Update Action Required -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Update Required Action</label>
                        <form method="POST">
                            <input type="hidden" name="service_id" value="<?= $record['ServiceRequestID'] ?>">
                            <select name="action_required_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <?php foreach ($actionRequireds as $ar): ?>
                                    <option value="<?= $ar['ActionRequiredID'] ?>"
                                        <?= ($ar['ActionRequiredID'] == $record['ActionRequiredID']) ? 'selected' : '' ?>>
                                        <?= $ar['ActionRequiredStage'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </div>
                    <!-- View Uploaded Files -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Uploaded Files</label>
                            <?php
                                $serviceUploads = $uploadsByService[$record['ServiceRequestID']] ?? [];
                                if (!empty($serviceUploads)):
                                    foreach ($serviceUploads as $upload):
                                ?>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/<?= ltrim($upload['Files'], './') ?>"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary flex-shrink-0">
                                           View PDF
                                        </a>
                                        <div>
                                            <div class= "text" style="min-width:300px overflow: hidden;"><?= $record['Notes'] ?></div>
                                            <small class="text-muted"><?= $upload['DateUploaded'] ?></small>
                                        </div>
                                    </div>
                                <?php
                                    endforeach;
                                else:
                                ?>
                                    <p class="text-muted fst-italic mb-0">No documents uploaded.</p>
                                <?php endif; ?>
                    </div>
                                        <!-- Submit to Manager -->
                    <div class="col-md-4">
                        <?php if ($record['ExecutionID'] == 4 && !in_array($record['ServiceRequestID'], $managerSubmitted)): ?>
                            <label class="form-label fw-bold">Submit Report to Manager</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_m_submit.php?service_id=<?= $record['ServiceRequestID'] ?>"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary flex-shrink-0">
                                   Submit to Manager
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Submit to Client -->
                    <div class="col-md-4">
                        <?php if (in_array($record['ServiceRequestID'], $managerApprovedIDs)): ?>
                            <label class="form-label fw-bold">Submit Report to Client</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_c_submit.php?service_id=<?= $record['ServiceRequestID'] ?>"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary flex-shrink-0">
                                   Submit to Client
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <?php else: ?>
        <p class="text-muted">You have no active service requests.</p>
    <?php endif; ?>
    </div><!-- /accordion -->
    </main>
    </div>

        <!-- Footer -->
        <?php include('../footer.php'); ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Status labels
            const statusLabels = {
                'status-pending':       'Pending',
                'status-in-progress':   'Service in Progress',
                'status-review':        'Report Under Review',
                'status-final-meeting': 'Ready for Final Meeting',
                'status-submit':        'Ready to Submit',
                'status-inactive':      'Inactive'
            };

            const allStatusClasses = Object.keys(statusLabels);

            function updateStatus(select) {
                const newClass = select.value;
                const row = select.closest('tr');
                const badge = row.querySelector('.status-badge');

                badge.classList.remove(...allStatusClasses);
                badge.classList.add(newClass);
                badge.textContent = statusLabels[newClass];

            }

            // Save changes to localStorage
            function saveChanges() {
                const rows = document.querySelectorAll('#clientTable tbody tr');
                const data = [];
                rows.forEach(row => {
                    const serviceId = row.querySelector('.service-badge-active') 
                        ? row.querySelector('.service-badge-active').textContent.trim() 
                        : '';
                    const status = row.querySelector('.progress-select').value;
                    if (serviceId) data.push({ serviceId, status });
                });
                localStorage.setItem('serviceUpdates', JSON.stringify(data));
                alert('Changes saved!');
            }

            // Restore saved statuses on load
            window.addEventListener('DOMContentLoaded', () => {
                const savedData = JSON.parse(localStorage.getItem('serviceUpdates'));
                if (!savedData) return;
                const rows = document.querySelectorAll('#clientTable tbody tr');
                rows.forEach(row => {
                    const badgeEl = row.querySelector('.service-badge-active');
                    if (!badgeEl) return;
                    const serviceId = badgeEl.textContent.trim();
                    const select = row.querySelector('.progress-select');
                    const match = savedData.find(item => item.serviceId === serviceId);
                    if (match) {
                        select.value = match.status;
                        const badge = row.querySelector('.status-badge');
                        badge.classList.remove(...allStatusClasses);
                        badge.classList.add(match.status);
                        badge.textContent = statusLabels[match.status];
                    }
                });
            });
        </script>

        <script>
        function getServiceId(button) {
          const row = button.closest('tr');
          return row.querySelector('.service-badge-active').textContent.trim();
        }

        function openManagerForm(button) {
          document.getElementById("reportForm").style.display = "block";
          document.getElementById("formTitle").textContent = "Submit Report to Manager";
          document.getElementById("submitTypeBtn").textContent = "Submit to Manager";
          document.getElementById("serviceInput").value = getServiceId(button);
        }

        function openClientForm(button) {
          document.getElementById("reportForm").style.display = "block";
          document.getElementById("formTitle").textContent = "Submit Report to Client";
          document.getElementById("submitTypeBtn").textContent = "Submit to Client";
          document.getElementById("serviceInput").value = getServiceId(button);
        }

        function closeForm() {
          document.getElementById("reportForm").style.display = "none";
        }

        function viewDocs(button) {
          const serviceId = getServiceId(button);
          window.location.href = `service_directory.php?service=${serviceId}`;
        }
        </script>

    <div class="form-popup" id="reportForm">
        <form class="form-container" action="index.php" method="POST" enctype="multipart/form-data">
            <h1 id="formTitle">Submit Report</h1>

            <label><b>Service ID</b></label>
            <input type="text" id="serviceInput" readonly>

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
  
    </body>
</html>