/*
 Navicat MySQL Dump SQL

 Source Server         : 1panel
 Source Server Type    : MySQL
 Source Server Version : 50744 (5.7.44)
 Source Host           : localhost:3306
 Source Schema         : zhanliair

 Target Server Type    : MySQL
 Target Server Version : 50744 (5.7.44)
 File Encoding         : 65001

 Date: 11/12/2025 08:18:24
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for website_configs
-- ----------------------------
DROP TABLE IF EXISTS `website_configs`;
CREATE TABLE `website_configs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `config_key` varchar(100) NOT NULL COMMENT '配置键名',
  `config_label` varchar(100) DEFAULT NULL COMMENT '中文标签',
  `config_value` text COMMENT '配置值',
  `config_type` varchar(50) DEFAULT 'text' COMMENT '配置类型',
  `is_required` tinyint(1) DEFAULT '0' COMMENT '是否必填',
  `help_text` text COMMENT '帮助说明',
  `category` varchar(50) DEFAULT 'basic' COMMENT '配置分类',
  `sort_order` int(11) DEFAULT '0' COMMENT '排序',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_key` (`config_key`),
  KEY `idx_category` (`category`),
  KEY `idx_sort` (`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COMMENT='网站信息配置表';

-- ----------------------------
-- Records of website_configs
-- ----------------------------
BEGIN;
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 'name', '网站名称', '王者荣耀查战力系统', 'text', 1, '显示在网站标题和页面头部', 'basic', 1, '2025-09-11 15:25:00', '2025-12-11 08:11:45');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 'description', '网站描述', '专业的王者荣耀战力查询平台，提供准确的英雄战力数据查询服务，支持多服务器查询，让您轻松了解自己的游戏实力。', 'textarea', 1, '用于SEO和页面描述', 'basic', 2, '2025-09-11 15:25:00', '2025-12-11 08:11:42');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 'keywords', '关键词', '王者荣耀,战力查询,英雄战力,段位查询,游戏数据,王者荣耀助手', 'text', 0, 'SEO关键词，用逗号分隔', 'basic', 3, '2025-09-11 15:25:01', '2025-12-11 08:11:39');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 'logo', '网站Logo', 'https://cdn.yixinzy.cn/logo/wangzhe-logo.png', 'url', 0, '网站Logo图片地址', 'basic', 4, '2025-09-11 15:25:01', '2025-12-11 08:11:33');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 'favicon', '网站图标', 'https://cdn.yixinzy.cn/favicon/wangzhe.ico', 'url', 0, '网站favicon图标地址', 'basic', 5, '2025-09-11 15:25:01', '2025-12-11 08:11:36');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 'contact_email', '联系邮箱', 'admin@xgemail.cn', 'email', 1, '客服联系邮箱', 'contact', 1, '2025-09-11 15:25:01', '2025-11-06 12:04:19');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 'url', '网站域名', 'zhaixingge.net', 'tel', 1, '网站域名', 'contact', 2, '2025-09-11 15:25:01', '2025-11-06 12:04:19');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (9, 'wechat', '微信', 'https://picture.zhaixingge.net/v/1/690df8970c400.jpg', 'text', 0, '客服微信号', 'contact', 3, '2025-09-11 15:25:01', '2025-12-11 08:18:12');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (10, 'qq', 'QQ号', '888888888', 'text', 0, '客服QQ号', 'contact', 4, '2025-09-11 15:25:01', '2025-12-11 08:13:59');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (14, 'number', 'ICP备案号', '京ICP备2024000001号-1', 'text', 0, 'ICP备案号', 'company', 3, '2025-09-11 15:25:01', '2025-12-11 08:14:07');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (15, 'beian_number', '公安备案号', '京公网安备11010502012345号', 'text', 0, '公安备案号', 'company', 4, '2025-09-11 15:25:01', '2025-11-06 12:04:19');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (16, 'copyright', '版权信息', '© 2024 王者荣耀查战力系统 版权所有 | 京ICP备2024000001号-1', 'text', 0, '版权声明', 'company', 5, '2025-09-11 15:25:01', '2025-11-06 12:04:19');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (19, 'about_us', '关于我们', '我们是一家专注于游戏数据查询服务的科技公司，致力于为玩家提供准确、及时的游戏数据查询服务。我们的团队由资深游戏开发者和数据分析师组成，拥有丰富的游戏行业经验和技术实力。', 'textarea', 0, '公司介绍和业务说明', 'legal', 3, '2025-09-11 15:25:02', '2025-11-06 12:04:19');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (23, 'site_url', '网站地址', 'http://localhost:8080', 'text', 0, NULL, 'basic', 4, '2025-12-11 07:57:55', '2025-12-11 07:57:55');
INSERT INTO `website_configs` (`id`, `config_key`, `config_label`, `config_value`, `config_type`, `is_required`, `help_text`, `category`, `sort_order`, `created_at`, `updated_at`) VALUES (25, 'contact_phone', '联系电话', '400-123-4567', 'tel', 0, NULL, 'contact', 6, '2025-12-11 07:57:55', '2025-12-11 07:57:55');
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
