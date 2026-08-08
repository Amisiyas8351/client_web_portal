<?php
require_once('../../dbhelper.php'); 
require_once('../../uploading_files/filehelper.php');
session_start();

// Protect page so only logged-in clients can submit requests
if (!isset($_SESSION['clientID'])) {
    header('Location: cl_login.php');
    exit();
}

// Retrieving All Service Details dynamically
$allServices = getRows("SELECT ServiceID, Service_type, Description, Duration, Price FROM Services ORDER BY ServiceID");


// Handle form submission
if (isset($_POST['submit'])) {
    $clientID = $_SESSION['clientID'];
    $serviceID = $_POST['select-options'];
    $notes = addslashes($_POST['notes-text']);

    // Check file size before inserting request into database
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

    // Get fixed service price from Services table
    $serviceRow = getOneRow("SELECT Price FROM Services WHERE ServiceID = '{$serviceID}'");
    $cost = $serviceRow['Price'];

    // Get default request stage ID & name for all new service requests
    $requestStage = getOneRow("SELECT RequestStatusID, RequestStage FROM ServiceRequestProgress WHERE RequestStage = 'Reviewing Request'");
    $requestStageID = $requestStage['RequestStatusID'];
    $requestStageName = $requestStage['RequestStage'];

    // Get default execution stage ID & name for all new service requests
    $executionStage = getOneRow("SELECT ExecutionID, ExecutionStage FROM ServiceExecutionProgress WHERE ExecutionStage = 'Not Specified'");
    $executionStageID = $executionStage['ExecutionID'];
    $executionStageName = $executionStage['ExecutionStage'];

    // Get default action required stage ID & name for all new service requests
    $actionRequiredStage = getOneRow("SELECT ActionRequiredID, ActionRequiredStage FROM ActionRequired WHERE ActionRequiredStage = 'No Action Required'");
    $actionRequiredID = $actionRequiredStage['ActionRequiredID'];
    $actionRequiredStageName = $actionRequiredStage['ActionRequiredStage'];

    // Insert the new service request into ServiceRequests
    $query = "INSERT INTO ServiceRequests 
                (ClientID, ServiceID, RequestStatusID, ExecutionID, Notes, ActionRequiredID)
              VALUES 
                ('{$clientID}', '{$serviceID}', '{$requestStageID}', '{$executionStageID}', '{$notes}', '{$actionRequiredID}')";

    runQuery($query);

    // Get the new ServiceRequestID that was just created
    $serviceRequestID = getOneRow("SELECT MAX(ServiceRequestID) AS ServiceRequestID
                                   FROM ServiceRequests
                                   WHERE ClientID = '{$clientID}'")['ServiceRequestID'];

    // Upload all selected files into ClientUploads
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

                // Make each uploaded file name unique
                $originalName = basename($singleFile['name']);
                $safeName = str_replace(' ', '_', $originalName);
                $uniqueName = uniqid() . "_" . $safeName;
                $singleFile['name'] = $uniqueName;

                // Upload file and store returned file path
                $fileURL = uploadFile($singleFile, '../../Client_files');

                // Store each uploaded file in ClientUploads
                $uploadQuery = "INSERT INTO ClientUploads 
                                    (ClientID, ServiceRequestID, Files)
                                VALUES 
                                    ('{$clientID}', '{$serviceRequestID}', '{$fileURL}')";

                runQuery($uploadQuery);
            }
        }
    }

    header('Location: cl_confirm_request.php?success=1');
    exit();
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
        
        <title>Request Service</title>
        <link rel="stylesheet" href="../Client Access CSS/cl_service_request.css">
        <link rel="stylesheet" href="../../employee_access_portal/header.footer.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    </head>
    <body>
        <!-- navbar -->
        <?php include('../../client_navbar.php'); ?>

        <div class = "image">
            <h1 class = "welcome-title">Request Service</h1>
            <p class = "welcome-message">We offer a wide range of financial services tailored to meet the unique needs of every client. Our goal is to help you achieve financial stability, reach your goals, and build a secure future through effective financial management.</p>
        </div>

        <div class="container">
            <div class="content-wrapper">
                <h1 class="main-title">Service Request Form</h1>

                <!-- Form -->
                <div class="section">
                    <div class="form-container">
                        <form class="appointment-form" action="cl_service_request.php" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="meeting-reason" class="form-label">Service Details:</label>
                                <div class="service-details">
                                    <?php foreach ($allServices as $service): ?>
                                        <div class="specific-service">
                                            <p class="p-margin"><b>Service Name: </b><?php echo $service['Service_type'] ?></p>
                                            <p><b>ServiceID:</b> <?php echo $service['ServiceID'] ?></p>
                                            <p><b>Anticipated Duration:</b> ~<?php echo $service['Duration'] ?></p>
                                            <p><b>Cost of Service:</b> $<?php echo $service['Price'] ?></p>
                                            <p><b>Service Summary:</b> <?php echo $service['Description'] ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <label for="meeting-reason" class="form-label">Type of Service*</label>
                                <select name="select-options" id="meeting-reason" class="form-select" required>
                                    <option value="">Select type of service</option>
                                    <?php foreach ($allServices as $service): ?>
                                        <option value="<?php echo $service['ServiceID'] ?>">
                                            <?php echo $service['Service_type'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Notes Input Field -->
                            <div class="form-group">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea 
                                    id="notes" 
                                    class="form-textarea" 
                                    rows="6"
                                    maxlength="100"
                                    placeholder="Enter any additional notes, questions, or topics you would like to discuss during the appointment..."
                                    name="notes-text"
                                ></textarea>
                                <p id="notes-counter">0 / 100 characters</p>
                            </div>

                            <script>
                                const notes = document.getElementById("notes");
                                const notesCounter = document.getElementById("notes-counter");

                                notes.addEventListener("input", function () {
                                    notesCounter.textContent = notes.value.length + " / 100 characters";
                                });
                            </script>

                            <label for="file-upload-prompt" class="form-label">
                                Please Upload Files Related to your Service*
                                <p class="file-helper-text" style="margin-top: 10px;">
                                    Accepted file formats: PDF, DOC, DOCX, JPG, PNG (Max 10MB per file)
                                </p>
                            
                            </label>

                            <!-- File Upload Buttons --> <!--TRY DEALING WITH UPLOADING A SINGLE FILE BEFORE GETTING TO MULTIPLE FILES-->
                            <div class="button-group">
                                <input type="hidden" name="MAX_FILE_SIZE" value="10485760"> <!--enforcing file size-->
                                <input type="file" class="dark-buttons" style = "width: 34.8%; text-align: center;" name="file-upload[]" required id = "file-upload" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg" multiple>
                                </input>
                                
                                <button name = "submit" type="submit" class="dark-buttons">
                                    Request Service
                                </button>
                            </div>
                        </form>
                        <div class="divider" style = "text-align: center;">
                            <div class="button-group-single" style = "margin-top: -20px;">
                                <a href = "cl_dashboard.php">
                                    <button class="custom-btn">Back to Dashboard</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php include('../../footer.php'); ?>
    </body>
</html>