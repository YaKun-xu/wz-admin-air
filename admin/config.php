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

// 初始化数据库表
function initConfigTables($pdo) {
    // 创建 website_configs 表
    $pdo->exec("CREATE TABLE IF NOT EXISTS website_configs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        config_key VARCHAR(100) NOT NULL UNIQUE,
        config_label VARCHAR(100) DEFAULT NULL,
        config_value TEXT,
        config_type VARCHAR(50) DEFAULT 'text',
        is_required TINYINT(1) DEFAULT 0,
        help_text TEXT,
        category VARCHAR(50) DEFAULT 'basic',
        sort_order INT(11) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        KEY idx_category (category),
        KEY idx_sort (sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    // 初始化默认网站配置数据
    $default_website_configs = [
        ['site_name', '网站名称', '王者荣耀查战力后台管理系统', 'text', 'basic', 1],
        ['site_description', '网站描述', '专业的王者荣耀战力查询管理平台', 'textarea', 'basic', 2],
        ['site_keywords', '关键词', '王者荣耀,战力查询,小程序,后台管理', 'text', 'basic', 3],
        ['site_url', '网站地址', 'http://localhost:8080', 'text', 'basic', 4],
        ['contact_email', '联系邮箱', 'admin@example.com', 'email', 'contact', 5],
        ['contact_phone', '联系电话', '400-123-4567', 'tel', 'contact', 6],
        ['icp_number', 'ICP备案号', '', 'text', 'basic', 7],
        ['copyright', '版权信息', '© 2025 王者荣耀查战力系统 版权所有', 'text', 'basic', 8],
    ];
    
    $stmt = $pdo->prepare("
        INSERT IGNORE INTO website_configs (config_key, config_label, config_value, config_type, category, sort_order) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($default_website_configs as $config) {
        $stmt->execute($config);
    }
    
}

// 初始化表
try {
    initConfigTables($pdo);
} catch (Exception $e) {
    // 忽略错误
}

// 从数据库加载配置
$website_configs = [];

try {
    // 加载网站配置
    $stmt = $pdo->query("SELECT * FROM website_configs ORDER BY category, sort_order ASC");
    $website_configs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // 表可能不存在，使用默认值
}

// 构建配置数组（只保留网站信息）
$system_configs = [
    'website' => [
        'name' => '网站信息',
        'icon' => 'bi-globe',
        'fields' => []
    ]
];

// 从数据库填充网站配置
foreach ($website_configs as $wc) {
    $field_type = $wc['config_type'];
    if ($field_type === 'url') {
        $field_type = 'text'; // 去掉URL验证
    }
    
    $system_configs['website']['fields'][$wc['config_key']] = [
        'label' => $wc['config_label'] ?: $wc['config_key'],
        'type' => $field_type,
        'value' => $wc['config_value'] ?? '',
        'help_text' => $wc['help_text'] ?? '',
        'is_required' => 0 // 所有字段都允许为空
    ];
}


$success_message = '';
$error_message = '';

// 处理表单提交
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_system_config') {
    try {
        $pdo->beginTransaction();
        
        // 保存网站配置到 website_configs 表（允许空值）
        foreach ($_POST as $key => $value) {
            if ($key !== 'action' && isset($system_configs['website']['fields'][$key])) {
                // 将值转换为字符串，空值也允许保存
                $config_value = $value !== null ? (string)$value : '';
                $stmt = $pdo->prepare("
                    UPDATE website_configs 
                    SET config_value = ?, updated_at = NOW() 
                    WHERE config_key = ?
                ");
                $stmt->execute([$config_value, $key]);
            }
        }
        
        $pdo->commit();
        $success_message = '网站配置保存成功！';
        
        // 重新加载配置
        $stmt = $pdo->query("SELECT * FROM website_configs ORDER BY category, sort_order ASC");
        $website_configs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 更新配置数组
        foreach ($website_configs as $wc) {
            if (isset($system_configs['website']['fields'][$wc['config_key']])) {
                $system_configs['website']['fields'][$wc['config_key']]['value'] = $wc['config_value'] ?? '';
            }
        }
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_message = '保存失败：' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>网站信息配置 - 王者荣耀查战力后台管理系统</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .main-content-wrapper {
            margin-left: 280px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .main-content {
            padding: 2rem;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .config-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .config-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f8f9fa;
        }

        .config-header i {
            font-size: 1.5rem;
            margin-right: 0.75rem;
            color: #667eea;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .alert {
            border: none;
            border-radius: 15px;
            padding: 1rem 1.5rem;
        }

        .readonly-field {
            background-color: #f8f9fa;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content-wrapper">
        <div class="main-content">
            <!-- 页面标题 -->
            <div class="page-header">
                <h1>
                    <i class="bi bi-globe me-3"></i>网站信息配置
                </h1>
                <p>管理网站基本信息、联系方式和备案信息</p>
            </div>

            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i><?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="action" value="save_system_config">
                
                <?php foreach ($system_configs as $config_key => $config_group): ?>
                    <div class="config-card">
                        <div class="config-header">
                            <i class="<?php echo $config_group['icon']; ?>"></i>
                            <h4 class="mb-0"><?php echo $config_group['name']; ?></h4>
                        </div>

                        <div class="row">
                            <?php foreach ($config_group['fields'] as $field_key => $field): ?>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"><?php echo $field['label']; ?></label>
                                        
                                        <?php if ($field['type'] === 'select' && isset($field['options'])): ?>
                                            <select class="form-select <?php echo isset($field['readonly']) && $field['readonly'] ? 'readonly-field' : ''; ?>" 
                                                    name="<?php echo $field_key; ?>"
                                                    <?php echo isset($field['readonly']) && $field['readonly'] ? 'disabled' : ''; ?>>
                                                <?php foreach ($field['options'] as $option_value => $option_label): ?>
                                                    <option value="<?php echo $option_value; ?>" 
                                                            <?php echo $field['value'] == $option_value ? 'selected' : ''; ?>>
                                                        <?php echo $option_label; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php elseif ($field['type'] === 'textarea'): ?>
                                            <textarea class="form-control <?php echo isset($field['readonly']) && $field['readonly'] ? 'readonly-field' : ''; ?>" 
                                                      name="<?php echo $field_key; ?>" 
                                                      rows="3"
                                                      <?php echo isset($field['readonly']) && $field['readonly'] ? 'readonly' : ''; ?>><?php echo htmlspecialchars($field['value'] ?? ''); ?></textarea>
                                            <?php if (!empty($field['help_text'])): ?>
                                                <small class="form-text text-muted"><?php echo htmlspecialchars($field['help_text']); ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <input type="<?php echo $field['type']; ?>" 
                                                   class="form-control <?php echo isset($field['readonly']) && $field['readonly'] ? 'readonly-field' : ''; ?>" 
                                                   name="<?php echo $field_key; ?>" 
                                                   value="<?php echo htmlspecialchars($field['value'] ?? ''); ?>"
                                                   <?php echo isset($field['readonly']) && $field['readonly'] ? 'readonly' : ''; ?>>
                                            <?php if (!empty($field['help_text'])): ?>
                                                <small class="form-text text-muted"><?php echo htmlspecialchars($field['help_text']); ?></small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check-circle me-2"></i>保存配置
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
