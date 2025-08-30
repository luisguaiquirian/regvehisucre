/*
Navicat MySQL Data Transfer

Source Server         : localhost
Source Server Version : 50505
Source Host           : localhost:3306
Source Database       : regvehisucre

Target Server Type    : MYSQL
Target Server Version : 50505
File Encoding         : 65001

Date: 2020-05-29 17:07:03
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for gasolineras_despacho
-- ----------------------------
DROP TABLE IF EXISTS `gasolineras_despacho`;
CREATE TABLE `gasolineras_despacho` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_planificacion` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `placa` varchar(255) DEFAULT NULL,
  `litros_despachados` double DEFAULT NULL,
  `estado_plan` int(11) DEFAULT NULL,
  `cod_afiliado` varchar(255) DEFAULT NULL,
  `tipo_gasolina` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8;

-- ----------------------------
-- Records of gasolineras_despacho
-- ----------------------------
