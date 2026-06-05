<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'] ?? '';

switch ($method) {
    case 'GET':
        if (preg_match('/^\/destination\/(\d+)$/', $path, $matches)) {
            // Get reviews by destination ID
            $stmt = $db->prepare("SELECT * FROM reviews WHERE destination_id = :destination_id ORDER BY created_at DESC");
            $stmt->execute(['destination_id' => $matches[1]]);
            echo json_encode($stmt->fetchAll());
        } else {
            // Get all reviews
            $stmt = $db->query("SELECT * FROM reviews ORDER BY created_at DESC");
            echo json_encode($stmt->fetchAll());
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validation
        if (empty($data['comment']) || empty($data['rating']) || 
            empty($data['author']) || empty($data['destinationId'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            exit;
        }
        
        if ($data['rating'] < 1 || $data['rating'] > 5) {
            http_response_code(400);
            echo json_encode(['error' => 'Rating must be between 1 and 5']);
            exit;
        }
        
        // Check if destination exists
        $stmt = $db->prepare("SELECT id FROM destinations WHERE id = :id");
        $stmt->execute(['id' => $data['destinationId']]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Destination not found']);
            exit;
        }
        
        $stmt = $db->prepare("INSERT INTO reviews (comment, rating, author, destination_id) VALUES (:comment, :rating, :author, :destination_id)");
        
        try {
            $stmt->execute([
                'comment' => $data['comment'],
                'rating' => $data['rating'],
                'author' => $data['author'],
                'destination_id' => $data['destinationId']
            ]);
            
            http_response_code(201);
            echo json_encode(['id' => $db->lastInsertId(), ...$data]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error']);
        }
        break;

    case 'DELETE':
        if (!preg_match('/^\/(\d+)$/', $path, $matches)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid path']);
            exit;
        }
        
        $stmt = $db->prepare("DELETE FROM reviews WHERE id = :id");
        $stmt->execute(['id' => $matches[1]]);
        
        http_response_code(204);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
