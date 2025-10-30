<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '用户未登录']);
    exit;
}

$response = ['success' => false, 'outpasses' => []];
$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

try {
    $db = Database::getInstance()->getConnection();
    
    $sql = "";
    if ($role === 'teacher') {
        $sql = "SELECT * FROM outpasses WHERE teacher_id = :user_id AND DATE(created_at) = CURDATE() ORDER BY created_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    } elseif ($role === 'security') {
        $sql = "SELECT o.*, u.username as teacher_name FROM outpasses o JOIN users u ON o.teacher_id = u.id WHERE o.status = 'approved' AND DATE(o.start_time) = CURDATE() ORDER BY o.start_time ASC";
        $stmt = $db->prepare($sql);
    } else {
        echo json_encode(['success' => false, 'message' => '未知用户角色']);
        exit;
    }

    $stmt->execute();
    $response['outpasses'] = $stmt->fetchAll();
    $response['success'] = true;

} catch (PDOException $e) {
    $response['message'] = '数据库错误: ' . $e->getMessage();
}

echo json_encode($response);
?>
