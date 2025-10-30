<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'security') {
    echo json_encode(['success' => false, 'message' => '无权操作']);
    exit;
}

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass_id = $_POST['pass_id'] ?? '';

    if (empty($pass_id)) {
        $response['message'] = '缺少出门条 ID。';
        echo json_encode($response);
        exit;
    }

    try {
        $db = Database::getInstance()->getConnection();
        $sql = "UPDATE outpasses SET status = 'released' WHERE id = :pass_id AND status = 'approved'";
        
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':pass_id', $pass_id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                $response['success'] = true;
                $response['message'] = '状态更新成功。';
            } else {
                $response['message'] = '出门条不存在或状态不正确，无法更新。';
            }
        } else {
            $response['message'] = '数据库更新失败。';
        }
    } catch (PDOException $e) {
        $response['message'] = '数据库错误: ' . $e->getMessage();
    }
} else {
    $response['message'] = '无效的请求方法。';
}

echo json_encode($response);
?>
