-- ============================================
-- 鲅鱼公主网站数据库安装文件
-- 数据库名: bayugongzhu_com
-- 字符集: utf8mb4
-- 排序规则: utf8mb4_unicode_ci
-- ============================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 创建数据库
CREATE DATABASE IF NOT EXISTS `bayugongzhu_com` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bayugongzhu_com`;

-- --------------------------------------------
-- 1. 管理员表 admin
-- --------------------------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '管理员ID',
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '用户名',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '密码(BCrypt加密)',
  `login_time` int UNSIGNED DEFAULT NULL COMMENT '最后登录时间',
  `login_ip` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '最后登录IP',
  `create_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '创建时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='管理员表';

-- 插入默认管理员 (账号: admin 密码: admin123)
INSERT INTO `admin` (`username`, `password`, `create_time`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', UNIX_TIMESTAMP());

-- --------------------------------------------
-- 2. 网站设置表 site_settings
-- --------------------------------------------
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '设置ID',
  `site_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '鲅鱼公主' COMMENT '网站名称',
  `site_title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '鲅鱼公主-鲅鱼圈旅游官方指南 | 山海广场景区介绍 | 营口海滨旅游攻略' COMMENT '网站标题',
  `site_description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '鲅鱼公主官方旅游指南，提供辽宁营口鲅鱼圈山海广场、白沙湾、望儿山等景点介绍，鲅鱼圈美食推荐，温泉度假村攻略，一站式海滨旅游服务平台。' COMMENT '网站描述',
  `site_keywords` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '鲅鱼公主,鲅鱼圈旅游,营口旅游,山海广场,白沙湾,望儿山,鲅鱼圈美食,鲅鱼圈温泉,海滨旅游,辽宁旅游' COMMENT '网站关键词',
  `site_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '网站Logo',
  `contact_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0417-XXXXXXX' COMMENT '联系电话',
  `contact_email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info@bayugongzhu.com' COMMENT '联系邮箱',
  `contact_address` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '辽宁省营口市鲅鱼圈区山海广场景区' COMMENT '联系地址',
  `footer_copyright` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Copyright © 2011-2026 鲅鱼公主 · 营口鲅鱼圈旅游官方平台' COMMENT '页脚版权信息',
  `update_time` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='网站设置表';

-- 插入默认设置
INSERT INTO `site_settings` (`update_time`) VALUES (UNIX_TIMESTAMP());

-- --------------------------------------------
-- 3. 访客记录表 visitor_logs
-- --------------------------------------------
DROP TABLE IF EXISTS `visitor_logs`;
CREATE TABLE `visitor_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '记录ID',
  `ip` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '访客IP',
  `visit_time` int UNSIGNED NOT NULL COMMENT '访问时间',
  `page` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '访问页面',
  `user_agent` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '用户代理',
  `referer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '来源页面',
  `country` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '国家',
  `province` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '省份',
  `city` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '城市',
  PRIMARY KEY (`id`),
  KEY `ip` (`ip`),
  KEY `visit_time` (`visit_time`),
  KEY `page` (`page`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='访客记录表';

-- --------------------------------------------
-- 4. 访问统计表 visit_stats
-- --------------------------------------------
DROP TABLE IF EXISTS `visit_stats`;
CREATE TABLE `visit_stats` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT '统计ID',
  `date` date NOT NULL COMMENT '统计日期',
  `pv` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '页面浏览量',
  `uv` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '独立访客数',
  `ip_count` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '独立IP数',
  PRIMARY KEY (`id`),
  UNIQUE KEY `date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='访问统计表';

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- 安装完成说明
-- ============================================
-- 默认管理员账号: admin
-- 默认管理员密码: admin123
-- 请登录后及时修改默认密码
-- ============================================
