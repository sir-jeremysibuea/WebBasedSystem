<?php
// clear_messages.php - Clear all messages dari MySQL dan JSON

// Database configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'user20236028';

// Clear MySQL messages
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);
if (!$conn->connect_error) {
    $conn->query("TRUNCATE TABLE messages");
    $conn->close();
}

// Clear JSON messages
$jsonFile = 'messages/messages.json';
if (file_exists($jsonFile)) {
    file_put_contents($jsonFile, json_encode([]));
}

header("Location: messages.php");
exit;
?>