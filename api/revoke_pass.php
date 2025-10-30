<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    echo json_encode(['success' => false, 'message' => '未经授权的访问。']);
    exit;
}

$database = Database::getInstance();
$pdo = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $pass_id = $input['pass_id'] ?? null;

    if (!$pass_id) {
        echo json_encode(['success' => false, 'message' => '缺少出门条ID。']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE outpasses SET status = 'revoked' WHERE id = ? AND teacher_id = ?");
    $stmt->execute([$pass_id, $_SESSION['user_id']]);

    if ($stmt->rowCount()) {
        echo json_encode(['success' => true, 'message' => '出门条已撤回。']);
    } else {
        echo json_encode(['success' => false, 'message' => '撤回出门条失败或出门条不存在/不属于当前老师。']);
    }
} else {
    echo json_encode(['success' => false, 'message' => '无效的请求方法。']);
}
?>
