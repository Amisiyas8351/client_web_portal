<?php require_once(__DIR__ . '/dbhelper.php'); ?>

<header class="navbar">
    <div class="nav-container">
        <div class="logo">
            <a href="../index.php">
                <img class="company-logo" src="https://static.wixstatic.com/media/3e7b17_5083631a72f6466fa761cd01c6d166f2~mv2.png">
            </a>
        </div>

        <div class="nav-right">
            <div class="nav-links">
                <a href="m_client_directory.php">Client Directory</a>
                <a href="m_emp_dir.php">Employee Directory</a>
                <a href="m_approve_reports.php">Review Reports</a>
                <a href="m_edit_services.php">Edit Services</a>
                <a href="m_performance_dash.php">Performance Dashboard</a>
            </div>

            <div class="dropdown">
                <button class="dropbtn">
                    <span class="hamburger">&#9776;</span>
                </button>

                <div class="dropdown-content">
                    <a href="../ff_logout.php">Manager Logout</a>
                </div>
            </div>
        </div>
    </div>
</header>