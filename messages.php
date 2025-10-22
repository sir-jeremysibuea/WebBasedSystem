<?php
// messages.php - View all saved messages (MySQL + JSON fallback)

// Database configuration untuk localhost
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'user20236028';

// Try MySQL first
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
$messages = [];
$source = 'JSON File'; // default

if (!$conn->connect_error) {
    // Get messages from MySQL
    $result = $conn->query("SELECT * FROM messages ORDER BY timestamp DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
        $source = 'MySQL Database';
    }
    $conn->close();
} 

// Jika MySQL kosong, fallback ke JSON
if (empty($messages)) {
    $jsonFile = 'messages/messages.json';
    if (file_exists($jsonFile)) {
        $messages = json_decode(file_get_contents($jsonFile), true) ?? [];
        // Reverse to show latest first
        $messages = array_reverse($messages);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Aston Martin</title>
    <link rel="stylesheet" href="inventory/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="inventory/css/mode.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .message-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 4px solid #007bff;
        }
        .message-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .database-badge {
            position: absolute;
            top: 10px;
            right: 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">📨 Contact Messages</h1>
        
        <?php if (empty($messages)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                No messages found.
            </div>
        <?php else: ?>
            <div class="alert alert-success">
                <i class="fas fa-database me-2"></i>
                Reading from: <strong><?php echo $source; ?></strong>
                <?php if ($source === 'MySQL Database'): ?>
                    <span class="badge bg-success ms-2">Database Active</span>
                <?php endif; ?>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white position-relative">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-envelope me-2"></i>
                                Total Messages: <?php echo count($messages); ?>
                            </h5>
                            <span class="database-badge badge bg-<?php echo $source === 'MySQL Database' ? 'success' : 'warning'; ?>">
                                <?php echo $source === 'MySQL Database' ? 'MySQL' : 'JSON'; ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <?php foreach ($messages as $message): ?>
                                <div class="message-card">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="mb-0 text-primary"><?php echo htmlspecialchars($message['name']); ?></h6>
                                        <small class="text-muted"><?php echo $message['timestamp']; ?></small>
                                    </div>
                                    <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($message['email']); ?></p>
                                    <p class="mb-1"><strong>Phone:</strong> <?php echo htmlspecialchars($message['phone'] ?? 'N/A'); ?></p>
                                    <p class="mb-1"><strong>Subject:</strong> <span class="badge bg-secondary"><?php echo htmlspecialchars($message['subject']); ?></span></p>
                                    <p class="mb-2"><strong>Message:</strong></p>
                                    <p class="bg-light p-3 rounded"><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <small class="text-muted">ID: <?php echo $message['unique_id'] ?? $message['id']; ?></small>
                                        <small class="text-muted">IP: <?php echo $message['ip_address'] ?? 'N/A'; ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="mt-4">
            <a href="home.php" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Home
            </a>
            <?php if (!empty($messages)): ?>
                <button onclick="exportMessages()" class="btn btn-success ms-2">
                    <i class="fas fa-download me-2"></i>Export Data
                </button>
                <a href="clear_messages.php" class="btn btn-danger ms-2" onclick="return confirm('Are you sure you want to clear all messages?')">
                    <i class="fas fa-trash me-2"></i>Clear Messages
                </a>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function exportMessages() {
        // Simple export function
        alert('Export functionality would be implemented here. Data is stored in: <?php echo $source; ?>');
    }
    </script>
</body>
</html>