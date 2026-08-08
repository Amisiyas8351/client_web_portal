<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['managerID'])) {
    header('Location: m_acc_login.php');
    exit();
}


// ADD
if (isset($_POST['submit']) && $_POST['submit'] === 'add') {
    $firstName      = $_POST['first_name'];
    $lastName       = $_POST['last_name'];
    $email          = $_POST['email'];
    $phone          = $_POST['phone'];
    $address        = $_POST['address'];
    $password       = $_POST['password'];
    $hashedpassword = password_hash($password, PASSWORD_DEFAULT);
    $role           = $_POST['role'];
    $specialization = $_POST['specialization'];

    $query = "INSERT INTO Employees
                (FirstName, LastName, employee_email, employee_phone, employee_address,
                 employee_password, employee_role, employee_specialization)
              VALUES
                ('{$firstName}', '{$lastName}', '{$email}', '{$phone}', '{$address}',
                 '{$hashedpassword}', '{$role}', '{$specialization}');";
    runQuery($query);
    header('Location: m_emp_dir.php?success=added');
    exit;
}

// EDIT
if (isset($_POST['submit']) && $_POST['submit'] === 'edit') {
    $id             = $_POST['edit_id'];
    $firstName      = $_POST['first_name'];
    $lastName       = $_POST['last_name'];
    $email          = $_POST['email'];
    $phone          = $_POST['phone'];
    $address        = $_POST['address'];
    $role           = $_POST['role'];
    $specialization = $_POST['specialization'];

    $query = "UPDATE Employees
              SET FirstName              = '{$firstName}',
                  LastName               = '{$lastName}',
                  employee_email         = '{$email}',
                  employee_phone         = '{$phone}',
                  employee_address       = '{$address}',
                  employee_role          = '{$role}',
                  employee_specialization = '{$specialization}'
              WHERE employeeID = '{$id}';";
    runQuery($query);
    header('Location: m_emp_dir.php?success=edited');
    exit;
}

// DELETE
if (isset($_POST['submit']) && $_POST['submit'] === 'delete') {
    $id = $_POST['edit_id'];
    $query = "DELETE FROM Employees WHERE employeeID = '{$id}';";
    runQuery($query);
    header('Location: m_emp_dir.php?success=deleted');
    exit;
}

