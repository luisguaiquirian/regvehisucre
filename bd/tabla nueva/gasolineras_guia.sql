/*
Navicat MySQL Data Transfer

Source Server         : localhost
Source Server Version : 50505
Source Host           : localhost:3306
Source Database       : regvehisucre

Target Server Type    : MYSQL
Target Server Version : 50505
File Encoding         : 65001

Date: 2020-05-19 14:56:41
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for gasolineras_guia
-- ----------------------------
DROP TABLE IF EXISTS `gasolineras_guia`;
CREATE TABLE `gasolineras_guia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nro_guia` varchar(255) DEFAULT '0',
  `cantidad` float DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `id_almacen` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of gasolineras_guia
-- ----------------------------
INSERT INTO `gasolineras_guia` VALUES ('4', 'GDFGFDGDFG', '100', '2020-05-19', '35');
