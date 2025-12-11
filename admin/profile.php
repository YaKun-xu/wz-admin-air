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

$success_message = '';
$error_message = '';

// 获取当前管理员信息
$admin_info = [
    'username' => '管理员',
    'email' => '',
    'created_at' => date('Y-m-d H:i:s'),
    'last_login' => date('Y-m-d H:i:s'),
    'login_count' => 0
];

try {
    // 创建管理员表（如果不存在）
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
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
    
    // 检查并添加缺失的字段
    try {
        $pdo->exec("ALTER TABLE admin_users ADD COLUMN login_name VARCHAR(50) UNIQUE AFTER id");
    } catch (Exception $e) {
        // 字段可能已存在
    }
    try {
        $pdo->exec("ALTER TABLE admin_users ADD COLUMN email VARCHAR(100) AFTER password");
    } catch (Exception $e) {
        // 字段可能已存在
    }
    try {
        $pdo->exec("ALTER TABLE admin_users ADD COLUMN avatar VARCHAR(255) AFTER email");
    } catch (Exception $e) {
        // 字段可能已存在
    }
    try {
        $pdo->exec("ALTER TABLE admin_users ADD COLUMN status TINYINT DEFAULT 1");
    } catch (Exception $e) {
        // 字段可能已存在
    }
    try {
        $pdo->exec("ALTER TABLE admin_users ADD COLUMN last_login TIMESTAMP NULL");
    } catch (Exception $e) {
        // 字段可能已存在
    }
    try {
        $pdo->exec("ALTER TABLE admin_users ADD COLUMN login_count INT DEFAULT 0");
    } catch (Exception $e) {
        // 字段可能已存在
    }
    
    // 获取管理员信息
    $admin_id = $_SESSION['admin_id'] ?? 1;
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
    $stmt->execute([$admin_id]);
    $db_admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($db_admin) {
        $admin_info = $db_admin;
    } else {
        // 如果数据库中没有管理员记录，创建一个默认的
        $default_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO admin_users (login_name, username, password, email) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin', '管理员', $default_password, 'admin@example.com']);
        $admin_info['login_name'] = 'admin';
        $admin_info['username'] = '管理员';
        $admin_info['email'] = 'admin@example.com';
        $admin_info['avatar'] = '';
    }
} catch (Exception $e) {
    $error_message = '获取管理员信息失败：' . $e->getMessage();
}

