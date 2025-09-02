<?php
session_start();
error_reporting(0);
require_once('include/config.php');

// Get brand count
$query = $dbh->prepare("SELECT id FROM tblbrand");
$query->execute();
$brandcnt = $query->rowCount();

// Get user count
$query = $dbh->prepare("SELECT id FROM tblusers");
$query->execute();
$usercnt = $query->rowCount();

// Get vehicle count
$sql = $dbh->prepare("SELECT ID FROM tblvehicle");
$sql->execute();
$listedvehicle = $sql->rowCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Record System || Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #e6e9ff;
            --primary-dark: #3a0ca3;
            --secondary: #4cc9f0;
            --success: #38b000;
            --danger: #ef233c;
            --warning: #ffaa00;
            --info: #4895ef;
            --light: #f8f9fa;
            --dark: #212529;
            --text: #2b2d42;
            --text-light: #8d99ae;
            --white: #ffffff;
            --border: #e9ecef;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --radius: 8px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa;
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .app-sidebar {
            width: 250px;
            background: var(--white);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100vh;
            z-index: 100;
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-brand {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .sidebar-brand i {
            margin-right: 10px;
            font-size: 1.5rem;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-title {
            padding: 0 20px 10px;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: var(--text-light);
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .menu-item {
            margin-bottom: 5px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--text);
            text-decoration: none;
            transition: var(--transition);
            position: relative;
        }

        .menu-link:hover, .menu-link.active {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        .menu-link:hover::before, .menu-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background-color: var(--primary);
        }

        .menu-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        /* Header Styles */
        .app-header {
            height: 70px;
            background: var(--white);
            box-shadow: var(--shadow);
            position: fixed;
            left: 250px;
            right: 0;
            z-index: 90;
            display: flex;
            align-items: center;
            padding: 0 20px;
            justify-content: space-between;
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: var(--text);
            cursor: pointer;
            margin-right: 20px;
            display: none;
        }

        .header-right {
            display: flex;
            align-items: center;
        }

        .user-menu {
            display: flex;
            align-items: center;
            position: relative;
        }

        .user-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
        }

        .user-name {
            font-weight: 500;
            margin-right: 5px;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--white);
            box-shadow: var(--shadow);
            border-radius: var(--radius);
            padding: 10px 0;
            min-width: 200px;
            display: none;
        }

        .user-menu:hover .dropdown-menu {
            display: block;
        }

        .dropdown-item {
            display: block;
            padding: 8px 20px;
            color: var(--text);
            text-decoration: none;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        /* Main Content Styles */
        .app-main {
            flex: 1;
            margin-left: 250px;
            padding: 90px 20px 20px;
            transition: var(--transition);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--text);
            display: flex;
            align-items: center;
        }

        .page-title i {
            margin-right: 15px;
            color: var(--primary);
            font-size: 1.5rem;
        }

        .breadcrumb {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 10px 0 0;
            font-size: 0.9rem;
            flex-wrap: wrap;
        }

        .breadcrumb-item {
            display: flex;
            align-items: center;
        }

        .breadcrumb-item a {
            color: var(--text-light);
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb-item a:hover {
            color: var(--primary);
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: "/";
            padding: 0 8px;
            color: var(--text-light);
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 25px;
            transition: var(--transition);
            border-top: 4px solid var(--primary);
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .card.card-primary {
            border-top-color: var(--primary);
        }

        .card.card-success {
            border-top-color: var(--success);
        }

        .card.card-danger {
            border-top-color: var(--danger);
        }

        .card.card-warning {
            border-top-color: var(--warning);
        }

        .card.card-info {
            border-top-color: var(--info);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .card-primary .card-icon {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .card-success .card-icon {
            background-color: rgba(56, 176, 0, 0.1);
            color: var(--success);
        }

        .card-danger .card-icon {
            background-color: rgba(239, 35, 60, 0.1);
            color: var(--danger);
        }

        .card-warning .card-icon {
            background-color: rgba(255, 170, 0, 0.1);
            color: var(--warning);
        }

        .card-info .card-icon {
            background-color: rgba(72, 149, 239, 0.1);
            color: var(--info);
        }

        .card-title {
            font-size: 1rem;
            color: var(--text-light);
            margin-bottom: 10px;
            font-weight: 500;
        }

        .card-value {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--text);
        }

        .card-footer {
            margin-top: auto;
        }

        .card-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .card-link:hover {
            color: var(--primary-dark);
            transform: translateX(5px);
        }

        .card-link i {
            margin-left: 8px;
            font-size: 0.8rem;
            transition: var(--transition);
        }

        /* Stats Section */
        .stats-section {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 25px;
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: var(--primary);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .app-sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }

            .app-sidebar.show {
                transform: translateX(0);
            }

            .app-header {
                left: 0;
            }

            .app-main {
                margin-left: 0;
            }

            .toggle-sidebar {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .breadcrumb {
                margin-top: 15px;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .app-header {
                padding: 0 15px;
            }

            .user-name {
                display: none;
            }

            .page-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="app-sidebar">
            <div class="sidebar-header">
                <a href="dashboard.php" class="sidebar-brand">
                    <i class="fas fa-car"></i>
                    <span>Vehicle System</span>
                </a>
            </div>
            <div class="sidebar-menu">
                <h6 class="menu-title">Main</h6>
                <div class="menu-item">
                    <a href="dashboard.php" class="menu-link active">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                
                <h6 class="menu-title">Management</h6>
                <div class="menu-item">
                    <a href="manage-brand.php" class="menu-link">
                        <i class="fas fa-tags"></i>
                        <span>Brands</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a href="manage-vehicle.php" class="menu-link">
                        <i class="fas fa-car"></i>
                        <span>Vehicles</span>
                    </a>
                </div>
                <!-- <div class="menu-item">
                    <a href="manage-bookings.php" class="menu-link">
                        <i class="fas fa-calendar-check"></i>
                        <span>Bookings</span>
                    </a>
                </div> -->
                
                <h6 class="menu-title">System</h6>
                <div class="menu-item">
                    <a href="profile.php" class="menu-link">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a href="change-password.php" class="menu-link">
                        <i class="fas fa-lock"></i>
                        <span>Change Password</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a href="logout.php" class="menu-link">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="app-main">
            <!-- Header -->
            <header class="app-header">
                <div class="header-left">
                    <button class="toggle-sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4>Dashboard</h4>
                </div>
                <div class="header-right">
                    <div class="user-menu">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=4361ee&color=fff" alt="User" class="user-img">
                        <span class="user-name">Admin</span>
                        <i class="fas fa-chevron-down"></i>
                        <div class="dropdown-menu">
                            <a href="profile.php" class="dropdown-item">
                                <i class="fas fa-user mr-2"></i> Profile
                            </a>
                            <a href="change-password.php" class="dropdown-item">
                                <i class="fas fa-lock mr-2"></i> Change Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="logout.php" class="dropdown-item">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="page-content">
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fas fa-tachometer-alt"></i> Dashboard Overview
                    </h1>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="dashboard.php"><i class="fas fa-home"></i> Home</a>
                        </li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ul>
                </div>
                
                <div class="dashboard-cards">
                    <div class="card card-primary">
                        <div class="card-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                        <h3 class="card-title">Listed Brands</h3>
                        <div class="card-value"><?php echo $brandcnt; ?></div>
                        <div class="card-footer">
                            <a href="manage-brand.php" class="card-link">
                                View All <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="card card-danger">
                        <div class="card-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <h3 class="card-title">Listed Vehicles</h3>
                        <div class="card-value"><?php echo $listedvehicle; ?></div>
                        <div class="card-footer">
                            <a href="manage-vehicle.php" class="card-link">
                                View All <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="card card-success">
                        <div class="card-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3 class="card-title">Total Users</h3>
                        <div class="card-value"><?php echo $usercnt; ?></div>
                        <div class="card-footer">
                            <a href="manage-user.php" class="card-link">
                                View All <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="stats-section">
                    <h3 class="section-title">
                        <i class="fas fa-chart-line"></i> Recent Activity
                    </h3>
                    <p>No recent activity to display</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Essential javascripts -->
    <script src="../js/jquery-3.6.0.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/plugins/chart.js"></script>
    <script>
        $(document).ready(function() {
            // Toggle sidebar on mobile
            $('.toggle-sidebar').click(function() {
                $('.app-sidebar').toggleClass('show');
            });

            // Close sidebar when clicking outside on mobile
            $(document).click(function(e) {
                if ($(window).width() <= 992) {
                    if (!$(e.target).closest('.app-sidebar').length && !$(e.target).closest('.toggle-sidebar').length) {
                        $('.app-sidebar').removeClass('show');
                    }
                }
            });

            // Initialize any charts
            // Example:
            /*
            var ctx = document.getElementById('myChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['January', 'February', 'March', 'April', 'May', 'June'],
                    datasets: [{
                        label: 'Vehicles Added',
                        data: [12, 19, 3, 5, 2, 3],
                        backgroundColor: 'rgba(67, 97, 238, 0.2)',
                        borderColor: 'rgba(67, 97, 238, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
            */
        });
    </script>
</body>
</html>