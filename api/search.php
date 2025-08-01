<?php
header('Content-Type: application/json');

$dataFile = __DIR__ . '/posts.json';
$response = [
    'success' => false,
    'message' => '',
    'data' => null
];

// Get and sanitize inputs
$id = trim($_GET['id'] ?? '');

// Validate inputs
if ( $id === '') {
    $response['message'] = 'ID are required.';
    echo json_encode($response);
    exit;
}

// Check if JSON file exists
if (!file_exists($dataFile)) {
    $response['message'] = 'Data file not found.';
    echo json_encode($response);
    exit;
}

// Load and decode JSON
$posts = json_decode(file_get_contents($dataFile), true);

if (!is_array($posts)) {
    $response['message'] = 'Invalid JSON format.';
    echo json_encode($response);
    exit;
}

// Search for matching post

foreach ($posts as $post) {
    if (isset($post['id']) && trim($post['id']) === $id) {
        $response['success'] = true;
        $response['message'] = 'Post found.';
        $response['data'] = $post;
        echo json_encode($response);
        exit;
    }
}

// If no match found
$response['message'] = 'No matching record found.';
echo json_encode($response);
