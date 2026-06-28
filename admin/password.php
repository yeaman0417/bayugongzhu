<?php
require './auth.php';
$page_title = '修改密码';
$active_menu = 'password';

$msg = '';
$msg_type = '';

if($_POST) {
    $old_pass = $_POST['old_password'] ?? '';
    $new_pass = $_POST['new_password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';
    
    if(!password_verify($old_pass, $admin_info['password'])) {
        $msg = '原密码错误';
        $msg_type = 'error';
    } elseif(strlen($new_pass) < 6) {
        $msg = '新密码长度不能少于6位';
        $msg_type = 'error';
    } elseif($new_pass != $confirm_pass) {
        $msg = '两次输入的新密码不一致';
        $msg_type = 'error';
    } else {
        $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE id = ?");
        $stmt->execute([$new_hash, $admin_info['id']]);
        
        $msg = '密码修改成功，请重新登录';
        $msg_type = 'success';
        
        // 退出重新登录
        session_destroy();
        header("refresh:2; url=login.php");
    }
}

include './_header.php';
?>
<div class="admin-card" style="max-width: 500px; margin: 0 auto;">
    <h2 style="margin-bottom:25px;">修改管理员密码</h2>
    <?php if($msg): ?>
    <div style="margin-bottom:20px; padding:10px 15px; border-radius:6px; background:<?php echo $msg_type=='success'?'#d4edda':'#f8d7da'; ?>; color:<?php echo $msg_type=='success'?'#155724':'#721c24'; ?>;">
        <?php echo $msg; ?>
    </div>
    <?php endif; ?>
    
    <form method="post">
        <div class="form-item">
            <label>原密码</label>
            <input type="password" name="old_password" required>
        </div>
        <div class="form-item">
            <label>新密码</label>
            <input type="password" name="new_password" required>
        </div>
        <div class="form-item">
            <label>确认新密码</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn btn-primary">确认修改</button>
    </form>
</div>

<?php include './_footer.php'; ?>