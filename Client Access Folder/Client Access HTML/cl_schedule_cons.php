<?php 
require_once('../../dbhelper.php'); 
session_start();

// Protect page using clientID
if (!isset($_SESSION['clientID'])) {
    header('Location: cl_login.php');
    exit();
}

$clientID = $_SESSION['clientID'];

// Available appointment start times
$availableTimes = [
    "08:00:00" => "8:00 AM",
    "08:30:00" => "8:30 AM",
    "09:00:00" => "9:00 AM",
    "09:30:00" => "9:30 AM",
    "10:00:00" => "10:00 AM",
    "10:30:00" => "10:30 AM",
    "11:00:00" => "11:00 AM",
    "11:30:00" => "11:30 AM",
    "12:00:00" => "12:00 PM",
    "12:30:00" => "12:30 PM",
    "13:00:00" => "1:00 PM",
    "13:30:00" => "1:30 PM",
    "14:00:00" => "2:00 PM",
    "14:30:00" => "2:30 PM",
    "15:00:00" => "3:00 PM",
    "15:30:00" => "3:30 PM",
    "16:00:00" => "4:00 PM"
];

// Get already requested appointments
// Only block appointments that aren't complete
$bookedQuery = "SELECT 
                    DATE_FORMAT(Date_When, '%Y-%m-%d') AS booked_date,
                    TIME_FORMAT(Start_time, '%H:%i:%s') AS booked_time
                FROM ConsultationAppointments
                WHERE LOWER(TRIM(CompletionStatus)) <> 'Complete'";

$bookedRows = getRows($bookedQuery);

// Group booked times by date
$bookedTimesByDate = [];

foreach ($bookedRows as $row) {
    $date = $row['booked_date'];
    $time = $row['booked_time'];

    if (!isset($bookedTimesByDate[$date])) {
        $bookedTimesByDate[$date] = [];
    }

    $bookedTimesByDate[$date][] = $time;
}

