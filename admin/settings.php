<?php
require './auth.php';
$page_title = '系统设置';
$active_menu = 'settings';

// 读取站点配置（固定id=1的单条记录）
$stmt = $pdo->prepare("SELECT * FROM site_settings WHERE id = 1 LIMIT 1");
$stmt->execute();
$setting = $stmt->fetch(PDO::FETCH_ASSOC);

// 处理保存提交
$save_msg = '';
$save_type = '';
if($_POST) {
    $site_name = trim($_POST['site_name'] ?? '');
    $site_title = trim($_POST['site_title'] ?? '');
    $site_description = trim($_POST['site_description'] ?? '');
    $site_keywords = trim($_POST['site_keywords'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');
    $contact_address = trim($_POST['contact_address'] ?? '');
    $footer_copyright = trim($_POST['footer_copyright'] ?? '');
    
    try {
        // 更新配置，update_time存入int型时间戳
        $updateStmt = $pdo->prepare("UPDATE site_settings SET 
            site_name = ?, 
            site_title = ?, 
            site_description = ?, 
            site_keywords = ?, 
            contact_phone = ?, 
            contact_email = ?, 
            contact_address = ?, 
            footer_copyright = ?, 
            update_time = ? 
            WHERE id = 1");
        $updateStmt->execute([
            $site_name,
            $site_title,
            $site_description,
            $site_keywords,
            $contact_phone,
            $contact_email,
            $contact_address,
            $footer_copyright,
            time()
        ]);
        
        $save_msg = '设置保存成功';
        $save_type = 'success';
        // 重新读取最新配置
        $stmt = $pdo->prepare("SELECT * FROM site_settings WHERE id = 1 LIMIT 1");
        $stmt->execute();
        $setting = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $save_msg = '保存失败：' . $e->getMessage();
        $save_type = 'error';
    }
}

include './_header.php';
?>
<div class="admin-card">
    <h2 style="margin-bottom:25px;">系统设置</h2>
    <?php if($save_msg): ?>
    <div style="margin-bottom:20px; padding:10px 15px; border-radius:6px; background:<?php echo $save_type=='success'?'#d4edda':'#f8d7da'; ?>; color:<?php echo $save_type=='success'?'#155724':'#721c24'; ?>;">
        <?php echo $save_msg; ?>
    </div>
    <?php endif; ?>
    
    <form method="post">
        <div class="form-item">
            <label>网站名称</label>
            <input type="text" name="site_name" value="<?php echo htmlspecialchars($setting['site_name'] ?? ''); ?>" maxlength="100">
        </div>
        <div class="form-item">
            <label>网站标题（SEO标题）</label>
            <input type="text" name="site_title" value="<?php echo htmlspecialchars($setting['site_title'] ?? ''); ?>" maxlength="200">
        </div>
        <div class="form-item">
            <label>网站描述（SEO描述）</label>
            <textarea name="site_description" rows="3" maxlength="500"><?php echo htmlspecialchars($setting['site_description'] ?? ''); ?></textarea>
        </div>
        <div class="form-item">
            <label>网站关键词（英文逗号分隔）</label>
            <input type="text" name="site_keywords" value="<?php echo htmlspecialchars($setting['site_keywords'] ?? ''); ?>" maxlength="300">
        </div>
        <div class="form-item">
            <label>联系电话</label>
            <input type="text" name="contact_phone" value="<?php echo htmlspecialchars($setting['contact_phone'] ?? ''); ?>" maxlength="30">
        </div>
        <div class="form-item">
            <label>联系邮箱</label>
            <input type="email" name="contact_email" value="<?php echo htmlspecialchars($setting['contact_email'] ?? ''); ?>" maxlength="100">
        </div>
        <div class="form-item">
            <label>联系地址</label>
            <input type="text" name="contact_address" value="<?php echo htmlspecialchars($setting['contact_address'] ?? ''); ?>" maxlength="200">
        </div>
        <div class="form-item">
            <label>页脚版权信息</label>
            <input type="text" name="footer_copyright" value="<?php echo htmlspecialchars($setting['footer_copyright'] ?? ''); ?>" maxlength="200">
        </div>
        <button type="submit" class="btn btn-primary">保存设置</button>
    </form>
</div>

<?php include './_footer.php'; ?>