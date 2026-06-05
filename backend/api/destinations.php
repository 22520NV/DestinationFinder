<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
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
        if (preg_match('/^\/(\d+)$/', $path, $matches)) {
            // Get single destination
            $stmt = $db->prepare("SELECT * FROM destinations WHERE id = :id");
            $stmt->execute(['id' => $matches[1]]);
            $destination = $stmt->fetch();
            
            if ($destination) {
                echo json_encode($destination);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Destination not found']);
            }
        } elseif (preg_match('/^\/region\/([^\/]+)$/', $path, $matches)) {
            // Get by region
            $stmt = $db->prepare("SELECT * FROM destinations WHERE region = :region");
            $stmt->execute(['region' => urldecode($matches[1])]);
            echo json_encode($stmt->fetchAll());
        } elseif (preg_match('/^\/category\/([^\/]+)$/', $path, $matches)) {
            // Get by category
            $stmt = $db->prepare("SELECT * FROM destinations WHERE category = :category");
            $stmt->execute(['category' => urldecode($matches[1])]);
            echo json_encode($stmt->fetchAll());
        } elseif ($path === '/search') {
            // Search by keyword
            $keyword = $_GET['keyword'] ?? '';
            $stmt = $db->prepare("SELECT * FROM destinations WHERE name LIKE :keyword OR description LIKE :keyword");
            $stmt->execute(['keyword' => "%$keyword%"]);
            echo json_encode($stmt->fetchAll());
        } elseif ($path === '/filter') {
            // Filter by region and/or category
            $region = $_GET['region'] ?? null;
            $category = $_GET['category'] ?? null;
            
            $sql = "SELECT * FROM destinations WHERE 1=1";
            $params = [];
            
            if ($region) {
                $sql .= " AND region = :region";
                $params['region'] = $region;
            }
            
            if ($category) {
                $sql .= " AND category = :category";
                $params['category'] = $category;
            }
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            echo json_encode($stmt->fetchAll());
        } else {
            // Get all destinations
            $stmt = $db->query("SELECT * FROM destinations ORDER BY created_at DESC");
            echo json_encode($stmt->fetchAll());
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validation
        if (empty($data['name']) || empty($data['description']) || 
            empty($data['latitude']) || empty($data['longitude']) ||
            empty($data['region']) || empty($data['category'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            exit;
        }
        
        if (!is_numeric($data['latitude']) || !is_numeric($data['longitude'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid coordinates']);
            exit;
        }
        
        if ($data['latitude'] < -90 || $data['latitude'] > 90 || 
            $data['longitude'] < -180 || $data['longitude'] > 180) {
            http_response_code(400);
            echo json_encode(['error' => 'Coordinates out of range']);
            exit;
        }
        
        $stmt = $db->prepare("INSERT INTO destinations (name, description, latitude, longitude, region, category, image_url) VALUES (:name, :description, :latitude, :longitude, :region, :category, :image_url)");
        
        try {
            $stmt->execute([
                'name' => $data['name'],
                'description' => $data['description'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'region' => $data['region'],
                'category' => $data['category'],
                'image_url' => $data['image_url'] ?? null
            ]);
            
            http_response_code(201);
            echo json_encode(['id' => $db->lastInsertId(), ...$data]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database error']);
        }
        break;

    case 'PUT':
        if (!preg_match('/^\/(\d+)$/', $path, $matches)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid path']);
            exit;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validation
        if (empty($data['name']) || empty($data['description']) || 
            empty($data['latitude']) || empty($data['longitude']) ||
            empty($data['region']) || empty($data['category'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            exit;
        }
        
        $stmt = $db->prepare("UPDATE destinations SET name = :name, description = :description, latitude = :latitude, longitude = :longitude, region = :region, category = :category, image_url = :image_url WHERE id = :id");
        
        try {
            $stmt->execute([
                'name' => $data['name'],
                'description' => $data['description'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'region' => $data['region'],
                'category' => $data['category'],
                'image_url' => $data['image_url'] ?? null,
                'id' => $matches[1]
            ]);
            
            echo json_encode(['id' => $matches[1], ...$data]);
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
        
        $stmt = $db->prepare("DELETE FROM destinations WHERE id = :id");
        $stmt->execute(['id' => $matches[1]]);
        
        http_response_code(204);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
