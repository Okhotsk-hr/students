<?php
// GETでschool, grade, classを受け取った場合はJSONで返すAPI
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['school'], $_GET['grade'], $_GET['class'])) {
    $school = preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['school']);
    $grade = intval($_GET['grade']);
    $class_id = $_GET['class'];
    $jsonPath = __DIR__ . "/data/{$school}/students.json";
    if (file_exists($jsonPath)) {
        $json = file_get_contents($jsonPath);
        $data = json_decode($json, true);
        $result = null;
        foreach ($data as $class) {
            if ($class['grade'] == $grade && $class['class_id'] == $class_id) {
                $result = $class['students'];
                break;
            }
        }
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($result !== null ? $result : []);
        exit;
    } else {
        http_response_code(404);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['error' => 'students.json not found']);
        exit;
    }
} else {
    http_response_code(400);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['error' => 'Invalid request']);
    exit;
}
