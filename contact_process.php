<?php
// Database configuration untuk localhost
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'user20236028';

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    // Fallback to JSON file if database connection fails
    saveToJSON();
} else {
    saveToMySQL($conn);
}

function saveToMySQL($conn) {
    // Collect and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO messages (unique_id, name, email, phone, subject, message, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $unique_id = uniqid();
    $stmt->bind_param("ssssssss", $unique_id, $name, $email, $phone, $subject, $message, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']);
    
    if ($stmt->execute()) {
        // Return success response
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Thank you for your message. We will get back to you soon! (Saved to Database)',
            'data' => [
                'id' => $unique_id,
                'timestamp' => date('Y-m-d H:i:s'),
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'subject' => $subject,
                'message' => $message
            ]
        ]);
    } else {
        // Fallback to JSON if MySQL fails
        saveToJSON();
    }
    
    $stmt->close();
    $conn->close();
}

function saveToJSON() {
    // Collect and sanitize form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Create message data array
    $messageData = [
        'id' => uniqid(),
        'timestamp' => date('Y-m-d H:i:s'),
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $message,
        'ip_address' => $_SERVER['REMOTE_ADDR'],
        'user_agent' => $_SERVER['HTTP_USER_AGENT']
    ];
    
    // File path for JSON storage
    $jsonFile = 'messages/messages.json';
    
    // Create messages directory if it doesn't exist
    if (!file_exists('messages')) {
        mkdir('messages', 0755, true);
    }
    
    // Read existing messages
    $messages = [];
    if (file_exists($jsonFile)) {
        $existingData = file_get_contents($jsonFile);
        $messages = json_decode($existingData, true) ?? [];
    }
    
    // Add new message to array
    $messages[] = $messageData;
    
    // Save to JSON file
    if (file_put_contents($jsonFile, json_encode($messages, JSON_PRETTY_PRINT))) {
        // Return success response
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'message' => 'Thank you for your message. We will get back to you soon! (Saved to File)',
            'data' => $messageData
        ]);
    } else {
        // Return error response
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Sorry, there was an error saving your message. Please try again.'
        ]);
    }
}

// Jika bukan POST request, redirect ke home
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: home.php");
    exit();
}
?>