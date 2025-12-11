<?php
session_start();
require_once 'server/db_config.php';

// 加载网站配置信息
$site_configs = [];
try {
    $config = require 'server/db_config.php';
    $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}",
        $config['username'],
        $config['password']
    );
    
    // 从 website_configs 表加载配置
    $stmt = $pdo->query("SELECT config_key, config_value FROM website_configs");
    $configs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // 设置默认值
    $site_configs = [
        'site_name' => $configs['name'] ?? ($configs['site_name'] ?? '王者荣耀查战力后台管理系统'),
        'copyright' => $configs['copyright'] ?? '© ' . date('Y') . ' 王者荣耀查战力系统 版权所有',
        'icp_number' => $configs['number'] ?? ($configs['icp_number'] ?? ''),
        'beian_number' => $configs['beian_number'] ?? '',
        'contact_email' => $configs['contact_email'] ?? '',
        'contact_phone' => $configs['contact_phone'] ?? '',
        'wechat' => $configs['wechat'] ?? '', // 微信二维码图片URL
        'qq' => $configs['qq'] ?? '',
        'site_url' => $configs['site_url'] ?? '',
        'url' => $configs['url'] ?? '',
    ];
} catch (Exception $e) {
    // 如果数据库连接失败，使用默认值
    $site_configs = [
        'site_name' => '王者荣耀查战力后台管理系统',
        'copyright' => '© ' . date('Y') . ' 王者荣耀查战力系统 版权所有',
        'icp_number' => '',
        'beian_number' => '',
        'contact_email' => '',
        'contact_phone' => '',
        'wechat' => '',
        'qq' => '',
        'site_url' => '',
        'url' => '',
    ];
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>王者荣耀查战力后台管理系统</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'PingFang SC', 'Hiragino Sans GB', 'Microsoft YaHei', sans-serif;
            background: #0a0e27;
            color: #ffffff;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* 动态网格背景 */
        .grid-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(99, 102, 241, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: 0;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        /* 导航栏 */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1.5rem 0;
            background: rgba(10, 14, 39, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            margin: 0;
            padding: 0;
            align-items: center;
            flex-shrink: 0;
        }

        .nav-links li {
            margin: 0;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: #6366f1;
        }

        /* 微信二维码悬停显示 */
        .wechat-link {
            position: relative;
        }

        .wechat-qrcode {
            position: absolute;
            top: calc(100% + 15px);
            right: 0;
            width: 180px;
            height: 180px;
            background: white;
            border-radius: 12px;
            padding: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
            pointer-events: none;
        }

        .wechat-qrcode::before {
            content: '';
            position: absolute;
            top: -8px;
            right: 20px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-bottom: 8px solid white;
        }

        .wechat-link:hover .wechat-qrcode {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .wechat-qrcode img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        /* 主内容区 */
        .main-content {
            position: relative;
            z-index: 1;
            padding-top: 80px;
        }

        /* 英雄区域 */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 4rem 2rem;
            position: relative;
        }

        .hero-content {
            max-width: 900px;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-badge {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid rgba(99, 102, 241, 0.4);
            border-radius: 50px;
            font-size: 0.9rem;
            margin-bottom: 2rem;
            color: #a5b4fc;
        }

        .hero-title {
            font-size: 4.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 50%, #6366f1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 2rem;
            font-weight: 300;
        }

        .hero-description {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 3rem;
            line-height: 1.8;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 1rem 2.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(99, 102, 241, 0.6);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        /* 功能特色区域 */
        .features {
            padding: 6rem 2rem;
            background: #0f172a;
            position: relative;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ffffff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(99, 102, 241, 0.2);
            border-radius: 20px;
            padding: 2.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: white;
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }

        .feature-description {
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.7;
        }

        /* 页脚 */
        .footer {
            background: #0a0e27;
            border-top: 1px solid rgba(99, 102, 241, 0.2);
            padding: 2rem 2rem;
            text-align: center;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 100;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3);
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer h5 {
            font-size: 1.1rem;
            margin-bottom: 0.8rem;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .footer-info {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 0.8rem;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .footer-info span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-info a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-info a:hover {
            color: #6366f1;
        }

        .footer-copyright {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        /* 为内容区域添加底部内边距，避免被固定footer遮挡 */
        .main-content {
            padding-bottom: 150px;
        }

        /* 右下角固定按钮组 */
        .fixed-buttons {
            position: fixed;
            bottom: 120px;
            right: 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 999;
        }

        /* 返回顶部按钮 */
        .scroll-to-top {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            border: none;
            line-height: 1;
        }

        .scroll-to-top i {
            display: inline-block;
            vertical-align: middle;
        }

        /* 微信联系按钮 */
        .wechat-button {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #07c160 0%, #06ad56 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(7, 193, 96, 0.4);
            transition: all 0.3s ease;
            border: none;
            position: relative;
            line-height: 1;
        }

        .wechat-button i {
            display: inline-block;
            vertical-align: middle;
        }

        .wechat-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(7, 193, 96, 0.6);
            background: linear-gradient(135deg, #06ad56 0%, #059548 100%);
        }

        .wechat-button:active {
            transform: translateY(-2px);
        }

        /* 微信按钮的二维码弹窗 */
        .wechat-button-popup {
            position: absolute;
            bottom: calc(100% + 15px);
            right: 0;
            width: 180px;
            height: 180px;
            background: white;
            border-radius: 12px;
            padding: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .wechat-button-popup::after {
            content: '';
            position: absolute;
            bottom: -8px;
            right: 20px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-top: 8px solid white;
        }

        .wechat-button:hover .wechat-button-popup {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .wechat-button-popup img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        .scroll-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .scroll-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.6);
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
        }

        .scroll-to-top:active {
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .fixed-buttons {
                bottom: 140px;
                right: 20px;
            }

            .scroll-to-top,
            .wechat-button {
                width: 45px;
                height: 45px;
                font-size: 1rem;
            }

            .wechat-button {
                font-size: 1.1rem;
            }

            .scroll-to-top {
                font-size: 1rem;
            }

            .wechat-button-popup {
                width: 150px;
                height: 150px;
                right: -50px;
            }
        }

        /* 响应式设计 */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                gap: 1rem;
                font-size: 0.9rem;
            }
            
            .logo {
                font-size: 1.2rem;
            }
            
            .nav-container {
                padding: 0 1rem;
            }

            .wechat-qrcode {
                width: 150px;
                height: 150px;
                right: -50px;
            }
        }

        /* 滚动动画 */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="grid-background"></div>
    
    <!-- 导航栏 -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-trophy"></i> 王者荣耀查战力
            </div>
            <ul class="nav-links">
                <li><a href="#features">功能特色</a></li>
                <?php if (!empty($site_configs['wechat'])): ?>
                <li class="wechat-link">
                    <a href="javascript:void(0);" title="微信联系">
                        <i class="fab fa-weixin"></i> 微信
                    </a>
                    <div class="wechat-qrcode">
                        <img src="<?php echo htmlspecialchars($site_configs['wechat']); ?>" alt="微信二维码">
                    </div>
                </li>
                <?php endif; ?>
                <li><a href="admin/login.php">登录</a></li>
            </ul>
        </div>
    </nav>

    <!-- 主内容 -->
    <div class="main-content">
        <!-- 英雄区域 -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-star"></i> 专业后台管理系统
                </div>
                <h1 class="hero-title">王者荣耀查战力</h1>
                <p class="hero-subtitle">高效 · 安全 · 专业</p>
                <p class="hero-description">
                    提供完整的用户管理、商品管理、订单管理、教程管理等功能
                    支持数据统计、系统配置、FAQ管理等高级功能
                </p>
                <div class="btn-group">
                    <a href="admin/login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        进入管理系统
                    </a>
                    <a href="#features" class="btn btn-secondary">
                        <i class="fas fa-info-circle"></i>
                        了解更多
                    </a>
                </div>
            </div>
        </section>

        <!-- 功能特色 -->
        <section id="features" class="features">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title fade-in">系统功能</h2>
                    <p class="section-subtitle fade-in">强大的后台管理功能，让您轻松管理业务</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="feature-title">用户管理</h3>
                        <p class="feature-description">
                            完整的用户信息管理，支持用户注册、登录、权限控制等功能
                        </p>
                    </div>
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <h3 class="feature-title">商品管理</h3>
                        <p class="feature-description">
                            商品信息管理，支持商品分类、库存管理、价格设置等功能
                        </p>
                    </div>
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3 class="feature-title">订单管理</h3>
                        <p class="feature-description">
                            订单处理流程管理，支持订单状态跟踪、支付管理等功能
                        </p>
                    </div>
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h3 class="feature-title">教程管理</h3>
                        <p class="feature-description">
                            教程内容管理，支持教程分类、内容编辑、发布管理等功能
                        </p>
                    </div>
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <h3 class="feature-title">FAQ管理</h3>
                        <p class="feature-description">
                            常见问题管理，支持问题分类、答案编辑、排序管理等功能
                        </p>
                    </div>
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-cog"></i>
                        </div>
                        <h3 class="feature-title">系统配置</h3>
                        <p class="feature-description">
                            系统参数配置，支持网站设置、支付配置、邮件设置等功能
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- 页脚 -->
    <footer class="footer">
        <div class="footer-content">
            <h5>
                <i class="fas fa-trophy"></i> <?php echo htmlspecialchars($site_configs['site_name']); ?>
            </h5>
            <div class="footer-info">
                <?php if (!empty($site_configs['icp_number'])): ?>
                    <span>
                        <i class="fas fa-shield-alt"></i>
                        <a href="https://beian.miit.gov.cn/" target="_blank" rel="nofollow">
                            <?php echo htmlspecialchars($site_configs['icp_number']); ?>
                        </a>
                    </span>
                <?php endif; ?>
                <?php if (!empty($site_configs['beian_number'])): ?>
                    <span>
                        <i class="fas fa-shield"></i>
                        <a href="http://www.beian.gov.cn/portal/registerSystemInfo?recordcode=<?php echo urlencode($site_configs['beian_number']); ?>" target="_blank" rel="nofollow">
                            <?php echo htmlspecialchars($site_configs['beian_number']); ?>
                        </a>
                    </span>
                <?php endif; ?>
                <?php if (!empty($site_configs['contact_email'])): ?>
                    <span>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:<?php echo htmlspecialchars($site_configs['contact_email']); ?>">
                            <?php echo htmlspecialchars($site_configs['contact_email']); ?>
                        </a>
                    </span>
                <?php endif; ?>
                <?php if (!empty($site_configs['contact_phone'])): ?>
                    <span>
                        <i class="fas fa-phone"></i>
                        <a href="tel:<?php echo htmlspecialchars($site_configs['contact_phone']); ?>">
                            <?php echo htmlspecialchars($site_configs['contact_phone']); ?>
                        </a>
                    </span>
                <?php endif; ?>
            </div>
            <div class="footer-copyright">
                <?php echo htmlspecialchars($site_configs['copyright']); ?>
            </div>
        </div>
    </footer>

    <!-- 右下角固定按钮组 -->
    <?php if (!empty($site_configs['wechat'])): ?>
    <div class="fixed-buttons">
        <!-- 微信联系按钮 -->
        <button class="wechat-button" id="wechatButton" aria-label="微信联系" title="微信联系">
            <i class="fab fa-weixin"></i>
            <div class="wechat-button-popup">
                <img src="<?php echo htmlspecialchars($site_configs['wechat']); ?>" alt="微信二维码">
            </div>
        </button>
        <!-- 返回顶部按钮 -->
        <button class="scroll-to-top" id="scrollToTop" aria-label="返回顶部" title="返回顶部">
            <i class="fas fa-arrow-up"></i>
        </button>
    </div>
    <?php else: ?>
    <!-- 只有返回顶部按钮 -->
    <div class="fixed-buttons">
        <button class="scroll-to-top" id="scrollToTop" aria-label="返回顶部" title="返回顶部">
            <i class="fas fa-arrow-up"></i>
        </button>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // 导航栏滚动效果
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // 滚动动画
        function handleScrollAnimation() {
            const elements = document.querySelectorAll('.fade-in');
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('visible');
                }
            });
        }

        // 页面加载完成后执行
        document.addEventListener('DOMContentLoaded', function() {
            handleScrollAnimation();
        });

        // 滚动时执行
        window.addEventListener('scroll', handleScrollAnimation);

        // 平滑滚动
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // 返回顶部按钮
        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        if (scrollToTopBtn) {
            // 监听滚动事件，显示/隐藏按钮
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    scrollToTopBtn.classList.add('show');
                } else {
                    scrollToTopBtn.classList.remove('show');
                }
            });

            // 点击按钮返回顶部
            scrollToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    </script>
</body>
</html>
