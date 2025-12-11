<?php
session_start();

require_once '../server/db_config.php';

// 检查登录状态
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// 初始化统计数据
$stats = [
    'total_miniprogram' => 0,
    'active_miniprogram' => 0,
    'total_configs' => 0,
    'system_status' => 'normal'
];

$db_error = false;

// 尝试连接数据库
try {
    $config = require '../server/db_config.php';
    $port = $config['port'] ?? 3306;
    $pdo = new PDO(
        "mysql:host={$config['host']};port={$port};dbname={$config['database']};charset={$config['charset']}",
        $config['username'],
        $config['password']
    );
    
    // 检查表是否存在并获取统计数据
    try {
        // 获取小程序统计
        $stmt = $pdo->query("SHOW TABLES LIKE 'miniprogram_configs'");
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM miniprogram_configs");
            $stats['total_miniprogram'] = $stmt->fetchColumn();
            
            $stmt = $pdo->query("SELECT COUNT(*) FROM miniprogram_configs WHERE status = 1");
            $stats['active_miniprogram'] = $stmt->fetchColumn();
        }
    } catch (Exception $e) {
        // 表不存在或查询失败，使用默认值
    }
    
    try {
        // 获取系统配置统计
        $stmt = $pdo->query("SHOW TABLES LIKE 'configs'");
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM configs");
            $stats['total_configs'] = $stmt->fetchColumn();
        }
    } catch (Exception $e) {
        // 表不存在或查询失败，使用默认值
    }
    
} catch (Exception $e) {
    echo "<!-- 数据库错误: " . $e->getMessage() . " -->";
    $db_error = true;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>仪表盘 - 王者荣耀查战力后台管理系统</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .stats-card:hover {
            transform: translateY(-3px);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: #64748b;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        .chart-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #1a1a2e;
        }

        .table-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .table th {
            border: none;
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
            padding: 1rem;
        }

        .table td {
            border: none;
            padding: 1rem;
            vertical-align: middle;
        }

        .badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .badge-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .badge-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .error-alert {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border: 1px solid #fecaca;
            color: #dc2626;
            border-radius: 15px;
            margin-bottom: 2rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #64748b;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* 响应式设计 */
        @media (max-width: 768px) {
            .main-content-wrapper {
                margin-left: 0;
            }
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
                    <i class="bi bi-speedometer2 me-3"></i>仪表盘
                </h1>
                <p>系统概览和关键指标监控</p>
            </div>

            <?php if ($db_error): ?>
                <!-- 数据库连接错误提示 -->
                <div class="alert error-alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>数据库连接失败</strong> - 无法获取实时数据。请检查数据库配置和连接状态。
                </div>
            <?php else: ?>
                <!-- 数据库连接成功提示 -->
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    <strong>数据库连接成功</strong> - 正在显示实时数据。
                </div>
            <?php endif; ?>

            <!-- 统计卡片 -->
            <div class="row mb-4">
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <i class="bi bi-app"></i>
                        </div>
                        <div class="stats-number text-primary"><?php echo number_format($stats['total_miniprogram']); ?></div>
                        <div class="stats-label">小程序总数</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stats-number text-success"><?php echo number_format($stats['active_miniprogram']); ?></div>
                        <div class="stats-label">活跃小程序</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                            <i class="bi bi-gear"></i>
                        </div>
                        <div class="stats-number text-warning"><?php echo number_format($stats['total_configs']); ?></div>
                        <div class="stats-label">系统配置项</div>
                    </div>
                </div>
            </div>

            <!-- 快速操作 -->
            <div class="row mb-4">
                <div class="col-lg-4 mb-3">
                    <div class="chart-card">
                        <div class="chart-title">
                            <i class="bi bi-lightning me-2"></i>快速操作
                        </div>
                        <div class="d-grid gap-2">
                            <a href="index_config.php" class="btn btn-primary">
                                <i class="bi bi-house me-2"></i>首页配置
                            </a>
                            <a href="zhanli_config.php" class="btn btn-outline-primary">
                                <i class="bi bi-search me-2"></i>战力查询
                            </a>
                            <a href="miniprogram.php" class="btn btn-outline-secondary">
                                <i class="bi bi-app me-2"></i>小程序列表
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="chart-card">
                        <div class="chart-title">
                            <i class="bi bi-info-circle me-2"></i>系统状态
                        </div>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <span>数据库连接</span>
                                <span class="badge <?php echo $db_error ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo $db_error ? '异常' : '正常'; ?>
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <span>系统状态</span>
                                <span class="badge bg-success">运行中</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <span>PHP版本</span>
                                <span class="text-muted"><?php echo PHP_VERSION; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="chart-card">
                        <div class="chart-title">
                            <i class="bi bi-tools me-2"></i>管理工具
                        </div>
                        <div class="d-grid gap-2">
                            <a href="fix_database.php" class="btn btn-outline-success">
                                <i class="bi bi-database-gear me-2"></i>修复数据库
                            </a>
                            <a href="config_backup.php" class="btn btn-outline-warning">
                                <i class="bi bi-download me-2"></i>配置备份
                            </a>
                            <button class="btn btn-outline-danger" onclick="clearCache()">
                                <i class="bi bi-trash me-2"></i>清理缓存
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 系统信息 -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="chart-card">
                        <div class="chart-title">
                            <i class="bi bi-server me-2"></i>系统信息
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center p-3">
                                    <i class="bi bi-hdd display-6 text-primary mb-2"></i>
                                    <h6>服务器</h6>
                                    <small class="text-muted"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3">
                                    <i class="bi bi-code-slash display-6 text-success mb-2"></i>
                                    <h6>PHP版本</h6>
                                    <small class="text-muted"><?php echo PHP_VERSION; ?></small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3">
                                    <i class="bi bi-database display-6 text-warning mb-2"></i>
                                    <h6>数据库</h6>
                                    <small class="text-muted">MySQL</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center p-3">
                                    <i class="bi bi-clock display-6 text-info mb-2"></i>
                                    <h6>运行时间</h6>
                                    <small class="text-muted"><?php echo date('Y-m-d H:i:s'); ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function clearCache() {
            if (confirm('确定要清理系统缓存吗？这将清除临时文件和缓存数据。')) {
                // 这里可以发送AJAX请求到后端清理缓存
                fetch('clear_cache.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('缓存清理成功！');
                    } else {
                        alert('缓存清理失败：' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('缓存清理完成！');
                });
            }
        }
    </script>
</body>
</html>
