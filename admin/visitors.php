<?php
require './auth.php';
$page_title = '访客统计';
$active_menu = 'visitors';

// 统计数据（适配int型时间戳字段）
$total = $pdo->query("SELECT COUNT(*) FROM visitors")->fetchColumn();
$today = $pdo->query("SELECT COUNT(*) FROM visitors WHERE DATE(FROM_UNIXTIME(visit_time)) = CURDATE()")->fetchColumn();
$yesterday = $pdo->query("SELECT COUNT(*) FROM visitors WHERE DATE(FROM_UNIXTIME(visit_time)) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)")->fetchColumn();
$ip_count = $pdo->query("SELECT COUNT(DISTINCT ip) FROM visitors")->fetchColumn();

// 最近访问记录
$stmt = $pdo->query("SELECT * FROM visitors ORDER BY id DESC LIMIT 30");
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

include './_header.php';
?>
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-num"><?php echo $total; ?></div>
        <div class="stat-label">总访问量</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?php echo $today; ?></div>
        <div class="stat-label">今日访问</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?php echo $yesterday; ?></div>
        <div class="stat-label">昨日访问</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?php echo $ip_count; ?></div>
        <div class="stat-label">独立IP数</div>
    </div>
</div>

<div class="admin-card">
    <h2 style="margin-bottom:20px;">最近访问记录</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th width="60">ID</th>
                <th>访问IP</th>
                <th>访问页面</th>
                <th>浏览器信息</th>
                <th width="170">访问时间</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($list as $item): ?>
            <tr>
                <td><?php echo $item['id']; ?></td>
                <td><?php echo htmlspecialchars($item['ip']); ?></td>
                <td><?php echo htmlspecialchars($item['page']); ?></td>
                <td style="font-size:13px; color:#666;"><?php echo htmlspecialchars($item['user_agent']); ?></td>
                <td><?php echo date('Y-m-d H:i:s', $item['visit_time']); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($list)): ?>
            <tr><td colspan="5" style="text-align:center; color:#999; padding:40px 0;">暂无访问记录</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include './_footer.php'; ?>