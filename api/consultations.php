<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'book') {
    $name     = trim($input['client_name'] ?? '');
    $phone    = trim($input['client_phone'] ?? '');
    $practice = trim($input['practice_name'] ?? '');
    $attorney = trim($input['attorney_name'] ?? '');
    $date     = trim($input['preferred_date'] ?? '');
    $time     = trim($input['preferred_time'] ?? '11:30 AM');
    $mType    = trim($input['matter_type'] ?? 'Legal Advisory');
    $details  = trim($input['details'] ?? '');

    if ($name === '' || $phone === '' || $date === '') {
        echo json_encode(['success' => false, 'message' => 'Please complete all required fields.']);
        exit;
    }

    $ref = 'LAW-' . random_int(3020, 9999);
    $ins = $pdo->prepare("
        INSERT INTO consultations (case_ref, user_id, client_name, client_phone, practice_name, attorney_name, preferred_date, preferred_time, matter_type, details, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'scheduled')
    ");
    $ins->execute([$ref, $userId, $name, $phone, $practice, $attorney, $date, $time, $mType, $details]);

    echo json_encode(['success' => true, 'case_ref' => $ref]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
