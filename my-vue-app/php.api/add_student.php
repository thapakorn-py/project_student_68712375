<?php
include 'condb.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['success' => false, 'error' => 'ไม่มีข้อมูลเข้ามา']);
    exit;
}

$first_name = trim($input['first_name'] ?? '');
$last_name = trim($input['last_name'] ?? '');
$phone = trim($input['phone'] ?? '');
$email = trim($input['email'] ?? '');
$faculty = trim($input['faculty'] ?? '');

if ($first_name === '' || $last_name === '' || $phone === '' || $email === '' || $faculty === '') {
    echo json_encode(['success' => false, 'error' => 'กรอกข้อมูลไม่ครบ']);
    exit;
}

try {
    $stmt = $conn->prepare('INSERT INTO students (first_name, last_name, phone, email, faculty) VALUES (:first_name, :last_name, :phone, :email, :faculty)');
    $stmt->execute([
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':phone' => $phone,
        ':email' => $email,
        ':faculty' => $faculty
    ]);

    echo json_encode(['success' => true, 'student_id' => $conn->lastInsertId()]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>