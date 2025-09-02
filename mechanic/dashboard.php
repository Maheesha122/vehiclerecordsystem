<?php
require_once('include/config.php');


// Verify user is a mechanic


// Get vehicles assigned to this mechanic
$stmt = $dbh->prepare("SELECT v.id, v.VehicleName, v.RegNum, b.BrandName 
                      FROM tblvehicle v
                      JOIN tblbrand b ON v.BrandID = b.id");

$stmt->execute();
$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mechanic Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .vehicle-card {
            border-left: 4px solid #0d6efd;
        }
        .sensor-value-box {
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background: #f8f9fa;
        }
        .sensor-form .form-control {
            border-radius: 10px;
            padding: 12px 15px;
        }
        .nav-pills .nav-link.active {
            background-color: #0d6efd;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <?php include('include/header.php'); ?>


    <main class="main-content">
        <div class="container-fluid py-4">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="fw-bold"><i class="fas fa-tachometer-alt me-2"></i>Mechanic Dashboard</h2>
                    <!-- <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </nav> -->
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="fas fa-car me-2"></i>My Assigned Vehicles</h5>
                        </div>
                        <div class="card-body">
                            <?php if(empty($vehicles)): ?>
                                <div class="alert alert-info">No vehicles assigned to you yet.</div>
                            <?php else: ?>
                                <div class="list-group">
                                    <?php foreach($vehicles as $vehicle): ?>
                                        <a href="vehicle-sensors.php?vid=<?= $vehicle['id'] ?>" 
                                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center vehicle-card">
                                            <div>
                                                <h6 class="mb-1"><?= htmlspecialchars($vehicle['BrandName']) ?> <?= htmlspecialchars($vehicle['VehicleName']) ?></h6>
                                                <small class="text-muted"><?= htmlspecialchars($vehicle['RegNum']) ?></small>
                                            </div>
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0"><i class="fas fa-tasks me-2"></i>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="" class="btn btn-outline-primary btn-block text-start">
                                    <i class="fas fa-list-check me-2"></i>View Pending Tasks
                                </a>
                                <a href="" class="btn btn-outline-success btn-block text-start">
                                    <i class="fas fa-chart-bar me-2"></i>Generate Reports
                                </a>
                                <a href="" class="btn btn-outline-secondary btn-block text-start">
                                    <i class="fas fa-user me-2"></i>My Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0"><i class="fas fa-bell me-2"></i>Recent Alerts</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Vehicle #VH-2023-006</strong> needs urgent brake inspection
                            </div>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Vehicle #VH-2023-012</strong> scheduled for routine maintenance tomorrow
                            </div>
                            <div class="alert alert-light">
                                <i class="fas fa-check-circle me-2 text-success"></i>
                                <strong>Vehicle #VH-2023-008</strong> service completed successfully
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mt-4">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0"><i class="fas fa-chart-line me-2"></i>Performance Metrics</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-4 mb-3">
                                    <div class="sensor-value-box">
                                        <h3 class="text-primary">12</h3>
                                        <p class="mb-0 text-muted">Vehicles Serviced</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="sensor-value-box">
                                        <h3 class="text-success">94%</h3>
                                        <p class="mb-0 text-muted">Completion Rate</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="sensor-value-box">
                                        <h3 class="text-warning">2</h3>
                                        <p class="mb-0 text-muted">Pending Tasks</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>