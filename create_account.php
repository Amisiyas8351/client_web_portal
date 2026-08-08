<?php require_once('dbhelper.php'); 

    if (isset($_POST['submit'])) {
                        
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $phone_number = $_POST['phone_number'];
        $address = $_POST['address'];
        $create_password = $_POST['create_password'];
        $hashedPassword = password_hash($create_password, PASSWORD_DEFAULT);

        $checkEmailsQuery = "SELECT Email FROM Clients WHERE Email = '{$email}'";
        $existingEmail = getOneRow($checkEmailsQuery);

        if (!empty($existingEmail)) {
            $errorMessage = "An account with this email already exists.";

        } else {
            $query = "INSERT INTO Clients (FirstName, LastName, Email, PhoneNumber, Address, Password) VALUES ('{$fname}','{$lname}','{$email}','{$phone_number}', '{$address}', '{$hashedPassword}');";
        
            runQuery($query);

            header('Location: Client Access Folder/Client Access HTML/cl_login.php?success=1');
            exit;
        }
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
        
        <title>Create Account - Factorial Financial</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="employee_access_portal/header.footer.css"/>
        <link rel="stylesheet" href="create_account.css"/>

    </head>

    <body>

        <?php include('public_navbar.php'); ?>

        <!-- Title Bar -->
        <div class="title-bar">
        </div>

        <div class="container-1">
            <h1 class="login-title">Create Account</h1>

            <form class="login-form" action="create_account.php" method="POST">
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

                <?php 
                    if (isset($_GET['success'])) {
                        echo "<p>Successfully created account, you can now log in.</p>";
                    }
                ?>

                <?php if (!empty($existingEmail)) { ?>
                    <p class="error-message"><?php echo $errorMessage; ?></p>
                <?php } ?>
            </form>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <p>© 2026 Factorial Financial. All rights reserved.</p>
            <p>Professional financial services tailored to your needs.</p>
        </footer>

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
                window.history.replaceState({}, document.title, "create_account.php");
            }
        </script>

    </body>
</html>