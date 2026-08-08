<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['managerID'])) {
    header('Location: m_acc_login.php');
    exit();
}

// Save Manager Notes 
if (isset($_POST['submit']) && $_POST['submit'] === 'save_notes') {
    $id    = addslashes($_POST['edit_id']);
    $notes = addslashes($_POST['manager_notes']);
    $query = "UPDATE ConsultationAppointments
              SET ManagerNotes = '$notes'
              WHERE ConsultationID = '$id';";
    runQuery($query);
    header('Location: m_appointment_requests.php?success=notes_saved');
    exit;
}

// Handle inline Reschedule
if (isset($_POST['submit']) && $_POST['submit'] === 'reschedule') {
    $id      = addslashes($_POST['edit_id']);
    $newDate = addslashes($_POST['new_date']);
    $newTime = addslashes($_POST['new_time']);
    $query = "UPDATE ConsultationAppointments
              SET Date_When  = '$newDate',
                  Start_Time = '$newTime'
              WHERE ConsultationID = '$id';";
    runQuery($query);
    header('Location: m_appointment_requests.php?success=rescheduled');
    exit;
}

// Handle Complete 
if (isset($_POST['submit']) && $_POST['submit'] === 'complete') {
    $id = addslashes($_POST['edit_id']);
    $query = "UPDATE ConsultationAppointments
              SET CompletionStatus = 'complete'
              WHERE ConsultationID = '$id';";
    runQuery($query);
    header('Location: m_appointment_requests.php?success=completed');
    exit;
}

// Fetch ACTIVE appointments 
$activeQuery =
  "SELECT
       mr.ConsultationID,
       CONCAT(c.FirstName, ' ', c.LastName) AS full_name,
       c.Email,
       c.PhoneNumber,
       mr.Date_When,
       mr.Start_Time AS meeting_time,
       mr.Location,
       mr.ConsultationType,
       mr.ClientNotes,
       mr.ManagerNotes
   FROM ConsultationAppointments mr
   JOIN Clients c ON mr.ClientID = c.ClientID
   WHERE mr.CompletionStatus IS NULL OR mr.CompletionStatus != 'complete'
   ORDER BY mr.Date_When ASC, mr.Start_Time ASC;";
$records = getRows($activeQuery);

// Fetch COMPLETED appointments 
$completedQuery =
  "SELECT
       mr.ConsultationID,
       CONCAT(c.FirstName, ' ', c.LastName) AS full_name,
       c.Email,
       c.PhoneNumber,
       mr.Date_When,
       mr.Start_Time AS meeting_time,
       mr.Location,
       mr.ConsultationType,
       mr.ClientNotes,
       mr.ManagerNotes
   FROM ConsultationAppointments mr
   JOIN Clients c ON mr.ClientID = c.ClientID
   WHERE mr.CompletionStatus = 'complete'
   ORDER BY mr.Date_When DESC, mr.Start_Time DESC;";
$completedRecords = getRows($completedQuery);

$editId = isset($_GET['edit']) ? $_GET['edit'] : null;

// Helper: format date as "May 4, 2026"
function fmtDate($d) {
    return $d ? date('F j, Y', strtotime($d)) : 'N/A';
}

