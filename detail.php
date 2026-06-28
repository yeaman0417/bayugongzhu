<?php 
include 'config.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM article WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$article) {
    header("HTTP/1.1 404 Not Found");
    die("文章不存在");
}
$cate_name = $categories[$article['category']] ?? '';
$page_title = $article['title'] . ' - 鲅鱼圈公主';

include 'header.php';
?>
<style>
    .detail-wrap { max-width: 850px; margin: 40px auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 3px 15px rgba(0,0,0,0.05); }
    .detail-title { font-size: 30px; text-align: center; margin-bottom: 20px; color: #222; }
    .detail-meta { text-align: center; color: #999; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee; font-size: 14px; }
    .detail-meta a { color: #007bff; text-decoration: none; }
    .detail-cover { width: 100%; max-height: 450px; object-fit: cover; border-radius: 10px; margin-bottom: 30px; }
    .detail-content { font-size: 17px; line-height: 2; color: #333; }
    .detail-content p { margin-bottom: 20px; }
    .back-btn { display: inline-block; margin-top: 40px; color: #007bff; text-decoration: none; }

    @media (max-width: 768px) {
        .detail-wrap { padding: 25px; }
        .detail-title { font-size: 24px; }
    }
</style>

<div class="detail-wrap">
    <h1 class="detail-title"><?php echo $article['title']; ?></h1>
    <div class="detail-meta">
        分类：<a href="list.php?cate=<?php echo $article['category']; ?>"><?php echo $cate_name; ?></a>
        &nbsp;&nbsp;|&nbsp;&nbsp;
        发布时间：<?php echo date('Y年m月d日', strtotime($article['create_time'])); ?>
    </div>

    <?php if($article['cover_image']): ?>
    <img src="<?php echo $article['cover_image']; ?>" class="detail-cover" alt="">
    <?php endif; ?>

    <div class="detail-content">
        <?php echo nl2br($article['content']); ?>
    </div>

    <a href="list.php?cate=<?php echo $article['category']; ?>" class="back-btn">← 返回<?php echo $cate_name; ?>列表</a>
</div>

<?php include 'footer.php'; ?>