// Insert appointment after form submit
if (isset($_POST['submit'])) {
    $consultation_type = $_POST['consultation-type'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $location = $_POST['location'];
    $notes = addslashes($_POST['notes']);

    // Make sure submitted time is a real option
    if (!isset($availableTimes[$time])) {
        echo "<script>
                alert('Invalid appointment time selected.');
                window.history.back();
              </script>";
        exit();
    }

    // Check if date/time is already booked before inserting
    $checkQuery = "SELECT ConsultationID
                   FROM ConsultationAppointments
                   WHERE Date_When = '{$date}'
                   AND Start_time = '{$time}'
                   AND LOWER(TRIM(CompletionStatus)) <> 'Complete'";

    $existingAppointment = getOneRow($checkQuery);

    if (!empty($existingAppointment)) {
        echo "<script>
                alert('Sorry, that date and time is already booked. Please choose another time.');
                window.history.back();
              </script>";
        exit();
    }

    $query = "INSERT INTO ConsultationAppointments 
                (ConsultationType, ClientID, Date_When, Start_Time, Location, ClientNotes, CompletionStatus) 
              VALUES 
                ('{$consultation_type}', '{$clientID}', '{$date}', '{$time}', '{$location}', '{$notes}', 'Client Requested')";

    runQuery($query);

    header('Location: cl_schedule_cons.php?success=1');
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">

    <title>Schedule Consultation</title>

    <link rel="stylesheet" href="../Client Access CSS/cl_schedule_cons.css">
    <link rel="stylesheet" href="../../employee_access_portal/header.footer.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>

    <!-- navbar -->
    <?php include('../../client_navbar.php'); ?>

    <div class="image">
        <h1 class="welcome-title">Schedule a Free Consultation</h1>
        <p class="welcome-message">Schedule a consultation with us to discuss your needs and determine the best next steps.</p>
    </div>

    <div class="container">
        <div class="content-wrapper">
            <h1 class="main-title">
                Consultation Form
            </h1>

            <p class = "center-success-message">
                <?php
                    if (isset($_GET['success'])) {
                        echo "<p>Successfully scheduled consultation appointment.</p>";
                    }
                ?>
            </p>

            <div class="section">
                <div class="form-container">

                    <form class="appointment-form" action="cl_schedule_cons.php" method="POST">

                        <!-- Reason for Meeting Dropdown -->
                        <div class="form-group">
                            <label for="meeting-reason" class="form-label">Type of Consultation*</label>

                            <select name="consultation-type" id="meeting-reason" class="form-select" required>
                                <option value="">Select type of consultation</option>
                                <option value="Individual Tax Filings">Individual Tax Filings Consultation</option>
                                <option value="Business Tax Filings">Business Tax Filings Consultation</option>
                                <option value="Business Tax Planning">Business Tax Planning Consultation</option>
                                <option value="401k Tax Planning">401k Tax Planning Consultation</option>
                                <option value="Estate Tax Planning">Estate Tax Planning Consultation</option>
                                <option value="Business Quarterly Tax Reports">Business Quarterly Tax Reports Consultation</option>
                            </select>
                        </div>

                        <!-- Choosing Date -->
                        <div class="form-group">
                            <label for="appointment-date" class="form-label">Select from Available Dates*</label>

                            <input 
                                name="date" 
                                class="input-box-date" 
                                type="date" 
                                id="appointment-date" 
                                required
                            >
                        </div>

                        <!-- Choosing Time -->
                        <div class="form-group">
                            <label for="time" class="form-label">Select a Time*</label>

                            <select name="time" id="time" class="time-select" required>
                                <option value="" disabled selected>--Select a time--</option>

                                <?php foreach ($availableTimes as $timeValue => $timeLabel) { ?>
                                    <option value="<?php echo $timeValue; ?>">
                                        <?php echo $timeLabel; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Location Input -->
                        <div class="form-group">
                            <label for="location" class="form-label">Preferred Location for Consultation*</label>

                            <select name="location" id="location" class="form-select" required>
                                <option value="">Select a location</option>
                                <option value="Virtual">Virtual</option>
                                <option value="In-Person">In-Person</option>
                            </select>
                        </div>

                        <!-- Notes Input Field -->
                        <div class="form-group">
                            <label for="notes" class="form-label">Notes</label>

                            <textarea 
                                id="notes"
                                name="notes" 
                                class="form-textarea" 
                                rows="6"
                                maxlength="100"
                                placeholder="Enter any additional notes, questions, or topics you would like to discuss during the appointment..."
                            ></textarea>

                            <p id="notes-counter">0 / 100 characters</p>
                        </div>

                        <!-- Schedule Appointment Button -->
                        <div class="form-group">
                            <button name="submit" type="submit" class="schedule-btn">
                                Schedule Appointment
                            </button>
                        </div>

                    </form>

                    <div class="divider" style="text-align: center;"> 

                        <div class="button-group-single" style="margin-top: -20px;">
                            <a href="cl_dashboard.php">
                                <button class="custom-btn">Back to Dashboard</button>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        const bookedTimesByDate = <?php echo json_encode($bookedTimesByDate); ?>;

        const dateInput = document.getElementById("appointment-date");
        const timeSelect = document.getElementById("time");

        const notes = document.getElementById("notes");
        const notesCounter = document.getElementById("notes-counter");

        // Restrict past dates
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, "0");
        const dd = String(today.getDate()).padStart(2, "0");
        const todayString = `${yyyy}-${mm}-${dd}`;

        dateInput.min = todayString;

        // Character counter
        notes.addEventListener("input", function () {
            notesCounter.textContent = notes.value.length + " / 100 characters";
        });

        function updateAvailableTimes() {
            const selectedDate = dateInput.value;
            const bookedTimes = bookedTimesByDate[selectedDate] || [];

            timeSelect.value = "";

            for (let option of timeSelect.options) {
                option.textContent = option.textContent
                    .replace(" - Booked", "")
                    .replace(" - Passed", "");

                if (option.value === "") {
                    option.disabled = true;
                    continue;
                }

                let isBooked = bookedTimes.includes(option.value);
                let isPassed = false;

                // Only check passed times if the selected date is today
                if (selectedDate === todayString) {
                    const selectedDateTime = new Date(`${selectedDate}T${option.value}`);
                    const now = new Date();

                    if (selectedDateTime <= now) {
                        isPassed = true;
                    }
                }

                if (isBooked) {
                    option.disabled = true;
                    option.textContent = option.textContent + " - Booked";
                } else if (isPassed) {
                    option.disabled = true;
                    option.textContent = option.textContent + " - Passed";
                } else {
                    option.disabled = false;
                }
            }
        }

        dateInput.addEventListener("change", updateAvailableTimes);

        updateAvailableTimes();
    </script>

    <!-- Footer -->
    <?php include('../../footer.php'); ?>
</body>
</html>