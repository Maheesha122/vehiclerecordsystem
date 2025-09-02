<?php
require_once('include/config.php');
require_once('services/MLService.php');

// Get vehicle ID from URL
$vehicleId = $_GET['id'] ?? $_GET['vid'] ?? 0;

// Fetch vehicle details with brand information
$stmt = $dbh->prepare("SELECT v.*, b.BrandName 
                      FROM tblvehicle v 
                      JOIN tblbrand b ON v.BrandID = b.id 
                      WHERE v.id = ?");
$stmt->execute([$vehicleId]);
$vehicle = $stmt->fetch(PDO::FETCH_ASSOC);

// Redirect if vehicle doesn't exist
if (!$vehicle) {
    header("Location: vehicles-list.php");
    exit();
}

// Initialize ML service
$mlService = new MLService();

// Get predictions for this vehicle
$stmt = $dbh->prepare("SELECT * FROM maintenance_predictions 
                      WHERE vehicle_id = ? 
                      ORDER BY predicted_failure_date ASC");
$stmt->execute([$vehicleId]);
$predictions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if we should generate new predictions
if (isset($_GET['refresh_predictions'])) {
    $predictionData = $mlService->predictMaintenance($vehicleId, $vehicle);
    
    if ($predictionData && !isset($predictionData['error'])) {
        $mlService->savePrediction($vehicleId, $predictionData);
        header("Location: vehicle.php?id=$vehicleId");
        exit();
    }
}

// Get maintenance history
$stmt = $dbh->prepare("SELECT * FROM vehicle_maintenance_history 
                      WHERE vehicle_id = ? 
                      ORDER BY maintenance_date DESC 
                      LIMIT 5");
$stmt->execute([$vehicleId]);
$maintenanceHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent sensor data
$stmt = $dbh->prepare("SELECT * FROM vehicle_sensor_data 
                      WHERE vehicle_id = ? 
                      ORDER BY timestamp DESC 
                      LIMIT 10");
$stmt->execute([$vehicleId]);
$sensorData = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($vehicle['VehicleName']) ?> - Vehicle Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link rel="stylesheet" type="text/css" href="../css/main.css">
    <style>
        .vehicle-header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .prediction-card {
            margin-bottom: 20px;
            border-left: 5px solid;
            padding: 15px;
            transition: transform 0.2s;
        }
        .prediction-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .high-risk {
            border-left-color: #dc3545;
            background-color: rgba(220, 53, 69, 0.05);
        }
        .medium-risk {
            border-left-color: #ffc107;
            background-color: rgba(255, 193, 7, 0.05);
        }
        .low-risk {
            border-left-color: #28a745;
            background-color: rgba(40, 167, 69, 0.05);
        }
        .risk-badge {
            padding: 5px 10px;
            border-radius: 20px;
            color: white;
            font-weight: bold;
            font-size: 0.8rem;
        }
        .badge-high {
            background-color: #dc3545;
        }
        .badge-medium {
            background-color: #ffc107;
        }
        .badge-low {
            background-color: #28a745;
        }
        .sensor-value {
            font-weight: bold;
        }
        .sensor-normal {
            color: #28a745;
        }
        .sensor-warning {
            color: #ffc107;
        }
        .sensor-danger {
            color: #dc3545;
        }
        .nav-tabs .nav-link.active {
            font-weight: bold;
            border-bottom: 3px solid #0d6efd;
        }
        .maintenance-icon {
            font-size: 1.5rem;
            margin-right: 10px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <?php include('include/header.php'); ?>
    <?php include('include/sidebar.php'); ?>

   <main class="app-content">
        <div class="row">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><?= htmlspecialchars($vehicle['BrandName']) ?> <?= htmlspecialchars($vehicle['VehicleName']) ?></h1>
                    <p class="text-muted">VIN: <?= htmlspecialchars($vehicle['ChasisNumber']) ?> | 
                    Registration: <?= htmlspecialchars($vehicle['RegNum']) ?></p>
                </div>
                <div>
                    <a href="vehicle.php?id=<?= $vehicleId ?>&refresh_predictions=1" 
                       class="btn btn-primary">
                       <i class="fas fa-sync-alt"></i> Refresh Predictions
                    </a>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs" id="vehicleTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="predictions-tab" data-bs-toggle="tab" 
                        data-bs-target="#predictions" type="button" role="tab">
                    <i class="fas fa-robot"></i> Predictive Maintenance
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="details-tab" data-bs-toggle="tab" 
                        data-bs-target="#details" type="button" role="tab">
                    <i class="fas fa-info-circle"></i> Vehicle Details
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="sensors-tab" data-bs-toggle="tab" 
                        data-bs-target="#sensors" type="button" role="tab">
                    <i class="fas fa-microchip"></i> Sensor Data
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="history-tab" data-bs-toggle="tab" 
                        data-bs-target="#history" type="button" role="tab">
                    <i class="fas fa-history"></i> Maintenance History
                </button>
            </li>
        </ul>

        <div class="tab-content p-3 border border-top-0 rounded-bottom" id="vehicleTabsContent">
            <!-- Predictive Maintenance Tab -->
            <div class="tab-pane fade show active" id="predictions" role="tabpanel">
                <h3 class="mb-4"><i class="fas fa-robot"></i> Predictive Maintenance Analysis</h3>
                
                <?php if (empty($predictions)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No active predictions for this vehicle. 
                        Click "Refresh Predictions" to generate maintenance forecasts.
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($predictions as $prediction): 
                            $riskClass = '';
                            $riskBadge = '';
                            if ($prediction['failure_probability'] > 0.7) {
                                $riskClass = 'high-risk';
                                $riskBadge = 'badge-high';
                                $riskLabel = 'High Risk';
                                $riskIcon = 'fas fa-exclamation-triangle';
                            } elseif ($prediction['failure_probability'] > 0.4) {
                                $riskClass = 'medium-risk';
                                $riskBadge = 'badge-medium';
                                $riskLabel = 'Medium Risk';
                                $riskIcon = 'fas fa-exclamation-circle';
                            } else {
                                $riskClass = 'low-risk';
                                $riskBadge = 'badge-low';
                                $riskLabel = 'Low Risk';
                                $riskIcon = 'fas fa-check-circle';
                            }
                            
              $daysLeft = floor((strtotime($prediction['predicted_failure_date']) - time()) / (60 * 60 * 24));
$daysText = $daysLeft > 0 ? "in $daysLeft days" : "overdue by " . abs($daysLeft) . " days";
                        ?>
                            <div class="col-md-6 mb-4">
                                <div class="card prediction-card <?= $riskClass ?>">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="card-title mb-0">
                                                <i class="<?= $riskIcon ?>"></i> 
                                                <?= htmlspecialchars($prediction['component']) ?> Maintenance
                                            </h5>
                                            <span class="risk-badge <?= $riskBadge ?>">
                                                <?= $riskLabel ?> (<?= round($prediction['failure_probability']*100) ?>%)
                                            </span>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="progress" style="height: 10px;">
                                                <div class="progress-bar <?= $riskBadge ?>" 
                                                     role="progressbar" 
                                                     style="width: <?= $prediction['failure_probability']*100 ?>%" 
                                                     aria-valuenow="<?= $prediction['failure_probability']*100 ?>" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <p class="card-text">
                                            <i class="fas fa-calendar-alt"></i> 
                                            <strong>Predicted Failure:</strong> 
                                            <?= date('M j, Y', strtotime($prediction['predicted_failure_date'])) ?>
                                            <span class="text-muted">(<?= $daysText ?>)</span>
                                        </p>
                                        
                                        <div class="card-text mb-3">
                                            <i class="fas fa-lightbulb"></i> 
                                            <strong>Recommendations:</strong><br>
                                            <div class="ms-4 mt-2">
                                                <?= nl2br(htmlspecialchars($prediction['maintenance_recommendation'])) ?>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-clock"></i> 
                                                Generated: <?= date('M j, Y H:i', strtotime($prediction['prediction_date'])) ?>
                                            </small>
                                            
                                            <form method="post" action="mark_prediction_addressed.php" class="mb-0">
                                                <input type="hidden" name="prediction_id" value="<?= $prediction['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="fas fa-check"></i> Mark Addressed
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Vehicle Details Tab -->
            <div class="tab-pane fade" id="details" role="tabpanel">
                <h3 class="mb-4"><i class="fas fa-info-circle"></i> Vehicle Specifications</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <dl class="row">
                                    <dt class="col-sm-5">Brand:</dt>
                                    <dd class="col-sm-7"><?= htmlspecialchars($vehicle['BrandName']) ?></dd>
                                    
                                    <dt class="col-sm-5">Model:</dt>
                                    <dd class="col-sm-7"><?= htmlspecialchars($vehicle['ModelNum']) ?></dd>
                                    
                                    <dt class="col-sm-5">Vehicle Type:</dt>
                                    <dd class="col-sm-7"><?= htmlspecialchars($vehicle['VehicleType']) ?></dd>
                                    
                                    <dt class="col-sm-5">Variant:</dt>
                                    <dd class="col-sm-7"><?= htmlspecialchars($vehicle['Varient']) ?></dd>
                                    
                                    <dt class="col-sm-5">Transmission:</dt>
                                    <dd class="col-sm-7"><?= htmlspecialchars($vehicle['Transmission']) ?></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Technical Details</h5>
                            </div>
                            <div class="card-body">
                                <dl class="row">
                                    <dt class="col-sm-5">Chassis Number:</dt>
                                    <dd class="col-sm-7"><?= htmlspecialchars($vehicle['ChasisNumber']) ?></dd>
                                    
                                    <dt class="col-sm-5">Engine Number:</dt>
                                    <dd class="col-sm-7"><?= htmlspecialchars($vehicle['EngineNumber']) ?></dd>
                                    
                                    <dt class="col-sm-5">Current Mileage:</dt>
                                    <dd class="col-sm-7"><?= number_format($vehicle['current_mileage']) ?> km</dd>
                                    
                                    <dt class="col-sm-5">Manufacture Date:</dt>
                                    <dd class="col-sm-7"><?= date('M Y', strtotime($vehicle['manufacture_date'])) ?></dd>
                                    
                                    <dt class="col-sm-5">Last Service:</dt>
                                    <dd class="col-sm-7">
                                        <?= $vehicle['last_service_date'] ? date('M j, Y', strtotime($vehicle['last_service_date'])) : 'Never' ?>
                                        (<?= $vehicle['last_service_mileage'] ? number_format($vehicle['last_service_mileage']) . ' km' : 'N/A' ?>)
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Document Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="alert <?= (strtotime($vehicle['insurance_expiry']) < time() ? 'alert-danger' : 'alert-warning') ?>">
                                    <strong>Insurance Expiry:</strong> 
                                    <?= date('M j, Y', strtotime($vehicle['insurance_expiry'])) ?>
                                    <br>
                                    <small>
                                        <?= (strtotime($vehicle['insurance_expiry']) < time() ? 'Expired' : 'Expires in ' . floor((strtotime($vehicle['insurance_expiry']) - time()) / (60 * 60 * 24)) . ' days') ?>
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert <?= (strtotime($vehicle['registration_expiry']) < time() ? 'alert-danger' : 'alert-warning') ?>">
                                    <strong>Registration Expiry:</strong> 
                                    <?= date('M j, Y', strtotime($vehicle['registration_expiry'])) ?>
                                    <br>
                                    <small>
                                        <?= (strtotime($vehicle['registration_expiry']) < time() ? 'Expired' : 'Expires in ' . floor((strtotime($vehicle['registration_expiry']) - time()) / (60 * 60 * 24)) . ' days') ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sensor Data Tab -->
            <div class="tab-pane fade" id="sensors" role="tabpanel">
                <h3 class="mb-4"><i class="fas fa-microchip"></i> Real-time Sensor Data</h3>
                
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Latest Sensor Readings</h5>
                        <small class="text-muted">Updated every 5 minutes</small>
                    </div>
                    <div class="card-body">
                        <?php if (empty($sensorData)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No sensor data available for this vehicle.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Timestamp</th>
                                            <th>Engine Temp (°C)</th>
                                            <th>Oil Pressure (psi)</th>
                                            <th>RPM</th>
                                            <th>Vibration (g)</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sensorData as $reading): 
                                            // Determine status for each sensor
                                            $engineTempClass = '';
                                            if ($reading['engine_temp'] > 110) $engineTempClass = 'sensor-danger';
                                            elseif ($reading['engine_temp'] > 100) $engineTempClass = 'sensor-warning';
                                            else $engineTempClass = 'sensor-normal';
                                            
                                            $oilPressureClass = '';
                                            if ($reading['oil_pressure'] < 20) $oilPressureClass = 'sensor-danger';
                                            elseif ($reading['oil_pressure'] < 30) $oilPressureClass = 'sensor-warning';
                                            else $oilPressureClass = 'sensor-normal';
                                            
                                            $rpmClass = '';
                                            if ($reading['rpm'] > 4000) $rpmClass = 'sensor-danger';
                                            elseif ($reading['rpm'] > 3000) $rpmClass = 'sensor-warning';
                                            else $rpmClass = 'sensor-normal';
                                            
                                            $vibrationClass = '';
                                            if ($reading['vibration'] > 3.5) $vibrationClass = 'sensor-danger';
                                            elseif ($reading['vibration'] > 2.5) $vibrationClass = 'sensor-warning';
                                            else $vibrationClass = 'sensor-normal';
                                            
                                            // Overall status
                                            $overallStatus = 'Normal';
                                            $statusClass = 'badge-low';
                                            if ($reading['engine_temp'] > 110 || $reading['oil_pressure'] < 20 || $reading['rpm'] > 4000 || $reading['vibration'] > 3.5) {
                                                $overallStatus = 'Critical';
                                                $statusClass = 'badge-high';
                                            } elseif ($reading['engine_temp'] > 100 || $reading['oil_pressure'] < 30 || $reading['rpm'] > 3000 || $reading['vibration'] > 2.5) {
                                                $overallStatus = 'Warning';
                                                $statusClass = 'badge-medium';
                                            }
                                        ?>
                                            <tr>
                                                <td><?= date('M j, H:i', strtotime($reading['timestamp'])) ?></td>
                                                <td class="sensor-value <?= $engineTempClass ?>">
                                                    <?= $reading['engine_temp'] ?>
                                                </td>
                                                <td class="sensor-value <?= $oilPressureClass ?>">
                                                    <?= $reading['oil_pressure'] ?>
                                                </td>
                                                <td class="sensor-value <?= $rpmClass ?>">
                                                    <?= number_format($reading['rpm']) ?>
                                                </td>
                                                <td class="sensor-value <?= $vibrationClass ?>">
                                                    <?= $reading['vibration'] ?>
                                                </td>
                                                <td>
                                                    <span class="risk-badge <?= $statusClass ?>">
                                                        <?= $overallStatus ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Sensor Health Dashboard</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card text-white bg-primary mb-3">
                                    <div class="card-body text-center">
                                        <h1 class="card-title">
                                            <?= $vehicle['current_mileage'] ? number_format($vehicle['current_mileage']) : '0' ?>
                                        </h1>
                                        <p class="card-text">Total Kilometers</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-white bg-success mb-3">
                                    <div class="card-body text-center">
                                        <h1 class="card-title">
                                            <?= $vehicle['last_service_mileage'] ? number_format($vehicle['current_mileage'] - $vehicle['last_service_mileage']) : 'N/A' ?>
                                        </h1>
                                        <p class="card-text">KMs Since Last Service</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-white bg-warning mb-3">
                                    <div class="card-body text-center">
                                        <h1 class="card-title">
                                            <?= $vehicle['last_service_date'] ? floor((time() - strtotime($vehicle['last_service_date'])) / (60 * 60 * 24)) : 'N/A' ?>
                                        </h1>
                                        <p class="card-text">Days Since Last Service</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-white bg-info mb-3">
                                    <div class="card-body text-center">
                                        <h1 class="card-title">
                                            <?= count($predictions) ?>
                                        </h1>
                                        <p class="card-text">Active Alerts</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Maintenance History Tab -->
            <div class="tab-pane fade" id="history" role="tabpanel">
                <h3 class="mb-4"><i class="fas fa-history"></i> Maintenance History</h3>
                
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Maintenance Records</h5>
                       
                    </div>
                    <div class="card-body">
                        <?php if (empty($maintenanceHistory)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No maintenance history found for this vehicle.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Mileage</th>
                                            <th>Description</th>
                                            <th>Cost</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($maintenanceHistory as $record): ?>
                                            <tr>
                                                <td><?= date('M j, Y', strtotime($record['maintenance_date'])) ?></td>
                                                <td><?= htmlspecialchars($record['maintenance_type']) ?></td>
                                                <td><?= number_format($record['mileage']) ?> km</td>
                                                <td><?= htmlspecialchars(substr($record['description'], 0, 50)) ?><?= strlen($record['description']) > 50 ? '...' : '' ?></td>
                                                <td><?= $record['cost'] ? '$' . number_format($record['cost'], 2) : 'N/A' ?></td>
                                                <td>
                                                    <a href="view-maintenance.php?id=<?= $record['id'] ?>" 
                                                       class="btn btn-sm btn-info" title="View Details">
                                                       <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3 text-center">
                                <a href="maintenance-history.php?vehicle_id=<?= $vehicleId ?>" class="btn btn-outline-primary">
                                    View Full Maintenance History
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Upcoming Maintenance</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-tools"></i> 
                            <strong>Next Recommended Service:</strong> 
                            <?php
                                $nextServiceKm = $vehicle['last_service_mileage'] + $vehicle['service_interval_miles'];
                                $nextServiceDate = date('M j, Y', strtotime($vehicle['last_service_date'] . ' + ' . $vehicle['service_interval_months'] . ' months'));
                                
                                echo "At " . number_format($nextServiceKm) . " km or by " . $nextServiceDate;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js for future dashboard enhancements -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Tab persistence
        document.addEventListener('DOMContentLoaded', function() {
            // Check for saved tab
            var activeTab = localStorage.getItem('activeVehicleTab');
            if (activeTab) {
                var tabTrigger = new bootstrap.Tab(document.querySelector(activeTab));
                tabTrigger.show();
            }
            
            // Save tab on change
            var tabEls = document.querySelectorAll('button[data-bs-toggle="tab"]');
            tabEls.forEach(function(tabEl) {
                tabEl.addEventListener('shown.bs.tab', function (event) {
                    localStorage.setItem('activeVehicleTab', event.target.getAttribute('data-bs-target'));
                });
            });
        });
    </script>
</body>
</html>