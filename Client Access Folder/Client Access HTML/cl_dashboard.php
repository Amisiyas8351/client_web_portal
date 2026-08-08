<?php 
require_once('../../dbhelper.php');
require_once('../../uploading_files/filehelper.php');
session_start();

//Retrieving client's first name using their email after they've been logged in and preventing unauthorized access
if (!isset($_SESSION['email'])) {
    header('location: cl_login.php');
    exit();
}

$email = $_SESSION['email'];
$clientID = $_SESSION['clientID'];

//Deleting row from consultation appointments table when a client decides to cancel their appointment
if (isset($_POST['cancel_consultation'])) {
    $consultationAppointmentID = $_POST['cons_appointment_id'];

    $deleteQuery = "DELETE FROM ConsultationAppointments WHERE ConsultationID = '{$consultationAppointmentID}' AND ClientID = '{$clientID}'";

    runQuery($deleteQuery);

    header("Location: cl_dashboard.php");
    exit();
}

$query = "SELECT FirstName FROM Clients WHERE Email = '{$email}'";
$record = getOneRow($query);

//Selecting active consultations
$query2 = "SELECT ConsultationID, ConsultationType, Date_When, Start_time, End_time, Location, ClientNotes, ManagerNotes, CompletionStatus FROM ConsultationAppointments WHERE ClientID = '{$clientID}'
     AND CompletionStatus != 'Complete'
     ORDER BY Date_When ASC, Start_time ASC";
$records2 = getRows($query2);

//Selecting completed consultations
$query4 = "SELECT ConsultationID, ConsultationType, Date_When, Start_time, End_time, Location, ClientNotes, ManagerNotes, CompletionStatus FROM ConsultationAppointments WHERE ClientID = '{$clientID}'
     AND CompletionStatus = 'Complete'
     ORDER BY Date_When ASC, Start_time ASC";
$records4 = getRows($query4);

// Handle additional file upload for an existing service request
if (isset($_POST['submit_additional_file'])) {
    $serviceRequestID = $_POST['service_request_id'];

    // Check file size before uploading
    $maxFileSize = 10 * 1024 * 1024; // 10 MB

    if (!empty($_FILES['file-upload']['name'][0])) {
        foreach ($_FILES['file-upload']['size'] as $index => $fileSize) {
            if ($fileSize > $maxFileSize) {
                echo "<script>
                        alert('One or more files are too large. Maximum file size is 10 MB.');
                        window.history.back();
                      </script>";
                exit();
            }
        }
    }

    if (!empty($_FILES['file-upload']['name'][0])) {
        foreach ($_FILES['file-upload']['name'] as $index => $fileName) {
            if ($_FILES['file-upload']['error'][$index] === 0) {
                $singleFile = [
                    'name' => $_FILES['file-upload']['name'][$index],
                    'type' => $_FILES['file-upload']['type'][$index],
                    'tmp_name' => $_FILES['file-upload']['tmp_name'][$index],
                    'error' => $_FILES['file-upload']['error'][$index],
                    'size' => $_FILES['file-upload']['size'][$index]
                ];

                $originalName = basename($singleFile['name']);
                $safeName = str_replace(' ', '_', $originalName);
                $uniqueName = uniqid() . "_" . $safeName;
                $singleFile['name'] = $uniqueName;

                $fileURL = uploadFile($singleFile, '../../Client_files');

                $uploadQuery = "INSERT INTO ClientUploads (ClientID, ServiceRequestID, Files)
                                VALUES ('{$clientID}', '{$serviceRequestID}', '{$fileURL}')";
                runQuery($uploadQuery);
            }
        }
    }

    header("Location: cl_dashboard.php?success=1&service_id=" . $serviceRequestID);
    exit();
}

