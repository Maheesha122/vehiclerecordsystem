<?php
// maintenance-history.php
require_once('include/config.php');

// Get vehicle ID from URL
$vehicleId = $_GET['vehicle_id'] ?? 0;

// Fetch vehicle details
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

// Pagination setup
$limit = 20; // Number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total count of records
$stmt = $dbh->prepare("SELECT COUNT(*) FROM vehicle_sensor_data WHERE vehicle_id = ?");
$stmt->execute([$vehicleId]);
$totalRecords = $stmt->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

// Get sensor data with pagination
$stmt = $dbh->prepare("SELECT * FROM vehicle_sensor_data 
                      WHERE vehicle_id = ? 
                      ORDER BY timestamp DESC 
                      LIMIT ? OFFSET ?");
$stmt->bindValue(1, $vehicleId, PDO::PARAM_INT);
$stmt->bindValue(2, $limit, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$sensorData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user names for added_by references
$userNames = [];
if (!empty($sensorData)) {
    $userIds = array_unique(array_column($sensorData, 'added_by'));
    if (!empty($userIds)) {
        $placeholders = implode(',', array_fill(0, count($userIds), '?'));
        $stmt = $dbh->prepare("SELECT id,  name FROM tblusers WHERE id IN ($placeholders)");
        $stmt->execute($userIds);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($users as $user) {
            $userNames[$user['id']] = $user['name'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($vehicle['BrandName'] . ' ' . $vehicle['VehicleName']) ?> - Maintenance History</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <style>
        .card-sensor {
            transition: transform 0.2s;
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
        }
        .card-sensor:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .sensor-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .status-normal {
            background-color: #d4edda;
            color: #155724;
        }
        .status-warning {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-critical {
            background-color: #f8d7da;
            color: #721c24;
        }
        .sensor-value {
            font-weight: bold;
            font-size: 1.1rem;
        }
        .value-normal {
            color: #28a745;
        }
        .value-warning {
            color: #ffc107;
        }
        .value-critical {
            color: #dc3545;
        }
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        .filter-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .stats-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: white;
        }
        .stats-card i {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .card-notes {
            background-color: #f8f9fa;
            border-left: 3px solid #6c757d;
            padding: 10px;
            border-radius: 4px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <?php include('include/header.php'); ?>
    <?php include('include/sidebar.php'); ?>

    <main class="app-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h1><i class="fas fa-history"></i> Maintenance History</h1>
                    <p class="lead"><?= htmlspecialchars($vehicle['BrandName'] . ' ' . $vehicle['VehicleName']) ?> - VIN: <?= htmlspecialchars($vehicle['ChasisNumber']) ?></p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="vehicle.php?id=<?= $vehicleId ?>" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left"></i> Back to Vehicle Details
                    </a>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card bg-primary">
                        <i class="fas fa-database"></i>
                        <h3><?= number_format($totalRecords) ?></h3>
                        <p>Total Records</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card bg-success">
                        <i class="fas fa-thermometer-half"></i>
                        <h3>
                            <?php
                            $stmt = $dbh->prepare("SELECT AVG(engine_temp) FROM vehicle_sensor_data WHERE vehicle_id = ?");
                            $stmt->execute([$vehicleId]);
                            echo round($stmt->fetchColumn(), 1) . "°C";
                            ?>
                        </h3>
                        <p>Avg. Engine Temp</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card bg-info">
                        <i class="fas fa-tachometer-alt"></i>
                        <h3>
                            <?php
                            $stmt = $dbh->prepare("SELECT AVG(rpm) FROM vehicle_sensor_data WHERE vehicle_id = ?");
                            $stmt->execute([$vehicleId]);
                            echo number_format(round($stmt->fetchColumn()));
                            ?>
                        </h3>
                        <p>Avg. RPM</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card bg-warning">
                        <i class="fas fa-oil-can"></i>
                        <h3>
                            <?php
                            $stmt = $dbh->prepare("SELECT AVG(oil_pressure) FROM vehicle_sensor_data WHERE vehicle_id = ?");
                            $stmt->execute([$vehicleId]);
                            echo round($stmt->fetchColumn(), 1) . " psi";
                            ?>
                        </h3>
                        <p>Avg. Oil Pressure</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filter-section">
                <h4><i class="fas fa-filter"></i> Filter Records</h4>
                <form method="get" action="">
                    <input type="hidden" name="vehicle_id" value="<?= $vehicleId ?>">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="date_from" class="form-label">Date From</label>
                                <input type="date" class="form-control" id="date_from" name="date_from">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="date_to" class="form-label">Date To</label>
                                <input type="date" class="form-control" id="date_to" name="date_to">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">All Statuses</option>
                                    <option value="normal">Normal</option>
                                    <option value="warning">Warning</option>
                                    <option value="critical">Critical</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Apply Filters</button>
                                    <a href="maintenance-history.php?vehicle_id=<?= $vehicleId ?>" class="btn btn-outline-secondary">Reset</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Data Table View Toggle -->
            <div class="d-flex justify-content-end mb-3">
                <div class="btn-group" role="group">
                    <button type="button" id="cardViewBtn" class="btn btn-outline-primary active">
                        <i class="fas fa-th-large"></i> Card View
                    </button>
                    <button type="button" id="tableViewBtn" class="btn btn-outline-primary">
                        <i class="fas fa-table"></i> Table View
                    </button>
                </div>
            </div>

            <!-- Card View -->
            <div id="cardView">
                <div class="row">
                    <?php if (empty($sensorData)): ?>
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No sensor data found for this vehicle.
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($sensorData as $record): 
                            // Determine status
                            $status = 'normal';
                            $statusClass = 'status-normal';
                            $valueClass = 'value-normal';
                            
                            if ($record['engine_temp'] > 100 || $record['oil_pressure'] < 30 || 
                                $record['rpm'] > 3000 || $record['vibration'] > 2.5) {
                                $status = 'warning';
                                $statusClass = 'status-warning';
                                $valueClass = 'value-warning';
                            }
                            
                            if ($record['engine_temp'] > 110 || $record['oil_pressure'] < 20 || 
                                $record['rpm'] > 4000 || $record['vibration'] > 3.5) {
                                $status = 'critical';
                                $statusClass = 'status-critical';
                                $valueClass = 'value-critical';
                            }
                        ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card card-sensor">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <span><?= date('M j, Y H:i', strtotime($record['timestamp'])) ?></span>
                                        <span class="sensor-status <?= $statusClass ?>"><?= ucfirst($status) ?></span>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <div class="mb-2">
                                                    <small class="text-muted">Engine Temp</small>
                                                    <div class="sensor-value <?= $record['engine_temp'] > 100 ? 'value-warning' : 'value-normal' ?> <?= $record['engine_temp'] > 110 ? 'value-critical' : '' ?>">
                                                        <?= $record['engine_temp'] ?>°C
                                                    </div>
                                                </div>
                                                <div>
                                                    <small class="text-muted">Oil Pressure</small>
                                                    <div class="sensor-value <?= $record['oil_pressure'] < 30 ? 'value-warning' : 'value-normal' ?> <?= $record['oil_pressure'] < 20 ? 'value-critical' : '' ?>">
                                                        <?= $record['oil_pressure'] ?> psi
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="mb-2">
                                                    <small class="text-muted">RPM</small>
                                                    <div class="sensor-value <?= $record['rpm'] > 3000 ? 'value-warning' : 'value-normal' ?> <?= $record['rpm'] > 4000 ? 'value-critical' : '' ?>">
                                                        <?= number_format($record['rpm']) ?>
                                                    </div>
                                                </div>
                                                <div>
                                                    <small class="text-muted">Vibration</small>
                                                    <div class="sensor-value <?= $record['vibration'] > 2.5 ? 'value-warning' : 'value-normal' ?> <?= $record['vibration'] > 3.5 ? 'value-critical' : '' ?>">
                                                        <?= $record['vibration'] ?> g
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php if (!empty($record['fuel_efficiency'])): ?>
                                            <div class="mb-2">
                                                <small class="text-muted">Fuel Efficiency</small>
                                                <div>
                                                    <?= $record['fuel_efficiency'] ?> km/L
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($record['notes'])): ?>
                                            <div class="card-notes">
                                                <small class="text-muted">Notes</small>
                                                <div><?= nl2br(htmlspecialchars($record['notes'])) ?></div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="mt-2 text-end">
                                            <small class="text-muted">
                                                Added by: <?= isset($userNames[$record['added_by']]) ? $userNames[$record['added_by']] : 'Unknown' ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Table View (Initially Hidden) -->
            <div id="tableView" style="display: none;">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Timestamp</th>
                                        <th>Engine Temp (°C)</th>
                                        <th>Oil Pressure (psi)</th>
                                        <th>RPM</th>
                                        <th>Vibration (g)</th>
                                        <th>Fuel Efficiency</th>
                                        <th>Status</th>
                                        <th>Added By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($sensorData)): ?>
                                        <tr>
                                            <td colspan="9" class="text-center">No sensor data found for this vehicle.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($sensorData as $record): 
                                            // Determine status
                                            $status = 'normal';
                                            $statusClass = 'status-normal';
                                            
                                            if ($record['engine_temp'] > 100 || $record['oil_pressure'] < 30 || 
                                                $record['rpm'] > 3000 || $record['vibration'] > 2.5) {
                                                $status = 'warning';
                                                $statusClass = 'status-warning';
                                            }
                                            
                                            if ($record['engine_temp'] > 110 || $record['oil_pressure'] < 20 || 
                                                $record['rpm'] > 4000 || $record['vibration'] > 3.5) {
                                                $status = 'critical';
                                                $statusClass = 'status-critical';
                                            }
                                        ?>
                                            <tr>
                                                <td><?= date('M j, Y H:i', strtotime($record['timestamp'])) ?></td>
                                                <td class="<?= $record['engine_temp'] > 100 ? 'value-warning' : 'value-normal' ?> <?= $record['engine_temp'] > 110 ? 'value-critical' : '' ?>">
                                                    <?= $record['engine_temp'] ?>
                                                </td>
                                                <td class="<?= $record['oil_pressure'] < 30 ? 'value-warning' : 'value-normal' ?> <?= $record['oil_pressure'] < 20 ? 'value-critical' : '' ?>">
                                                    <?= $record['oil_pressure'] ?>
                                                </td>
                                                <td class="<?= $record['rpm'] > 3000 ? 'value-warning' : 'value-normal' ?> <?= $record['rpm'] > 4000 ? 'value-critical' : '' ?>">
                                                    <?= number_format($record['rpm']) ?>
                                                </td>
                                                <td class="<?= $record['vibration'] > 2.5 ? 'value-warning' : 'value-normal' ?> <?= $record['vibration'] > 3.5 ? 'value-critical' : '' ?>">
                                                    <?= $record['vibration'] ?>
                                                </td>
                                                <td><?= $record['fuel_efficiency'] ?? 'N/A' ?></td>
                                                <td><span class="sensor-status <?= $statusClass ?>"><?= ucfirst($status) ?></span></td>
                                                <td><?= isset($userNames[$record['added_by']]) ? $userNames[$record['added_by']] : 'Unknown' ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-info view-notes" data-notes="<?= htmlspecialchars($record['notes']) ?>" title="View Notes">
                                                        <i class="fas fa-sticky-note"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Sensor data pagination">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?vehicle_id=<?= $vehicleId ?>&page=<?= $page - 1 ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?vehicle_id=<?= $vehicleId ?>&page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?vehicle_id=<?= $vehicleId ?>&page=<?= $page + 1 ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </main>

    <!-- Notes Modal -->
    <div class="modal fade" id="notesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sensor Reading Notes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="notesContent"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // View toggle functionality
        document.getElementById('cardViewBtn').addEventListener('click', function() {
            document.getElementById('cardView').style.display = 'block';
            document.getElementById('tableView').style.display = 'none';
            this.classList.add('active');
            document.getElementById('tableViewBtn').classList.remove('active');
        });
        
        document.getElementById('tableViewBtn').addEventListener('click', function() {
            document.getElementById('cardView').style.display = 'none';
            document.getElementById('tableView').style.display = 'block';
            this.classList.add('active');
            document.getElementById('cardViewBtn').classList.remove('active');
        });
        
        // Notes modal functionality
        const notesModal = new bootstrap.Modal(document.getElementById('notesModal'));
        const notesContent = document.getElementById('notesContent');
        
        document.querySelectorAll('.view-notes').forEach(button => {
            button.addEventListener('click', function() {
                const notes = this.getAttribute('data-notes');
                notesContent.textContent = notes || 'No notes available for this reading.';
                notesModal.show();
            });
        });
        
        // Set filter dates based on common ranges
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            // Set filter values if they exist in URL
            if (urlParams.has('date_from')) {
                document.getElementById('date_from').value = urlParams.get('date_from');
            }
            
            if (urlParams.has('date_to')) {
                document.getElementById('date_to').value = urlParams.get('date_to');
            }
            
            if (urlParams.has('status')) {
                document.getElementById('status').value = urlParams.get('status');
            }
        });
    </script>
</body>
</html>