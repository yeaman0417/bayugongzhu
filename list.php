<?php 
include 'config.php';
$cate_key = $_GET['cate'] ?? '';
if(!isset($categories[$cate_key])) {
    header("Location: index.php");
    exit;
}
$cate_name = $categories[$cate_key];
$page_title = $cate_name . ' - 鲅鱼圈公主';

$stmt = $pdo->prepare("SELECT * FROM article WHERE category = ? ORDER BY id DESC");
$stmt->execute([$cate_key]);
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>
<style>
    .page-head { margin: 40px 0 30px; padding-bottom: 15px; border-bottom: 2px solid #007bff; display: inline-block; }
    .page-title { font-size: 28px; color: #222; }
    .article-list { display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; }
    .article-item {
        display: flex; gap: 15px; padding: 20px; background: #fff;
        border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        text-decoration: none; color: inherit; transition: all 0.3s;
    }
    .article-item:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    .article-cover { width: 180px; height: 120px; object-fit: cover; border-radius: 6px; flex-shrink: 0; }
    .article-info { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
    .article-title { font-size: 19px; margin-bottom: 8px; color: #222; }
    .article-desc { color: #666; font-size: 14px; flex: 1; overflow: hidden; line-height: 1.6; }
    .article-time { color: #999; font-size: 13px; margin-top: 8px; }
    .empty-tip { text-align: center; color: #999; padding: 80px 0; }

    @media (max-width: 768px) {
        .article-list { grid-template-columns: 1fr; }
        .article-cover { width: 120px; height: 90px; }
    }
</style>

<div class="page-head">
    <h2 class="page-title"><?php echo $cate_name; ?></h2>
</div>

<?php if(empty($list)): ?>
    <div class="empty-tip">暂无内容，敬请期待</div>
<?php else: ?>
<div class="article-list">
    <?php foreach($list as $item): ?>
    <a href="detail.php?id=<?php echo $item['id']; ?>" class="article-item">
        <?php if($item['cover_image']): ?>
        <img src="<?php echo $item['cover_image']; ?>" class="article-cover" alt="<?php echo $item['title']; ?>">
        <?php else: ?>
        <div style="width:180px; height:120px; background:#f5f7fa; border-radius:6px; flex-shrink:0; display:flex; align-items:center; justify-content:center; color:#ccc;">暂无封面</div>
        <?php endif; ?>
        <div class="article-info">
            <h3 class="article-title"><?php echo $item['title']; ?></h3>
            <p class="article-desc"><?php echo mb_substr(strip_tags($item['content']), 0, 60); ?>...</p>
            <div class="article-time">发布时间：<?php echo date('Y-m-d', strtotime($item['create_time'])); ?></div>
        </div>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>