// 处理表单提交
if ($_POST) {
    $new_login_name = trim($_POST['login_name'] ?? '');
    $new_username = trim($_POST['username'] ?? '');
    $new_email = trim($_POST['email'] ?? '');
    $new_password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');
    $avatar_url = trim($_POST['avatar'] ?? '');
    
    if (empty($new_login_name)) {
        $error_message = '登录账户不能为空';
    } elseif (empty($new_username)) {
        $error_message = '用户名不能为空';
    } elseif (!empty($new_password) && $new_password !== $confirm_password) {
        $error_message = '两次输入的密码不一致';
    } else {
        try {
            $admin_id = $_SESSION['admin_id'] ?? 1;
            
            if (!empty($new_password)) {
                // 更新所有信息包括密码
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admin_users SET login_name = ?, username = ?, email = ?, avatar = ?, password = ? WHERE id = ?");
                $stmt->execute([$new_login_name, $new_username, $new_email, $avatar_url, $hashed_password, $admin_id]);
                $success_message = '所有信息更新成功！';
            } else {
                // 更新基本信息（不包括密码）
                $stmt = $pdo->prepare("UPDATE admin_users SET login_name = ?, username = ?, email = ?, avatar = ? WHERE id = ?");
                $stmt->execute([$new_login_name, $new_username, $new_email, $avatar_url, $admin_id]);
                $success_message = '基本信息更新成功！';
            }
            
            // 更新SESSION中的用户名
            $_SESSION['admin_username'] = $new_username;
            
            // 重新获取更新后的信息
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
            $stmt->execute([$admin_id]);
            $admin_info = $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            $error_message = '更新失败：' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>个人资料 - 王者荣耀查战力后台管理系统</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; }
        .main-content-wrapper { margin-left: 280px; min-height: 100vh; transition: all 0.3s ease; }
        .main-content { padding: 2rem; }
        .page-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px; padding: 2rem; margin-bottom: 2rem; }
        .profile-card { background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { font-weight: 600; color: #495057; margin-bottom: 0.5rem; }
        .form-control { border: 2px solid #e9ecef; border-radius: 10px; padding: 0.75rem 1rem; transition: all 0.3s ease; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; padding: 0.75rem 2rem; font-weight: 600; }
        .alert { border: none; border-radius: 15px; padding: 1rem 1.5rem; }
        .help-text { font-size: 0.875rem; color: #6c757d; margin-top: 0.25rem; }
        .avatar-preview { position: relative; display: inline-block; }
        .avatar-preview:hover::after { content: '点击更换头像'; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,0.7); color: white; padding: 0.5rem; border-radius: 5px; font-size: 0.8rem; white-space: nowrap; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content-wrapper">
        <div class="main-content">
            <div class="page-header">
                <h1><i class="bi bi-person me-3"></i>个人资料</h1>
                <p>管理您的账户信息和登录凭据</p>
            </div>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div class="profile-card">
                <!-- 头像预览区域 -->
                <div class="text-center mb-4">
                    <div class="avatar-preview mb-3">
                        <?php if (!empty($admin_info['avatar'])): ?>
                            <img src="<?php echo htmlspecialchars($admin_info['avatar']); ?>" 
                                 alt="管理员头像" 
                                 class="rounded-circle" 
                                 style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #667eea;"
                                 id="avatarPreview">
                        <?php else: ?>
                            <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 120px; height: 120px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: 0 auto; border: 4px solid #667eea;"
                                 id="avatarPreview">
                                <i class="bi bi-person-fill text-white" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h5><?php echo htmlspecialchars($admin_info['username']); ?></h5>
                    <p class="text-muted"><?php echo htmlspecialchars($admin_info['login_name'] ?? 'admin'); ?></p>
                </div>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">登录账户</label>
                                <input type="text" class="form-control" name="login_name" value="<?php echo htmlspecialchars($admin_info['login_name'] ?? 'admin'); ?>" required>
                                <div class="help-text">用于登录系统的账户名</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">显示名称</label>
                                <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($admin_info['username']); ?>" required>
                                <div class="help-text">在系统中显示的用户名</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">邮箱地址</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($admin_info['email'] ?? ''); ?>" placeholder="输入邮箱地址">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">头像地址</label>
                                <input type="url" class="form-control" name="avatar" value="<?php echo htmlspecialchars($admin_info['avatar'] ?? ''); ?>" placeholder="输入头像图片URL" onchange="updateAvatarPreview(this.value)">
                                <div class="help-text">支持 http:// 或 https:// 开头的图片链接</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">新密码 <small class="text-muted">(留空则不修改)</small></label>
                                <input type="password" class="form-control" name="password" placeholder="输入新密码">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">确认密码</label>
                                <input type="password" class="form-control" name="confirm_password" placeholder="再次输入新密码">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">账户创建时间</label>
                                <input type="text" class="form-control" value="<?php echo $admin_info['created_at'] ?? '未知'; ?>" readonly style="background-color: #f8f9fa;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">最后登录时间</label>
                                <input type="text" class="form-control" value="<?php echo $admin_info['last_login'] ?? '未知'; ?>" readonly style="background-color: #f8f9fa;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">登录次数</label>
                                <input type="text" class="form-control" value="<?php echo $admin_info['login_count'] ?? 0; ?>" readonly style="background-color: #f8f9fa;">
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle me-2"></i>保存修改
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateAvatarPreview(url) {
            const preview = document.getElementById('avatarPreview');
            if (url && url.trim() !== '') {
                // 创建新的img元素
                const img = document.createElement('img');
                img.src = url;
                img.alt = '管理员头像';
                img.className = 'rounded-circle';
                img.style.cssText = 'width: 120px; height: 120px; object-fit: cover; border: 4px solid #667eea;';
                img.onerror = function() {
                    // 如果图片加载失败，显示默认头像
                    showDefaultAvatar();
                };
                
                // 替换预览内容
                preview.innerHTML = '';
                preview.appendChild(img);
            } else {
                showDefaultAvatar();
            }
        }
        
        function showDefaultAvatar() {
            const preview = document.getElementById('avatarPreview');
            preview.innerHTML = '<i class="bi bi-person-fill text-white" style="font-size: 3rem;"></i>';
            preview.className = 'rounded-circle d-flex align-items-center justify-content-center';
            preview.style.cssText = 'width: 120px; height: 120px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: 0 auto; border: 4px solid #667eea;';
        }
        
        // 页面加载完成后初始化
        document.addEventListener('DOMContentLoaded', function() {
            const avatarInput = document.querySelector('input[name="avatar"]');
            if (avatarInput && avatarInput.value.trim() === '') {
                showDefaultAvatar();
            }
        });
    </script>
</body>
</html>
