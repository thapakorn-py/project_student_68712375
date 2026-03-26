<?php
include 'condb.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$student_id = isset($input['student_id']) ? (int)$input['student_id'] : 0;

if ($student_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'student_id ไม่ถูกต้อง']);
    exit;
}

try {
    $stmt = $conn->prepare('DELETE FROM students WHERE student_id = :student_id');
    $stmt->execute([':student_id' => $student_id]);

    echo json_encode(['success' => true, 'deleted' => $stmt->rowCount()]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>