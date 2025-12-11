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

// 处理保存配置
if ($_POST && isset($_POST['config'])) {
    try {
        $pdo->beginTransaction();
        
        foreach ($_POST['config'] as $key => $value) {
            $parts = explode('.', $key);
            if (count($parts) >= 2) {
                $page_name = $parts[0];
                $config_key = $parts[1];
                $parent_key = null;
                
                if (count($parts) >= 3) {
                    $parent_key = implode('.', array_slice($parts, 2));
                }
                
                if ($parent_key !== null) {
                    $stmt = $pdo->prepare("UPDATE configs SET config_value = ? WHERE page_name = ? AND config_key = ? AND parent_key = ?");
                    $stmt->execute([$value, $page_name, $config_key, $parent_key]);
                } else {
                    // 处理 parent_key 为 NULL 或空字符串的情况
                    $stmt = $pdo->prepare("UPDATE configs SET config_value = ? WHERE page_name = ? AND config_key = ? AND (parent_key IS NULL OR parent_key = '' OR parent_key = ?)");
                    $stmt->execute([$value, $page_name, $config_key, '']);
                }
            }
        }
        
        $pdo->commit();
        $success_message = "首页配置保存成功！";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_message = "保存失败：" . $e->getMessage();
    }
}

// 获取首页配置数据
$stmt = $pdo->query("SELECT * FROM configs WHERE page_name = 'index' ORDER BY id ASC");
$configs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>首页配置 - 王者荣耀查战力后台管理系统</title>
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

        .help-text {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 0.25rem;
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
                    <i class="bi bi-house me-3"></i>首页配置
                </h1>
                <p>管理小程序首页的显示内容和功能设置</p>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i><?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- 配置表单 -->
            <div class="config-card">
                <form method="POST">
                    <?php if (empty($configs)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox display-4 d-block mb-3 opacity-50"></i>
                            <p>暂无首页配置项</p>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($configs as $config): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <?php 
                                        $field_key = $config['page_name'] . '.' . $config['config_key'];
                                        if (!empty($config['parent_key'])) {
                                            $field_key .= '.' . $config['parent_key'];
                                        }
                                        
                                        // 智能判断字段类型
                                        $field_type = 'text';
                                        $is_textarea = false;
                                        $is_select = false;
                                        $select_options = [];
                                        
                                        
                                        $config_key_lower = strtolower($config['config_key']);
                                        $config_value = $config['config_value'];
                                        
                                        // 根据字段名判断类型
                                        if (strpos($config_key_lower, 'url') !== false || strpos($config_key_lower, 'image') !== false) {
                                            $field_type = 'url';
                                        } elseif ($config['config_key'] === 'switch') {
                                            $is_select = true;
                                            $select_options = ['0' => '图片模式', '1' => '小程序模式', '2' => '原生客服', '3' => '企业微信'];
                                        } elseif ($config['config_key'] === 'kefu' || $config['config_key'] === 'jump') {
                                            $is_select = true;
                                            $select_options = ['false' => '关闭', 'true' => '开启'];
                                        } elseif ($config['config_key'] === 'wxAdEnabled' || $config['config_key'] === 'dyAdEnabled') {
                                            $is_select = true;
                                            $select_options = ['false' => '关闭', 'true' => '开启'];
                                        } elseif (strpos($config_key_lower, 'type') !== false && strpos($config_key_lower, 'swiper') !== false) {
                                            $is_select = true;
                                            $select_options = ['link' => '图片模式', 'ad' => '广告模式'];
                                        } elseif (strpos($config_key_lower, 'target') !== false) {
                                            $is_select = true;
                                            $select_options = ['miniProgram' => '小程序', 'h5' => 'H5页面'];
                                        } elseif (strpos($config_key_lower, 'enabled') !== false || strpos($config_key_lower, 'qykefu') !== false) {
                                            $is_select = true;
                                            $select_options = ['0' => '关闭', '1' => '开启'];
                                        } elseif (strpos($config_key_lower, 'email') !== false) {
                                            $field_type = 'email';
                                        } elseif (strpos($config_key_lower, 'phone') !== false || strpos($config_key_lower, 'tel') !== false) {
                                            $field_type = 'tel';
                                        } elseif (strpos($config_key_lower, 'password') !== false) {
                                            $field_type = 'password';
                                        } elseif (strpos($config_key_lower, 'number') !== false || strpos($config_key_lower, 'count') !== false) {
                                            $field_type = 'number';
                                        } elseif (strpos($config_key_lower, 'content') !== false || strpos($config_key_lower, 'description') !== false || strpos($config_key_lower, 'remark') !== false || $config['config_key'] === 'noticeContent') {
                                            $is_textarea = true;
                                        } ?>
                                        <label class="form-label">
                                            <?php 
                                            // 使用notes字段作为项目名称，如果为空则使用config_key
                                            $display_name = !empty($config['notes']) ? $config['notes'] : $config['config_key'];
                                            echo htmlspecialchars($display_name); 
                                            ?>
                                            <?php if (!empty($config['parent_key'])): ?>
                                                <small class="text-muted">(<?php echo htmlspecialchars($config['parent_key']); ?>)</small>
                                            <?php endif; ?>
                                        </label>
                                        
                                        <?php if ($is_select): ?>
                                            <select class="form-select" name="config[<?php echo $field_key; ?>]">
                                                <?php foreach ($select_options as $option_value => $option_label): ?>
                                                    <option value="<?php echo $option_value; ?>" 
                                                            <?php echo $config_value == $option_value ? 'selected' : ''; ?>>
                                                        <?php echo $option_label; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php elseif ($is_textarea): ?>
                                            <textarea class="form-control" 
                                                      name="config[<?php echo $field_key; ?>]" 
                                                      rows="3"><?php echo htmlspecialchars($config_value); ?></textarea>
                                        <?php else: ?>
                                            <input type="<?php echo $field_type; ?>" 
                                                   class="form-control" 
                                                   name="config[<?php echo $field_key; ?>]" 
                                                   value="<?php echo htmlspecialchars($config_value); ?>">
                                        <?php endif; ?>
                                        
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle me-2"></i>保存配置
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
