<?php 
require_once('../../dbhelper.php'); 
session_start();

if (!isset($_SESSION['clientID'])) {
    header('Location: cl_login.php');
    exit();
}

if (!isset($_GET['service_id'])) {
    header('Location: cl_service_details.php');
    exit();
}

$clientID = $_SESSION['clientID'];
$serviceRequestID = $_GET['service_id'];

// Check if order already exists
$existingOrder = getOneRow("SELECT OrderNumberID 
                            FROM Orders 
                            WHERE ClientID = '{$clientID}' 
                            AND ServiceRequestID = '{$serviceRequestID}'");

// If no order exists, create one
if (empty($existingOrder)) {
    $serviceCost = getOneRow("SELECT s.Price 
                              FROM Services s
                              JOIN ServiceRequests sr ON sr.ServiceID = s.ServiceID
                              WHERE sr.ServiceRequestID = '{$serviceRequestID}'
                              AND sr.ClientID = '{$clientID}'");

    $total = !empty($serviceCost['Price']) ? (float)$serviceCost['Price'] : 0;
    $paymentMethod = "PayPal";

    $insertOrder = "INSERT INTO Orders 
                    (ClientID, ServiceRequestID, OrderDate, Total, PaymentMethod, PaymentDate)
                    VALUES 
                    ('{$clientID}', '{$serviceRequestID}', NOW(), '{$total}', '{$paymentMethod}', NOW())";

    runQuery($insertOrder);
}

// Pull order summary
$orderSummaryCols = getOneRow("SELECT 
                                    o.OrderNumberID, 
                                    o.OrderDate, 
                                    o.Total, 
                                    o.PaymentMethod, 
                                    c.Email, 
                                    c.Address, 
                                    c.FirstName, 
                                    c.LastName 
                                FROM Orders o 
                                JOIN Clients c ON c.ClientID = o.ClientID 
                                WHERE o.ClientID = '{$clientID}' 
                                AND o.ServiceRequestID = '{$serviceRequestID}'");

$serviceName = getOneRow("SELECT s.Service_type 
                          FROM Services s 
                          JOIN ServiceRequests sr ON sr.ServiceID = s.ServiceID 
                          WHERE sr.ServiceRequestID = '{$serviceRequestID}' 
                          AND sr.ClientID = '{$clientID}'");
?>
<!DOCTYPE html>
<html>
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
        
        <title>Client Account Login</title>
        <link rel="stylesheet" href="../Client Access CSS/cl_order_summary.css">
        <link rel="stylesheet" href="../../employee_access_portal/header.footer.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    </head>
    <body>
        <!-- navbar -->
        <?php include('../../client_navbar.php'); ?>

        <div class = "image">
            <h1 class = "welcome-title">Order Summary</h1>
            <p class = "welcome-message">Here is a summary of your order.</p>
        </div>

        <!--Order Summary Section-->

        <div class="container">
            <div class = "header-payment-method-link">
                <h1>Order received</h1>
                <a class = "payment-method-link" href = "https://paypal.me/BMGT407/<?php echo $orderSummaryCols['Total']; ?>" target = "_blank">
                    View Payment Through Chosen Payment Method
                </a>
            </div>
            <div class="subtext">Thank you. Your order has been received.</div>
        
            <!-- Order Info Box -->
            <div class="order-box">
                <div class="order-row">
                    <span class="label">Order number:</span>
                    <span class="value"><?php echo $orderSummaryCols['OrderNumberID']; ?></span>
                </div>
        
                <div class="order-row">
                    <span class="label">Date:</span>
                    <span class="value"><?php echo date("M j, Y", strtotime($orderSummaryCols['OrderDate'])); ?></span>
                </div>
        
                <div class="order-row">
                    <span class="label">Email:</span>
                    <span class="value"><?php echo $orderSummaryCols['Email']; ?></span>
                </div>
        
                <div class="order-row">
                    <span class="label">Total:</span>
                    <span class="value">$<?php echo $orderSummaryCols['Total']; ?></span>
                </div>
        
                <div class="order-row">
                    <span class="label">Payment method:</span>
                    <span class="value"><?php echo $orderSummaryCols['PaymentMethod']; ?></span>
                </div>
            </div>
        
            <!-- Order Details Table -->
            <div class="section">
                <h2>Order details</h2>
        
                <table class="table">
                    <tr>
                        <th>Product</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td><?php echo $serviceName['Service_type']; ?></td>
                        <td>$<?php echo $orderSummaryCols['Total']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Subtotal</strong></td>
                        <td>$<?php echo $orderSummaryCols['Total']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total</strong></td>
                        <td>
                            <strong>
                                $<?php echo $orderSummaryCols['Total']; ?>
                            </strong>
                        </td>
                    </tr>
                </table>
            </div>
        
            <!-- Billing Address -->
            <div class="section">
                <h2>Billing address</h2>
        
                <div class="address">
                    <?php echo $orderSummaryCols['FirstName']; ?> <?php echo $orderSummaryCols['LastName']; ?><br>
                    <p class = width-adjustment><?php echo $orderSummaryCols['Address']; ?></p><br>
                </div>
            </div>

            <div class = "btn-center-margin">
                <a href = "cl_dashboard.php">
                    <button class = "custom-btn">Back to Dashboard</button>
                </a>
            </div>

            <a class="client-feedback" href="cl_feedback.php">
                Want to provide feedback on our services? Click here to fill out a quick survey!
            </a>
        </div>

        <!-- Footer -->
        <?php include('../../footer.php'); ?>
    </body>
</html>