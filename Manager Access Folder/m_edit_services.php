<?php
require_once('../dbhelper.php');
session_start();
if (!isset($_SESSION['managerID'])) {
    header('Location: m_acc_login.php');
    exit();
}


// ADD
if (isset($_POST['submit']) && $_POST['submit'] === 'add') {
    $service_type = $_POST['service_type'];
    $description  = $_POST['description'];
    $price        = $_POST['price'];
    $duration     = $_POST['duration'];
    $query = "INSERT INTO Services (Service_type, Description, Price, Duration) VALUES ('{$service_type}','{$description}','{$price}','{$duration}');";
    runQuery($query);
    header('Location: m_edit_services.php?success=added');
    exit;
}

// EDIT
if (isset($_POST['submit']) && $_POST['submit'] === 'edit') {
    $id           = $_POST['edit_id'];
    $service_type = $_POST['service_type'];
    $description  = $_POST['description'];
    $price        = $_POST['price'];
    $duration     = $_POST['duration'];
    $query = "UPDATE Services SET Service_type='{$service_type}', Description='{$description}', Price='{$price}', Duration='{$duration}' WHERE ServiceID='{$id}';";
    runQuery($query);
    header('Location: m_edit_services.php?success=edited');
    exit;
}

// DELETE
if (isset($_POST['submit']) && $_POST['submit'] === 'delete') {
    $id = $_POST['edit_id'];
    $query = "DELETE FROM Services WHERE ServiceID='{$id}';";
    runQuery($query);
    header('Location: m_edit_services.php?success=deleted');
    exit;
}

$services = getRows("SELECT * FROM Services ORDER BY ServiceID;");
$editId   = isset($_GET['edit']) ? $_GET['edit'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
    <title>Edit Service Offerings</title>
    <link rel="stylesheet" href="m_edit_services.css" />
    <link rel="stylesheet" href="../employee_access_portal/manager_employee_header.css">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>

    <?php include('../manager_navbar.php'); ?>

    <div class="image">
        <h1 class="welcome-title">Edit Services</h1>
        <p class="welcome-message">Edit services offered by Factorial Financial. These changes will be reflected in the client-facing website.</p>
    </div>

    <div class="container">
        <div class="content-wrapper">

            <h1 class="main-title">Modify Service Offerings</h1>

            <?php if (isset($_GET['success'])): ?>
                <p style="color:green; font-family:Raleway; font-weight:600; margin-bottom:16px;">
                    <?php
                        if ($_GET['success'] === 'added')   echo "New service added successfully.";
                        if ($_GET['success'] === 'edited')  echo "Service updated successfully.";
                        if ($_GET['success'] === 'deleted') echo "Service deleted successfully.";
                    ?>
                </p>
            <?php endif; ?>

            <div class="section">
                <h2 class="sub-title">Packages</h2>
                <div class="offering-container">
                    <table class="services-table">
                        <thead>
                            <tr>
                                <th>Service ID</th>
                                <th>Service Type</th>
                                <th>Description</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($services as $record): ?>

                                <?php if ($editId == $record['ServiceID']): ?>
                                <tr class="edit-row">
                                    <td colspan="7">
                                        <form action="m_edit_services.php" method="POST">
                                            <input type="hidden" name="submit"  value="edit">
                                            <input type="hidden" name="edit_id" value="<?php echo $record['ServiceID']; ?>">
                                            <table class="edit-inner-table">
                                                <tr>
                                                    <td class="edit-label">Service Type</td>
                                                    <td><input type="text" name="service_type" value="<?php echo $record['Service_type']; ?>" required></td>
                                                </tr>
                                                <tr>
                                                    <td class="edit-label" style="vertical-align:top; padding-top:10px;">Description</td>
                                                    <td><textarea name="description" required><?php echo $record['Description']; ?></textarea></td>
                                                </tr>
                                                <tr>
                                                    <td class="edit-label">Duration</td>
                                                    <td><input type="text" name="duration" value="<?php echo $record['Duration']; ?>" required></td>
                                                </tr>
                                                <tr>
                                                    <td class="edit-label">Price</td>
                                                    <td><input type="text" name="price" value="<?php echo $record['Price']; ?>" required></td>
                                                </tr>
                                                <tr>
                                                    <td></td>
                                                    <td style="padding-top:12px;">
                                                        <button type="submit" class="btn-save">Save Changes</button>
                                                        <a href="m_edit_services.php" class="btn-cancel">Cancel</a>
                                                    </td>
                                                </tr>
                                            </table>
                                        </form>
                                    </td>
                                </tr>

                                <?php else: ?>
                                <tr>
                                    <td><?php echo $record['ServiceID']; ?></td>
                                    <td><?php echo $record['Service_type']; ?></td>
                                    <td><?php echo $record['Description']; ?></td>
                                    <td><?php echo $record['Duration']; ?></td>
                                    <td><?php echo $record['Price']; ?></td>
                                    <td>
                                        <a href="m_edit_services.php?edit=<?php echo $record['ServiceID']; ?>">
                                            <button class="custom-btn edit-btn">Edit</button>
                                        </a>
                                    </td>
                                    <td>
                                        <form action="m_edit_services.php" method="POST"
                                              onsubmit="return confirm('Delete this service? This cannot be undone.');">
                                            <input type="hidden" name="submit"  value="delete">
                                            <input type="hidden" name="edit_id" value="<?php echo $record['ServiceID']; ?>">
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

            <h1 class="add-title">Add Service</h1>
            <details class="add-service-details">
                <summary class="add-service-summary">Add New Service</summary>
                <form class="add-form-panel" action="m_edit_services.php" method="POST">
                    <input type="hidden" name="submit" value="add">
                    <input name="service_type" class="input-box" placeholder="Service Type" required>
                    <input name="description"  class="input-box" placeholder="Description"  required>
                    <input name="duration"     class="input-box" placeholder="Duration (e.g. 2-3 Weeks)" required>
                    <input name="price"        class="input-box" placeholder="Price"        required>
                    <div style="margin-top:8px;">
                        <button type="submit" class="submit-btn">Submit</button>
                    </div>
                </form>
            </details>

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