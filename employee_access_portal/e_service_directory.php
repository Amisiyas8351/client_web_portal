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
$today      = date('Y-m-d');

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

// ActionRequiredID
if (isset($_POST['service_id']) && isset($_POST['action_required_id'])) {
    $service_id         = $_POST['service_id'];
    $action_required_id = $_POST['action_required_id'];
    runQuery("UPDATE ServiceRequests SET ActionRequiredID = '$action_required_id' WHERE ServiceRequestID = '$service_id'");
    if ($action_required_id == 5) {
        runQuery("UPDATE ServiceRequests SET EndDate = '$today' WHERE ServiceRequestID = '$service_id'");
    }
    header("Location: " . $_SERVER['PHP_SELF'] . "?updated=1");
    exit;
}


// Active and Completed Services
$activequery = "
    SELECT *
    FROM ServiceRequests
    JOIN Clients ON ServiceRequests.ClientID = Clients.ClientID
    JOIN Services ON ServiceRequests.ServiceID = Services.ServiceID
    JOIN ServiceExecutionProgress ON ServiceRequests.ExecutionID = ServiceExecutionProgress.ExecutionID
    JOIN ServiceRequestProgress ON ServiceRequestProgress.RequestStatusID = ServiceRequests.RequestStatusID
    JOIN ActionRequired ON ActionRequired.ActionRequiredID = ServiceRequests.ActionRequiredID
    WHERE ServiceRequests.EmployeeID = '$employeeID'
    AND ServiceRequestProgress.RequestStage != 'Denied'
    ORDER BY ServiceRequests.ServiceRequestID ASC
";
$records = getRows($activequery);

// Denied Services

$deniedquery = "
    SELECT *
    FROM ServiceRequests
    JOIN Clients ON ServiceRequests.ClientID = Clients.ClientID
    JOIN Services ON ServiceRequests.ServiceID = Services.ServiceID
    JOIN ServiceExecutionProgress ON ServiceRequests.ExecutionID = ServiceExecutionProgress.ExecutionID
    JOIN ServiceRequestProgress ON ServiceRequestProgress.RequestStatusID = ServiceRequests.RequestStatusID
    JOIN ActionRequired ON ActionRequired.ActionRequiredID = ServiceRequests.ActionRequiredID
    WHERE ServiceRequests.EmployeeID = '$employeeID'
    AND ServiceRequestProgress.RequestStage = 'Denied'
    ORDER BY ServiceRequests.ServiceRequestID ASC
";
$deniedrecords = getRows($deniedquery);


// Status

$statuses        = getRows("SELECT * FROM ServiceExecutionProgress");
$requestStatuses = getRows("SELECT * FROM ServiceRequestProgress");
$actionRequireds = getRows("SELECT * FROM ActionRequired");

// Badge color helpers
function getApprovalColor($stage) {
    $stage = strtolower($stage);
    if (str_contains($stage, 'approved'))   return 'badge-light-green';
    if (str_contains($stage, 'reviewing'))  return 'badge-light-gray';
    if (str_contains($stage, 'denied'))     return 'badge-red';
    return 'badge-light-gray';
}

function getExecutionColor($stage) {
    $stage = strtolower($stage);
    if (str_contains($stage, 'complete'))       return 'badge-light-green';
    if (str_contains($stage, 'analysis'))       return 'badge-light-purple';
    if (str_contains($stage, 'final review'))   return 'badge-purple';
    if (str_contains($stage, 'awaiting'))       return 'badge-light-red';
    if (str_contains($stage, 'pending'))        return 'badge-light-gray';
    if (str_contains($stage, 'not specified'))  return 'badge-light-gray';
    return 'badge-light-gray';
}

