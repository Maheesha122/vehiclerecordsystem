<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header class="app-header bg-primary">
        <div class="header-left">
            <a class="header-logo" href="dashboard.php">
                <i class="fas fa-car-alt"></i>
                <span class="logo-text">Vehicle Record System</span>
            </a>
            <button class="sidebar-toggler d-lg-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <div class="header-right">
            <div class="user-profile dropdown">
                <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="user-info">
                        <span class="user-name">Welcome Back: <?php echo $_SESSION['username'] ?? 'User'; ?></span>
                        <span class="user-role"><?php echo $_SESSION['role'] ?? 'Administrator'; ?></span>
                    </div>
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="profile.php">
                            <i class="fas fa-user"></i>
                            <span>Profile</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="change-password.php">
                            <i class="fas fa-cog"></i>
                            <span>Change Password</span>
                        </a>
                    </li>
                    <li class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="logout.php" id="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <!-- <style>

      .app-header {
    height: 60px;
    position: fixed;
    left: 250px;
    right: 0;
    z-index: 999;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    transition: all 0.3s;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    background-color: #0d6efd;
}

.header-left {
    display: flex;
    align-items: center;
}

.header-logo {
    color: #fff;
    text-decoration: none;
    display: flex;
    align-items: center;
    font-weight: 600;
    font-size: 1.2rem;
}

.header-logo i {
    margin-right: 10px;
    font-size: 1.5rem;
}

.sidebar-toggler {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 1.2rem;
    margin-left: 20px;
}

.user-profile {
    position: relative;
}

.dropdown-toggle {
    display: flex;
    align-items: center;
    color: #fff;
    text-decoration: none;
}

.user-info {
    text-align: right;
    margin-right: 10px;
}

.user-name {
    display: block;
    font-size: 0.9rem;
}

.user-role {
    display: block;
    font-size: 0.8rem;
    opacity: 0.8;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
}

.user-avatar i {
    font-size: 1.5rem;
}

.dropdown-menu {
    border: none;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    border-radius: 5px;
}

.dropdown-item {
    padding: 8px 15px;
    color: #333;
}

.dropdown-item i {
    margin-right: 8px;
    width: 20px;
    text-align: center;
}

.dropdown-divider {
    margin: 5px 0;
}

/* Active state for menu items */
.nav-item.active .nav-link {
    color: #fff;
    background-color: rgba(255, 255, 255, 0.2);
}

/* Collapsed sidebar state */
.sidebar-collapsed .app-sidebar {
    width: 70px;
}

.sidebar-collapsed .app-header {
    left: 70px;
}

.sidebar-collapsed .brand-text,
.sidebar-collapsed .nav-link span,
.sidebar-collapsed .dropdown-icon,
.sidebar-collapsed .sidebar-brand span {
    display: none;
}

.sidebar-collapsed .nav-link {
    justify-content: center;
    padding: 12px 0;
}

.sidebar-collapsed .nav-link i {
    margin-right: 0;
    font-size: 1.3rem;
}

.sidebar-collapsed .submenu .nav-link {
    padding-left: 0;
    justify-content: center;
}

/* Main content area */
.main-content {
    margin-left: 250px;
    padding: 20px;
    margin-top: 60px;
    transition: all 0.3s;
}

.sidebar-collapsed .main-content {
    margin-left: 70px;
}

@media (max-width: 992px) {
    .app-sidebar {
        left: -250px;
    }
    
    .app-header {
        left: 0;
    }
    
    .main-content {
        margin-left: 0;
    }
    
    .sidebar-toggler.d-lg-none {
        display: block !important;
    }
    
    .sidebar-show .app-sidebar {
        left: 0;
    }
}
      </style> -->