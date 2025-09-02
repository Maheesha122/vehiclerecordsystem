<aside class="app-sidebar bg-dark">
    <div class="sidebar-header">
        <h3 class="brand-text">Vehicle Management</h3>
        <div class="sidebar-toggler d-xl-none d-none">
            <i class="fas fa-bars"></i>
        </div>
    </div>
    
    <div class="sidebar-menu">
        <ul class="nav flex-column">
            <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <a class="nav-link2" href="vehicles-list.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <!-- <li class="nav-item has-submenu <?php echo in_array(basename($_SERVER['PHP_SELF']), ['add-vehicle.php', 'vehicles-list.php', 'vehicle.php']) ? 'active' : ''; ?>">
                <a class="nav-link" href="#">
                    <i class="fas fa-car"></i>
                    <span>Vehicles</span>
                    <i class="fas fa-chevron-right dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'add-vehicle.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="add-vehicle.php">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add Vehicle</span>
                        </a>
                    </li>
                    <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'vehicles-list.php' ? 'active' : ''; ?>">
                        <a class="nav-link" href="vehicles-list.php">
                            <i class="fas fa-list"></i>
                            <span>Manage Vehicles</span>
                        </a>
                    </li>
                </ul>
            </li> -->
            
            <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                <a class="nav-link2" href="vehicles-list.php">
                    <i class="fas fa-chart-bar"></i>
                    <span>Vehicles</span>
                </a>
            </li>
            
            <!-- <li class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'search-vehicle.php' ? 'active' : ''; ?>">
                <a class="nav-link2" href="search-vehicle.php">
                    <i class="fas fa-search"></i>
                    <span>Search</span>
                </a>
            </li> -->
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <div class="sidebar-brand">
            <i class="fas fa-car-side"></i>
            <span>Vehicle System</span>
        </div>
    </div>
</aside>
<style>
.app-sidebar {
    width: 250px;
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    z-index: 1000;
    transition: all 0.3s;
    overflow-y: auto;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    background-color: #343a40;
}

.sidebar-header {
    padding: 20px;
    background-color: rgba(0, 0, 0, 0.2);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.brand-text {
    color: #fff;
    font-weight: 600;
    font-size: 1.2rem;
    margin: 0;
}

.sidebar-toggler {
    color: #fff;
    background: transparent;
    border: none;
    position: absolute;
    right: 15px;
    top: 15px;
}

.sidebar-menu {
    padding: 15px 0;
}

.nav-item {
    position: relative;
}

.nav-link2 {
    color: rgba(255, 255, 255, 0.8);
    padding: 12px 20px;
    display: flex;
    align-items: center;
    text-decoration: none;
    transition: all 0.3s;
}

.nav-link2:hover, .nav-link:focus {
    color: #fff;
    background-color: rgba(255, 255, 255, 0.1);
}

.nav-link2 i {
    margin-right: 10px;
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
}

.has-submenu .dropdown-icon {
    margin-left: auto;
    transition: transform 0.3s;
}

.has-submenu.active .dropdown-icon {
    transform: rotate(90deg);
}

.submenu {
    list-style: none;
    padding-left: 0;
    background-color: rgba(0, 0, 0, 0.2);
    display: none;
}

.submenu .nav-link {
    padding-left: 50px;
    font-size: 0.9rem;
}

.sidebar-footer {
    position: absolute;
    bottom: 0;
    width: 100%;
    padding: 15px;
    background-color: rgba(0, 0, 0, 0.2);
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-brand {
    display: flex;
    align-items: center;
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
}

.sidebar-brand i {
    margin-right: 10px;
}

</style>

