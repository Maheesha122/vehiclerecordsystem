<?php
class MLService {
    private $apiUrl;
    
    public function __construct($apiUrl = 'http://localhost:5000') {
        $this->apiUrl = $apiUrl;
    }
    
    public function predictMaintenance($vehicleId, $vehicleData) {
        $url = $this->apiUrl . '/predict';
        
        $data = [
            'vehicle_id' => $vehicleId,
            'current_mileage' => $vehicleData['current_mileage'],
            'days_since_service' => $this->calculateDaysSinceService($vehicleData['last_service_date']),
            'avg_miles_per_month' => $this->calculateAvgMilesPerMonth(
                $vehicleData['current_mileage'],
                $vehicleData['manufacture_date']
            ),
            'engine_temp_avg' => $this->getAverageSensorValue($vehicleId, 'engine_temp'),
            'oil_pressure_avg' => $this->getAverageSensorValue($vehicleId, 'oil_pressure'),
            'vibration_avg' => $this->getAverageSensorValue($vehicleId, 'vibration')
        ];
        
        return $this->callAPI($url, $data);
    }
    
    private function calculateDaysSinceService($lastServiceDate) {
        if (empty($lastServiceDate)) return 365; // Default if no service history
        
        $lastService = new DateTime($lastServiceDate);
        $today = new DateTime();
        return $today->diff($lastService)->days;
    }
    
    private function calculateAvgMilesPerMonth($currentMileage, $manufactureDate) {
        if (empty($manufactureDate)) return 1000; // Default
        
        $manufacture = new DateTime($manufactureDate);
        $today = new DateTime();
        $monthsOwned = $today->diff($manufacture)->m + ($today->diff($manufacture)->y * 12);
        
        return $monthsOwned > 0 ? $currentMileage / $monthsOwned : 1000;
    }
    
    private function getAverageSensorValue($vehicleId, $sensorType) {
        global $dbh;
        
        $stmt = $dbh->prepare("SELECT AVG($sensorType) as avg_value 
                              FROM vehicle_sensor_data 
                              WHERE vehicle_id = ?");
        $stmt->execute([$vehicleId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Return default values if no data
        switch($sensorType) {
            case 'engine_temp': return $result['avg_value'] ?: 90.0;
            case 'oil_pressure': return $result['avg_value'] ?: 45.0;
            case 'vibration': return $result['avg_value'] ?: 2.5;
            default: return 0;
        }
    }
    
    private function callAPI($url, $data) {
        $options = [
            'http' => [
                'header'  => "Content-type: application/json\r\n",
                'method'  => 'POST',
                'content' => json_encode($data)
            ]
        ];
        
        $context  = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        
        return $result ? json_decode($result, true) : null;
    }
    
    public function savePrediction($vehicleId, $predictionData) {
        global $dbh;
        
        $sql = "INSERT INTO maintenance_predictions 
                (vehicle_id, prediction_date, component, failure_probability, 
                 predicted_failure_date, maintenance_recommendation)
                VALUES (?, NOW(), 'general', ?, ?, ?)";
        
        $stmt = $dbh->prepare($sql);
        return $stmt->execute([
            $vehicleId,
            $predictionData['failure_probability'],
            $predictionData['predicted_failure_date'],
            implode("\n", $predictionData['recommendations'])
        ]);
    }
}
?>