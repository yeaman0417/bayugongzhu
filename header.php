<?php
require_once __DIR__ . '/config.php';

// ========== 容错版访客统计 ==========
try {
    $visit_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $visit_page = $_SERVER['REQUEST_URI'] ?? '/';
    $visit_ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $repeat_interval = 60; // 同IP同页面60秒内只记录1次

    $checkStmt = $pdo->prepare("SELECT id FROM visitors WHERE ip = ? AND page = ? AND visit_time > ? LIMIT 1");
    $checkStmt->execute([$visit_ip, $visit_page, time() - $repeat_interval]);
    $hasRecord = $checkStmt->fetchColumn();

    if (!$hasRecord) {
        $insertStmt = $pdo->prepare("INSERT INTO visitors (ip, page, visit_time, user_agent) VALUES (?, ?, ?, ?)");
        $insertStmt->execute([$visit_ip, $visit_page, time(), $visit_ua]);
    }
} catch (PDOException $e) {
    // 统计异常静默处理，绝不影响主页面渲染
}

// ========== 读取站点配置（与数据库、后台设置完全对齐） ==========
$setting = [
    'site_name'        => '鲅鱼公主',
    'site_title'       => '鲅鱼公主-鲅鱼圈旅游官方指南|山海广场景区介绍|营口海滨旅游攻略',
    'site_description' => '鲅鱼公主官方旅游指南，提供辽宁营口鲅鱼圈山海广场、白沙湾、望儿山等景点介绍，鲅鱼圈美食推荐，温泉度假村攻略，一站式海滨旅游服务平台。',
    'site_keywords'    => '鲅鱼公主,鲅鱼圈旅游,营口旅游,山海广场,白沙湾,望儿山,鲅鱼圈美食,鲅鱼圈温泉,海滨旅游,辽宁旅游',
    'site_logo'        => '',
    'contact_phone'    => '0417-XXXXXXX',
    'contact_email'    => 'info@bayugongzhu.com',
    'contact_address'  => '辽宁省营口市鲅鱼圈区山海广场景区',
    'footer_copyright' => 'Copyright © 2011-2026 鲅鱼公主·营口鲅鱼圈旅游官方平台',
    'update_time'      => 0
];

try {
    $stmt = $pdo->prepare("SELECT * FROM site_settings WHERE id = 1 LIMIT 1");
    $stmt->execute();
    $db_setting = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($db_setting) {
        $setting = array_merge($setting, $db_setting);
    }
} catch (PDOException $e) {
    // 读取失败使用默认值兜底，不影响页面正常访问
}

// 页面标题处理：子页面自定义标题 + 站点主名称
$final_title = isset($page_title)
    ? $page_title . ' - ' . $setting['site_name']
    : $setting['site_title'];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($setting['site_description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($setting['site_keywords']); ?>">
    <title><?php echo htmlspecialchars($final_title); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: "Microsoft YaHei", sans-serif; 
            color: #333; 
            line-height: 1.6; 
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        /* 顶部导航 */
        .header { 
            background: #fff; 
            border-bottom: 1px solid #eee; 
            padding: 15px 0; 
            position: sticky; 
            top: 0; 
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            flex-shrink: 0;
        }
        .nav { 
            max-width: 1200px; 
            margin: 0 auto; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 0 20px;
        }
        .logo { 
            font-size: 24px; 
            font-weight: bold; 
            color: #007bff; 
            text-decoration: none;
        }
        .nav-menu a { 
            margin-left: 28px; 
            color: #333; 
            text-decoration: none; 
            font-size: 16px; 
            transition: color 0.2s;
        }
        .nav-menu a:hover { color: #007bff; }

        /* 主内容区 */
        .main { 
            max-width: 1200px; 
            width: 100%;
            margin: 0 auto; 
            padding: 0 20px;
            flex: 1;
        }

        /* 页脚统一样式（集中管理，避免变形） */
        .footer {
            background: #2c3e50;
            color: #aaa;
            padding: 35px 0;
            margin-top: 60px;
            width: 100%;
            flex-shrink: 0;
        }
        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            text-align: center;
        }
        .footer-copyright {
            font-size: 14px;
            margin-bottom: 10px;
            color: #bbb;
            line-height: 1.6;
        }
        .footer-contact {
            font-size: 13px;
            color: #888;
            line-height: 1.6;
        }

        /* 响应式适配 */
        @media (max-width: 768px) {
            .nav { flex-wrap: wrap; gap: 10px; justify-content: center; }
            .nav-menu a { margin: 0 10px; font-size: 14px; }
            .logo { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="nav">
            <a href="/" class="logo"><?php echo htmlspecialchars($setting['site_name']); ?></a>
            <div class="nav-menu">
                <a href="/">首页</a>
                <a href="/list.php?cate=jingdian">热门景点</a>
                <a href="/list.php?cate=meishi">美食推荐</a>
                <a href="/list.php?cate=meili">美丽传说</a>
                <a href="/list.php?cate=wenhua">文化体验</a>
                <a href="/list.php?cate=gonglve">旅游攻略</a>
            </div>
        </div>
    </div>
    <div class="main">