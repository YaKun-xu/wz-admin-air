<?php
session_start();

// 检查登录状态
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => '未授权访问']);
    exit;
}

// 设置响应头
header('Content-Type: application/json');

try {
    $cleared = [];
    
    // 清理PHP opcache
    if (function_exists('opcache_reset')) {
        opcache_reset();
        $cleared[] = 'PHP OPcache';
    }
    
    // 清理session文件
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
        $cleared[] = 'Session缓存';
    }
    
    // 清理临时文件
    $temp_dir = sys_get_temp_dir();
    $temp_files = glob($temp_dir . '/php*');
    $count = 0;
    foreach ($temp_files as $file) {
        if (is_file($file) && time() - filemtime($file) > 3600) { // 删除1小时前的临时文件
            @unlink($file);
            $count++;
        }
    }
    if ($count > 0) {
        $cleared[] = "临时文件 ({$count}个)";
    }
    
    // 清理.DS_Store文件
    $ds_files = [];
    exec('find . -name ".DS_Store" -type f 2>/dev/null', $ds_files);
    foreach ($ds_files as $file) {
        @unlink($file);
    }
    if (count($ds_files) > 0) {
        $cleared[] = ".DS_Store文件 (" . count($ds_files) . "个)";
    }
    
    echo json_encode([
        'success' => true, 
        'message' => '缓存清理完成',
        'cleared' => $cleared
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => '清理失败: ' . $e->getMessage()
    ]);
}
?>
