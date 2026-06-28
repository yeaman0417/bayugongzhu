<?php
// 复用config中的会话，不重复启动
require '../config.php';

// 未登录跳转登录页
if(empty($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// 获取当前登录管理员信息
$stmt = $pdo->prepare("SELECT * FROM admin WHERE id = ? LIMIT 1");
$stmt->execute([$_SESSION['admin_id']]);
$admin_info = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$admin_info) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>