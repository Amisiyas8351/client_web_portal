<?php
    require_once('../dbhelper.php');
    session_start();

    // If already logged in as manager, redirect to manager dashboard
    if (isset($_SESSION['managerID'])) {
        header('Location: m_dashboard.php');
        exit();
    }

    // Check if the form was submitted
    if (isset($_POST['submit'])) {
        $emailFromForm = $_POST['email'];
        $passwordFromForm = $_POST['password'];

        $query = "SELECT employeeID, employee_email, employee_password, employee_role FROM Employees WHERE employee_email = '{$emailFromForm}'";
        $record = getOneRow($query);

        // Validate credentials
        if ($record && $record['employee_email'] == $emailFromForm && password_verify($passwordFromForm, $record['employee_password']) && $record['employee_role'] == 'Manager') {
            unset($_SESSION['employee_email']);
            unset($_SESSION['employeeID']);
            unset($_SESSION['clientID']);

            $_SESSION['manager_email'] = $record['employee_email'];
            $_SESSION['managerID'] = $record['employeeID'];

            header('Location: m_dashboard.php');
            exit();
        } else {
            $errorMessage = "Invalid username or password.";
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

        <title>Manager Account Login</title>
        <link rel="stylesheet" href="../employee_access_portal/header.footer.css">
        <link rel="stylesheet" href="m_acc_login.css"/> 
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">    
    </head>
    <body>
        <!-- navbar -->
        <?php include('../public_navbar.php'); ?>
        <main class="page-content">
            <!-- Title Bar -->
            <div class="title-bar">
            </div>

            <div class = "container-1">
                <h1 class = "login-title">Manager Account Login</h1>

                <?php if (isset($errorMessage)): ?>
                    <p class="error-message"><?php echo $errorMessage; ?></p>
                <?php endif; ?>

                <form class = "login-form" action="m_acc_login.php" method="POST">
                    <input class = "input-box" type = "email" name = "email" placeholder = "Manager Email" required>
                    <br>
                    <input class = "input-box" type = "password" name = "password" placeholder =  "Password" required>
                    <br>
                    <input class = "submit-btn" type = "submit" name = "submit">
                </form>
            </div>
        </main>
        <?php include('../footer.php'); ?>
    </body>
</html>