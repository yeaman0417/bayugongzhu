<?php
// 全局统一管理会话，避免重复启动报错
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 数据库配置
$db_host = '127.0.0.1';
$db_name = 'bayugongzhu_com';
$db_user = 'bayugongzhu_com';
$db_pwd = '4i35aA3wcB5Hh8bs';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pwd);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("数据库连接失败：" . $e->getMessage());
}

// 后台管理员账号（兼容旧版明文校验，新版已改用数据库哈希校验）
$admin_user = 'admin';
$admin_pass = 'admin123';

// 全部分类配置
$categories = [
    'meili' => '美丽传说',
    'wenhua' => '文化体验',
    'jingdian' => '热门景点',
    'meishi' => '美食推荐',
    'gonglve' => '旅游攻略'
];

// 后台登录校验函数
function check_login() {
    if(empty($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit;
    }
}
?>