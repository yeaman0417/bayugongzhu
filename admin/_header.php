<?php
if(!isset($page_title)) $page_title = '管理后台';
if(!isset($active_menu)) $active_menu = 'index';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - 鲅鱼圈公主管理后台</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Microsoft YaHei", sans-serif; color: #333; line-height: 1.6; background: #f0f2f5; }
        
        /* 顶部导航 */
        .admin-header { background: #fff; border-bottom: 2px solid #007bff; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .admin-nav { max-width: 1200px; margin: 0 auto; padding: 0 20px; height: 60px; display: flex; justify-content: space-between; align-items: center; }
        .admin-logo { font-size: 18px; font-weight: bold; color: #007bff; text-decoration: none; }
        .admin-menu a { margin-left: 25px; color: #555; text-decoration: none; font-size: 15px; transition: color 0.2s; }
        .admin-menu a:hover, .admin-menu a.active { color: #007bff; font-weight: 500; }
        
        /* 主内容区 */
        .admin-main { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .page-header h2 { font-size: 22px; color: #222; }
        
        /* 卡片容器 */
        .admin-card { background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 20px; }
        
        /* 按钮 */
        .btn { padding: 8px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; transition: background 0.2s; }
        .btn-primary { background: #007bff; color: #fff; }
        .btn-primary:hover { background: #0069d9; }
        .btn-default { background: #6c757d; color: #fff; }
        .btn-default:hover { background: #5a6268; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-danger:hover { background: #c82333; }
        
        /* 表格 */
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th, .admin-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        .admin-table th { background: #f8f9fa; font-weight: 600; color: #222; }
        .admin-table tr:hover { background: #f8f9fa; }
        .link-edit { color: #007bff; text-decoration: none; margin-right: 12px; }
        .link-del { color: #dc3545; text-decoration: none; }
        
        /* 表单 */
        .form-item { margin-bottom: 20px; }
        .form-item label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-item input, .form-item select, .form-item textarea { 
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; box-sizing: border-box;
        }
        .form-item textarea { resize: vertical; min-height: 120px; }
        .form-tip { color: #999; font-size: 13px; margin-top: 5px; }
        
        /* 统计卡片 */
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-num { font-size: 32px; font-weight: bold; color: #007bff; margin-bottom: 5px; }
        .stat-label { color: #888; font-size: 14px; }
        
        /* 底部 */
        .admin-footer { text-align: center; color: #999; padding: 20px 0; font-size: 13px; margin-top: 20px; }
        
        /* 响应式 */
        @media (max-width: 992px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .admin-menu a { margin-left: 15px; font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="admin-nav">
            <a href="index.php" class="admin-logo">鲅鱼公主 · 管理后台</a>
            <div class="admin-menu">
                <a href="index.php" class="<?php echo $active_menu=='index'?'active':''; ?>">文章管理</a>
                <a href="visitors.php" class="<?php echo $active_menu=='visitors'?'active':''; ?>">访客统计</a>
                <a href="settings.php" class="<?php echo $active_menu=='settings'?'active':''; ?>">系统设置</a>
                <a href="password.php" class="<?php echo $active_menu=='password'?'active':''; ?>">修改密码</a>
                <a href="../index.php" target="_blank">前台首页</a>
                <a href="logout.php">退出登录</a>
            </div>
        </div>
    </div>
    <div class="admin-main">