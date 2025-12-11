<?php
session_start();
require_once '../server/db_config.php';

// 检查登录状态
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// 数据库连接
$config = require '../server/db_config.php';
$pdo = new PDO(
    "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}",
    $config['username'],
    $config['password'],
    $config['options'] ?? []
);

$messages = [];

try {
    // 检查admin_users表是否存在
    $stmt = $pdo->query("SHOW TABLES LIKE 'admin_users'");
    if ($stmt->rowCount() == 0) {
        // 创建admin_users表
        $pdo->exec("CREATE TABLE admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            login_name VARCHAR(50) NOT NULL UNIQUE,
            username VARCHAR(50) NOT NULL,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            avatar VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL,
            login_count INT DEFAULT 0,
            status TINYINT DEFAULT 1
        )");
        $messages[] = "✅ 创建admin_users表成功";
    } else {
        $messages[] = "ℹ️ admin_users表已存在";
    }
    
    // 获取现有字段
    $stmt = $pdo->query("DESCRIBE admin_users");
    $existing_columns = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $existing_columns[] = $row['Field'];
    }
    
    // 需要的字段定义
    $required_fields = [
        'login_name' => "ALTER TABLE admin_users ADD COLUMN login_name VARCHAR(50) UNIQUE AFTER id",
        'email' => "ALTER TABLE admin_users ADD COLUMN email VARCHAR(100) AFTER password",
        'avatar' => "ALTER TABLE admin_users ADD COLUMN avatar VARCHAR(255) AFTER email",
        'last_login' => "ALTER TABLE admin_users ADD COLUMN last_login TIMESTAMP NULL",
        'login_count' => "ALTER TABLE admin_users ADD COLUMN login_count INT DEFAULT 0",
        'status' => "ALTER TABLE admin_users ADD COLUMN status TINYINT DEFAULT 1",
        'created_at' => "ALTER TABLE admin_users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP",
        'updated_at' => "ALTER TABLE admin_users ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
    ];
    
    // 添加缺失的字段
    foreach ($required_fields as $field_name => $sql) {
        if (!in_array($field_name, $existing_columns)) {
            try {
                $pdo->exec($sql);
                $messages[] = "✅ 添加字段 {$field_name} 成功";
            } catch (Exception $e) {
                $messages[] = "❌ 添加字段 {$field_name} 失败: " . $e->getMessage();
            }
        } else {
            $messages[] = "ℹ️ 字段 {$field_name} 已存在";
        }
    }
    
    // 检查是否有管理员账户
    $stmt = $pdo->query("SELECT COUNT(*) FROM admin_users");
    $admin_count = $stmt->fetchColumn();
    
    if ($admin_count == 0) {
        // 创建默认管理员账户
        $default_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admin_users (login_name, username, password, email, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['admin', '管理员', $default_password, 'admin@example.com', 1]);
        $messages[] = "✅ 创建默认管理员账户成功 (用户名: admin, 密码: admin123)";
    } else {
        $messages[] = "ℹ️ 已存在 {$admin_count} 个管理员账户";
    }
    
    $success = true;
    
} catch (Exception $e) {
    $messages[] = "❌ 数据库修复失败: " . $e->getMessage();
    $success = false;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>数据库修复 - 王者荣耀查战力后台管理系统</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; }
        .main-content-wrapper { margin-left: 280px; min-height: 100vh; transition: all 0.3s ease; }
        .main-content { padding: 2rem; }
        .page-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px; padding: 2rem; margin-bottom: 2rem; }
        .fix-card { background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); }
        .message-item { padding: 0.75rem 1rem; margin-bottom: 0.5rem; border-radius: 10px; font-family: monospace; }
        .message-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message-info { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .message-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; padding: 0.75rem 2rem; font-weight: 600; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content-wrapper">
        <div class="main-content">
            <div class="page-header">
                <h1><i class="bi bi-tools me-3"></i>数据库修复</h1>
                <p>检查和修复数据库表结构</p>
            </div>
            
            <div class="fix-card">
                <h4 class="mb-4">
                    <i class="bi bi-database me-2"></i>修复结果
                    <?php if ($success): ?>
                        <span class="badge bg-success ms-2">成功</span>
                    <?php else: ?>
                        <span class="badge bg-danger ms-2">失败</span>
                    <?php endif; ?>
                </h4>
                
                <div class="messages">
                    <?php foreach ($messages as $message): ?>
                        <?php
                        $class = 'message-info';
                        if (strpos($message, '✅') !== false) {
                            $class = 'message-success';
                        } elseif (strpos($message, '❌') !== false) {
                            $class = 'message-error';
                        }
                        ?>
                        <div class="message-item <?php echo $class; ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-center mt-4">
                    <a href="profile.php" class="btn btn-primary">
                        <i class="bi bi-person me-2"></i>返回个人资料
                    </a>
                    <a href="index.php" class="btn btn-outline-primary ms-2">
                        <i class="bi bi-house me-2"></i>返回仪表盘
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
