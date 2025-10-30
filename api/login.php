<?php
require_once '../config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $response['message'] = '请输入用户名和密码。';
        echo json_encode($response);
        exit;
    }

    try {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            $response['success'] = true;
            $response['redirect'] = ($user['role'] === 'teacher') ? 'teacher_dashboard.php' : 'security_dashboard.php';
        } else {
            $response['message'] = '用户名或密码错误。';
        }
    } catch (PDOException $e) {
        $response['message'] = '数据库查询错误: ' . $e->getMessage();
    }
} else {
    $response['message'] = '无效的请求方法。';
}

echo json_encode($response);
?>
