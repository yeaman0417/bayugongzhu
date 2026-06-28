<?php 
include 'config.php';
$page_title = '鲅鱼公主 - 鲅鱼圈本地文化旅游指南';

// 读取各分类最新文章
$stmt_jingdian = $pdo->prepare("SELECT * FROM article WHERE category = 'jingdian' ORDER BY id DESC LIMIT 4");
$stmt_jingdian->execute();
$jingdian_list = $stmt_jingdian->fetchAll(PDO::FETCH_ASSOC);

$stmt_meishi = $pdo->prepare("SELECT * FROM article WHERE category = 'meishi' ORDER BY id DESC LIMIT 4");
$stmt_meishi->execute();
$meishi_list = $stmt_meishi->fetchAll(PDO::FETCH_ASSOC);

$stmt_meili = $pdo->prepare("SELECT * FROM article WHERE category = 'meili' ORDER BY id DESC LIMIT 3");
$stmt_meili->execute();
$meili_list = $stmt_meili->fetchAll(PDO::FETCH_ASSOC);

$stmt_wenhua = $pdo->prepare("SELECT * FROM article WHERE category = 'wenhua' ORDER BY id DESC LIMIT 3");
$stmt_wenhua->execute();
$wenhua_list = $stmt_wenhua->fetchAll(PDO::FETCH_ASSOC);

$stmt_gonglve = $pdo->prepare("SELECT * FROM article WHERE category = 'gonglve' ORDER BY id DESC LIMIT 4");
$stmt_gonglve->execute();
$gonglve_list = $stmt_gonglve->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>
<style>
/* 顶部Banner */
.banner {
    width: 100%;
    height: 500px;
    background: linear-gradient(135deg, #007bff 0%, #00d4ff 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-align: center;
    margin-bottom: 60px;
    position: relative;
    overflow: hidden;
}
.banner::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: url('https://bayugongzhu.com/uploads/fWpE8thmM.jpeg') center/cover no-repeat;
    opacity: 0.3;
}
.banner-content { position: relative; z-index: 2; }
.banner h1 { font-size: 52px; margin-bottom: 20px; text-shadow: 0 2px 10px rgba(0,0,0,0.3); }
.banner p { font-size: 20px; opacity: 0.95; max-width: 600px; margin: 0 auto; line-height: 1.8; }