function getActionColor($stage) {
    $stage = strtolower($stage);
    if (str_contains($stage, 'no action'))      return 'badge-light-gray';
    if (str_contains($stage, 'payment made'))   return 'badge-light-green';
    if (str_contains($stage, 'make payment'))   return 'badge-light-red';
    if (str_contains($stage, 'schedule'))       return 'badge-light-yellow';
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


?>

<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service Directory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="page14.css">
    <link rel="stylesheet" href="manager_employee_header.css">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100..900&display=swap" rel="stylesheet">
    <style>
        .accordion-button {
            background-color: #F0F0F0;
            color: #000;
            padding: 12px 20px;
        }
        .accordion-button:not(.collapsed) {
            background-color: #FFC067;
            color: #000;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.2);
        }
        .accordion-button::after {
            filter: brightness(0) invert(0.7);
        }
        .accordion-body {
            background-color: #f0f4f8;
        }
        .accordion-item {
            border: 1px solid #c5d4e3;
            margin-bottom: 6px;
            border-radius: 6px;
            overflow: hidden;
        }
        .client-header {
            font-weight: 700;
            font-size: 1rem;
            padding-right: 12px;
            color: #000;
            border-right: 2px solid rgba(255,255,255,0.3);
            text-transform: uppercase;
            white-space: nowrap;
        }
        .search-bar {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid #c5d4e3;
            border-radius: 8px;
            font-size: 0.95rem;
            margin-bottom: 16px;
            outline: none;
        }
        .search-bar:focus {
            border-color: #14304d;
            box-shadow: 0 0 0 3px rgba(20,48,77,0.1);
        }
        .badge-light-gray   { background-color: #d0d0d0; color: #333; }
        .badge-purple       { background-color: #3d1f6e; color: #c9b8e8; }
        .badge-light-purple { background-color: #c9b8e8; color: #3d1f6e; }
        .badge-light-green  { background-color: #b8e6c1; color: #1a5c2a; }
        .badge-red          { background-color: #820c0c; color: #f29999; }
        .badge-light-red    { background-color: #f29999; color: #820c0c; }
        .badge-light-yellow { background-color: #ffee8c; color: #4a4615; }

        header.navbar { position: relative; z-index: 100; }
        .image { position: relative; z-index: 1; box-shadow: 0 4px 12px rgba(0,0,0,0.3); margin-bottom: 0; }
    </style>
</head>
<body>

    <?php include('../employee_navbar.php'); ?>

    <div class="image">
        <h1 class="welcome-title">Service Request Directory</h1>
        <p class="welcome-message">All active and inactive service requests assigned to you.</p>
    </div>

    <main class="p-4">

        <?php if (isset($_GET['updated'])): ?>
            <div id="updateMessage" style="background-color:#d4edda; color:#155724; padding:10px; margin-bottom:10px; border-radius:5px; border:1px solid #c3e6cb;">
                Status updated successfully!
            </div>
            <script>
                setTimeout(() => {
                    const msg = document.getElementById('updateMessage');
                    if (msg) msg.style.display = 'none';
                }, 2000);
            </script>
        <?php endif; ?>

        <!-------------------ACTIVE/COMPLETED RECORDS-------------------->
        <div class="container-fluid px-3 px-md-4 px-lg-5">
                <h2 class="mb-4">Full List of Service Requests</h2>
                        <h4 class="mb-4">Active and Completed Service Requests</h4>
        </div>
        
        <!-- Search Bar -->
        <input
            type="text"
            id="activeSearch"
            class="search-bar"
            placeholder="Search active requests..."
            oninput="filterAccordion('activeSearch', 'activeAccordion')"
        />

        <!-- Accordion Directory -->
        <div class="accordion" id="activeAccordion">
            <?php if ($records): ?>
                <?php foreach ($records as $index => $record): ?>
                <div class="accordion-item directory-item"
                     data-name="<?= strtolower($record['FirstName'] . ' ' . $record['LastName']) ?>"
                     data-id="<?= $record['ServiceRequestID'] ?>"
                     data-service="<?= strtolower($record['Service_type']) ?>">

                    <!-- HEADER -->
                    <h2 class="accordion-header" id="active-heading<?= $index ?>">
                        <button class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#active-collapse<?= $index ?>"
                                aria-controls="active-collapse<?= $index ?>">
                            <div class="d-flex flex-wrap gap-3 w-100 align-items-center">
                                <span class="client-header"><?= $record['FirstName'] . ' ' . $record['LastName'] ?></span>
                                <span><strong>SR<?= $record['ServiceRequestID'] ?>:</strong> <?= $record['Service_type'] ?></span>
                                <span><strong>Start:</strong> <?= $record['StartDate'] ?></span>
                                <?php if ($record['EndDate']): ?>
                                    <span><strong>End:</strong> <?= $record['EndDate'] ?></span>
                                <?php endif; ?>
                                <span class="badge <?= getApprovalColor($record['RequestStage']) ?>"><?= $record['RequestStage'] ?></span>
                                <span class="badge <?= getExecutionColor($record['ExecutionStage']) ?>"><?= $record['ExecutionStage'] ?></span>
                                <span class="badge <?= getActionColor($record['ActionRequiredStage']) ?>"><?= $record['ActionRequiredStage'] ?></span>
                            </div>
                        </button>
                    </h2>

                    <!-- BODY -->
                    <div id="active-collapse<?= $index ?>"
                         class="accordion-collapse collapse"
                         aria-labelledby="active-heading<?= $index ?>">
                        <div class="accordion-body">
                            <div class="row g-3">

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

                                <!-- Uploaded Files -->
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
                                                   class="btn btn-sm btn-outline-primary flex-shrink-0"
                                                   style="min-width: 90px; text-align: center;">
                                                   View PDF
                                                </a>
                                                <div>
                                                    <div><?= $upload['Description'] ?></div>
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
                                    <label class="form-label fw-bold">Submit Report to Manager</label>
                                    <div>
                                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_m_submit.php?service_id=<?= $record['ServiceRequestID'] ?>"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary"
                                           style="min-width: 90px; text-align: center;">
                                           Submit to Manager
                                        </a>
                                    </div>
                                </div>

                                <!-- Submit to Client -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Submit Report to Client</label>
                                    <div>
                                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_c_submit.php?service_id=<?= $record['ServiceRequestID'] ?>"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary"
                                           style="min-width: 90px; text-align: center;">
                                           Submit to Client
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No service records found.</p>
            <?php endif; ?>
        </div >


    <!------------------------DENIED RECORDS--------------------------->
        <div class="container-fluid px-3 px-md-4 px-lg-5">
            <h2 class="mb-4"></h2>
            <h4 class="mb-4">Denied Service Requests</h4>
        </div>

        <!-- Search Bar -->
        <input
            type="text"
            id="deniedSearch"
            class="search-bar"
            placeholder="Search denied requests..."
            oninput="filterAccordion('deniedSearch', 'deniedAccordion')"
        />

        <!-- Accordion Directory -->
        <div class="accordion" id="deniedAccordion">
        <?php if ($deniedrecords): ?>
            <?php foreach ($deniedrecords as $index => $deniedrecord): ?>
                <div class="accordion-item directory-item"
                    data-name="<?= strtolower($deniedrecord['FirstName'] . ' ' . $deniedrecord['LastName']) ?>"
                    data-id="<?= $deniedrecord['ServiceRequestID'] ?>"
                    data-service="<?= strtolower($deniedrecord['Service_type']) ?>">

                    <!-- HEADER -->
                    <h2 class="accordion-header" id="denied-heading<?= $index ?>">
                        <button class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#denied-collapse<?= $index ?>"
                                aria-controls="denied-collapse<?= $index ?>">
                            <div class="d-flex flex-wrap gap-3 w-100 align-items-center">
                                <span class="client-header"><?= $deniedrecord['FirstName'] . ' ' . $deniedrecord['LastName'] ?></span>
                                <span><strong>SR<?= $deniedrecord['ServiceRequestID'] ?>:</strong> <?= $deniedrecord['Service_type'] ?></span>
                                <span><strong>Start:</strong> <?= $deniedrecord['StartDate'] ?></span>
                                <?php if ($deniedrecord['EndDate']): ?>
                                    <span><strong>End:</strong> <?= $deniedrecord['EndDate'] ?></span>
                                <?php endif; ?>
                                <span class="badge <?= getApprovalColor($deniedrecord['RequestStage']) ?>"><?= $deniedrecord['RequestStage'] ?></span>
                                <span class="badge <?= getExecutionColor($deniedrecord['ExecutionStage']) ?>"><?= $deniedrecord['ExecutionStage'] ?></span>
                                <span class="badge <?= getActionColor($deniedrecord['ActionRequiredStage']) ?>"><?= $deniedrecord['ActionRequiredStage'] ?></span>
                            </div>
                        </button>
                    </h2>

                    <!-- BODY -->
                    <div id="denied-collapse<?= $index ?>"
                         class="accordion-collapse collapse"
                         aria-labelledby="denied-heading<?= $index ?>">
                        <div class="accordion-body">
                            <div class="row g-3">

                                <!-- Update Approval Status -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Update Approval Status</label>
                                    <form method="POST">
                                        <input type="hidden" name="service_id" value="<?= $deniedrecord['ServiceRequestID'] ?>">
                                        <select name="request_status_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <?php foreach ($requestStatuses as $rs): ?>
                                                <option value="<?= $rs['RequestStatusID'] ?>" <?= ($rs['RequestStatusID'] == $deniedrecord['RequestStatusID']) ? 'selected' : '' ?>>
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
                                        <input type="hidden" name="service_id" value="<?= $deniedrecord['ServiceRequestID'] ?>">
                                        <select name="execution_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <?php foreach ($statuses as $status): ?>
                                                <option value="<?= $status['ExecutionID'] ?>" <?= ($status['ExecutionID'] == $deniedrecord['ExecutionID']) ? 'selected' : '' ?>>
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
                                        <input type="hidden" name="service_id" value="<?= $deniedrecord['ServiceRequestID'] ?>">
                                        <select name="action_required_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <?php foreach ($actionRequireds as $ar): ?>
                                                <option value="<?= $ar['ActionRequiredID'] ?>" <?= ($ar['ActionRequiredID'] == $deniedrecord['ActionRequiredID']) ? 'selected' : '' ?>>
                                                    <?= $ar['ActionRequiredStage'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </div>

                                <!-- Uploaded Files -->
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Uploaded Files</label>
                                    <?php
                                        $serviceUploads = $uploadsByService[$deniedrecord['ServiceRequestID']] ?? [];
                                        if (!empty($serviceUploads)):
                                            foreach ($serviceUploads as $upload):
                                    ?>
                                        <div class="d-flex align-items-center gap-3 mb-2">
                                            <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/<?= ltrim($upload['Files'], './') ?>"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-primary flex-shrink-0"
                                               style="min-width: 90px; text-align: center;">
                                                View PDF
                                            </a>
                                            <div>
                                                <div><?= $upload['Description'] ?></div>
                                                <small class="text-muted"><?= $upload['DateUploaded'] ?></small>
                                            </div>
                                        </div>
                                    <?php endforeach; else: ?>
                                        <p class="text-muted fst-italic mb-0">No documents uploaded.</p>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">No service records found.</p>
        <?php endif; ?>
        </div>
    </main>

<!-- Back Button -->

    <div class="button-group-single">
        <button class="custom-btn" onclick="window.location.href='https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_dashboard.php'">
            Employee Dashboard
        </button>
    </div>

    <!-- Footer -->
    <?php include('../footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterAccordion(inputId, scopeSelector) {
        const filter = document.querySelector(`#${inputId}`).value.toLowerCase();
        const items  = document.querySelectorAll(`#${scopeSelector} .directory-item`);

        items.forEach(item => {
            const name    = item.getAttribute('data-name') || '';
            const id      = item.getAttribute('data-id') || '';
            const service = item.getAttribute('data-service') || '';

            if (name.includes(filter) || id.includes(filter) || service.includes(filter)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }
    </script>

</body>
</html>