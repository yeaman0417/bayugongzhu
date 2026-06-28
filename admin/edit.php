<?php
require './auth.php';
$page_title = '编辑文章';
$active_menu = 'index';

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM article WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$article) die("文章不存在");

if($_POST) {
    $category = $_POST['category'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $content = $_POST['content'] ?? '';
    $cover = $article['cover_image'];

    // 处理新上传图片
    if(!empty($_FILES['cover']['name'])) {
        $upload_dir = '../uploads/';
        $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
        $allow_ext = ['jpg','jpeg','png','gif','webp'];
        if(in_array(strtolower($ext), $allow_ext)) {
            $filename = time() . '_' . rand(1000,9999) . '.' . $ext;
            move_uploaded_file($_FILES['cover']['tmp_name'], $upload_dir . $filename);
            $cover = '/uploads/' . $filename;
        }
    }

    $stmt = $pdo->prepare("UPDATE article SET category=?, title=?, content=?, cover_image=? WHERE id=?");
    $stmt->execute([$category, $title, $content, $cover, $id]);
    
    header("Location: index.php");
    exit;
}

include './_header.php';
?>
<div class="admin-card">
    <div class="page-header">
        <h2>编辑文章</h2>
        <a href="index.php" class="btn btn-default">返回列表</a>
    </div>
    <form method="post" enctype="multipart/form-data">
        <div class="form-item">
            <label>文章分类</label>
            <select name="category" required>
                <?php foreach($categories as $key => $name): ?>
                <option value="<?php echo $key; ?>" <?php if($article['category']==$key) echo 'selected'; ?>>
                    <?php echo $name; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-item">
            <label>文章标题</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required maxlength="200">
        </div>
        <div class="form-item">
            <label>封面图片</label>
            <input type="file" name="cover" accept="image/*">
            <?php if($article['cover_image']): ?>
            <div style="margin-top:10px;">
                <img src="<?php echo $article['cover_image']; ?>" style="max-width:200px; border-radius:6px; border:1px solid #eee;">
            </div>
            <?php endif; ?>
            <div class="form-tip">不上传新图片则保留原有封面</div>
        </div>
        <div class="form-item">
            <label>文章内容</label>
            <textarea name="content" rows="18" required><?php echo htmlspecialchars($article['content']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">保存修改</button>
    </form>
</div>

<?php include './_footer.php'; ?>