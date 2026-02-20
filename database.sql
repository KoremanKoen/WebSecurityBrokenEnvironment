DROP DATABASE IF EXISTS Bakery;
CREATE DATABASE Bakery;
GRANT SELECT on Bakery.* TO 'lab3user'@'%';
FLUSH PRIVILEGES;

use Bakery;

DROP TABLE IF EXISTS `Customers`;

CREATE TABLE `Customers` (
  `id` mediumint(8) unsigned NOT NULL auto_increment,
  `name` varchar(255) default NULL,
  `email` varchar(255) default NULL,
  PRIMARY KEY (`id`)
) AUTO_INCREMENT=1;

INSERT INTO `Customers` (`id`,`name`,`email`) VALUES (1,"KoenK","koen.koreman@howest.be."),(2,"AnnA","ann.audenaert@howest.be"),(3,"MissM",""),(4,"DouweDB","douwe.de.bock@howest.be"),(5,"GuyVE","guy.van.eeckhout@howest.be"),(6,"DaanK",""),(7,"PepijnK","");

DROP TABLE IF EXISTS `Products`;
CREATE TABLE `Products` (
  `id` mediumint(8) unsigned NOT NULL auto_increment,
  `name` varchar(255) default NULL,
  `image` varchar(255) default NULL,
  PRIMARY KEY (`id`)
) AUTO_INCREMENT=1;

INSERT INTO `Products` (`id`,`name`,`image`) VALUES (1, "Raspberry Pie", "Raspberry.png"), (2, "Boule De Berlin", "Boule.png"), (3, "Strawberry Pie", "Strawberry.png"), (4, "Fruit Pie", "Fruit.png"), (5, "Eclair", "Eclair.png");

DROP TABLE IF EXISTS `Users`;
CREATE TABLE `Users` (
  `id` mediumint(8) unsigned NOT NULL auto_increment,
  `mail` varchar(255) default NULL,
  `username` varchar(255) default NULL,
  `password` varchar(255) default 'k0enk',
  `creditcard` TEXT default NULL,
  
  PRIMARY KEY (`id`)
) AUTO_INCREMENT=1;

INSERT INTO `Users` (`mail`, `username`, `password`, `creditcard`) VALUES ('koen.koreman@howest.be', 'admin', 'admin', '0000-0000-0000-0000'), ('alice.johnson@example.com', 'alice_j', 'hashedpass123', '4111-1111-1111-1111'), ('bob.smith@example.org', 'bsmith99', 'securepass456', '5555-4444-3333-2222'), ('charlie.brown@test.com', 'charlie_db', '', '1234-5678-9012-3456'), ('dave.miller@domain.net', 'dave_m', 'mypassword789', '9876-5432-1098-7654'), ('eve.adams@fakemail.com', 'eve_spy', 'eve1234567', '1111-2222-3333-4444'),('frank.wright@ocean.com', 'frankie_w', 'architect22', '0000-0000-0000-0000'), ('grace.hopper@code.edu', 'grace_h', '', '4321-8765-0987-1234'), ('heidi.swiss@mountains.ch', 'heidi_alps', 'swisscheese1', '2222-3333-4444-5555'), ('ivan.drago@sports.ru', 'ivan_boxing', 'mustbreakyou', '6666-7777-8888-9999'), ('judy.law@courts.com', 'judge_judy', 'gavelstrike!', '8888-9999-0000-1111');