// Helper: format time as 12-hour "1:00 PM"
function fmtTime($t) {
    return $t ? date('g:i A', strtotime($t)) : 'N/A';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
        integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2"
        crossorigin="anonymous">
  <title>Appointment Requests</title>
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
    <h1 class="welcome-title">Consultation Requests</h1>
    <p class="welcome-message">View and reschedule incoming client consultation requests below.</p>
  </div>

  <!-- Notes Modal -->
  <div id="notesModal" class="notes-modal-overlay">
    <div class="notes-modal-box">
      <p class="notes-modal-title">Appointment Notes</p>
      <p class="notes-modal-client" id="modalClientName"></p>

      <p class="notes-section-label">Client Notes</p>
      <div class="notes-client-text" id="modalClientNotes">No notes from client.</div>

      <form method="POST" action="m_appointment_requests.php">
        <input type="hidden" name="submit"  value="save_notes">
        <input type="hidden" name="edit_id" id="modalEditId">

        <p class="notes-section-label">Manager Notes <span style="font-weight:400; color:#9ca3af;">(visible to client)</span></p>
        <textarea name="manager_notes" id="modalManagerNotes" class="notes-manager-textarea"
                  placeholder="Type your notes here..."></textarea>

        <div class="notes-modal-buttons">
          <button type="submit" class="btn-save-notes">Save Notes</button>
          <button type="button" class="btn-close-modal" onclick="closeNotesModal()">Close</button>
        </div>
      </form>
    </div>
  </div>

  <div class="appt-container">
    <div class="appt-content-wrapper">

      <!-- Success messages -->
      <?php if (isset($_GET['success'])): ?>
        <p style="color:green; font-family:Raleway; font-weight:600; margin-bottom:16px;">
          <?php
            if ($_GET['success'] === 'rescheduled')  echo "Appointment successfully rescheduled.";
            if ($_GET['success'] === 'completed')    echo "Appointment marked as complete.";
            if ($_GET['success'] === 'notes_saved')  echo "Manager notes saved successfully.";
          ?>
        </p>
      <?php endif; ?>

      <!--Active Appointments -->
      <div class="section">
        <h2 class="sub-title">Consultation Requests</h2>

        <div class="offering-container">
          <table class="services-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Service</th>
                <th>Notes</th>
                <th>Reschedule</th>
                <th>Complete</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($records): ?>
                <?php foreach ($records as $record): ?>

                  <?php if ($editId == $record['ConsultationID']): ?>
                  <!-- Inline reschedule edit row -->
                  <tr class="edit-row">
                    <td colspan="11">
                      <form action="m_appointment_requests.php" method="POST">
                        <input type="hidden" name="submit"  value="reschedule">
                        <input type="hidden" name="edit_id" value="<?php echo $record['ConsultationID']; ?>">
                        <table class="edit-inner-table">
                          <tr>
                            <td class="edit-label">New Date</td>
                            <td><input type="text" name="new_date"
                                       value="<?php echo $record['Date_When']; ?>"
                                       placeholder="YYYY-MM-DD" required></td>
                          </tr>
                          <tr>
                            <td class="edit-label">New Time</td>
                            <td><input type="text" name="new_time"
                                       value="<?php echo $record['meeting_time']; ?>"
                                       placeholder="HH:MM:SS" required></td>
                          </tr>
                          <tr>
                            <td></td>
                            <td style="padding-top:12px;">
                              <button type="submit" class="btn-save">Save Changes</button>
                              <a href="m_appointment_requests.php" class="btn-cancel">Cancel</a>
                            </td>
                          </tr>
                        </table>
                      </form>
                    </td>
                  </tr>

                  <?php else: ?>
                  <!-- Normal row -->
                  <tr>
                    <td><?php echo $record['ConsultationID']; ?></td>
                    <td><?php echo $record['full_name']; ?></td>
                    <td><?php echo $record['Email']; ?></td>
                    <td><?php echo $record['PhoneNumber']; ?></td>
                    <td><?php echo fmtDate($record['Date_When']); ?></td>
                    <td><?php echo fmtTime($record['meeting_time']); ?></td>
                    <td><?php echo $record['Location']; ?></td>
                    <td><?php echo $record['ConsultationType']; ?></td>

                    <!-- Notes button -->
                    <td>
                      <button class="btn-notes"
                        onclick="openNotesModal(
                          '<?php echo $record['ConsultationID']; ?>',
                          '<?php echo addslashes($record['full_name']); ?>',
                          '<?php echo addslashes($record['ClientNotes'] ?? ''); ?>',
                          '<?php echo addslashes($record['ManagerNotes'] ?? ''); ?>'
                        )">Notes</button>
                    </td>

                    <!-- Reschedule button -->
                    <td>
                      <a href="m_appointment_requests.php?edit=<?php echo $record['ConsultationID']; ?>">
                        <button class="btn-complete">Reschedule</button>
                      </a>
                    </td>

                    <!-- Complete button  -->
                    <td>
                      <form action="m_appointment_requests.php" method="POST"
                            onsubmit="return confirm('Mark this appointment as complete?');">
                        <input type="hidden" name="submit"  value="complete">
                        <input type="hidden" name="edit_id" value="<?php echo $record['ConsultationID']; ?>">
                        <button type="submit" class="btn-complete">Complete</button>
                      </form>
                    </td>
                  </tr>
                  <?php endif; ?>

                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="11" style="text-align:center; color:#6b7280;">
                    No active appointments at this time.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Completed Meetings -->
      <div class="section">
        <h2 class="sub-title">Completed Meetings</h2>

        <div class="offering-container">
          <table class="services-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Service</th>
                <th>Notes</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($completedRecords): ?>
                <?php foreach ($completedRecords as $record): ?>
                <tr>
                  <td><?php echo $record['ConsultationID']; ?></td>
                  <td><?php echo $record['full_name']; ?></td>
                  <td><?php echo $record['Email']; ?></td>
                  <td><?php echo $record['PhoneNumber']; ?></td>
                  <td><?php echo fmtDate($record['Date_When']); ?></td>
                  <td><?php echo fmtTime($record['meeting_time']); ?></td>
                  <td><?php echo $record['Location']; ?></td>
                  <td><?php echo $record['ConsultationType']; ?></td>
                  <td>
                    <button class="btn-notes"
                      onclick="openNotesModal(
                        '<?php echo $record['ConsultationID']; ?>',
                        '<?php echo addslashes($record['full_name']); ?>',
                        '<?php echo addslashes($record['ClientNotes'] ?? ''); ?>',
                        '<?php echo addslashes($record['ManagerNotes'] ?? ''); ?>'
                      )">Notes</button>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="9" style="text-align:center; color:#6b7280;">
                    No completed meetings yet.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Back Button -->
      <div class="button-group-single" style="margin-top: 30px;">
        <a href="m_dashboard.php">
          <button class="custom-btn">Back to Dashboard</button>
        </a>
      </div>

    </div>
  </div>

  <?php include('../footer.php'); ?>

  <script>
    function openNotesModal(id, name, clientNotes, managerNotes) {
      document.getElementById('modalEditId').value        = id;
      document.getElementById('modalClientName').textContent = name;
      document.getElementById('modalClientNotes').textContent = clientNotes || 'No notes from client.';
      document.getElementById('modalManagerNotes').value  = managerNotes || '';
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