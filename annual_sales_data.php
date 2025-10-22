<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Database configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'user20236028';

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

function getAnnualSalesData($conn) {
    $data = [
        'success' => true,
        'timestamp' => date('Y-m-d H:i:s'),
        'years' => ['2019', '2020', '2021', '2022', '2023', '2024'],
        'units' => [],
        'revenues' => []
    ];
    
    // Try to get data from database first
    if ($conn && !$conn->connect_error) {
        $result = $conn->query("SELECT year, units_sold, revenue FROM sales ORDER BY year");
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data['units'][] = $row['units_sold'];
                $data['revenues'][] = floatval($row['revenue']);
            }
            
            // Apply real-time market fluctuations
            $data['units'] = applyMarketFluctuations($data['units']);
            $data['data_source'] = 'database';
            
            $conn->close();
            return $data;
        }
    }
    
    // Fallback to simulated data
    $data['units'] = [850, 920, 1100, 1250, 1510, 1850];
    $data['revenues'] = [185, 210, 255, 295, 350, 430];
    $data['units'] = applyMarketFluctuations($data['units']);
    $data['data_source'] = 'simulated';
    
    return $data;
}

function applyMarketFluctuations($units) {
    return array_map(function($unit, $index) {
        $fluctuation = 0;
        
        // More volatility for recent years
        if ($index >= 4) { // 2023, 2024
            $fluctuation = rand(-10, 30);
        } else if ($index >= 2) { // 2021, 2022
            $fluctuation = rand(-5, 15);
        } else { // 2019, 2020
            $fluctuation = rand(-2, 8);
        }
        
        return max(800, $unit + $fluctuation);
    }, $units, array_keys($units));
}

// Get and return data
$response = getAnnualSalesData($conn);
echo json_encode($response);
?>