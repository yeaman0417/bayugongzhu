# 鲅鱼公主网站 PHP后台管理系统

基于方案3清新活力旅游风开发的完整PHP 8.2 + MySQL后台管理系统

## 项目结构

```
bayugongzhu_php/
├── install.sql          # 数据库安装文件
├── config.php           # 配置文件（已配置真实数据库信息）
├── index.php            # 前台首页
├── README.md            # 安装说明
└── admin/               # 后台管理目录
    ├── auth.php         # 权限验证
    ├── captcha.php      # GD验证码
    ├── login.php        # 登录页
    ├── index.php        # 后台首页（数据统计面板）
    ├── visitors.php     # 访客记录管理
    ├── settings.php     # 网站设置
    ├── password.php     # 修改密码
    └── logout.php       # 安全退出
```

## 数据库配置（已配置）

- **数据库名**: bayugongzhu_com
- **用户名**: bayugongzhu_com
- **密码**: 4i35aA3wcB5Hh8bs
- **主机**: localhost
- **字符集**: utf8mb4_unicode_ci

## 安装步骤

### 1. 导入数据库

```bash
mysql -ubayugongzhu_com -p4i35aA3wcB5Hh8bs bayugongzhu_com < install.sql
```

或通过phpMyAdmin导入 `install.sql` 文件

### 2. 上传文件

将所有文件上传到网站根目录，确保：
- PHP版本 >= 8.2
- 开启GD扩展（验证码需要）
- 开启PDO MySQL扩展
- 目录有写入权限（日志文件）

### 3. 访问后台

后台地址: `https://你的域名/admin/`

**默认账号**: admin
**默认密码**: admin123

> ⚠️ 登录后请立即修改默认密码！

## 功能说明

### 前台功能
- ✅ 完整的鲅鱼公主旅游网站展示
- ✅ 自动记录访客信息（IP、页面、时间、UA、来源）
- ✅ 动态读取网站设置（标题、描述、关键词、联系方式）
- ✅ 底部显示总访问量和今日访问量
- ✅ 自动更新访问统计

### 后台功能

#### 数据概览
- 总PV/UV/IP统计卡片
- 今日/昨日访问数据对比
- 最近7天访问趋势图表（Chart.js）
- 最新访客记录列表

#### 访客记录管理
- 分页显示所有访客记录
- 按IP/页面搜索筛选
- 显示详细访问信息

#### 网站设置
- 网站名称、标题、描述、关键词
- 联系电话、邮箱、地址
- 页脚版权信息
- 一键保存所有配置

#### 安全功能
- 用户名+密码+GD图形验证码登录
- CSRF Token防护
- password_hash BCrypt加密存储
- Session安全配置
- 密码修改功能

## 技术特性

- **PHP 8.2+** 严格类型声明
- **PDO预处理** 防SQL注入
- **htmlspecialchars** 防XSS攻击
- **GD库** 生成图形验证码
- **国内CDN** Tailwind CSS + Font Awesome (BootCDN)
- **响应式设计** 适配移动端
- **Chart.js** 数据可视化图表
- **自动访客统计** 无需手动操作

## 安全建议

1. 部署后立即修改默认管理员密码
2. 建议将admin目录改名增加安全性
3. 定期备份数据库
4. 开启HTTPS
5. 配置正确的文件权限

## CDN资源说明

所有资源均使用国内可访问CDN：
- Tailwind CSS: `https://cdn.tailwindcss.com`
- Font Awesome: `https://cdn.bootcdn.net/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css`
- Chart.js: `https://cdn.bootcdn.net/ajax/libs/Chart.js/4.4.0/chart.umd.min.js`

## 数据库表结构

1. **admin** - 管理员表
2. **site_settings** - 网站设置表
3. **visitor_logs** - 访客记录表
4. **visit_stats** - 访问统计表（按日期聚合）

## 支持

如有问题，请检查：
1. PHP版本是否 >= 8.2
2. GD扩展是否开启
3. PDO MySQL扩展是否开启
4. 数据库连接信息是否正确
5. 文件权限是否正确
