<?php
require_once '../config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $verificationCode = $_POST['verificationCode'] ?? '';

    if (empty($username) || empty($password) || empty($role) || empty($verificationCode)) {
        $response['message'] = '请填写所有字段。';
        echo json_encode($response);
        exit;
    }

    if (!in_array($role, ['teacher', 'security'])) {
        $response['message'] = '无效的用户角色。';
        echo json_encode($response);
        exit;
    }

    try {
        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare("SELECT id, role, is_used FROM verification_codes WHERE code = :code");
        $stmt->bindParam(':code', $verificationCode);
        $stmt->execute();
        $codeData = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$codeData || $codeData['is_used'] == 1 || $codeData['role'] !== $role) {
            $response['message'] = '无效或已使用的验证码，或角色不匹配。';
            echo json_encode($response);
            exit;
        }

        $stmt = $db->prepare("UPDATE verification_codes SET is_used = 1 WHERE id = :id");
        $stmt->bindParam(':id', $codeData['id']);
        $stmt->execute();

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        if ($stmt->fetch()) {
            $response['message'] = '用户名已存在。';
            echo json_encode($response);
            exit;
        }

        $sql = "INSERT INTO users (username, password, role) VALUES (:username, :password, :role)";
        $stmt = $db->prepare($sql);
        
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':role', $role);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = '用户创建成功！';
        } else {
            $response['message'] = '数据库插入失败。';
        }
    } catch (PDOException $e) {
        $response['message'] = '数据库错误: ' . $e->getMessage();
    }
} else {
    $response['message'] = '无效的请求方法。';
}

echo json_encode($response);
?>