// Stamp PaymentDate when client clicks Pay Now
if (isset($_POST['stamp_payment_date']) && isset($_POST['service_request_id'])) {
    $serviceRequestID = $_POST['service_request_id'];
    $paymentMethod    = addslashes($_POST['payment_method']);
    $now              = date('Y-m-d H:i:s');
    $today            = date('Y-m-d');

runQuery("UPDATE Orders 
          SET PaymentDate = '$now', PaymentMethod = '$paymentMethod'
          WHERE ServiceRequestID = '$serviceRequestID'");

    // Mark as Payment Made + set EndDate 
    runQuery("UPDATE ServiceRequests 
              SET ActionRequiredID = 5, EndDate = '$today'
              WHERE ServiceRequestID = '$serviceRequestID'");

    header("Location: cl_order_summary.php?service_id=" . $serviceRequestID);
    exit();
}

//Selecting all active services info and statuses for this client
$activeServicesQuery = "SELECT 
                    sr.ServiceRequestID,
                    sr.ServiceID,
                    sr.Notes,
                    s.Service_type,
                    s.Price,
                    ar.ActionRequiredStage,
                    srp.RequestStage,
                    sep.ExecutionStage
                  FROM ServiceRequests sr
                  JOIN Services s ON sr.ServiceID = s.ServiceID
                  JOIN ActionRequired ar ON sr.ActionRequiredID = ar.ActionRequiredID
                  JOIN ServiceRequestProgress srp ON sr.RequestStatusID = srp.RequestStatusID
                  JOIN ServiceExecutionProgress sep ON sr.ExecutionID = sep.ExecutionID
                  WHERE sr.ClientID = '{$clientID}'
                  AND ar.ActionRequiredStage != 'Payment Made'";

$activeServices = getRows($activeServicesQuery);

//Retreiving service history details once the client's service is complete
$completedServiceQuery = "SELECT sr.EndDate, rfcr.PDF_URL, rfcr.Description, s.Service_type FROM ServiceRequests sr JOIN ReportsForClientReview rfcr ON sr.ServiceRequestID = rfcr.ServiceRequestID JOIN Services s ON sr.ServiceID = s.ServiceID JOIN ServiceExecutionProgress sep ON sr.ExecutionID = sep.ExecutionID JOIN ActionRequired ar ON sr.ActionRequiredID = ar.ActionRequiredID WHERE ActionRequiredStage = 'Payment Made' AND sr.ClientID = '{$clientID}'";

//ORDER BY sr.EndDate //when that column is populated with date values
    
$serviceHist = getRows($completedServiceQuery);

//Badge Styling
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
    if (str_contains($stage, 'no action'))    return 'badge-light-gray';
    if (str_contains($stage, 'payment made')) return 'badge-light-green';
    if (str_contains($stage, 'make payment')) return 'badge-light-red';
    if (str_contains($stage, 'schedule'))     return 'badge-light-yellow';
    return 'badge-light-gray';
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

        <title>Client Dashboard</title>

        <link rel="stylesheet" href="../Client Access CSS/cl_dashboard.css">
        <link rel="stylesheet" href="../../employee_access_portal/header.footer.css">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    </head>
    <style>
        .badge-light-gray { background-color: #d0d0d0; color: #333; }
        .badge-purple { background-color: #3d1f6e; color: #c9b8e8; }
        .badge-light-purple { background-color: #c9b8e8; color: #3d1f6e; }
        .badge-light-green { background-color: #b8e6c1; color: #1a5c2a; }
        .badge-red { background-color: #820c0c; color: #f29999; }
        .badge-light-red { background-color: #f29999; color: #820c0c; }
        .badge-light-yellow { background-color: #ffee8c; color: #4a4615; }
    </style>
    <body>
        <!-- navbar -->
        <?php include('../../client_navbar.php'); ?>

        <div class = "image">
            <h1 class = "welcome-title">Welcome to Your Client Dashboard,
                <?php 
                    // displays if someone is logged in, doesn't do anything if not
                    echo $record['FirstName'];
                ?>
            </h1>
            <p class = "welcome-message">Manage your services, view appointments, and access your documents all in one place.</p>
        </div>
        <div class="container">
            <div class="content-wrapper">
                <div class="button-group-single">
                    <a href = "cl_schedule_cons.php">
                        <button class="custom-btn">Schedule Consultation</button>
                    </a>

                    <a href = "cl_service_request.php">
                        <button class="custom-btn">Request a Service</button>
                    </a>
                </div>
                <br>
                <br>
                <br>
                <!-- Notes Modal for Upcoming Consultations -->
                <div id="notesModal" class="notes-modal-overlay">
                    <div class="notes-modal-box">
                        <p class="notes-modal-title">Appointment Notes</p>

                        <p class="notes-section-label">Client Notes</p>
                        <div class="notes-client-text" id="modalClientNotes">No notes from client.</div>

                        <p class="notes-section-label">Manager Notes</p>
                        <div class="notes-client-text" id="modalManagerNotes">No notes from manager.</div>

                        <button type="button" class="btn-close-modal" onclick="closeNotesModal()">Close</button>
                    </div>
                </div>

                <!-- Notes Modal for Active Services -->
                <div id="notesModalServices" class="notes-modal-overlay">
                    <div class="notes-modal-box">
                        <p class="notes-modal-title">Notes for Service</p>

                        <p class="notes-section-label">Client Notes</p>
                        <div class="notes-client-text" id="modalClientServiceNotes">No notes from client.</div>

                        <button type="button" class="btn-close-modal" onclick="closeServiceNotesModal()">Close</button>
                    </div>
                </div>

                <!-- Notes Modal for Completed Services -->
                <div id="notesModalCompletedServices" class="notes-modal-overlay">
                    <div class="notes-modal-box">
                        <p class="notes-modal-title">Notes for Completed Service</p>

                        <p class="notes-section-label">Employee Notes</p>
                        <div class="notes-client-text" id="modalEmployeeNotes">No notes from employee.</div>

                        <button type="button" class="btn-close-modal" onclick="closeCompletedServiceNotesModal()">Close</button>
                    </div>
                </div>

                <!-- Upcoming Consultations -->
                <div class="section">
                    <h2 class="section-title-centered">Upcoming Consultations</h2>
                    <div class="consultations-container">
                        <!-- Upcoming Appointments -->
                        <div class="subsection">
                            <?php if (!empty($records2)) { ?>
                                <ul class="appointments-list">
                                    <?php foreach ($records2 as $appointment) { //PHP For each loop ?>
                                        <li class="appointment-item">
                                            <div class="appointment-info">
                                                <div>
                                                    <p class="appointment-service">
                                                        <?php echo $appointment['ConsultationType']; ?>
                                                    </p>
                                                    <p class="appointment-details">
                                                        Scheduled for:
                                                        <b>
                                                            <?php echo date("F j, Y, g:i A", strtotime($appointment['Date_When'] . " " . $appointment['Start_time'])); ?>
                                                        </b>
                                                    </p>
                                                    <p class="appointment-location">
                                                        <?php echo $appointment['Location']; ?>
                                                    </p>
                                                </div>
                                                <form method = "POST" action = "cl_dashboard.php">
                                                    <input type = "hidden" name = "cons_appointment_id" value = "<?php echo $appointment['ConsultationID']; ?>">
                                                    <button class="cancel-btn" type = "submit" name = "cancel_consultation" onclick="return confirm('Are you sure you want to cancel this consultation appointment?');">
                                                        Cancel
                                                    </button>

                                                    <!-- Notes Button -->
                                                    <button 
                                                        type="button"
                                                        class="btn-notes"
                                                        onclick="openNotesModal(
                                                            '<?php echo addslashes($appointment['ClientNotes'] ?? ''); ?>',
                                                            '<?php echo addslashes($appointment['ManagerNotes'] ?? ''); ?>'
                                                        )">
                                                        Notes
                                                    </button>
                                                </form>
                                            </div>
                                        </li>
                                    <?php } ?>
                                </ul>
                            <?php } else { ?>
                                <ul class="appointments-list">
                                    <li class="appointment-item">
                                        <div class="appointment-info">
                                            <div>
                                                <p class="no-consultations">No upcoming consultations.</p>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            <?php } ?>                          
                        </div>                     
                    </div>
                </div>

                <!-- Completed Consultations -->
                <div class="section">
                    <h2 class="section-title-centered">Completed Consultations</h2>
                    <div class="consultations-container">
                        <div class="subsection">
                            <?php if (!empty($records4)) { ?>
                                <ul class="appointments-list">
                                    <?php foreach ($records4 as $appointment) { //PHP For each loop ?>
                                        <li class="appointment-item">
                                            <div class="appointment-info">
                                                <div>
                                                    <p class="appointment-service">
                                                        <?php echo $appointment['ConsultationType']; ?>
                                                    </p>
                                                    <p class="appointment-details">
                                                        Completed on:
                                                        <b>
                                                            <?php echo date("F j, Y, g:i A", strtotime($appointment['Date_When'] . " " . $appointment['End_time'])); ?>
                                                        </b>
                                                    </p>
                                                    <p class="appointment-location">
                                                        <?php echo $appointment['Location']; ?>
                                                    </p>
                                                </div>
                                                <!-- Notes Button -->
                                                <button 
                                                    type="button"
                                                    class="btn-notes"
                                                    onclick="openNotesModal(
                                                        '<?php echo addslashes($appointment['ClientNotes'] ?? ''); ?>',
                                                        '<?php echo addslashes($appointment['ManagerNotes'] ?? ''); ?>'
                                                    )">
                                                    View Final Notes
                                                </button>
                                            </div>
                                        </li>
                                    <?php } ?>
                                </ul>
                            <?php } else { ?>
                                <ul class="appointments-list">
                                    <li class="appointment-item">
                                        <div class="appointment-info">
                                            <div>
                                                <p class="no-consultations">No completed consultations.</p>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            <?php } ?>                          
                        </div>                     
                    </div>
                </div>

                <!-- Active Services -->
                <h2 class="section-title-centered">Active Services</h2>
                <div class="section">
                    <div class="table-container">
                        <table class="progress-table">
                            <thead>
                                <tr>
                                    <th>Service Req. ID</th>
                                    <th>Service</th>
                                    <th>Cost</th>
                                    <th>Request Status</th>
                                    <th>Execution Status</th>
                                    <th>Action Required</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody id="service-body">
                                <?php if (!empty($activeServices)): ?>
                                    <?php foreach ($activeServices as $activeService): ?>
                                        <tr>
                                            <td><?php echo $activeService['ServiceRequestID']; ?></td>
                                            <td><?php echo $activeService['Service_type']; ?></td>
                                            <td>$<?php echo $activeService['Price']; ?></td>
                                            <td>
                                                <span class="badge <?= getApprovalColor($activeService['RequestStage']) ?>">
                                                    <?php echo $activeService['RequestStage']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge <?= getExecutionColor($activeService['ExecutionStage']) ?>">
                                                    <?php echo $activeService['ExecutionStage']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge <?= getActionColor($activeService['ActionRequiredStage']) ?>">
                                                    <?php echo $activeService['ActionRequiredStage']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <!-- Notes Button -->
                                                <button 
                                                    type="button"
                                                    class="btn-notes"
                                                    onclick="openServiceNotesModal(
                                                        '<?php echo addslashes($activeService['Notes'] ?? ''); ?>'
                                                    )">
                                                    Notes
                                                </button>
                                            </td>
                                        </tr>

                                        <?php if ($activeService['ActionRequiredStage'] == 'Upload Additional Documents'): ?>
                                            <tr>
                                                <td colspan="7">
                                                    <form action="cl_dashboard.php" method="POST" enctype="multipart/form-data" class="upload-files-form">
                                                        <input type="hidden" name="service_request_id" value="<?php echo $activeService['ServiceRequestID']; ?>">
                                                        <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
                                                        <!--Changing name "file-upload" to "file-upload[]" to allow php to recieve an array of files in $_FILES-->
                                                        <input class="service-action-btn file-input-control" type="file" name="file-upload[]" required accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg" multiple>
                                                        <button type="submit" name="submit_additional_file" class="service-action-btn">Submit Files</button>
                                                    </form>
                                                    <p class="helper-text">Accepted file formats: PDF, DOC, DOCX, JPG, PNG (Max 10MB per file)</p>
                                                    <div class="success-message-center">
                                                        <?php if (isset($_GET['success']) && isset($_GET['service_id']) && $_GET['service_id'] == $activeService['ServiceRequestID']): ?>
                                                            <p>Successfully uploaded file(s).</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if ($activeService['ActionRequiredStage'] == 'Make Payment'): ?>
                                            <tr>
                                                <td colspan="7">
                                                    <div class="payment-btn-wrap">
                                                        <button type="button" class="service-action-btn" style="margin-top: 30px;" onclick="showPayment<?= $activeService['ServiceRequestID'] ?>()">
                                                            Make Payment
                                                        </button>
                                                    </div>
                                                    <div id="payment-section-<?= $activeService['ServiceRequestID'] ?>" style="display:none; margin-top:20px; text-align:center;">
                                                        <select class="form-select" style="max-width:300px; margin:auto;" onchange="enablePayNow<?= $activeService['ServiceRequestID'] ?>(this)">
                                                            <option value="">Select Payment Method</option>
                                                            <option value="PayPal">PayPal</option>
                                                        </select>
                                                        <br>
                                                        <!-- PaymentDate is stamped server-side -->
                                                        <form method="POST" action="cl_dashboard.php">
                                                            <input type="hidden" name="service_request_id" value="<?= $activeService['ServiceRequestID'] ?>">
                                                            <input type="hidden" name="payment_method" id="method-<?= $activeService['ServiceRequestID'] ?>" value="">
                                                            <input type="hidden" name="stamp_payment_date" value="1">
                                                            <button type="submit" id="pay-btn-<?= $activeService['ServiceRequestID'] ?>" class="service-action-btn" style="display:none; margin-top:20px;">
                                                                Pay Now
                                                            </button>
                                                        </form>
                                                    </div>
                                                    <script>
                                                        function showPayment<?= $activeService['ServiceRequestID'] ?>() {
                                                            document.getElementById("payment-section-<?= $activeService['ServiceRequestID'] ?>").style.display = "block";
                                                        }
                                                        function enablePayNow<?= $activeService['ServiceRequestID'] ?>(select) {
                                                            const btn = document.getElementById("pay-btn-<?= $activeService['ServiceRequestID'] ?>");
                                                            const methodInput = document.getElementById("method-<?= $activeService['ServiceRequestID'] ?>");
                                                            if (select.value) {
                                                                methodInput.value = select.value;
                                                                btn.style.display = "inline-block";
                                                            } else {
                                                                btn.style.display = "none";
                                                            }
                                                        }
                                                    </script>
                                                </td>
                                            </tr>
                                        <?php endif; ?>

                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7">No active services.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Service History -->
                <div class="section">
                    <h2 class="section-title-centered">Completed Services</h2>
                    <div class="history-container">
                        <?php if (!empty($serviceHist)) { ?>
                            <ul class="history-list">
                                <?php foreach ($serviceHist as $history) { ?>
                                    <li class="history-item">
                                        <div class="history-content">
                                            <div class="history-details">
                                                <p class="history-service">
                                                    <?php echo $history['Service_type']; ?>
                                                </p>
                                                <p class="history-info">
                                                    <span class="info-label">Date Completed: <?php echo $history['EndDate']; ?>
                                                    </span>
                                                </p>
                                            </div>
                                            <?php //targeting uploaded documents for client review through client report submissions folder which is already targeted in the PDF_URL column "ClientReportSubmissions/SampleTaxForms.pdf" inside of the ReportsForClientReview table, the full link would look like this: "../../employee_access_portal/ClientReportSubmissions/SampleTaxForms.pdf", added into the button ?>
                                            <?php if (!empty($history['PDF_URL'])) { ?>
                                                <a href="../../employee_access_portal/<?php echo $history['PDF_URL']; ?>" target="_blank">
                                                    <button type="button" class="custom-btn-view-docs">View Documents</button>
                                                </a>

                                                <!-- Notes Button -->
                                                <button 
                                                    type="button"
                                                    class="btn-notes"
                                                    onclick="openCompletedServiceNotesModal(
                                                        '<?php echo addslashes($history['Description'] ?? ''); ?>'
                                                    )">
                                                    Notes
                                                </button>

                                            <?php } else { ?>
                                                <button type="button" class="custom-btn" disabled>No Document Available</button>
                                            <?php } ?>
                                        </div>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } else { ?>
                            <ul class="history-list">
                                <li>
                                    <div class="history-content">
                                        <div class="history-details">
                                            <p class="no-completed-service">No completed services.</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        <?php } ?>
                    </div>
                </div>    
            </div>
        </div>

        <script>

            // Client & manager consultation notes modal 
            function openNotesModal(clientNotes, managerNotes) {
                document.getElementById('modalClientNotes').textContent = clientNotes || 'No notes from client.';
                document.getElementById('modalManagerNotes').textContent = managerNotes || 'No notes from manager.';
                document.getElementById('notesModal').classList.add('open');
            }

            function closeNotesModal() {
                document.getElementById('notesModal').classList.remove('open');
            }

            // Client active services notes modal
            function openServiceNotesModal(clientServiceNotes) {
                document.getElementById('modalClientServiceNotes').textContent = clientServiceNotes || 'No notes from client.';
                document.getElementById('notesModalServices').classList.add('open');
            }

            function closeServiceNotesModal() {
                document.getElementById('notesModalServices').classList.remove('open');
            }

            // Employee completed services modal
            function openCompletedServiceNotesModal(employeeNotes) {
                document.getElementById('modalEmployeeNotes').textContent = employeeNotes || 'No notes from employee.';
                document.getElementById('notesModalCompletedServices').classList.add('open');
            }

            function closeCompletedServiceNotesModal(employeeNotes) {
                document.getElementById('notesModalCompletedServices').classList.remove('open');
            }

            document.getElementById('notesModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeNotesModal();
                }
            });

            document.getElementById('notesModalServices').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeServiceNotesModal();
                }
            });

            document.getElementById('notesModalCompletedServices').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeCompletedServiceNotesModal();
                }
            });
        </script>

        <!-- Footer -->
        <?php include('../../footer.php'); ?>
    </body>
</html>