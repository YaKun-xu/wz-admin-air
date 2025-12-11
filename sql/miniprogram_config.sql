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

 Date: 11/12/2025 07:51:05
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for miniprogram_config
-- ----------------------------
DROP TABLE IF EXISTS `miniprogram_config`;
CREATE TABLE `miniprogram_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `app_name` varchar(100) NOT NULL COMMENT '小程序名称',
  `app_id` varchar(100) NOT NULL COMMENT '小程序AppID',
  `app_secret` varchar(200) NOT NULL COMMENT '小程序AppSecret',
  `is_active` tinyint(1) DEFAULT '1' COMMENT '是否启用',
  `login_enabled` tinyint(1) DEFAULT '1' COMMENT '是否开启登录功能',
  `phone_bind_required` tinyint(1) DEFAULT '1' COMMENT '是否需要绑定手机号:1=需要,0=不需要',
  `mch_id` varchar(32) DEFAULT NULL COMMENT '微信支付商户号',
  `pay_key` varchar(32) DEFAULT NULL COMMENT '微信支付API密钥',
  `pay_enabled` tinyint(1) DEFAULT '0' COMMENT '是否启用支付:1-是,0-否',
  `pay_notify_url` varchar(255) DEFAULT NULL COMMENT '支付回调地址',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `app_id` (`app_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COMMENT='小程序配置表';

SET FOREIGN_KEY_CHECKS = 1;
