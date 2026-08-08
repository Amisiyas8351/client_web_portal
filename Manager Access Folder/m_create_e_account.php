<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['managerID'])) {
    header('Location: m_acc_login.php');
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
    
    <title>Review Service Reports</title>

        <link rel="stylesheet" href="m_approve_reports.css" />
        <link rel="stylesheet" href="../employee_access_portal/manager_employee_header.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  </head>

    <body>

        <?php include('../manager_navbar.php'); ?>

        <!-- Title Bar -->
        <div class="title-bar">
        </div>

        <div class="container-1">
            <h1 class="login-title">Create Account</h1>

            <form class="login-form" action="m_create_e_account.php" method="POST">
                <div class="repositioning">
                    <input name="fname" class="input-box" placeholder="First Name" required>
                    <input name="lname" class="input-box" placeholder="Last Name" required>
                    <input name="email" class="input-box" type="email" placeholder="Email" required>
                    <input name="phone_number" class="input-box" type="text" id="phone" placeholder="Phone Number" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                    <input name="address" class="input-box" placeholder="123 Main St. Los Angeles, CA 12345" required>
                    <input name="create_password" id="create_password" class="input-box" type="password" placeholder="Create Password" required>
                    <input name="confirm_password" id="confirm_password" class="input-box confirm-password" type="password" placeholder="Confirm Password" required>
                </div>

                <div class="button-group-single">
                    <button name="submit" type="submit" class="submit-btn">Submit</button>
                </div>
            </form>

            <!-- PHP Code -->
            <?php 
                if (isset($_POST['submit'])) {
                    
                    $fname = $_POST['fname'];
                    $lname = $_POST['lname'];
                    $email = $_POST['email'];
                    $phone_number = $_POST['phone_number'];
                    $address = $_POST['address'];
                    $create_password = $_POST['create_password'];
                    $hashedPassword = password_hash($create_password, PASSWORD_DEFAULT);

                    $query = "INSERT INTO Employees (FirstName, LastName, employee_email, employee_phone, employee_address, employee_role, employee_specialization, Password) VALUES ('{$fname}','{$lname}','{$email}','{$phone_number}', '{$address}', '{$employee_role}','{$employee_specialization}','{$hashedPassword}');";
                    
                    runQuery($query);

                    echo "<script>window.location.href='create_account.php?success=1';</script>";
                    exit;
                }

                if (isset($_GET['success'])) {
                    echo "<p>Successfully created account, you can now log in.</p>";
                }
            ?>
            <!-- End PHP Code -->

        </div>

        <!-- Footer -->
        <?php include('../footer.php'); ?>

        <script>
            const password = document.getElementById("create_password");
            const confirmPassword = document.getElementById("confirm_password");

            function validatePasswordMatch() {
                if (confirmPassword.value !== password.value) {
                    confirmPassword.setCustomValidity("Passwords do not match");
                } else {
                    confirmPassword.setCustomValidity("");
                }
            }

            password.addEventListener("input", validatePasswordMatch);
            confirmPassword.addEventListener("input", validatePasswordMatch);
        </script>

        <script>
            if (window.location.search.includes("success=1")) {
                window.history.replaceState({}, document.title, "m_create_e_account.php");
            }
        </script>

    </body>
</html>