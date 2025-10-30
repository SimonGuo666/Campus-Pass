<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    echo json_encode(['success' => false, 'message' => '无权操作']);
    exit;
}

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_name = htmlspecialchars($_POST['student_name'] ?? '', ENT_QUOTES, 'UTF-8');
    $student_class = htmlspecialchars($_POST['student_class'] ?? '', ENT_QUOTES, 'UTF-8');
    $reason = htmlspecialchars($_POST['reason'] ?? '', ENT_QUOTES, 'UTF-8');
    $start_time_input = htmlspecialchars($_POST['start_time'] ?? '', ENT_QUOTES, 'UTF-8');
    $teacher_id = $_SESSION['user_id'];

    if (empty($student_name) || empty($student_class) || empty($reason) || empty($start_time_input)) {
        $response['message'] = '请填写所有字段。';
        echo json_encode($response);
        exit;
    }

    $today = date('Y-m-d');
    $start_time = $today . ' ' . $start_time_input . ':00';
    $end_time = $today . ' 23:59:59';

    try {
        $db = Database::getInstance()->getConnection();
        $sql = "INSERT INTO outpasses (student_name, student_class, reason, start_time, end_time, teacher_id, status) VALUES (:student_name, :student_class, :reason, :start_time, :end_time, :teacher_id, 'approved')";
        
        $stmt = $db->prepare($sql);
        
        $stmt->bindParam(':student_name', $student_name);
        $stmt->bindParam(':student_class', $student_class);
        $stmt->bindParam(':reason', $reason);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->bindParam(':teacher_id', $teacher_id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = '出门条创建成功。';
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
