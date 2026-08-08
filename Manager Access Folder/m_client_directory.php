<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['managerID'])) {
    header('Location: m_acc_login.php');
    exit();
}


$query = "
SELECT
    Clients.ClientID,
    Clients.FirstName,
    Clients.LastName,
    Clients.Email,
    Clients.PhoneNumber,
    Clients.Address,
    Clients.AccountCreated,
    GROUP_CONCAT(ServiceRequests.ServiceRequestID ORDER BY ServiceRequests.ServiceRequestID SEPARATOR ', ') AS ServiceIDs,
    CASE
        WHEN SUM(CASE WHEN ServiceRequests.EndDate IS NULL THEN 1 ELSE 0 END) > 0
        THEN 'Active'
        ELSE 'Inactive'
    END AS ClientStatus
FROM Clients
LEFT JOIN ServiceRequests ON ServiceRequests.ClientID = Clients.ClientID
GROUP BY Clients.ClientID
ORDER BY Clients.ClientID ASC;
";

$records = getRows($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
          integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2"
          crossorigin="anonymous">
    <title>Client Directory</title>
    <link rel="stylesheet" href="m_client_directory.css" />
    <link rel="stylesheet" href="../employee_access_portal/manager_employee_header.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

    <?php include('../manager_navbar.php'); ?>

    <!-- Hero Banner -->
    <div class="image">
        <h1 class="welcome-title">Client Directory</h1>
        <p class="welcome-message">View all clients and their relevant information across Factorial Financial.</p>
    </div>

    <div class="container">
        <div class="content-wrapper">

            <div class="section">
                <h2 class="sub-title">All Clients</h2>

                <!-- Search bar -->
                <div class="search-wrapper">
                    <input type="text"
                           id="clientSearch"
                           class="search-input"
                           placeholder="Search by name or Client ID..."
                           oninput="filterTable()">
                </div>

                <!-- Table -->
                <div class="offering-container">
                    <table class="services-table" id="clientTable">
                        <thead>
                            <tr>
                                <th>Client ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Address</th>
                                <th>Account Created</th>
                                <th>Service Request IDs</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($records): ?>
                                <?php foreach ($records as $record): ?>
                                <tr>
                                    <td class="client-id"><?php echo $record['ClientID']; ?></td>
                                    <td class="client-first"><?php echo $record['FirstName']; ?></td>
                                    <td class="client-last"><?php echo $record['LastName']; ?></td>
                                    <td><?php echo $record['Email']; ?></td>
                                    <td><?php echo $record['PhoneNumber']; ?></td>
                                    <td><?php echo $record['Address']; ?></td>
                                    <td><?php echo $record['AccountCreated']; ?></td>
                                    <td><?php echo $record['ServiceIDs'] ?: 'None'; ?></td>
                                    <td>
                                        <?php if ($record['ClientStatus'] === 'Active'): ?>
                                            <span class="status-active">Active</span>
                                        <?php else: ?>
                                            <span class="status-inactive">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" style="text-align:center; color:#6b7280;">
                                        No clients found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <p class="no-results" id="noResults" style="display:none;">
                    No clients found matching your search.
                </p>
            </div>

            <!-- Back Button -->
            <div class="button-group-single">
                <a href="m_dashboard.php">
                    <button class="custom-btn">Back to Dashboard</button>
                </a>
            </div>

        </div>
    </div>

    <?php include('../footer.php'); ?>

    <script>
        function filterTable() {
            const query = document.getElementById('clientSearch').value.toLowerCase();
            const rows  = document.querySelectorAll('#clientTable tbody tr');
            let visible = 0;

            rows.forEach(function(row) {
                const id    = row.querySelector('.client-id')    ? row.querySelector('.client-id').textContent.toLowerCase()    : '';
                const first = row.querySelector('.client-first') ? row.querySelector('.client-first').textContent.toLowerCase() : '';
                const last  = row.querySelector('.client-last')  ? row.querySelector('.client-last').textContent.toLowerCase()  : '';
                const full  = first + ' ' + last;

                const match = id.includes(query) || first.includes(query) || last.includes(query) || full.includes(query);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
        }
    </script>

</body>
</html>