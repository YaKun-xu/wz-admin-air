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

 Date: 11/12/2025 07:51:22
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for admin_users
-- ----------------------------
DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `login_name` varchar(50) NOT NULL DEFAULT '',
  `email` varchar(100) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `qq` varchar(20) DEFAULT NULL,
  `avatar_url` varchar(500) DEFAULT NULL COMMENT '头像URL',
  `status` tinyint(4) DEFAULT '1',
  `last_login` timestamp NULL DEFAULT NULL,
  `login_count` int(11) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of admin_users
-- ----------------------------
BEGIN;
INSERT INTO `admin_users` (`id`, `username`, `login_name`, `email`, `avatar`, `password`, `qq`, `avatar_url`, `status`, `last_login`, `login_count`) VALUES (1, '莲', 'admin', '', '', '$2y$10$NECvYmIywKBnqAJBbdouwe7MjzYGchJJXeWZtZBtb1f6m7JWkx9gm', NULL, 'https://q1.qlogo.cn/g?b=qq&nk=48852595&s=640', 1, '2025-12-11 07:49:11', 1);
COMMIT;

SET FOREIGN_KEY_CHECKS = 1;
