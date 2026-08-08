<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['employee_email'])) {
    header('Location: e_login.php');
    exit();
}

$email      = addslashes($_SESSION['employee_email']);
$employee   = getOneRow("SELECT * FROM Employees WHERE employee_email = '$email'");
$employeeID = $employee['employeeID'];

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
JOIN ServiceRequests 
    ON ServiceRequests.ClientID = Clients.ClientID
WHERE ServiceRequests.EmployeeID = '$employeeID'
GROUP BY Clients.ClientID
";

$records = getRows($query);

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Full Client Directory</title>
        <link rel="stylesheet" href="page14.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .status-active {
            background-color: #b8e6c1;
            color: #1a5c2a;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 6px;
            display: inline-block;
        }

        .status-inactive {
            background-color: #d0d0d0;
            color: #333;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 6px;
            display: inline-block;
        }
        </style>
    </head>
    <body>
        <!-- Navbar -->
        <?php include('../employee_navbar.php'); ?>

    
    <div class="image">
        <h1 class="welcome-title">Client Directory</h1>
        <p class="welcome-message">This page lists all clients (active and inactive) with Factorial Financial and their relevant information.</p>
    </div>
    <main class="p-4">
        <div class="container-fluid px-3 px-md-4 px-lg-5">
                    <h2 class="mb-4">Full List of Service Requests</h2>
        </div>

        <div class="search-wrapper mb-3">
            <input
              type="text"
              id="clientSearch"
              class="search-input"
              placeholder="Search by client name or client ID (e.g. C1001)..."
              oninput="filterTable()"
            />
        </div>

        <div class="table-wrapper">
                <table class="service-table" id="clientTable">    


    <?php

        if ($records) {
            echo "
                <thead>
                    <tr>
                      <th>ClientID</th>
                      <th>Client Name</th>
                      <th>Email</th>
                      <th>Phone Number</th>
                      <th>Address</th>
                      <th>Account Created</th>
                      <th>Past Service IDs</th>
                      <th>Client Status</th>
                    </tr>
                </thead>
                    ";
        
           
            foreach ($records as $record) {
                echo "<tr>";
                echo "<td class='client-id'>{$record['ClientID']}</td>";
                echo "<td class='full-name'>{$record['FirstName']} {$record['LastName']}</td>";
                echo "<td>{$record['Email']}</td>";
                echo "<td>{$record['PhoneNumber']}</td>";
                echo "<td>{$record['Address']}</td>"; 
                echo "<td>{$record['AccountCreated']}</td>"; 
                echo "<td>{$record['ServiceIDs']}</td>";
                if ($record['ClientStatus'] == 'Active') {
                    echo "<td><span class='status-active'>Active</span></td>";
                } else {
                    echo "<td><span class='status-inactive'>Inactive</span></td>";
                }             
                echo "</tr>";
            }
        } else {
            echo "<p>No clients found in table.</p>";
        }
                ?>
                </table>

            <p class="no-results" id="noResults" style="display:none;">No clients found matching your search.</p>
        </div>
    </main>

<!-- Back button -->
        <div class="button-group-single">
            <button class="custom-btn" onclick="window.location.href='https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_dashboard.php'">
                Employee Dashboard
            </button>
        </div>

    </div>

    <!-- Footer -->
    <?php include('../footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterTable() {
            const query = document.getElementById('clientSearch').value.toLowerCase();
            const rows = document.querySelectorAll('#clientTable tr');
            let visibleCount = 0;

            rows.forEach((row, index) => {
                if (index === 0) return; // skip header

                const id = row.querySelector('.client-id')?.textContent.toLowerCase() || '';
                const text = row.textContent.toLowerCase();
                const match = text.includes(query);

                const fullName = first + " " + last;

                const match = id.includes(query) || first.includes(query) || last.includes(query) || fullName.includes(query);

                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            document.getElementById('noResults').style.display =
                visibleCount === 0 ? 'block' : 'none';
        }
    </script>

</body>
</html>