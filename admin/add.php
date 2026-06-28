<?php
require './auth.php';
$page_title = '添加文章';
$active_menu = 'index';

if($_POST) {
    $category = $_POST['category'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $content = $_POST['content'] ?? '';
    $cover = '';

    // 处理图片上传
    if(!empty($_FILES['cover']['name'])) {
        $upload_dir = '../uploads/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
        $allow_ext = ['jpg','jpeg','png','gif','webp'];
        if(in_array(strtolower($ext), $allow_ext)) {
            $filename = time() . '_' . rand(1000,9999) . '.' . $ext;
            move_uploaded_file($_FILES['cover']['tmp_name'], $upload_dir . $filename);
            $cover = '/uploads/' . $filename;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO article (category, title, content, cover_image) VALUES (?,?,?,?)");
    $stmt->execute([$category, $title, $content, $cover]);
    
    header("Location: index.php");
    exit;
}

include './_header.php';
?>
<div class="admin-card">
    <div class="page-header">
        <h2>添加文章</h2>
        <a href="index.php" class="btn btn-default">返回列表</a>
    </div>
    <form method="post" enctype="multipart/form-data">
        <div class="form-item">
            <label>文章分类</label>
            <select name="category" required>
                <?php foreach($categories as $key => $name): ?>
                <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-item">
            <label>文章标题</label>
            <input type="text" name="title" required maxlength="200">
        </div>
        <div class="form-item">
            <label>封面图片</label>
            <input type="file" name="cover" accept="image/*">
            <div class="form-tip">建议尺寸 800*500px，支持 jpg/png/webp 格式</div>
        </div>
        <div class="form-item">
            <label>文章内容</label>
            <textarea name="content" rows="18" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">发布文章</button>
    </form>
</div>

<?php include './_footer.php'; ?>