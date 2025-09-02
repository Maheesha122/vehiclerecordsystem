<style>
    .app-sidebar {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
        color: var(--white);
        width: 250px;
        position: fixed;
        left: 0;
        top: 70px;
        height: calc(100vh - 70px);
        z-index: 900;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        transition: var(--transition);
        overflow-y: auto;
    }

    .app-sidebar__overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 800;
        display: none;
    }

    .app-menu {
        list-style: none;
        padding: 20px 0;
        margin: 0;
    }

    .app-menu__item {
        display: flex;
        align-items: center;
        padding: 12px 25px;
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        transition: var(--transition);
        border-left: 4px solid transparent;
    }

    .app-menu__item:hover {
        background: rgba(255, 255, 255, 0.1);
        color: var(--white);
        border-left: 4px solid var(--secondary);
    }

    .app-menu__item.active {
        background: rgba(255, 255, 255, 0.1);
        color: var(--white);
        border-left: 4px solid var(--secondary);
    }

    .app-menu__icon {
        margin-right: 12px;
        font-size: 1.1rem;
        min-width: 25px;
        text-align: center;
    }

    .app-menu__label {
        flex: 1;
    }

    .treeview {
        position: relative;
    }

    .treeview-menu {
        list-style: none;
        padding: 0 0 0 20px;
        margin: 0;
        background: rgba(0, 0, 0, 0.1);
        display: none;
    }

    .treeview-menu.show {
        display: block;
    }

    .treeview-item {
        display: flex;
        align-items: center;
        padding: 10px 15px 10px 45px;
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: var(--transition);
        position: relative;
        font-size: 0.9rem;
    }

    .treeview-item:hover {
        color: var(--white);
        background: rgba(255, 255, 255, 0.05);
    }

    .treeview-item:before {
        content: "";
        position: absolute;
        left: 30px;
        top: 18px;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
    }

    .treeview-item .icon {
        margin-right: 8px;
        font-size: 0.8rem;
    }

    .treeview-indicator {
        transition: var(--transition);
        margin-left: auto;
    }

    .treeview.active .treeview-indicator {
        transform: rotate(90deg);
    }

    @media (max-width: 768px) {
        .app-sidebar {
            transform: translateX(-100%);
            top: 0;
            height: 100vh;
            z-index: 1000;
        }
        
        .app-sidebar.show {
            transform: translateX(0);
        }
        
        .app-sidebar__overlay.show {
            display: block;
        }
        
        .app-main {
            margin-left: 0;
        }
        
        .app-main.shifted {
            transform: translateX(250px);
        }
    }
</style>

<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
    <ul class="app-menu">
        <li>
            <a class="app-menu__item active" href="dashboard.php">
                <i class="app-menu__icon fas fa-tachometer-alt"></i>
                <span class="app-menu__label">Dashboard</span>
            </a>
        </li>
        
        <li class="treeview">
            <a class="app-menu__item" href="#" id="brandMenu">
                <i class="app-menu__icon fas fa-tags"></i>
                <span class="app-menu__label">Brand Management</span>
                <i class="treeview-indicator fas fa-angle-right"></i>
            </a>
            <ul class="treeview-menu">
                <li>
                    <a class="treeview-item" href="add-brand.php">
                        <i class="icon fas fa-plus-circle"></i> Add Brand
                    </a>
                </li>
                <li>
                    <a class="treeview-item" href="manage-brand.php">
                        <i class="icon fas fa-list"></i> Manage Brands
                    </a>
                </li>
            </ul>
        </li>

        <li class="treeview">
            <a class="app-menu__item" href="#" id="vehicleMenu">
                <i class="app-menu__icon fas fa-car"></i>
                <span class="app-menu__label">Vehicle Management</span>
                <i class="treeview-indicator fas fa-angle-right"></i>
            </a>
            <ul class="treeview-menu">
                <li>
                    <a class="treeview-item" href="add-vehicle.php">
                        <i class="icon fas fa-plus-circle"></i> Add Vehicle
                    </a>
                </li>
                <li>
                    <a class="treeview-item" href="manage-vehicle.php">
                        <i class="icon fas fa-list"></i> Manage Vehicles
                    </a>
                </li>
            </ul>
        </li>
       
        <li>
            <a class="app-menu__item" href="betdatevehcle-report.php">
                <i class="app-menu__icon fas fa-file-alt"></i>
                <span class="app-menu__label">Reports</span>
            </a>
        </li>
        
        <li>
            <a class="app-menu__item" href="search-vehicle.php">
                <i class="app-menu__icon fas fa-search"></i>
                <span class="app-menu__label">Search</span>
            </a>
        </li>
          
        <li class="treeview">
            <a class="app-menu__item" href="#" id="settingsMenu">
                <i class="app-menu__icon fas fa-cog"></i>
                <span class="app-menu__label">Settings</span>
                <i class="treeview-indicator fas fa-angle-right"></i>
            </a>
            <ul class="treeview-menu">
                <li>
                    <a class="treeview-item" href="about-us.php">
                        <i class="icon fas fa-info-circle"></i> About Us
                    </a>
                </li>
                <li>
                    <a class="treeview-item" href="contact-us.php">
                        <i class="icon fas fa-envelope"></i> Contact Us
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</aside>

<script>
// Toggle treeview menus
document.querySelectorAll('.treeview > a').forEach(function(item) {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const parent = this.parentElement;
        parent.classList.toggle('active');
        const menu = parent.querySelector('.treeview-menu');
        menu.classList.toggle('show');
    });
});

// Close sidebar when clicking overlay
document.querySelector('.app-sidebar__overlay').addEventListener('click', function() {
    document.querySelector('.app-sidebar').classList.remove('show');
    document.querySelector('.app-sidebar__overlay').classList.remove('show');
    document.querySelector('.app-main').classList.remove('shifted');
});

// Show active menu based on current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    
    // Remove active class from all menu items first
    document.querySelectorAll('.app-menu__item').forEach(item => {
        item.classList.remove('active');
    });
    
    // Set active class based on current page
    if (currentPage === 'dashboard.php') {
        document.querySelector('.app-menu__item[href="dashboard.php"]').classList.add('active');
    } else if (currentPage.includes('brand')) {
        document.getElementById('brandMenu').classList.add('active');
        document.querySelector('#brandMenu + .treeview-menu').classList.add('show');
    } else if (currentPage.includes('vehicle')) {
        document.getElementById('vehicleMenu').classList.add('active');
        document.querySelector('#vehicleMenu + .treeview-menu').classList.add('show');
    } else if (currentPage.includes('report')) {
        document.querySelector('.app-menu__item[href="betdatevehcle-report.php"]').classList.add('active');
    } else if (currentPage.includes('search')) {
        document.querySelector('.app-menu__item[href="search-vehicle.php"]').classList.add('active');
    } else if (currentPage.includes('setting') || currentPage.includes('about') || currentPage.includes('contact')) {
        document.getElementById('settingsMenu').classList.add('active');
        document.querySelector('#settingsMenu + .treeview-menu').classList.add('show');
    }
});
</script>