<?php
require './auth.php';
$page_title = '文章管理';
$active_menu = 'index';

// ========== 统计数据（时间戳范围统计，彻底解决时区偏差） ==========
// 计算当日/昨日起止时间戳（与埋点的time()时区完全一致）
$today_start = strtotime(date('Y-m-d 00:00:00'));
$today_end = $today_start + 86400;
$yesterday_start = strtotime(date('Y-m-d 00:00:00', strtotime('-1 day')));
$yesterday_end = $yesterday_start + 86400;

// 文章总数
$total_article = $pdo->query("SELECT COUNT(*) FROM article")->fetchColumn();
// 内容分类数
$total_category = count($categories);
// 累计访问量
$total_visitors = $pdo->query("SELECT COUNT(*) FROM visitors")->fetchColumn();
// 今日访问量
$stmt_today = $pdo->prepare("SELECT COUNT(*) FROM visitors WHERE visit_time >= ? AND visit_time < ?");
$stmt_today->execute([$today_start, $today_end]);
$today_visitors = $stmt_today->fetchColumn();

// 文章列表
$stmt = $pdo->query("SELECT * FROM article ORDER BY id DESC LIMIT 20");
$article_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

include './_header.php';
?>
<!-- 数据概览 -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-num"><?php echo $total_article; ?></div>
        <div class="stat-label">文章总数</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?php echo $total_category; ?></div>
        <div class="stat-label">内容分类</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?php echo $total_visitors; ?></div>
        <div class="stat-label">累计访问量</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?php echo $today_visitors; ?></div>
        <div class="stat-label">今日访问</div>
    </div>
</div>

<div class="admin-card">
    <div class="page-header">
        <h2>文章列表</h2>
        <a href="add.php" class="btn btn-primary">+ 添加文章</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th width="60">ID</th>
                <th width="120">分类</th>
                <th>标题</th>
                <th width="80">封面</th>
                <th width="160">发布时间</th>
                <th width="140">操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($article_list as $item): ?>
            <tr>
                <td><?php echo $item['id']; ?></td>
                <td><?php echo $categories[$item['category']] ?? $item['category']; ?></td>
                <td><?php echo htmlspecialchars($item['title']); ?></td>
                <td><?php echo $item['cover_image'] ? '有' : '无'; ?></td>
                <td><?php echo $item['create_time']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $item['id']; ?>" class="link-edit">编辑</a>
                    <a href="delete.php?id=<?php echo $item['id']; ?>" class="link-del" onclick="return confirm('确定删除该文章？')">删除</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($article_list)): ?>
            <tr><td colspan="6" style="text-align:center; color:#999; padding:40px 0;">暂无文章，点击右上角添加</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include './_footer.php'; ?>