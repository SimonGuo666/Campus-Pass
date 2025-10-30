<?php
header('Content-Type: application/json');
require_once '../config.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['superadminPassword']) || !isset($data['role'])) {
    echo json_encode(['success' => false, 'message' => '缺少密码或角色信息。']);
    exit;
}

$superadminPassword = $data['superadminPassword'];
$role = $data['role'];

if ($superadminPassword !== SUPERADMIN_PASSWORD) {
    echo json_encode(['success' => false, 'message' => '超级管理员密码不正确。']);
    exit;
}

if (!in_array($role, ['teacher', 'security'])) {
    echo json_encode(['success' => false, 'message' => '无效的角色。']);
    exit;
}

function generateUniqueCode($length = 8) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

try {
    $db = Database::getInstance()->getConnection();

    $code = '';
    $isUnique = false;
    while (!$isUnique) {
        $code = generateUniqueCode();
        $stmt = $db->prepare("SELECT id FROM verification_codes WHERE code = :code");
        $stmt->bindParam(':code', $code);
        $stmt->execute();
        if ($stmt->fetch()) {
            continue;
        }
        $isUnique = true;
    }

    $stmt = $db->prepare("INSERT INTO verification_codes (code, role) VALUES (:code, :role)");
    $stmt->bindParam(':code', $code);
    $stmt->bindParam(':role', $role);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'code' => $code]);
    } else {
        echo json_encode(['success' => false, 'message' => '数据库插入失败。']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '数据库错误: ' . $e->getMessage()]);
}
?>
