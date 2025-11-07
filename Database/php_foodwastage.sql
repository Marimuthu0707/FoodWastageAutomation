-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jan 14, 2020 at 07:49 AM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `php_foodwastage`
--
CREATE DATABASE IF NOT EXISTS `php_foodwastage` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `php_foodwastage`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `userid` varchar(100) NOT NULL,
  `pwd` varchar(50) NOT NULL,
  PRIMARY KEY (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`userid`, `pwd`) VALUES
('admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

CREATE TABLE IF NOT EXISTS `agents` (
  `aname` varchar(200) NOT NULL,
  `addr` varchar(500) NOT NULL,
  `city` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `userid` varchar(200) NOT NULL,
  `pwd` varchar(50) NOT NULL,
  PRIMARY KEY (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `agents`
--

INSERT INTO `agents` (`aname`, `addr`, `city`, `mobile`, `userid`, `pwd`) VALUES
('Ram', '232,South Street,', 'Madurai', '9850598555', 'ram@gmail.com', 'ram'),
('Sam', '343,South Car Street,', 'Madurai', '9850559595', 'sam@gmail.com', 'sam');

-- --------------------------------------------------------

--
-- Table structure for table `buyers`
--

CREATE TABLE IF NOT EXISTS `buyers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `oname` varchar(200) NOT NULL,
  `addr` varchar(500) NOT NULL,
  `city` varchar(100) NOT NULL,
  `incharge` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `phone` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `buyers`
--

INSERT INTO `buyers` (`id`, `oname`, `addr`, `city`, `incharge`, `mobile`, `phone`) VALUES
(1, 'Mother Teresa Home', '343,North Cross Street,', 'Maduari', 'Sundaram', '9854398545', '2256255'),
(2, 'Nest Old Age Home', '343,Main Street,', 'Madurai', 'Rajan', '8895055959', '');

-- --------------------------------------------------------

--
-- Table structure for table `donator`
--

CREATE TABLE IF NOT EXISTS `donator` (
  `dname` varchar(200) NOT NULL,
  `addr` varchar(500) NOT NULL,
  `city` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `userid` varchar(200) NOT NULL,
  `pwd` varchar(50) NOT NULL,
  PRIMARY KEY (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donator`
--

INSERT INTO `donator` (`dname`, `addr`, `city`, `mobile`, `userid`, `pwd`) VALUES
('Arumugam', '343,South Car Street,', 'Madurai', '9860509569', 'arumugam@gmail.com', 'a'),
('Harish Hotels', '343,Main Street,', 'Madurai', '9905048540', 'harish@gmail.com', 'harish');

-- --------------------------------------------------------

--
-- Table structure for table `drequest`
--

CREATE TABLE IF NOT EXISTS `drequest` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `donatorid` varchar(200) NOT NULL,
  `oid` int(11) NOT NULL,
  `reqstatus` varchar(20) NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`donatorid`,`oid`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `drequest`
--

INSERT INTO `drequest` (`id`, `donatorid`, `oid`, `reqstatus`) VALUES
(3, 'arumugam@gmail.com', 1, 'issued');

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE IF NOT EXISTS `foods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dt` bigint(20) NOT NULL,
  `donatorid` varchar(200) NOT NULL,
  `foodtype` varchar(20) NOT NULL,
  `descr` varchar(500) NOT NULL,
  `addr` varchar(300) NOT NULL,
  `foodstatus` varchar(50) NOT NULL,
  `pcount` varchar(20) NOT NULL,
  `pickup` varchar(50) NOT NULL,
  `fstatus` varchar(20) NOT NULL DEFAULT 'pending',
  `agentid` varchar(100) NOT NULL,
  `buyerid` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `dt`, `donatorid`, `foodtype`, `descr`, `addr`, `foodstatus`, `pcount`, `pickup`, `fstatus`, `agentid`, `buyerid`) VALUES
(1, 1578939442, 'arumugam@gmail.com', 'veg', 'Tiffin Items like Idly, Dosai', '323,South Street,\r\nKK Nagar,\r\nMadurai', 'good', '5', '5 PM', 'allotted', 'ram@gmail.com', 1),
(2, 1578939517, 'arumugam@gmail.com', 'veg', 'Rice with sambar, rasam and vegetables', '343,North Car Street,\r\nMadurai', 'good', '10', '3 PM', 'pending', '', 0),
(3, 1578942450, 'harish@gmail.com', 'veg', 'Tiffin Items Idly and Poori', '343,North Car STreet,\r\nMadurai', 'good', '8', '11 AM', 'pending', '', 0);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
