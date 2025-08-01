<?php
 header('Content-Type: application/json');

// Configuration
$uploadDir = __DIR__ . '/uploads/';
$dataFile = __DIR__ . '/posts.json';

// Ensure upload directory exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $id = $_POST['id'] ?? '';
    $file = $_FILES['myfile'] ?? null;

    // Validate inputs
    if (!$name || !$id || !$description || !$file) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing required fields or file.']);
        exit;
    }

    // Validate file upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'File upload error.']);
        exit;
    }

    // Generate unique filename
    $originalName = basename($file['name']);
    $uniqueName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $originalName);
    $targetPath = $uploadDir . $uniqueName;

    // Move file to upload directory
    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file.']);
        exit;
    }


    // Prepare post data
    $post = [
        'name' => $name,
        'id' => $id,
        'description' => $description,
        'filename' => $uniqueName,
        'timestamp' => time()
    ];

    // Load existing data
    if (!file_exists($dataFile)) {
        file_put_contents($dataFile, json_encode([]));
    }

    $existing = json_decode(file_get_contents($dataFile), true);
    // Check for duplicate ID
foreach ($existing as $entry) {
    if ($entry['id'] === $id) {
        http_response_code(409); // Conflict
        echo json_encode(['success' => false, 'message' => 'ID already exists.']);
        exit;
    }
}
    $existing[] = $post;

    // Save updated data
    file_put_contents($dataFile, json_encode($existing, JSON_PRETTY_PRINT));

    echo json_encode(['success' => true, 'message' => 'Post uploaded successfully.']);
    exit;
}

// For unsupported methods
http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
?>
