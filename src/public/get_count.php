<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'mariadb';
$dbname = 'visitor_counter';
$username = 'root';
$password = 'L0c4ladmin.';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("UPDATE visits SET count = count + 1 WHERE id = 1");
    $stmt->execute();

    $stmt = $pdo->prepare("SELECT count FROM visits WHERE id = 1");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$result || !array_key_exists('count', $result)) {
        throw new Exception("Failed to retrieve count");
    }

    header('Content-Type: application/json');
    echo json_encode(['count' => (int)$result['count']], JSON_UNESCAPED_UNICODE);

} catch (PDOException|Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => $e->getMessage()]);
}
?>
