<?php
// accuracy-report.php
require_once('user/include/config.php');

// Function to call Python API
function callPythonAPI($endpoint) {
    $apiUrl = "http://localhost:5000" . $endpoint;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        return json_decode($response, true);
    }
    
    return false;
}

// Get accuracy data
$currentAccuracy = callPythonAPI('/current_accuracy');
$accuracyHistory = callPythonAPI('/accuracy_history');

// Initialize variables
$averageMetrics = [
    'accuracy' => 0,
    'precision' => 0,
    'recall' => 0,
    'f1_score' => 0,
    'roc_auc' => 0,
    'count' => 0
];

$evaluationResult = false;
$trainingResult = false;

// Calculate average metrics only if we have valid history data
if ($accuracyHistory && is_array($accuracyHistory)) {
    $validEntries = 0;
    $totalAccuracy = 0;
    $totalPrecision = 0;
    $totalRecall = 0;
    $totalF1 = 0;
    $totalRocAuc = 0;
    
    foreach ($accuracyHistory as $metrics) {
        // Check if this entry has the expected structure
        if (is_array($metrics) && isset($metrics['accuracy'])) {
            $totalAccuracy += $metrics['accuracy'];
            $totalPrecision += isset($metrics['precision']) ? $metrics['precision'] : 0;
            $totalRecall += isset($metrics['recall']) ? $metrics['recall'] : 0;
            $totalF1 += isset($metrics['f1_score']) ? $metrics['f1_score'] : 0;
            $totalRocAuc += isset($metrics['roc_auc']) ? $metrics['roc_auc'] : 0;
            $validEntries++;
        }
    }
    
    if ($validEntries > 0) {
        $averageMetrics['accuracy'] = $totalAccuracy / $validEntries;
        $averageMetrics['precision'] = $totalPrecision / $validEntries;
        $averageMetrics['recall'] = $totalRecall / $validEntries;
        $averageMetrics['f1_score'] = $totalF1 / $validEntries;
        $averageMetrics['roc_auc'] = $totalRocAuc / $validEntries;
        $averageMetrics['count'] = $validEntries;
    }
}

// Evaluate model if requested
if (isset($_GET['evaluate'])) {
    $evaluationResult = callPythonAPI('/evaluate');
}

