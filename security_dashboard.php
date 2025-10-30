<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'security') {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>保安后台</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>保安后台 - 当前有效出门条</h1>
            <a href="api/logout.php" class="logout-btn">登出</a>
        </div>
        
        <div class="dashboard-layout">
            <section id="active-outpass-list" class="dashboard-section">
                <table>
                    <thead>
                        <tr>
                            <th>学生姓名</th>
                            <th>班级</th>
                            <th>事由</th>
                            <th>有效时间</th>
                            <th>批准人</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody id="activeOutpassTableBody">
                    </tbody>
                </table>
            </section>
        </div>
    </div>

    <script src="assets/js/security.js"></script>
</body>
</html>
