<?php

// database.php

$hostname = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_NAME') ?: 'messages';
$port = 3306;

// Create connection
$conn = new mysqli($hostname, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8 (recommended)
$conn->set_charset("utf8mb4");

// Optional: Function to close connection
function closeConnection() {
    global $conn;
    if ($conn) {
        $conn->close();
    }
}

/*

// Sample query
$result = $conn->query("SELECT * FROM your_table");
while($row = $result->fetch_assoc()) {
    // Process data
}

// Close connection when done (optional)
closeConnection();
*/
?>