// Retrain model if requested
if (isset($_GET['retrain'])) {
    $trainingResult = callPythonAPI('/train');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ML Model Accuracy Report</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .metric-card {
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            color: white;
            text-align: center;
        }
        .accuracy-card { background: linear-gradient(45deg, #007bff, #0056b3); }
        .precision-card { background: linear-gradient(45deg, #28a745, #1e7e34); }
        .recall-card { background: linear-gradient(45deg, #ffc107, #d39e00); }
        .f1-card { background: linear-gradient(45deg, #dc3545, #bd2130); }
        .auc-card { background: linear-gradient(45deg, #6f42c1, #5a36a8); }
        
        .metric-value {
            font-size: 2.5rem;
            font-weight: bold;
        }
        
        .metric-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .history-chart {
            margin: 30px 0;
            height: 300px;
        }
        
        .action-btn {
            margin: 10px 5px;
        }
    </style>
</head>
<body>
    <?php include('user/include/header.php'); ?>
  

    <main class="app-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h1><i class="fas fa-chart-line"></i> ML Model Accuracy Report</h1>
                    <p class="lead">Performance metrics for the Predictive Maintenance Model</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="?evaluate=1" class="btn btn-primary action-btn">
                        <i class="fas fa-sync-alt"></i> Evaluate Model
                    </a>
                    <a href="?retrain=1" class="btn btn-warning action-btn">
                        <i class="fas fa-cogs"></i> Retrain Model
                    </a>
                </div>
            </div>

            <?php if (isset($evaluationResult) && $evaluationResult && is_array($evaluationResult)): ?>
                <div class="alert alert-info">
                    <h5><i class="fas fa-info-circle"></i> Evaluation Results</h5>
                    <p>Accuracy: <?= round($evaluationResult['accuracy'] * 100, 2) ?>%</p>
                </div>
            <?php endif; ?>

            <?php if (isset($trainingResult) && $trainingResult && is_array($trainingResult)): ?>
                <div class="alert alert-success">
                    <h5><i class="fas fa-check-circle"></i> Training Completed</h5>
                    <p>New Model Accuracy: <?= round($trainingResult['accuracy'] * 100, 2) ?>%</p>
                </div>
            <?php endif; ?>

            <!-- Current Metrics -->
            <div class="row">
                <div class="col-md-12">
                    <h3>Current Model Performance</h3>
                </div>
                
                <?php if ($currentAccuracy && is_array($currentAccuracy)): ?>
                    <div class="col-md-2">
                        <div class="metric-card accuracy-card">
                            <div class="metric-value"><?= round($currentAccuracy['accuracy'] * 100, 1) ?>%</div>
                            <div class="metric-label">Accuracy</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="metric-card precision-card">
                            <div class="metric-value"><?= round($currentAccuracy['precision'] * 100, 1) ?>%</div>
                            <div class="metric-label">Precision</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="metric-card recall-card">
                            <div class="metric-value"><?= round($currentAccuracy['recall'] * 100, 1) ?>%</div>
                            <div class="metric-label">Recall</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="metric-card f1-card">
                            <div class="metric-value"><?= round($currentAccuracy['f1_score'] * 100, 1) ?>%</div>
                            <div class="metric-label">F1 Score</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="metric-card auc-card">
                            <div class="metric-value"><?= round($currentAccuracy['roc_auc'] * 100, 1) ?>%</div>
                            <div class="metric-label">ROC AUC</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="metric-value"><?= $currentAccuracy['test_samples'] ?? 'N/A' ?></div>
                                <div class="metric-label text-muted">Test Samples</div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> No accuracy data available. 
                            Please evaluate or train the model first.
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Average Metrics -->
            <?php if ($averageMetrics['count'] > 0): ?>
            <div class="row mt-4">
                <div class="col-md-12">
                    <h3>Average Performance (<?= $averageMetrics['count'] ?> evaluations)</h3>
                </div>
                <div class="col-md-2">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="metric-value text-primary"><?= round($averageMetrics['accuracy'] * 100, 1) ?>%</div>
                            <div class="metric-label text-muted">Avg Accuracy</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="metric-value text-success"><?= round($averageMetrics['precision'] * 100, 1) ?>%</div>
                            <div class="metric-label text-muted">Avg Precision</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="metric-value text-warning"><?= round($averageMetrics['recall'] * 100, 1) ?>%</div>
                            <div class="metric-label text-muted">Avg Recall</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="metric-value text-danger"><?= round($averageMetrics['f1_score'] * 100, 1) ?>%</div>
                            <div class="metric-label text-muted">Avg F1 Score</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="metric-value text-info"><?= round($averageMetrics['roc_auc'] * 100, 1) ?>%</div>
                            <div class="metric-label text-muted">Avg ROC AUC</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Accuracy History Chart -->
            <?php if ($accuracyHistory && is_array($accuracyHistory) && count($accuracyHistory) > 1): 
                // Prepare data for the chart
                $chartLabels = [];
                $chartAccuracy = [];
                $chartPrecision = [];
                $chartRecall = [];
                $chartF1 = [];
                
                foreach ($accuracyHistory as $metrics) {
                    if (is_array($metrics) && isset($metrics['accuracy'])) {
                        $chartLabels[] = $metrics['timestamp'] ?? 'N/A';
                        $chartAccuracy[] = ($metrics['accuracy'] ?? 0) * 100;
                        $chartPrecision[] = ($metrics['precision'] ?? 0) * 100;
                        $chartRecall[] = ($metrics['recall'] ?? 0) * 100;
                        $chartF1[] = ($metrics['f1_score'] ?? 0) * 100;
                    }
                }
                
                if (count($chartLabels) > 1):
            ?>
            <div class="row mt-4">
                <div class="col-md-12">
                    <h3>Accuracy History</h3>
                    <div class="card">
                        <div class="card-body">
                            <canvas id="accuracyChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; endif; ?>

            <!-- Detailed History Table -->
            <?php if ($accuracyHistory && is_array($accuracyHistory)): 
                $hasValidData = false;
                foreach ($accuracyHistory as $metrics) {
                    if (is_array($metrics) && isset($metrics['accuracy'])) {
                        $hasValidData = true;
                        break;
                    }
                }
            ?>
            <?php if ($hasValidData): ?>
            <div class="row mt-4">
                <div class="col-md-12">
                    <h3>Detailed History</h3>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Timestamp</th>
                                            <th>Type</th>
                                            <th>Accuracy</th>
                                            <th>Precision</th>
                                            <th>Recall</th>
                                            <th>F1 Score</th>
                                            <th>ROC AUC</th>
                                            <th>Samples</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_reverse($accuracyHistory) as $metrics): 
                                            if (!is_array($metrics) || !isset($metrics['accuracy'])) continue;
                                        ?>
                                        <tr>
                                            <td><?= $metrics['timestamp'] ?? 'N/A' ?></td>
                                            <td>
                                                <span class="badge bg-<?= 
                                                    ($metrics['type'] ?? '') == 'initial_training' ? 'primary' : 
                                                    (($metrics['type'] ?? '') == 'retraining' ? 'warning' : 'info')
                                                ?>">
                                                    <?= isset($metrics['type']) ? ucfirst(str_replace('_', ' ', $metrics['type'])) : 'Unknown' ?>
                                                </span>
                                            </td>
                                            <td><?= round(($metrics['accuracy'] ?? 0) * 100, 2) ?>%</td>
                                            <td><?= round(($metrics['precision'] ?? 0) * 100, 2) ?>%</td>
                                            <td><?= round(($metrics['recall'] ?? 0) * 100, 2) ?>%</td>
                                            <td><?= round(($metrics['f1_score'] ?? 0) * 100, 2) ?>%</td>
                                            <td><?= round(($metrics['roc_auc'] ?? 0) * 100, 2) ?>%</td>
                                            <td><?= $metrics['test_samples'] ?? 'N/A' ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php if (isset($chartLabels) && count($chartLabels) > 1): ?>
    <script>
        // Create chart
        const ctx = document.getElementById('accuracyChart').getContext('2d');
        const accuracyChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($chartLabels) ?>,
                datasets: [
                    {
                        label: 'Accuracy',
                        data: <?= json_encode($chartAccuracy) ?>,
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Precision',
                        data: <?= json_encode($chartPrecision) ?>,
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Recall',
                        data: <?= json_encode($chartRecall) ?>,
                        borderColor: '#ffc107',
                        backgroundColor: 'rgba(255, 193, 7, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'F1 Score',
                        data: <?= json_encode($chartF1) ?>,
                        borderColor: '#dc3545',
                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 0,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Percentage (%)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Evaluation Time'
                        }
                    }
                }
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>