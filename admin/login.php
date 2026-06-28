<?php
require '../config.php';

// 已登录直接跳转
if(!empty($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if($_POST) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $captcha = $_POST['captcha'] ?? '';
    
    // 校验验证码
    if(strtolower($captcha) != strtolower($_SESSION['captcha'] ?? '')) {
        $error = '验证码错误';
    } else {
        // 查询管理员
        try {
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            $error = '数据库查询失败';
            $admin = false;
        }
        
        if($admin && password_verify($password, $admin['password'])) {
            // 适配int型时间戳字段，使用UNIX_TIMESTAMP()
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            try {
                $stmt = $pdo->prepare("UPDATE admin SET login_time = UNIX_TIMESTAMP(), login_ip = ? WHERE id = ?");
                $stmt->execute([$ip, $admin['id']]);
            } catch(PDOException $e) {
                // 更新登录信息失败不阻止登录
            }
            
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            unset($_SESSION['captcha']);
            
            header("Location: index.php");
            exit;
        } else {
            if(empty($error)) $error = '账号或密码错误';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>后台登录 - 鲅鱼圈公主管理后台</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f0f2f5; font-family: "Microsoft YaHei", sans-serif; }
        .login-wrap { width: 400px; margin: 120px auto; }
        .login-box { background: #fff; padding: 35px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
        .login-title { text-align: center; margin-bottom: 30px; font-size: 22px; color: #222; }
        .form-item { margin-bottom: 20px; }
        .form-item input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 15px; }
        .captcha-row { display: flex; gap: 10px; }
        .captcha-row input { flex: 1; }
        .captcha-img { height: 42px; border-radius: 6px; cursor: pointer; border: 1px solid #ddd; }
        .btn { width: 100%; padding: 12px; background: #007bff; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        .btn:hover { background: #0069d9; }
        .error-msg { color: #dc3545; margin-bottom: 15px; text-align: center; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-box">
            <h2 class="login-title">文章管理后台登录</h2>
            <?php if($error): ?><div class="error-msg"><?php echo $error; ?></div><?php endif; ?>
            <form method="post">
                <div class="form-item">
                    <input type="text" name="username" placeholder="管理员账号" required autocomplete="username" value="admin">
                </div>
                <div class="form-item">
                    <input type="password" name="password" placeholder="管理员密码" required autocomplete="current-password">
                </div>
                <div class="form-item">
                    <div class="captcha-row">
                        <input type="text" name="captcha" placeholder="验证码" required maxlength="4">
                        <img src="captcha.php" class="captcha-img" alt="验证码" onclick="this.src='captcha.php?'+Math.random()" title="点击刷新">
                    </div>
                </div>
                <button type="submit" class="btn">登 录</button>
            </form>
        </div>
    </div>
</body>
</html>