<?php 
require_once(__DIR__ . '/dbhelper.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="navbar">
    <div class="nav-container">
        <div class="logo">
            <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/index.php">
                <img class="company-logo" src="https://static.wixstatic.com/media/3e7b17_5083631a72f6466fa761cd01c6d166f2~mv2.png">
            </a>
        </div>

        <div class="nav-right">

            <?php if (isset($_SESSION['managerID'])) { ?>

                <div class="nav-links">
                       <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/index.php">Our Approach</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/services.php">Services</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/about.php">About</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/contact.php">Contact</a>
                </div>

                <div class="dropdown">
                    <button class="dropbtn">
                        <span class="hamburger">&#9776;</span>
                    </button>

                    <div class="dropdown-content">
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/Manager%20Access%20Folder/m_dashboard.php">Manager Dashboard</a>
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/ff_logout.php">Manager Logout</a>
                    </div>
                </div>

            <?php } elseif (isset($_SESSION['employeeID'])) { ?>

                <div class="nav-links">
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/index.php">Our Approach</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/services.php">Services</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/about.php">About</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/contact.php">Contact</a>
                </div>

                <div class="dropdown">
                    <button class="dropbtn">
                        <span class="hamburger">&#9776;</span>
                    </button>

                    <div class="dropdown-content">
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_dashboard.php">Employee Dashboard</a>
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/ff_logout.php">Employee Logout</a>
                    </div>
                </div>

            <?php } elseif (isset($_SESSION['clientID'])) { ?>

                <div class="nav-links">
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/index.php">Our Approach</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/services.php">Services</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/about.php">About</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/contact.php">Contact</a>
                </div>

                <div class="dropdown">
                    <button class="dropbtn">
                        <span class="hamburger">&#9776;</span>
                    </button>

                    <div class="dropdown-content">
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/Client%20Access%20Folder/Client%20Access%20HTML/cl_dashboard.php">Client Dashboard</a>
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/ff_logout.php">Client Logout</a>
                    </div>
                </div>

            <?php } else { ?>

                <div class="nav-links">
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/index.php">Our Approach</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/services.php">Services</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/about.php">About</a>
                    <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/contact.php">Contact</a>
                </div>

                <div class="dropdown">
                    <button class="dropbtn">
                        <span class="hamburger">&#9776;</span>
                    </button>

                    <div class="dropdown-content">
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/Client%20Access%20Folder/Client%20Access%20HTML/cl_login.php">Client Login</a>
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/employee_access_portal/e_login.php">Employee Login</a>
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/Manager%20Access%20Folder/m_acc_login.php">Manager Login</a>
                        <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/create_account.php" class="nav-btn">Create Account</a>
                    </div>
                </div>

            <?php } ?>

        </div>
    </div>
</header>