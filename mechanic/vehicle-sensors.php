<?php
require_once('include/config.php');


// Verify user is a mechanic

$vehicleId = $_GET['vid'] ?? 0;

// Check if vehicle is assigned to this mechanic
$stmt = $dbh->prepare("SELECT v.id, v.VehicleName, v.RegNum, b.BrandName 
                      FROM tblvehicle v
                      JOIN tblbrand b ON v.BrandID = b.id
                      
                      WHERE  v.id = :vehicle_id");

$stmt->bindParam(':vehicle_id', $vehicleId, PDO::PARAM_INT);
$stmt->execute();
$vehicle = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$vehicle) {
    header("Location: dashboard.php");
    exit();
}

// Process sensor data submission
if(isset($_POST['add_sensor_data'])) {
    $engineTemp = filter_input(INPUT_POST, 'engine_temp', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $oilPressure = filter_input(INPUT_POST, 'oil_pressure', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $rpm = filter_input(INPUT_POST, 'rpm', FILTER_SANITIZE_NUMBER_INT);
    $vibration = filter_input(INPUT_POST, 'vibration', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
 $notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    try {
        $stmt = $dbh->prepare("INSERT INTO vehicle_sensor_data 
                             (vehicle_id, engine_temp, oil_pressure, rpm, vibration, notes)
                             VALUES (:vehicle_id, :engine_temp, :oil_pressure, :rpm, :vibration, :notes)");
        
        $stmt->bindParam(':vehicle_id', $vehicleId, PDO::PARAM_INT);
        $stmt->bindParam(':engine_temp', $engineTemp);
        $stmt->bindParam(':oil_pressure', $oilPressure);
        $stmt->bindParam(':rpm', $rpm);
        $stmt->bindParam(':vibration', $vibration);
        $stmt->bindParam(':notes', $notes);
       
        
        if($stmt->execute()) {
            $successMsg = "Sensor data added successfully!";
        } else {
            $errorMsg = "Failed to add sensor data. Please try again.";
        }
    } catch (PDOException $e) {
        $errorMsg = "Database error: " . $e->getMessage();
    }
}

// Get existing sensor data for this vehicle
$stmt = $dbh->prepare("SELECT * FROM vehicle_sensor_data 
                      WHERE vehicle_id = :vehicle_id
                      ORDER BY timestamp DESC
                      LIMIT 10");
$stmt->bindParam(':vehicle_id', $vehicleId, PDO::PARAM_INT);
$stmt->execute();
$sensorData = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($vehicle['BrandName']) ?> <?= htmlspecialchars($vehicle['VehicleName']) ?> - Sensor Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sensor-card {
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
        }
        .sensor-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .sensor-value {
            font-size: 1.2rem;
            font-weight: 600;
        }
        .value-normal {
            color: #28a745;
        }
        .value-warning {
            color: #ffc107;
        }
        .value-danger {
            color: #dc3545;
        }
        .nav-tabs .nav-link.active {
            font-weight: 600;
            border-bottom: 3px solid #0d6efd;
        }
        .form-floating label {
            padding-left: 35px;
        }
        .form-floating .input-icon {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 5;
        }
    </style>
</head>
<body>
    <?php include('include/header.php'); ?>


    <main class="main-content">
        <div class="container-fluid py-4">
            <div class="row mb-4">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="dashboard.php">My Vehicles</a></li>
                            <li class="breadcrumb-item active">Sensor Data</li>
                        </ol>
                    </nav>
                    <h2 class="fw-bold">
                        <i class="fas fa-car me-2"></i>
                        <?= htmlspecialchars($vehicle['BrandName']) ?> <?= htmlspecialchars($vehicle['VehicleName']) ?>
                        <small class="text-muted"><?= htmlspecialchars($vehicle['RegNum']) ?></small>
                    </h2>
                </div>
            </div>

            <?php if(isset($successMsg)): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= $successMsg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(isset($errorMsg)): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $errorMsg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Sensor Data</h5>
                        </div>
                        <div class="card-body">
                            <form method="post" class="sensor-form">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <i class="fas fa-temperature-high input-icon"></i>
                                            <input type="number" step="0.1" class="form-control" id="engine_temp" name="engine_temp" 
                                                   placeholder="Engine Temperature" required>
                                            <label for="engine_temp">Engine Temp (°C)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <i class="fas fa-tachometer-alt input-icon"></i>
                                            <input type="number" step="0.1" class="form-control" id="oil_pressure" name="oil_pressure" 
                                                   placeholder="Oil Pressure" required>
                                            <label for="oil_pressure">Oil Pressure (psi)</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <i class="fas fa-cogs input-icon"></i>
                                            <input type="number" class="form-control" id="rpm" name="rpm" 
                                                   placeholder="Engine RPM" required>
                                            <label for="rpm">Engine RPM</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <i class="fas fa-vibration input-icon"></i>
                                            <input type="number" step="0.1" class="form-control" id="vibration" name="vibration" 
                                                   placeholder="Vibration Level" required>
                                            <label for="vibration">Vibration (g)</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <i class="fas fa-sticky-note input-icon"></i>
                                            <textarea class="form-control" id="notes" name="notes" 
                                                      placeholder="Additional notes" style="height: 100px"></textarea>
                                            <label for="notes">Additional Notes</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="add_sensor_data" class="btn btn-primary w-100 py-3">
                                            <i class="fas fa-save me-2"></i>Save Sensor Data
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Recent Sensor Readings</h5>
                        </div>
                        <div class="card-body">
                            <?php if(empty($sensorData)): ?>
                                <div class="alert alert-info">No sensor data available for this vehicle yet.</div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Date</th>
                                                <th>Engine</th>
                                                <th>Oil</th>
                                                <th>RPM</th>
                                                <th>Vibration</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($sensorData as $reading): 
                                                // Determine status classes
                                                $engineClass = ($reading['engine_temp'] > 105) ? 'value-danger' : 
                                                             (($reading['engine_temp'] > 95) ? 'value-warning' : 'value-normal');
                                                $oilClass = ($reading['oil_pressure'] < 20) ? 'value-danger' : 
                                                          (($reading['oil_pressure'] < 30) ? 'value-warning' : 'value-normal');
                                                $rpmClass = ($reading['rpm'] > 4000) ? 'value-danger' : 
                                                          (($reading['rpm'] > 3000) ? 'value-warning' : 'value-normal');
                                                $vibrationClass = ($reading['vibration'] > 3.5) ? 'value-danger' : 
                                                                (($reading['vibration'] > 2.5) ? 'value-warning' : 'value-normal');
                                            ?>
                                                <tr>
                                                    <td><?= date('M j, H:i', strtotime($reading['timestamp'])) ?></td>
                                                    <td class="<?= $engineClass ?> sensor-value"><?= $reading['engine_temp'] ?></td>
                                                    <td class="<?= $oilClass ?> sensor-value"><?= $reading['oil_pressure'] ?></td>
                                                    <td class="<?= $rpmClass ?> sensor-value"><?= number_format($reading['rpm']) ?></td>
                                                    <td class="<?= $vibrationClass ?> sensor-value"><?= $reading['vibration'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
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
        
        // Auto-focus first input field
        document.getElementById('engine_temp').focus();
    </script>
</body>
</html>