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


// Orders
$orders = getRows("
    SELECT 
        Orders.OrderNumberID,
        Orders.ClientID,
        Orders.ServiceRequestID,
        Orders.OrderDate,
        Orders.Total,
        Orders.PaymentMethod,
        ServiceRequests.ActionRequiredID,
        Clients.FirstName,
        Clients.LastName,
        Services.Service_type
    FROM Orders
    JOIN Clients 
        ON Orders.ClientID = Clients.ClientID
    JOIN ServiceRequests 
        ON Orders.ServiceRequestID = ServiceRequests.ServiceRequestID
    JOIN Services 
        ON ServiceRequests.ServiceID = Services.ServiceID
    WHERE ServiceRequests.EmployeeID = '$employeeID'
    ORDER BY Orders.OrderDate DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="page14.css">
    <link rel="stylesheet" href="manager_employee_header.css">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100..900&display=swap" rel="stylesheet">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        table, tr, td, th {
            padding: 5px;
            text-align: center;
            vertical-align: middle;
        }
        th {
            font-family: "Raleway", sans-serif;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 16px;
            text-align: center;
            white-space: nowrap;
            background-color: #3170DE;
            border-bottom: 1px solid #e5e7eb;
        }
        .badge-paid {
        background-color: #b8e6c1;
        color: #1a5c2a;
        font-size: 0.85rem;
        }

        .badge-not-paid {
            background-color: #820c0c;
            color: #f29999;
            font-size: 0.85rem;
        }


    </style>
</head>
<body>

    <?php include('../employee_navbar.php'); ?>

    <!-- Hero -->
    <div class="image">
        <h1 class="welcome-title">Payments</h1>
        <p class="welcome-message">
            View your clients' processing payments.
        </p>
    </div>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success text-center mx-4 mt-3" role="alert">
            Payment status updated successfully.
        </div>
    <?php endif; ?>

    <main class="p-4">
        <div class="container-fluid">
            <h2 class="mb-4">Processing Payments</h2>

            <div class="search-wrapper mb-3">
                <input
                    type="text"
                    id="paymentSearch"
                    class="search-input"
                    placeholder="Search by client name or service ID..."
                    oninput="filterTable()"
                />
            </div>

            <div class="table-wrapper">
                <table class="service-table" id="paymentTable">
                    <thead>
                        <tr>
                            <th>Client Name</th>
                            <th>Service ID</th>
                            <th>Service Type</th>
                            <th>Payment Date</th>
                            <th>Total ($)</th>
                            <th>Payment Method</th>
                            <th>Payment Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($orders): ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= $order['FirstName'] . ' ' . $order['LastName'] ?></td>
                            <td>SR<?= $order['ServiceRequestID'] ?></td>
                            <td><?= $order['Service_type'] ?></td>
                            <td><?= $order['OrderDate'] ?></td>
                            <td>$<?= number_format($order['Total'], 2) ?></td>
                            <td><?= $order['PaymentMethod'] ?></td>
                            <td>
                                <?php if ($order['ActionRequiredID'] == 5): ?>
                                    <span class="badge badge-paid">Paid</span>
                                <?php else: ?>
                                    <span class="badge badge-not-paid">Not Paid</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-muted fst-italic">No orders found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
                <p class="no-results" id="noResults" style="display:none;">No results matching your search.</p>
            </div>
        </div>
    </main>

    <!-- Back button -->
    <div class="button-group-single">
        <button class="custom-btn" onclick="window.location.href='https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_dashboard.php'">
            Employee Dashboard
        </button>
    </div>

    <?php include('../footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterTable() {
            const query = document.getElementById('paymentSearch').value.toLowerCase();
            const rows = document.querySelectorAll('#paymentTable tbody tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const match = text.includes(query);
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            document.getElementById('noResults').style.display =
                visibleCount === 0 ? 'block' : 'none';
        }
    </script>

</body>
</html>