/* 通用板块样式 */
.section { margin-bottom: 70px; }
.section-header { text-align: center; margin-bottom: 40px; }
.section-title { font-size: 32px; color: #222; margin-bottom: 10px; }
.section-subtitle { color: #888; font-size: 15px; }

/* 分类入口卡片 */
.category-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; }
.category-card {
    display: block; padding: 45px 15px; text-align: center; border-radius: 12px;
    text-decoration: none; color: #fff; font-size: 20px; font-weight: 500;
    transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}
.category-card:hover { transform: translateY(-8px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
.category-card:nth-child(1) { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.category-card:nth-child(2) { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
.category-card:nth-child(3) { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.category-card:nth-child(4) { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
.category-card:nth-child(5) { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
.category-card small { display: block; font-size: 13px; margin-top: 8px; opacity: 0.85; font-weight: normal; }

/* 图文卡片网格 */
.article-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; }
.article-card {
    background: #fff; border-radius: 10px; overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06); transition: all 0.3s ease;
    text-decoration: none; color: inherit; display: block;
}
.article-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
.card-cover { width: 100%; height: 180px; object-fit: cover; background: #f0f2f5; }
.card-body { padding: 18px; }
.card-title { font-size: 17px; margin-bottom: 10px; color: #222; line-height: 1.4;
    overflow: hidden; text-overflow: ellipsis; display: -webkit-box;
    -webkit-line-clamp: 2; -webkit-box-orient: vertical;
}
.card-desc { color: #777; font-size: 14px; line-height: 1.6;
    overflow: hidden; text-overflow: ellipsis; display: -webkit-box;
    -webkit-line-clamp: 2; -webkit-box-orient: vertical;
}

/* 双栏列表 */
.two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
.col-block h3 { font-size: 24px; margin-bottom: 25px; padding-left: 15px; border-left: 4px solid #007bff; }
.list-item {
    display: flex; justify-content: space-between; padding: 14px 0;
    border-bottom: 1px dashed #eee; text-decoration: none; color: #333; transition: color 0.2s;
}
.list-item:hover { color: #007bff; }
.list-item span:last-child { color: #aaa; font-size: 13px; flex-shrink: 0; margin-left: 20px; }

/* 查看更多按钮 */
.more-wrap { text-align: center; margin-top: 35px; }
.btn-more {
    display: inline-block; padding: 10px 35px; border: 1px solid #007bff;
    color: #007bff; border-radius: 25px; text-decoration: none; font-size: 15px; transition: all 0.3s;
}
.btn-more:hover { background: #007bff; color: #fff; }

/* 景区导航 */
.nav-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
.nav-card {
    background: #fff; padding: 25px 20px; border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06); transition: all 0.3s ease;
}
.nav-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.nav-card h4 { font-size: 18px; margin-bottom: 12px; color: #222; }
.nav-card p { color: #777; font-size: 14px; line-height: 1.6; margin-bottom: 15px; }
.nav-btn {
    display: inline-block; padding: 6px 15px; background: #f0f7ff; color: #007bff;
    border-radius: 20px; font-size: 13px; text-decoration: none; transition: all 0.2s;
}
.nav-btn:hover { background: #007bff; color: #fff; }

/* 联系&实用信息 */
.contact-wrap {
    display: grid; grid-template-columns: 1fr 1fr; gap: 40px;
    background: #fff; border-radius: 12px; padding: 40px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}
.contact-block h3 { font-size: 22px; margin-bottom: 25px; color: #222; }
.contact-item { display: flex; margin-bottom: 18px; line-height: 1.6; }
.contact-item-label { width: 80px; color: #888; flex-shrink: 0; }
.contact-item-value { color: #333; }
.traffic-list li {
    margin-bottom: 15px; line-height: 1.6; color: #333;
    padding-left: 15px; position: relative; list-style: none;
}
.traffic-list li::before {
    content: ''; position: absolute; left: 0; top: 8px;
    width: 6px; height: 6px; background: #007bff; border-radius: 50%;
}

/* 响应式适配 */
@media (max-width: 992px) {
    .banner { height: 350px; }
    .banner h1 { font-size: 36px; }
    .category-grid { grid-template-columns: repeat(2, 1fr); }
    .article-grid { grid-template-columns: repeat(2, 1fr); }
    .two-col { grid-template-columns: 1fr; }
    .nav-grid { grid-template-columns: repeat(2, 1fr); }
    .contact-wrap { grid-template-columns: 1fr; padding: 25px; }
}
</style>

<!-- 顶部Banner -->
<div class="banner">
    <div class="banner-content">
        <h1>鲅鱼圈 · 渤海明珠</h1>
        <p>山海相依，温泉康养，海鲜美食，民俗传说<br>一座让你来了就不想走的海滨小城</p>
    </div>
</div>

<!-- 五大分类入口 -->
<div class="section">
    <div class="category-grid">
        <a href="list.php?cate=jingdian" class="category-card">
            热门景点
            <small>打卡必去网红地标</small>
        </a>
        <a href="list.php?cate=meishi" class="category-card">
            美食推荐
            <small>舌尖上的海鲜盛宴</small>
        </a>
        <a href="list.php?cate=meili" class="category-card">
            美丽传说
            <small>聆听山海古老故事</small>
        </a>
        <a href="list.php?cate=wenhua" class="category-card">
            文化体验
            <small>感受地道渔乡风情</small>
        </a>
        <a href="list.php?cate=gonglve" class="category-card">
            旅游攻略
            <small>出行避坑实用指南</small>
        </a>
    </div>
</div>

<!-- 热门景点 -->
<div class="section">
    <div class="section-header">
        <h2 class="section-title">热门景点</h2>
        <p class="section-subtitle">山海广场 · 白沙湾 · 望儿山 · 熊岳温泉</p>
    </div>
    <div class="article-grid">
        <?php foreach($jingdian_list as $item): ?>
        <a href="detail.php?id=<?php echo $item['id']; ?>" class="article-card">
            <?php if($item['cover_image']): ?>
            <img src="<?php echo $item['cover_image']; ?>" class="card-cover" alt="<?php echo $item['title']; ?>">
            <?php else: ?>
            <div class="card-cover" style="display:flex;align-items:center;justify-content:center;color:#ccc;">暂无图片</div>
            <?php endif; ?>
            <div class="card-body">
                <h3 class="card-title"><?php echo $item['title']; ?></h3>
                <p class="card-desc"><?php echo mb_substr(strip_tags($item['content']), 0, 45); ?>...</p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <div class="more-wrap">
        <a href="list.php?cate=jingdian" class="btn-more">查看全部景点</a>
    </div>
</div>

<!-- 特色美食 -->
<div class="section">
    <div class="section-header">
        <h2 class="section-title">特色美食</h2>
        <p class="section-subtitle">海鲜盛宴 · 鲅鱼水饺 · 海蜇料理 · 本地烧烤</p>
    </div>
    <div class="article-grid">
        <?php foreach($meishi_list as $item): ?>
        <a href="detail.php?id=<?php echo $item['id']; ?>" class="article-card">
            <?php if($item['cover_image']): ?>
            <img src="<?php echo $item['cover_image']; ?>" class="card-cover" alt="<?php echo $item['title']; ?>">
            <?php else: ?>
            <div class="card-cover" style="display:flex;align-items:center;justify-content:center;color:#ccc;">暂无图片</div>
            <?php endif; ?>
            <div class="card-body">
                <h3 class="card-title"><?php echo $item['title']; ?></h3>
                <p class="card-desc"><?php echo mb_substr(strip_tags($item['content']), 0, 45); ?>...</p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <div class="more-wrap">
        <a href="list.php?cate=meishi" class="btn-more">查看全部美食</a>
    </div>
</div>

<!-- 美丽传说 + 文化体验 双栏 -->
<div class="section two-col">
    <div class="col-block">
        <h3>美丽传说</h3>
        <?php foreach($meili_list as $item): ?>
        <a href="detail.php?id=<?php echo $item['id']; ?>" class="list-item">
            <span><?php echo $item['title']; ?></span>
            <span><?php echo date('m-d', strtotime($item['create_time'])); ?></span>
        </a>
        <?php endforeach; ?>
        <div class="more-wrap" style="text-align:left; margin-top:20px;">
            <a href="list.php?cate=meili" class="btn-more">更多传说</a>
        </div>
    </div>
    <div class="col-block">
        <h3>文化体验</h3>
        <?php foreach($wenhua_list as $item): ?>
        <a href="detail.php?id=<?php echo $item['id']; ?>" class="list-item">
            <span><?php echo $item['title']; ?></span>
            <span><?php echo date('m-d', strtotime($item['create_time'])); ?></span>
        </a>
        <?php endforeach; ?>
        <div class="more-wrap" style="text-align:left; margin-top:20px;">
            <a href="list.php?cate=wenhua" class="btn-more">更多文化</a>
        </div>
    </div>
</div>

<!-- 旅游攻略 -->
<div class="section">
    <div class="section-header">
        <h2 class="section-title">实用旅游攻略</h2>
        <p class="section-subtitle">出行准备 · 最佳时节 · 避坑指南 · 行程规划</p>
    </div>
    <div class="article-grid">
        <?php foreach($gonglve_list as $item): ?>
        <a href="detail.php?id=<?php echo $item['id']; ?>" class="article-card">
            <?php if($item['cover_image']): ?>
            <img src="<?php echo $item['cover_image']; ?>" class="card-cover" alt="<?php echo $item['title']; ?>">
            <?php else: ?>
            <div class="card-cover" style="display:flex;align-items:center;justify-content:center;color:#ccc;">暂无图片</div>
            <?php endif; ?>
            <div class="card-body">
                <h3 class="card-title"><?php echo $item['title']; ?></h3>
                <p class="card-desc"><?php echo mb_substr(strip_tags($item['content']), 0, 45); ?>...</p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <div class="more-wrap">
        <a href="list.php?cate=gonglve" class="btn-more">查看全部攻略</a>
    </div>
</div>

<!-- 核心景区导航 -->
<div class="section">
    <div class="section-header">
        <h2 class="section-title">核心景区导航</h2>
        <p class="section-subtitle">一键直达，轻松规划出行路线</p>
    </div>
    <div class="nav-grid">
        <div class="nav-card">
            <h4>山海广场</h4>
            <p>鲅鱼圈区海滨公路<br>标志性海滨观景地</p>
            <a href="https://map.baidu.com/search/鲅鱼圈山海广场" target="_blank" class="nav-btn">导航前往</a>
        </div>
        <div class="nav-card">
            <h4>白沙湾黄金海岸</h4>
            <p>归州街道白沙湾村<br>辽南第一滩</p>
            <a href="https://map.baidu.com/search/白沙湾黄金海岸" target="_blank" class="nav-btn">导航前往</a>
        </div>
        <div class="nav-card">
            <h4>望儿山风景区</h4>
            <p>熊岳镇望儿山村<br>省级风景名胜区</p>
            <a href="https://map.baidu.com/search/望儿山风景区" target="_blank" class="nav-btn">导航前往</a>
        </div>
        <div class="nav-card">
            <h4>熊岳温泉度假区</h4>
            <p>熊岳镇温泉村<br>中国温泉之乡</p>
            <a href="https://map.baidu.com/search/熊岳温泉" target="_blank" class="nav-btn">导航前往</a>
        </div>
    </div>
</div>

<!-- 出行实用信息 -->
<div class="section">
    <div class="section-header">
        <h2 class="section-title">出行实用信息</h2>
        <p class="section-subtitle">全方位指南，解决你的出行疑问</p>
    </div>
    <div class="contact-wrap">
        <div class="contact-block">
            <h3>联系咨询</h3>
            <div class="contact-item">
                <div class="contact-item-label">咨询电话</div>
                <div class="contact-item-value">0417-xxxxxxx</div>
            </div>
            <div class="contact-item">
                <div class="contact-item-label">投诉建议</div>
                <div class="contact-item-value">0417-xxxxxxx</div>
            </div>
            <div class="contact-item">
                <div class="contact-item-label">开放时间</div>
                <div class="contact-item-value">全天开放（部分景区8:00-18:00）</div>
            </div>
            <div class="contact-item">
                <div class="contact-item-label">官方地址</div>
                <div class="contact-item-value">辽宁省营口市鲅鱼圈区</div>
            </div>
        </div>
        <div class="contact-block">
            <h3>交通指南</h3>
            <ul class="traffic-list">
                <li>高铁：鲅鱼圈站，出站后打车20分钟可达主城区</li>
                <li>自驾：沈海高速鲅鱼圈出口，直行5分钟进入城区</li>
                <li>公交：区内多条线路覆盖主要景区，2元/人次</li>
                <li>打车：起步价6元，城区内出行10元左右可达</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>