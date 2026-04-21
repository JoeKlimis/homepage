<?php
// Database connection
$host = 'localhost';
$dbname = 'visitor_counter';
$username = 'root'; // Replace with your database username
$password = 'root'; // Replace with your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Increment the visitor count
    $stmt = $pdo->prepare("UPDATE visits SET count = count + 1 WHERE id = 1");
    $stmt->execute();

    // Fetch the updated count
    $stmt = $pdo->prepare("SELECT count FROM visits WHERE id = 1");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the count as JSON
    echo json_encode(['count' => $result['count']]);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
