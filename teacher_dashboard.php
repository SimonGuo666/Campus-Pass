<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>班主任后台</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>班主任后台</h1>
            <a href="api/logout.php" class="logout-btn">登出</a>
        </div>
        
        <div class="dashboard-layout">
            <section id="create-outpass" class="dashboard-section">
                <h2>创建出门条</h2>
                <form id="createOutpassForm">
                    <div class="form-group">
                        <label for="student_name">学生姓名</label>
                        <input type="text" id="student_name" name="student_name" required>
                    </div>
                    <div class="form-group">
                        <label for="student_class">班级</label>
                        <input type="text" id="student_class" name="student_class" required>
                    </div>
                    <div class="form-group">
                        <label for="reason">出门事由</label>
                        <textarea id="reason" name="reason" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="start_time">开始时间 (当天)</label>
                        <div style="display: flex; align-items: center;">
                            <input type="time" id="start_time" name="start_time" required style="flex-grow: 1;">
                            <button type="button" id="fill-now-btn" style="margin-left: 10px;">现在</button>
                        </div>
                    </div>
                    <button type="submit">创建并批准</button>
                    <p id="create-success-message" style="color: green;"></p>
                </form>
            </section>

            <section id="outpass-list" class="dashboard-section">
                <h2>已创建的出门条</h2>
                <table>
                    <thead>
                        <tr>
                            <th>学生姓名</th>
                            <th>班级</th>
                            <th>事由</th>
                            <th>有效时间</th>
                            <th>状态</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody id="outpassTableBody">
                    </tbody>
                </table>
            </section>
        </div>
    </div>

    <script src="assets/js/teacher.js"></script>
</body>
</html>