// FETCH 
$employees = getRows("SELECT employeeID,
                             CONCAT(FirstName, ' ', LastName) AS full_name,
                             employee_email,
                             employee_phone,
                             employee_role,
                             employee_specialization,
                             FirstName,
                             LastName,
                             employee_address
                      FROM Employees
                      ORDER BY employeeID;");

$editId = isset($_GET['edit']) ? $_GET['edit'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
          integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2"
          crossorigin="anonymous">
    <title>Employee Directory</title>
    <!-- Same CSS as m_edit_services so all classes match -->
    <link rel="stylesheet" href="m_edit_services.css" />
    <link rel="stylesheet" href="../employee_access_portal/manager_employee_header.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

    <?php include('../manager_navbar.php'); ?>

    <!-- Hero Banner -->
    <div class="image">
        <h1 class="welcome-title">Employee Directory</h1>
        <p class="welcome-message">Manage Factorial Financial employees. Changes are reflected immediately.</p>
    </div>

    <div class="container">
        <div class="content-wrapper">

            <h1 class="main-title">Employee Directory</h1>

            <!-- Success messages -->
            <?php if (isset($_GET['success'])): ?>
                <p style="color:green; font-family:Raleway; font-weight:600; margin-bottom:16px;">
                    <?php
                        if ($_GET['success'] === 'added')   echo "Employee added successfully.";
                        if ($_GET['success'] === 'edited')  echo "Employee updated successfully.";
                        if ($_GET['success'] === 'deleted') echo "Employee deleted successfully.";
                    ?>
                </p>
            <?php endif; ?>

            <!-- Employees Table -->
            <div class="section">
                <h2 class="sub-title">Employees</h2>
                <div class="offering-container">
                    <table class="services-table">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Specialization</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employees as $record): ?>

                                <?php if ($editId == $record['employeeID']): ?>
                                <!-- ── Inline edit row ── -->
                                <tr class="edit-row">
                                    <td colspan="8">
                                        <form action="m_emp_dir.php" method="POST">
                                            <input type="hidden" name="submit"  value="edit">
                                            <input type="hidden" name="edit_id" value="<?php echo $record['employeeID']; ?>">
                                            <table class="edit-inner-table">
                                                <tr>
                                                    <td class="edit-label">First Name</td>
                                                    <td><input type="text" name="first_name" value="<?php echo $record['FirstName']; ?>" required></td>
                                                </tr>
                                                <tr>
                                                    <td class="edit-label">Last Name</td>
                                                    <td><input type="text" name="last_name" value="<?php echo $record['LastName']; ?>" required></td>
                                                </tr>
                                                <tr>
                                                    <td class="edit-label">Email</td>
                                                    <td><input type="text" name="email" value="<?php echo $record['employee_email']; ?>" required></td>
                                                </tr>
                                                <tr>
                                                    <td class="edit-label">Phone</td>
                                                    <td><input type="text" name="phone" value="<?php echo $record['employee_phone']; ?>" required></td>
                                                </tr>
                                                <tr>
                                                    <td class="edit-label">Address</td>
                                                    <td><input type="text" name="address" value="<?php echo $record['employee_address']; ?>" required></td>
                                                </tr>
                                                <tr>
                                                    <td class="edit-label">Role</td>
                                                    <td><input type="text" name="role" value="<?php echo $record['employee_role']; ?>" required></td>
                                                </tr>
                                                <tr>
                                                    <td class="edit-label" style="vertical-align:top; padding-top:10px;">Specialization</td>
                                                    <td><textarea name="specialization" required><?php echo $record['employee_specialization']; ?></textarea></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td style="padding-top:12px;">
                                                        <button type="submit" class="btn-save">Save Changes</button>
                                                        <a href="m_emp_dir.php" class="btn-cancel">Cancel</a>
                                                    </td>
                                                </tr>
                                            </table>
                                        </form>
                                    </td>
                                </tr>

                                <?php else: ?>
                                <!-- ── Normal row ── -->
                                <tr>
                                    <td><?php echo $record['employeeID']; ?></td>
                                    <td><?php echo $record['full_name']; ?></td>
                                    <td><?php echo $record['employee_email']; ?></td>
                                    <td><?php echo $record['employee_phone']; ?></td>
                                    <td><?php echo $record['employee_role']; ?></td>
                                    <td><?php echo $record['employee_specialization']; ?></td>
                                    <td>
                                        <a href="m_emp_dir.php?edit=<?php echo $record['employeeID']; ?>">
                                            <button class="custom-btn edit-btn">Edit</button>
                                        </a>
                                    </td>
                                    <td>
                                        <form action="m_emp_dir.php" method="POST"
                                              onsubmit="return confirm('Delete this employee? This cannot be undone.');">
                                            <input type="hidden" name="submit"  value="delete">
                                            <input type="hidden" name="edit_id" value="<?php echo $record['employeeID']; ?>">
                                            <button type="submit" class="btn-delete">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endif; ?>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div> 
            <h1 class="add-title">Add Employee</h1>
            <details class="add-service-details">
                <summary class="add-service-summary">Add New Employee</summary>
                <form class="add-form-panel" action="m_emp_dir.php" method="POST">
                    <input type="hidden" name="submit" value="add">
                    <input type="text" name="first_name"      class="input-box" placeholder="First Name"      required>
                    <input type="text" name="last_name"       class="input-box" placeholder="Last Name"       required>
                    <input type="text" name="email"           class="input-box" placeholder="Email"           required>
                    <input type="text" name="phone"           class="input-box" placeholder="Phone"           required>
                    <input type="text" name="address"         class="input-box" placeholder="Address"         required>
                    <input type="password" name="password" class="input-box" placeholder="Password" required>
                    <input type="text" name="role"            class="input-box" placeholder="Role"            required>
                    <input type="text" name="specialization"  class="input-box" placeholder="Specialization"  required>
                    <div style="margin-top:8px;">
                        <button type="submit" class="submit-btn">Submit</button>
                    </div>
                </form>
            </details>

            <!-- Back Button -->
            <div class="button-group-single" style="margin-top:30px;">
                <a href="m_dashboard.php">
                    <button class="custom-btn">Back to Dashboard</button>
                </a>
            </div>

        </div>
    </div>

    <?php include('../footer.php'); ?>

</body>
</html>