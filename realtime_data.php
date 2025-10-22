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

function generateRealtimeData($conn = null) {
    // Jika koneksi database tersedia, ambil data dari database
    if ($conn && !$conn->connect_error) {
        return getRealtimeDataFromDB($conn);
    }
    
    // Fallback: generate random data
    return generateRandomData();
}

function getRealtimeDataFromDB($conn) {
    // Ambil data sales hari ini dari database
    $sales_today = getSalesToday($conn);
    
    // Hitung active visitors (dari table visitors dalam 5 menit terakhir)
    $active_visitors = getActiveVisitors($conn);
    
    // Hitung conversion rate
    $conversion_rate = calculateConversionRate($conn, $sales_today, $active_visitors);
    
    // Update metrics di database
    updateRealtimeMetrics($conn, $sales_today, $active_visitors, $conversion_rate);
    
    return [
        'success' => true,
        'timestamp' => date('Y-m-d H:i:s'),
        'sales_today' => $sales_today,
        'active_visitors' => $active_visitors,
        'conversion_rate' => $conversion_rate,
        'data_source' => 'database'
    ];
}

function getSalesToday($conn) {
    // Simulasi: ambil sales hari ini dari database
    // Dalam aplikasi real, ini akan query table orders/transactions
    $result = $conn->query("SELECT metric_value FROM realtime_metrics WHERE metric_type = 'sales_today' ORDER BY created_at DESC LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return max(50, $row['metric_value'] + rand(-5, 5)); // Tambah variasi kecil
    }
    
    // Fallback ke random
    return rand(80, 120);
}

function getActiveVisitors($conn) {
    // Hitung visitors dalam 5 menit terakhir dari table visitors
    $five_min_ago = date('Y-m-d H:i:s', strtotime('-5 minutes'));
    $result = $conn->query("SELECT COUNT(DISTINCT session_id) as active_count FROM visitors WHERE visit_time >= '$five_min_ago'");
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return max(100, $row['active_count'] + rand(-10, 10));
    }
    
    // Fallback ke random dengan pattern waktu
    return generateVisitorCount();
}

function calculateConversionRate($conn, $sales, $visitors) {
    if ($visitors > 0) {
        $rate = ($sales / $visitors) * 100;
        return min(25, max(5, round($rate, 1))); // Batasi antara 5-25%
    }
    return rand(12, 18);
}

function updateRealtimeMetrics($conn, $sales, $visitors, $conversion) {
    // Update metrics di database untuk tracking historis
    $types = ['sales_today', 'active_visitors', 'conversion_rate'];
    $values = [$sales, $visitors, $conversion];
    
    for ($i = 0; $i < count($types); $i++) {
        $conn->query("INSERT INTO realtime_metrics (metric_type, metric_value) VALUES ('{$types[$i]}', {$values[$i]})");
    }
}

function generateRandomData() {
    // Base values dengan randomness
    $base_sales = rand(80, 120);
    $base_visitors = rand(150, 250);
    $base_conversion = rand(12, 18);
    
    // Time-based variation
    $hour = date('H');
    
    // Peak hours adjustment
    if (($hour >= 10 && $hour < 12) || ($hour >= 14 && $hour < 16)) {
        $base_sales += rand(20, 40);
        $base_visitors += rand(50, 100);
        $base_conversion += rand(2, 5);
    }
    
    // Lunch time dip
    if ($hour >= 12 && $hour < 13) {
        $base_sales -= rand(10, 20);
        $base_visitors -= rand(20, 40);
    }
    
    return [
        'success' => true,
        'timestamp' => date('Y-m-d H:i:s'),
        'sales_today' => max(50, $base_sales),
        'active_visitors' => max(100, $base_visitors),
        'conversion_rate' => max(8, $base_conversion),
        'data_source' => 'random'
    ];
}

function generateVisitorCount() {
    $hour = date('H');
    $base = 150;
    
    // Pattern pengunjung berdasarkan jam
    if ($hour >= 9 && $hour < 12) $base = 200;  // Morning peak
    elseif ($hour >= 12 && $hour < 14) $base = 180; // Lunch dip
    elseif ($hour >= 14 && $hour < 18) $base = 220; // Afternoon peak
    elseif ($hour >= 18 && $hour < 22) $base = 190; // Evening
    else $base = 120; // Night
    
    return $base + rand(-20, 20);
}

// Generate and return data
$data = generateRealtimeData($conn);

// Close connection if exists
if (isset($conn)) {
    $conn->close();
}

// Return JSON response
echo json_encode($data);
?>