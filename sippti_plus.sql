-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 10, 2025 at 04:45 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sippti_plus`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` varchar(8) NOT NULL,
  `id_jenis` varchar(6) NOT NULL,
  `merk` varchar(75) DEFAULT NULL,
  `tahun_perolehan` varchar(4) DEFAULT NULL,
  `asal` varchar(50) DEFAULT NULL,
  `NIB` varchar(25) DEFAULT NULL,
  `serial_number` varchar(15) NOT NULL,
  `ket` varchar(15) DEFAULT NULL,
  `status` varchar(2) DEFAULT NULL,
  `lokasi` varchar(75) DEFAULT NULL,
  `pemegang` varchar(40) DEFAULT NULL,
  `Catatan` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `id_jenis`, `merk`, `tahun_perolehan`, `asal`, `NIB`, `serial_number`, `ket`, `status`, `lokasi`, `pemegang`, `Catatan`) VALUES
('BRG-0001', 'Tang', 'AMP/Cat 6', '2009', 'BPS Pusat', '30302080061', '-', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0002', 'LCD', 'EPSON/EB 1725', '2010', '-', '30501050481', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0003', 'LCD', '', '2010', '-', '30501050581', '0', 'Baik', '2', 'RUANG RAPAT PIMPINAN', 'RUANG RAPAT PIMPINAN', NULL),
('BRG-0004', 'LCD', '', '2010', '-', '30501050582', '0', 'Baik', '2', 'Ruang Aula', 'Ruang Aula', NULL),
('BRG-0005', 'LCD', '', '2010', '-', '30501050583', '0', 'Baik', '2', 'Ruang Aula', 'Ruang Aula', NULL),
('BRG-0007', 'UPS', 'MGE/Ellipse MAX/850', '2008', '-', '305020601789', 'ADJK4906R', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0008', 'UPS', 'MGE/Ellips 750 VA', '2008', '-', '305020601790', '-', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0009', 'UPS', 'MGE/Pulsar 1500', '2008', '-', '305020601791', '-', 'Rusak Berat', '0', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0010', 'UPS', 'MGE/ Nova 625', '2008', '-', '305020601792', 'BB2J390AM', 'Rusak Berat', '0', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0011', 'UPS', 'MGE/ Nova 625', '2008', '-', '305020601793', '-', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0012', 'UPS', 'MGE / Ellipse MAX 850VA', '2008', '-', '305020601794', '-', 'Rusak Berat', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0013', 'UPS', 'MGE / Ellipse MAX 850VA', '2008', '-', '305020601795', '-', 'Rusak Ringan', '0', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0014', 'UPS', 'MGE / Ellipse MAX 850VA', '2008', '-', '305020601796', '-', 'Rusak Ringan', '0', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0015', 'UPS', 'MGE / Ellipse MAX 850VA', '2008', '-', '305020601797', '-', 'Rusak Berat', '0', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0016', 'UPS', 'MGE / Ellipse MAX 850VA', '2008', '-', '305020601798', '0', 'Rusak Berat', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0017', 'UPS', 'EATON EX 1500 UNTUK SERVER', '2010', '-', '305020601799', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0018', 'UPS', 'EATON EX 1500 UNTUK SERVER', '2010', '-', '3050206017100', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0019', 'UPS', 'EATON EX 1500 UNTUK SERVER', '2010', '-', '3050206017101', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0020', 'UPS', 'EATON EX 1500 UNTUK SERVER', '2010', '-', '3050206017102', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0021', 'UPS', 'EATON EX 1500 UNTUK SERVER', '2010', '-', '3050206017103', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0022', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017104', 'ADJK49145', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0023', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017105', '0', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0024', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017106', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0025', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017107', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0026', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017108', '0', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0027', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017109', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0028', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017110', '0', 'Baik', '2', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', NULL),
('BRG-0029', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017111', '0', 'Baik', '2', 'Ruang Receptionist', 'Ruang Receptionist', NULL),
('BRG-0030', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017112', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0031', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017151', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0032', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017152', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0033', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017153', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0034', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017154', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0035', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017155', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0036', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017156', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0037', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017157', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0038', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017158', '0', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0039', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017159', 'ADJK941A5', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0040', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017160', 'ADJK491PJ', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0041', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017161', '381K32S', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0042', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017162', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0043', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017163', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0044', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017164', '0', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0045', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017165', 'ADJK49179', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0046', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017166', 'ADJK491VC', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0047', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017167', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0048', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017168', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0049', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017169', 'ADJK49178', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0050', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017170', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0051', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017171', 'ADJK49196', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0052', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017172', 'ADJK491F3', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0053', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017173', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0054', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017174', 'ADJK491W9', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0055', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017175', 'ADJK491N3', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0056', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017176', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0057', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017177', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0058', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017178', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0059', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017179', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0060', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017180', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0061', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017181', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0062', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017182', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0063', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017183', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0064', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017184', 'ADJK491K9', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0065', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017185', 'ADJK4919N', 'Baik', '2', 'RUANG OPERATOR LANTAI 1', 'RUANG OPERATOR LANTAI 1', NULL),
('BRG-0066', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017186', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0067', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017187', '0', 'Baik', '2', 'gudang lantai dasar', 'gudang lantai dasar', NULL),
('BRG-0068', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017188', '0', 'Baik', '2', 'gudang lantai dasar', 'gudang lantai dasar', NULL),
('BRG-0069', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017189', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0070', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017190', '0', 'Baik', '2', 'gudang lantai dasar', 'gudang lantai dasar', NULL),
('BRG-0071', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017191', 'ADJK491DS', 'Baik', '2', 'gudang lantai dasar', 'gudang lantai dasar', NULL),
('BRG-0072', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017192', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0073', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017193', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0074', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017194', 'ADJK491PR', 'Baik', '2', 'gudang lantai dasar', 'gudang lantai dasar', NULL),
('BRG-0075', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017197', '0', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0076', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017198', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0077', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017199', '0', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0078', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017200', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0079', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017201', 'ADJK4919E', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0080', 'UPS', 'EATON ELLIPS MAX 850', '2010', 'BPS Pusat', '3050206017202', 'ADJK491DG', 'Rusak', '0', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0081', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017203', 'ADJK491TR', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0082', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017204', 'ADJK491K7', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0083', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017205', '-', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0084', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017206', '-', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0085', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017208', 'ADJK4907L', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0086', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017209', '-', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0087', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017210', 'ADJK4906V', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0088', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017211', 'ADJK491F6', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0089', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017212', 'ADJK4918A', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0090', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017213', '0', 'Baik', '2', 'Gudang IPDS', '196505101992121001', NULL),
('BRG-0091', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017214', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0092', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017215', 'ADJK491CY', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0093', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017216', 'ADJK491TF', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0094', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017217', '0', 'Baik', '2', 'RUANG KABID NERWILIS', 'RUANG KABID NERWILIS', NULL),
('BRG-0095', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017218', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0096', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017219', '0', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0097', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017220', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0098', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017221', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0099', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017222', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0100', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017223', '0', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0101', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017224', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0102', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017225', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0103', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017226', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0104', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017227', '-', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0105', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017228', '0', 'Rusak Ringan', '0', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0106', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017257', 'ADJK491JM', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0107', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017258', 'ADJK4906W', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0108', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017259', 'ADJK4907E', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0109', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017260', 'ADJK491VF', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0110', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017261', 'ADJK491K1', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0111', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017262', 'ADJK1106Q (rusa', 'Baik', '2', 'RUANG KABID IPDS', 'RUANG KABID IPDS', NULL),
('BRG-0112', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017263', 'ADJK49073', 'Rusak Ringan', '0', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0113', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017264', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0114', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017265', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0115', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017266', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0116', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017267', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0117', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017268', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0118', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017269', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0119', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017270', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0120', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017271', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0121', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017272', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0122', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017273', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0123', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017274', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0124', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017275', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0125', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017276', 'ADJK491CH', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0126', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017277', 'ADJK49148', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0127', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017278', 'ADJK49195', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0128', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017279', 'ADJK4917G', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0129', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017280', 'ADJK4919M', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0130', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017282', 'ADJK4907W (Rusa', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0131', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017283', 'ADJK491NH', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0132', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017284', 'ADJK491WA', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0133', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017285', '0', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0134', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017286', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0135', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017287', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0136', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017288', '-', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0137', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017289', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0138', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017290', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0139', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017291', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0140', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017292', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0141', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017293', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0142', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017294', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0143', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017295', 'ADJK491NX', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0144', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017296', 'ADJK491TY', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0145', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017297', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0146', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017298', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0147', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017299', 'ADJK491AB', 'Baik', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0148', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017300', '0', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0149', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017301', '0', 'Rusak Ringan', '0', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0150', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017302', '-', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0151', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017303', '-', 'Rusak Ringan', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0152', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017304', '-', 'Rusak Ringan', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0153', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017305', '-', 'Rusak Ringan', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0154', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017306', '-', 'Rusak Ringan', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0155', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017307', '-', 'Rusak Ringan', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0156', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017308', '-', 'Rusak Ringan', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0157', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017309', '-', 'Rusak Ringan', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0158', 'UPS', 'EATON ELLIPS MAX 850', '2010', '-', '3050206017310', '-', 'Rusak Ringan', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0159', 'UPS', '', '2010', '-', '3050206017759', '0', 'Rusak Ringan', '0', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0160', 'UPS', 'EATON NV 600H', '2011', '-', '3050206017760', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0161', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017923', '0', 'Baik', '2', 'RUANG KEPALA BPS PROV. JATENG', 'RUANG KEPALA BPS PROV. JATENG', NULL),
('BRG-0162', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017924', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0163', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017925', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0164', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017926', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0165', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017927', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0166', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017928', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0167', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017929', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0168', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017930', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0169', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', 'BPS Pusat', '3050206017931', '0', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0170', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017932', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0171', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017933', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0172', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017934', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0173', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017935', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0174', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017936', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0175', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017937', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0176', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017938', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0177', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017939', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0178', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017940', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0179', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017941', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0180', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017942', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0181', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017943', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0182', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', 'BPS Pusat', '3050206017944', '0', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0183', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017945', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0184', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017946', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0185', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017947', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0186', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017948', '0', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0187', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017949', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0188', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017950', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0189', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017951', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0190', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017952', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0191', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017953', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0192', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017954', 'MA311O4O692', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0193', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017955', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0194', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017956', '0', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0195', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017957', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0196', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017958', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0197', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017959', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0198', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017960', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0199', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017961', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0200', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017962', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0201', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017963', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0202', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', 'BPS Pusat', '3050206017964', '0', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0203', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017965', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0204', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017966', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0205', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017967', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0206', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017968', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0207', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017969', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0208', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017970', '0', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0209', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017971', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0210', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017972', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0211', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017973', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0212', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017974', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0213', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017975', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0214', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017976', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0215', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017977', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0216', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017978', '0', 'Baik', '2', 'Lantai Dasar', 'Lantai Dasar', NULL),
('BRG-0217', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017979', '0', 'Baik', '2', 'Lantai Dasar', 'Lantai Dasar', NULL),
('BRG-0218', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017980', '0', 'Baik', '2', 'Lantai Dasar', 'Lantai Dasar', NULL),
('BRG-0219', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017981', '0', 'Baik', '2', 'Lantai Dasar', 'Lantai Dasar', NULL),
('BRG-0220', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2013', '-', '3050206017982', '0', 'Baik', '2', 'Lantai Dasar', 'Lantai Dasar', NULL),
('BRG-0221', 'UPS', 'Vektor/Ablerex MP 3000XT 4 U', '2013', '-', '3050206017983', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0222', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '30601010481', 'MA92665AG0465', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0223', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '30601010482', 'MA92665AG0466', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0224', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '30601010483', 'MA92665AG0334', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0225', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '30601010484', 'MA92665AG0333', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0226', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '30601010485', 'MA92665AG0177', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0227', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '30601010486', 'MA92665AG0178', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0228', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '30601010487', 'MA92665AG0168', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0229', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '30601010488', 'MA92665AG0167', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0230', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '30601010489', 'MA92665AG0349', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0231', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104810', 'MA92665AG0503', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0232', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104811', 'MA92665AG0146', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0233', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104812', 'MA92665AG0079', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0234', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104813', 'MA92665AG0152', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0235', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104814', 'MA92665AG0026', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0236', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104815', 'MA92665AG0165', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0237', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104816', 'MA92665AG0273', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0238', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104817', 'MA92665AG0323', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0239', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104818', 'MA92665AG0274', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0240', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104819', 'MA92665AG0166', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0241', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104820', 'MA92665AG0025', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0242', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104821', 'MA92665AG0080', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0243', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104822', 'MA92665AG0145', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0244', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104823', 'MA92665AG0504', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0245', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104824', 'MA92665AG0350', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0246', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104825', 'MA92665AG0252', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0247', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104826', 'MA92665AG0176', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0248', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104827', 'MA92665AG0340', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0249', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104828', 'MA92665AG0310', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0250', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104829', 'MA92665AG0328', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0251', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104830', 'MA92665AG0154', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0252', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104831', 'MA92665AG0104', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0253', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104832', 'MA92665AG0169', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0254', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104833', 'MA92665AG0510', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0255', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104834', 'MA92665AG0290', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0256', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104835', 'MA92665AG0158', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0257', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104836', 'MA92665AG0482', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0258', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104837', 'MA92665AG0481', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0259', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104838', 'MA92665AG0157', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0260', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104839', 'MA92665AG0289', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0261', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104840', 'MA92665AG0509', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0262', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104841', 'MA92665AG0170', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0263', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104842', 'MA92665AG0153', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0264', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104843', 'MA92665AG0327', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0265', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104844', 'MA92665AG0309', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0266', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104845', 'MA92665AG0339', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0267', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104846', 'MA92665AG0175', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0268', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104847', 'MA92665AG0251', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0269', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104848', 'MA92665AG0249', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0270', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104849', 'MA92665AG0451', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0271', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104850', 'MA92665AG0342', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0272', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104851', 'MA92665AG0341', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0273', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104852', 'MA92665AG0082', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0274', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104853', 'MA92665AG0213', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0275', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104854', 'MA92665AG0326', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0276', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104855', 'MA92665AG0325', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0277', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104856', 'MA92665AG0462', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0278', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104857', 'MA92665AG0250', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0279', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104858', 'MA92665AG0317', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0280', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104859', 'MA92665AG0318', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0281', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104860', 'MA92665AG0322', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0282', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104861', 'MA92665AG0321', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0283', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104862', 'MA92665AG0214', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0284', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104863', 'MA92665AG0295', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0285', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104864', 'MA92665AG0436', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0286', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104865', 'MA92665AG0435', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0287', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104866', 'MA92665AG0445', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0288', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104867', 'MA92665AG0464', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0289', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104868', 'MA92665AG0446', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0290', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104869', '-', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0291', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104870', 'MA92665AG0354', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0292', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104871', 'MA92665AG0353', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0293', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104872', 'MA92665AG0212', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0294', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104873', 'MA92665AG0211', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0295', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104874', 'MA92665AG0147', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0296', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104875', 'MA92665AG0148', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0297', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104876', 'MA92665AG0161', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0298', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104877', 'MA92665AG0156', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0299', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104878', 'MA92665AG0155', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0300', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104879', 'MA92665AG0359', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0301', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104880', 'MA92665AG0360', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0302', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104881', 'MA92665AG0343', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0303', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104882', 'MA92665AG0344', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0304', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104883', 'MA92665AG0338', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0305', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104884', 'MA92665AG0337', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0306', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104885', 'MA92665AG0463', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0307', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104886', 'MA92665AG0356', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0308', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104887', 'MA92665AG0472', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0309', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104888', 'MA92665AG0072', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0310', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104889', 'MA92665AG0351', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0311', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104890', 'MA92665AG0183', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0312', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104891', 'MA92665AG0491', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0313', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104892', 'MA92665AG0281', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0314', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104893', 'MA92665AG0276', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0315', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104894', 'MA92665AG0362', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0316', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104895', 'MA92665AG0493', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0317', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104896', 'MA92665AG0195', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0318', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104897', 'MA92665AG0361', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0319', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104898', 'MA92665AG0275', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0320', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '306010104899', 'MA92665AG0282', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0321', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048100', 'MA92665AG0492', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0322', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048101', 'MA92665AG0184', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0323', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048102', 'MA92665AG0352', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0324', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048103', 'MA92665AG0071', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0325', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048104', 'MA92665AG0471', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0326', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048105', 'MA92665AG0181', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0327', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048106', 'MA92665AG0182', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0328', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048107', 'MA92665AG0345', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0329', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048108', 'MA92665AG0346', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0330', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048109', 'MA92665AG0459', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0331', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048110', 'MA92665AG0222', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0332', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048111', 'MA92665AG0186', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0333', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048112', 'MA92665AG0185', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0334', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048113', 'MA92665AG0198', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0335', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048114', 'MA92665AG0537', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0336', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048115', 'MA92665AG0296', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0337', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048116', 'MA92665AG0538', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0338', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048117', 'MA92665AG0197', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0339', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048118', 'MA92665AG0095', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0340', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048119', 'MA92665AG0096', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0341', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048120', 'MA92665AG0221', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL);
INSERT INTO `barang` (`id_barang`, `id_jenis`, `merk`, `tahun_perolehan`, `asal`, `NIB`, `serial_number`, `ket`, `status`, `lokasi`, `pemegang`, `Catatan`) VALUES
('BRG-0342', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048121', 'MA92665AG0460', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0343', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048122', 'MA92665AG0490', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0344', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048123', 'MA92665AG0489', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0345', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048124', 'MA92665AG0522', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0346', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048125', 'MA92665AG0550', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0347', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048126', 'MA92665AG0549', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0348', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048127', 'MA92665AG0160', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0349', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048128', 'MA92665AG0461', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0350', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048129', 'MA92665AG0330', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0351', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048130', 'MA92665AG0329', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0352', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048131', 'MA92665AG0196', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0353', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048132', 'MA92665AG0324', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0354', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048133', 'MA92665AG0314', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0355', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048134', 'MA92665AG0508', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0356', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048135', 'MA92665AG0115', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0357', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048136', 'MA92665AG0313', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0358', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048137', 'MA92665AG0452', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0359', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048138', 'MA92665AG0116', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0360', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048139', 'MA92665AG0203', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0361', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048140', 'MA92665AG0204', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0362', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048141', 'MA92665AG0159', 'Baik', '2', 'Lantai Dasar', 'Lantai Dasar', NULL),
('BRG-0363', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048142', 'MA92665AG0103', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0364', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048143', 'MA92665AG0521', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0365', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048144', 'MA92665AG0081', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0366', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048145', 'MA92665AG0355', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0367', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048146', 'MA92665AG0494', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0368', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048147', '-', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0369', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048148', '-', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0370', 'UPS', 'Vektor/Ablerex Vesta 625 L', '2015', '-', '3060101048149', 'MA92665AG0162', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0371', 'UPS', 'Vektor Ablerex Vesta 625', '2015', '-', '3060101048150', '0', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0372', 'UPS', 'UPS Vektor Ablerex MP3000 XT', '2015', '-', '3060101048151', '-', 'Rusak', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0373', 'LCD', 'Samsung', '2011', '-', '30601021351', '0', 'Baik', '2', 'Ruang Receptionist', 'Ruang Receptionist', NULL),
('BRG-0374', 'LCD', 'Samsung', '2011', '-', '30601021352', '0', 'Baik', '2', 'Ruang Aula', 'Ruang Aula', NULL),
('BRG-0375', 'LCD', 'Toshiba 24\"', '2011', '-', '30601021353', '0', 'Baik', '2', 'POS SATPAM', 'POS SATPAM', NULL),
('BRG-0376', 'PC', 'DELL/OptiPlex 330', '2008', '-', '310010200197', '-', 'Baik', '2', 'POS SATPAM', 'POS SATPAM', NULL),
('BRG-0377', 'PC', 'DELL/OptiPlex 330', '2008', '-', '310010200198', '-', 'Rusak Berat', '0', 'POS SATPAM', 'POS SATPAM', NULL),
('BRG-0378', 'PC', 'Dell/OptiPlex 330', '2008', '-', '310010200199', '0', 'Rusak Berat', '0', 'POS SATPAM', 'POS SATPAM', NULL),
('BRG-0379', 'PC', 'HP Catfish g3333I', '2008', '-', '3100102001100', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0380', 'PC', 'HP Catfish g3333I', '2008', '-', '3100102001101', 'BMVJ32S (Rusak ', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0381', 'PC', 'HP Compaq/DX 2310', '2008', '-', '3100102001104', '-', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0382', 'PC', 'ACER M480', '2009', '-', '3100102001118', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0383', 'PC', 'ACER M480', '2009', '-', '3100102001194', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0384', 'PC', 'ACER M480', '2009', '-', '3100102001336', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0385', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001146', '0', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0386', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001147', 'GMVJ32S', 'Rusak', '2', 'RUANG OPERATOR LANTAI 1', 'RUANG OPERATOR LANTAI 1', NULL),
('BRG-0387', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001148', '0', 'Baik', '2', 'KAB. SRAGEN', 'KAB. SRAGEN', NULL),
('BRG-0388', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001149', 'GNJJ325', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0389', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001150', 'SMVJ325', 'Baik', '2', 'KAB. KARANGANYAR', 'KAB. KARANGANYAR', NULL),
('BRG-0390', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001151', '3LVJ325', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0391', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001152', 'C2NH325 (Rusak)', 'Baik', '2', 'KAB. SRAGEN', 'KAB. SRAGEN', NULL),
('BRG-0392', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001153', 'FMVJ325', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0393', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001154', 'BPJJ325', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0394', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001155', '13KJ32S', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0395', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001156', '8PJJ32S', 'Baik', '2', 'KAB. PEMALANG', 'KAB. PEMALANG', NULL),
('BRG-0396', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001157', '881K32S', 'Baik', '2', 'KAB. BANYUMAS', 'KAB. BANYUMAS', NULL),
('BRG-0397', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001158', 'J2NH32S', 'Baik', '2', 'KAB. PURWOREJO', 'KAB. PURWOREJO', NULL),
('BRG-0398', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001159', 'DKVJ32S', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0399', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001160', '22NH32S', 'Baik', '2', 'KAB. BOYOLALI', 'KAB. BOYOLALI', NULL),
('BRG-0400', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001161', '53NH32S', 'Baik', '2', 'KAB. BOYOLALI', 'KAB. BOYOLALI', NULL),
('BRG-0401', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001162', 'GLVJ32S', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0402', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001163', 'JNJJ32S', 'Baik', '2', 'KOTA SURAKARTA', 'KOTA SURAKARTA', NULL),
('BRG-0403', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001164', 'H61K32S', 'Baik', '2', 'KAB. PATI', 'KAB. PATI', NULL),
('BRG-0404', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001165', 'JRVJ32S', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0405', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001166', '82NH32S', 'Baik', '2', 'KAB. DEMAK', 'KAB. DEMAK', NULL),
('BRG-0406', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001167', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0407', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001168', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0408', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001169', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0409', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001170', '84NH32S', 'Rusak Berat', '2', 'KOTA SURAKARTA', 'KOTA SURAKARTA', NULL),
('BRG-0410', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001171', 'ADJK491DJ', 'Baik', '2', 'KAB. BANYUMAS', 'KAB. BANYUMAS', NULL),
('BRG-0411', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001172', '21KJ32S', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0412', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001173', '0', 'Baik', '2', 'KAB. MAGELANG', 'KAB. MAGELANG', NULL),
('BRG-0413', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001174', '281K32S', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0414', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001175', '53KJ32S', 'Baik', '2', 'KAB. WONOGIRI', 'KAB. WONOGIRI', NULL),
('BRG-0415', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001176', 'ADJK491JW', 'Baik', '2', 'KAB. KENDAL', 'KAB. KENDAL', NULL),
('BRG-0416', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001177', 'B2KJ32S', 'Baik', '2', 'KAB. JEPARA', 'KAB. JEPARA', NULL),
('BRG-0417', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001178', 'JPJJ32S', 'Baik', '2', 'KAB. WONOSOBO', 'KAB. WONOSOBO', NULL),
('BRG-0418', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001179', '5NVJ32S', 'Baik', '2', 'KAB. WONOGIRI', 'KAB. WONOGIRI', NULL),
('BRG-0419', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001180', '4NVJ32S', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0420', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001181', '6LVJ32S', 'Baik', '2', 'KAB. SEMARANG', 'KAB. SEMARANG', NULL),
('BRG-0421', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001280', '42KJ32S', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0422', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001183', '62KJ32S', 'Baik', '2', 'KAB. SUKOHARJO', 'KAB. SUKOHARJO', NULL),
('BRG-0423', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001184', '9MVJ32S', 'Baik', '2', 'KAB. KENDAL', 'KAB. KENDAL', NULL),
('BRG-0424', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001185', '6B1K32S', 'Baik', '2', 'KOTA SALATIGA', 'KOTA SALATIGA', NULL),
('BRG-0425', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001186', '0', 'Baik', '2', 'KAB. KLATEN', 'KAB. KLATEN', NULL),
('BRG-0426', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001187', '0', 'Baik', '2', 'KAB. WONOSOBO', 'KAB. WONOSOBO', NULL),
('BRG-0427', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001188', '7MVJ32S', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0428', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001189', '0', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0429', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001190', '4B1K32S', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0430', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001191', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0431', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001192', '72VJ32S', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0432', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001193', '0', 'Rusak Berat', '2', 'KAB. KEBUMEN', 'KAB. KEBUMEN', NULL),
('BRG-0433', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001194', '0', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0434', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001195', 'G71K32S', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0435', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001196', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0436', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001197', '0', 'Baik', '2', 'KAB. PURBALINGGA', 'KAB. PURBALINGGA', NULL),
('BRG-0437', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001198', '0', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0438', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001199', '0', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0439', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001201', '0', 'Rusak', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0440', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001202', '0', 'Rusak', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0441', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001203', '0', 'Baik', '2', 'KAB. BATANG', 'KAB. BATANG', NULL),
('BRG-0442', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001204', '0', 'Baik', '2', 'KAB. BANJARNEGARA', 'KAB. BANJARNEGARA', NULL),
('BRG-0443', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001206', 'C3KJ32S', 'Baik', '2', 'KAB. BREBES', 'KAB. BREBES', NULL),
('BRG-0444', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001207', '0', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0445', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001208', '0', 'Rusak Berat', '2', 'KOTA SURAKARTA', 'KOTA SURAKARTA', NULL),
('BRG-0446', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001209', 'M48', 'Baik', '2', 'KAB. SEMARANG', 'KAB. SEMARANG', NULL),
('BRG-0447', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001210', 'GZJJ32S', 'Baik', '2', 'KAB. TEGAL', 'KAB. TEGAL', NULL),
('BRG-0448', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001211', '0', 'Rusak', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0449', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001212', '0', 'Baik', '2', 'KAB. BANJARNEGARA', 'KAB. BANJARNEGARA', NULL),
('BRG-0450', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001213', '0', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0451', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001214', '0', 'Baik', '2', 'KAB. REMBANG', 'KAB. REMBANG', NULL),
('BRG-0452', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001215', '0', 'Baik', '2', 'KAB. DEMAK', 'KAB. DEMAK', NULL),
('BRG-0453', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001216', '0', 'Baik', '2', 'KOTA TEGAL', 'KOTA TEGAL', NULL),
('BRG-0454', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001217', 'DZJJ325', 'Baik', '2', 'RUANG OPERATOR LANTAI 5', 'RUANG OPERATOR LANTAI 5', NULL),
('BRG-0455', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001218', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0456', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001219', '0', 'Baik', '2', 'KAB. GROBOGAN', 'KAB. GROBOGAN', NULL),
('BRG-0457', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001220', '0', 'Rusak', '0', 'GUDANG ipds', '', NULL),
('BRG-0458', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001221', '8135270740', 'Rusak', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0459', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001222', '0', 'Baik', '2', 'KOTA SEMARANG', 'KOTA SEMARANG', NULL),
('BRG-0460', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001223', '871K32S (Rusak ', 'Baik', '2', 'KOTA PEKALONGAN', 'KOTA PEKALONGAN', NULL),
('BRG-0461', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001224', '771K32S', 'Baik', '2', 'KAB. SUKOHARJO', 'KAB. SUKOHARJO', NULL),
('BRG-0462', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001225', 'BLVK32S (Rusak ', 'Baik', '2', 'KAB. BANJARNEGARA', 'KAB. BANJARNEGARA', NULL),
('BRG-0463', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001226', 'F71K32S', 'Rusak', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0464', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001227', '80JJ32S', 'Rusak', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0465', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001228', 'B2NH32S (Rusak ', 'Baik', '2', 'KAB. SUKOHARJO', 'KAB. SUKOHARJO', NULL),
('BRG-0466', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001229', '571K32S', 'Baik', '2', 'KAB. TEGAL', 'KAB. TEGAL', NULL),
('BRG-0467', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001230', 'BZJJ32S (Rusak ', 'Baik', '2', 'KAB. CILACAP', 'KAB. CILACAP', NULL),
('BRG-0468', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001231', '0', 'Baik', '2', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', NULL),
('BRG-0469', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001232', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0470', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001233', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0471', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001234', '0', 'Baik', '2', 'KAB. BLORA', 'KAB. BLORA', NULL),
('BRG-0472', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001235', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0473', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001236', '0', 'Baik', '2', 'KAB. KUDUS', 'KAB. KUDUS', NULL),
('BRG-0474', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001237', '0', 'Baik', '2', 'KAB. KENDAL', 'KAB. KENDAL', NULL),
('BRG-0475', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001238', '0', 'Baik', '2', 'KOTA MAGELANG', 'KOTA MAGELANG', NULL),
('BRG-0476', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001239', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0477', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001240', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0478', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001241', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0479', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001242', '0', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0480', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001243', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0481', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001244', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0482', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001245', '0', 'Baik', '2', 'KAB. BANJARNEGARA', 'KAB. BANJARNEGARA', NULL),
('BRG-0483', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001246', '581K32S', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0484', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001247', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0485', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001248', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0486', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001249', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0487', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001250', '0', 'Baik', '2', 'R Scan', 'R Scan', NULL),
('BRG-0488', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001251', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0489', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001298', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0490', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001299', '0', 'Baik', '2', 'KAB. PURBALINGGA', 'KAB. PURBALINGGA', NULL),
('BRG-0491', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001300', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0492', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001301', '791K325', 'Baik', '2', 'KAB. BANYUMAS', 'KAB. BANYUMAS', NULL),
('BRG-0493', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001302', 'F81K325', 'Baik', '2', 'R Scan', 'R Scan', NULL),
('BRG-0494', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001303', '7N33325', 'Baik', '2', 'KOTA SALATIGA', 'KOTA SALATIGA', NULL),
('BRG-0495', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001304', '6MVJ325', 'Baik', '2', 'KOTA TEGAL', 'KOTA TEGAL', NULL),
('BRG-0496', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001305', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0497', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001306', '0', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0498', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001308', '0', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0499', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001329', '0', 'Baik', '2', 'KAB. PEKALONGAN', 'KAB. PEKALONGAN', NULL),
('BRG-0500', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001336', '-', 'Baik', '2', 'KAB. PEKALONGAN', 'KAB. PEKALONGAN', NULL),
('BRG-0501', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001342', '481K32S', 'Rusak Ringan', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0502', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001343', '8LVJ32S', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0503', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001344', 'BQJJ32S', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0504', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001345', 'C3KJ32S', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0505', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001346', '0', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0506', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001347', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0507', 'PC', 'DELL/OPTIPLEX780', '2010', 'BPS Pusat', '3100102001348', '0', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0508', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001349', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0509', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001350', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0510', 'PC', 'DELL/OPTIPLEX780', '2010', '-', '3100102001351', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0511', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001962', '0', 'Baik', '2', 'RUANG KEPALA BPS PROV. JATENG', 'RUANG KEPALA BPS PROV. JATENG', NULL),
('BRG-0512', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001963', '93C2G2S', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0513', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001964', 'DBB2G2S', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0514', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001965', 'BW92G2S', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0515', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001966', '69KZF2S', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0516', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001967', '-', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0517', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001968', 'HNB2G2S', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0518', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001969', '9CB2G2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0519', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001970', 'JDLZF2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0520', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001971', 'BFKZF2S', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0521', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001972', 'D1B2G2S', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', '196505101992121001', NULL),
('BRG-0522', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001973', 'JBB2G2S', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0523', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001974', 'CMB2G2S', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0524', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001975', '65B2G2S', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0525', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001976', 'G6KZF2S', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0526', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001977', 'DB62G2S', 'Rusak', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0527', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001978', '8BKZF2S', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0528', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001979', '63C2G2S', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0529', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001980', 'FV92G2S', 'Baik', '2', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', NULL),
('BRG-0530', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001981', 'C8KZF2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0531', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001982', '7Z92G2S', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0532', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001983', 'G4KZF2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0533', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001984', '3MB2G2S', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0534', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001985', 'HGB2G2S', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0535', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001986', '7JB2G2S', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0536', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001987', '2MB2G2S', 'Rusak', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0537', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001988', '3QKZF2S', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0538', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001989', '2D62G2S', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0539', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001990', '61B2G2S', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0540', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001991', '9B62G2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0541', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001992', 'H6KZF2S', 'Baik', '2', 'RUANG KABID IPDS', 'RUANG KABID IPDS', NULL),
('BRG-0542', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001993', '3V92G2S', 'Rusak', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0543', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001994', 'DT92G2S', 'Rusak', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0544', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001995', '49KZF2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0545', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001996', 'C9KZF2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0546', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001997', 'HKKZF2S', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0547', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '3100102001998', '7Y92G2S', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0548', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '3100102001999', 'J6B2G2S', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0549', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011000', 'B5B2G2S', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0550', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011001', 'C7KZF2S', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0551', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011002', '58B2G2S', 'Rusak', '2', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', NULL),
('BRG-0552', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011003', '1HLZF2S', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0553', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011004', '57KZF2S', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0554', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011005', '8YB2G2S', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0555', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011006', '3KKZF2S', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0556', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011007', 'D8C2G2S', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0557', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011008', '92B2G2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0558', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011009', 'GT92G2S', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0559', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011010', 'C3C262S', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0560', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011011', 'F6B2G2S', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0561', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011012', '81C2G2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0562', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011013', 'DMB2G2S', 'Baik', '2', 'Ruang Scan', 'Ruang Scan', NULL),
('BRG-0563', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011014', '99B2G2S', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0564', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011015', 'JCB2G2S', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0565', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011016', 'H2C2G2S', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0566', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011017', 'D3KZF2S', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0567', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011018', '3DLZF2S', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0568', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011019', '1PB2G2S', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0569', 'PC', 'Dell/Optiplex 3010 DT', '2013', '-', '31001020011020', 'H5B2G2S', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0570', 'PC', 'Dell/Optiplex 3010 DT', '2013', 'BPS Pusat', '31001020011021', '6BKZF2S', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0571', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011022', '27G4H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0572', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011023', '28P0H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0573', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011024', '2B63H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0574', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011025', '2971H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0575', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011026', '29X3H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0576', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011027', '2B03H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0577', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011028', '2897H82', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0578', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011029', '2841H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0579', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011030', '29H5H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0580', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011031', '2BC4H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0581', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011032', '29Y3H82', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0582', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011033', '28R5H82', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0583', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011034', '28W6H82', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0584', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011035', '2942H82', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0585', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011036', '28P4H82', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0586', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011037', '2977H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0587', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011038', '29M1H82', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0588', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011039', '2B67H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0589', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011040', '29X6H82', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0590', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011041', '28Y2H82', 'Rusak', '2', 'RUANG KABID STAT. SOSIAL', 'RUANG KABID STAT. SOSIAL', NULL),
('BRG-0591', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011042', '28H7H82', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0592', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011043', 'CJ54V72', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0593', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011044', '2843H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0594', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011045', '29Z1H82', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0595', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011046', '2741H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0596', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011047', '2836H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0597', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011048', '27T4H82', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0598', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011049', '27L5H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0599', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011050', '2945H82', 'Rusak', '2', 'RUANG KABID IPDS', 'RUANG KABIS IPDS', NULL),
('BRG-0600', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011051', '2BB2H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0601', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011052', '28C5H82', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0602', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011053', '29Q0H82', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0603', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011054', '2B90H82', 'Baik', '2', 'RUANG SUBBAG PBJ	', 'RUANG SUBBAG PBJ	', NULL),
('BRG-0604', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011055', '2966H82', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0605', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011056', '29K7H82', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0606', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011057', '2B06H82', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0607', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011058', '28H2H82', 'Rusak', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0608', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011059', '2861H82', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0609', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011060', '2933H82', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0610', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011061', '27D7H82', 'Rusak', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0611', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011062', '27K2H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0612', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011063', '28Q0H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0613', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011064', '2914H82', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0614', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011065', '29b2H82', 'Rusak', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0615', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011066', '2913H82', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0616', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011067', '2941H82', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0617', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011068', '28T3H82', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0618', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011069', '2815H82', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0619', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011070', '2874H82', 'Rusak', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0620', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011071', '2950H82', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0621', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011072', '28G2H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0622', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011073', '28Q5H82', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0623', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011074', '2996H82', 'Rusak', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0624', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011075', 'CKKYT72', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0625', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011076', '2B07H82', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0626', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011077', '29V3H82', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0627', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011078', '28G6H82', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0628', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011079', 'CQ96V72', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0629', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011080', '27H4H82', 'Rusak', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0630', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011081', '29WZG82', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0631', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011082', '29H6H82', 'Rusak', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0632', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011083', '29V5H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0633', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011084', '29G2H82', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0634', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011085', '28GZG82', 'Rusak', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0635', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011086', '28G7H82', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0636', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011087', '2920H82', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0637', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011088', '27NZG82', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0638', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011089', '2BB0H82', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0639', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011090', '28F7H82', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0640', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011091', '29Q7H82', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0641', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011092', '2930H82', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0642', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011093', '29W7H82', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0643', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011094', '2837H82', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0644', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011095', '29Q4H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0645', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011096', '28CZG82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0646', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011097', '29Q6H82', 'Baik', '2', 'KAB. BATANG', 'KAB. BATANG', NULL),
('BRG-0647', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011098', '2B05H82', 'Baik', '2', 'KOTA SURAKARTA', 'KOTA SURAKARTA', NULL),
('BRG-0648', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011099', '27Z4H82', 'Baik', '2', 'KAB. PURBALINGGA', 'KAB. PURBALINGGA', NULL),
('BRG-0649', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011100', '27Y1H82', 'Baik', '2', 'KOTA TEGAL', 'KOTA TEGAL', NULL),
('BRG-0650', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011101', '2822H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0651', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011102', '2BB1H82', 'Baik', '2', 'Ruang SE', 'Ruang SE', NULL),
('BRG-0652', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011103', '29GZG82', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0653', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011104', '29G1H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0654', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011105', '2863H82', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0655', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011106', '29T4H82', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0656', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011107', '2800H82', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0657', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011108', '29Q2H82', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0658', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011109', '29W0H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0659', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011110', '27BZG82', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0660', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011111', '2834H82', 'Baik', '2', 'KAB. TEMANGGUNG', 'KAB. TEMANGGUNG', NULL),
('BRG-0661', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011112', '28T5H82', 'Baik', '2', 'KAB. DEMAK', 'KAB. DEMAK', NULL),
('BRG-0662', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011113', '2923H82', 'Baik', '2', 'KAB. PATI', 'KAB. PATI', NULL),
('BRG-0663', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011114', '29D1H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0664', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011115', '28W7H82', 'Baik', '2', 'KAB. BREBES', 'KAB. BREBES', NULL),
('BRG-0665', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011116', '28F6H82', 'Baik', '2', 'KAB. MAGELANG', 'KAB. MAGELANG', NULL),
('BRG-0666', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011117', '2957H82', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0667', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011118', '28S4H82', 'Baik', '2', 'KOTA SEMARANG', 'KOTA SEMARANG', NULL),
('BRG-0668', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011119', '28D6H82', 'Baik', '2', 'KAB. KLATEN', 'KAB. KLATEN', NULL),
('BRG-0669', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011120', '29N2H82', 'Baik', '2', 'KAB. BANYUMAS', 'KAB. BANYUMAS', NULL),
('BRG-0670', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011121', '28X0H82', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0671', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011122', '29Y7H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0672', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011123', '27P5H82', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0673', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011124', '2B51H82', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0674', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011125', '28Y7H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0675', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011126', '28S0H82', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0676', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011127', '29D0H82', 'Baik', '2', 'KAB. KEBUMEN', 'KAB. KEBUMEN', NULL);
INSERT INTO `barang` (`id_barang`, `id_jenis`, `merk`, `tahun_perolehan`, `asal`, `NIB`, `serial_number`, `ket`, `status`, `lokasi`, `pemegang`, `Catatan`) VALUES
('BRG-0677', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011128', '2906H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0678', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011129', '29D7H82', 'Baik', '2', 'KAB. KUDUS', 'KAB. KUDUS', NULL),
('BRG-0679', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011130', '28W2H82', 'Baik', '2', 'KAB. PURWOREJO', 'KAB. PURWOREJO', NULL),
('BRG-0680', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011131', '29N6H82', 'Baik', '2', 'KAB. JEPARA', 'KAB. JEPARA', NULL),
('BRG-0681', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011132', '27B7H82', 'Baik', '2', 'KOTA PEKALONGAN', 'KOTA PEKALONGAN', NULL),
('BRG-0682', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011133', '2BC3H82', 'Baik', '2', 'KAB. CILACAP', 'KAB. CILACAP', NULL),
('BRG-0683', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011134', '2806H82', 'Baik', '2', 'KAB. SRAGEN', 'KAB. SRAGEN', NULL),
('BRG-0684', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011135', '2803H82', 'Baik', '2', 'KAB. TEGAL', 'KAB. TEGAL', NULL),
('BRG-0685', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011136', '27F4H82', 'Baik', '2', 'KAB. PEMALANG', 'KAB. PEMALANG', NULL),
('BRG-0686', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011137', '29R5H82', 'Baik', '2', 'KAB. SUKOHARJO', 'KAB. SUKOHARJO', NULL),
('BRG-0687', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011138', '2981H82', 'Baik', '2', 'KAB. BOYOLALI', 'KAB. BOYOLALI', NULL),
('BRG-0688', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011139', '2852H82', 'Baik', '2', 'KAB. BANJARNEGARA', 'KAB. BANJARNEGARA', NULL),
('BRG-0689', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011140', '29B3H82', 'Baik', '2', 'KAB. GROBOGAN', 'KAB. GROBOGAN', NULL),
('BRG-0690', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011141', '2757H82', 'Baik', '2', 'KAB. PEKALONGAN', 'KAB. PEKALONGAN', NULL),
('BRG-0691', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011142', '2881H82', 'Baik', '2', 'KAB. WONOSOBO', 'KAB. WONOSOBO', NULL),
('BRG-0692', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011143', '28R4H82', 'Baik', '2', 'KAB. KARANGANYAR', 'KAB. KARANGANYAR', NULL),
('BRG-0693', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011144', '28V3H82', 'Baik', '2', 'KOTA SALATIGA', 'KOTA SALATIGA', NULL),
('BRG-0694', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011145', '2876H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0695', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011146', '29M2H82', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0696', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011147', '29L5H82', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0697', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011148', '29W2H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0698', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011149', '2900H82', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0699', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011150', '2BB4H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0700', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011151', '29G6H82', 'Baik', '2', 'KAB. KENDAL', 'KAB. KENDAL', NULL),
('BRG-0701', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011152', '29H4H82', 'Baik', '2', 'KAB. BLORA', 'KAB. BLORA', NULL),
('BRG-0702', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011153', '29M4H82', 'Baik', '2', 'KAB. REMBANG', 'KAB. REMBANG', NULL),
('BRG-0703', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011154', '2B81H82', 'Baik', '2', 'KOTA MAGELANG', 'KOTA MAGELANG', NULL),
('BRG-0704', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011155', '28F4H82', 'Baik', '2', 'KAB. WONOGIRI', 'KAB. WONOGIRI', NULL),
('BRG-0705', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011156', '2722H82', 'Baik', '2', 'KAB. SEMARANG', 'KAB. SEMARANG', NULL),
('BRG-0706', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011157', '29N1H82', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0707', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011158', '28KZG82', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0708', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011159', '28L1H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0709', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011160', '28N6H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0710', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011161', '28K0H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0711', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011162', '27Y4H82', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0712', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011163', '2844H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0713', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011164', '29N0H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0714', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011165', '28V2H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0715', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011166', '2850H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0716', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011167', '2975H82', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0717', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011168', 'CHM5V72', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0718', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011169', '29B4H82', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0719', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', '31001020011170', '28V5H82', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0720', 'PC', 'Dell Optiplex 3020M', '2015', '-', '31001020011171', '2904H82', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0721', 'LTP', 'Thosiba Portage M800 A312', '2008', '-', '31001020029', '-', 'Baik', '2', 'RUANG SE', 'RUANG SE', NULL),
('BRG-0722', 'LTP', 'DELL / LALITUTE D630', '2008', '-', '310010200218', '0', 'Rusak Ringan', '0', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0723', 'LTP', 'Toshiba Portage M900', '2009', '-', '310010200224', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0724', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200227', '0', 'Rusak Berat', '0', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0725', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200228', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0726', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200229', '-', 'Baik', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0727', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200230', '-', 'Rusak Berat', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0728', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200231', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0729', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200232', '-', 'Rusak Berat', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0730', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200233', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0731', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200234', '0', 'Rusak Berat', '0', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0732', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200235', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0733', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200236', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0734', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200237', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0735', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200238', '-', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0736', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200239', '-', 'Rusak Berat', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0737', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200240', '-', 'Rusak Ringan', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0738', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200241', '-', 'Rusak Berat', '0', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0739', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200242', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0740', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200243', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0741', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200244', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0742', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200245', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0743', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200246', '0', 'Rusak Berat', '2', 'RUANG KABID NERWILIS', 'RUANG KABID NERWILIS', NULL),
('BRG-0744', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200247', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0745', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200248', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0746', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200249', '0', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0747', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200250', '29013177R', 'Baik', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0748', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200251', '-', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0749', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', 'BPS Pusat', '310010200252', '-', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'STAF SUBBAG KEUANGAN', NULL),
('BRG-0750', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200253', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0751', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200254', '-', 'Rusak Berat', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0752', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200255', '-', 'Rusak Berat', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0753', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', 'BPS Pusat', '310010200256', '-', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0754', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200257', '-', 'Rusak Ringan', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0755', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200261', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0756', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200262', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0757', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200263', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0758', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200264', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0759', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200265', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0760', 'LTP', 'TOSHIBA Satelite Pro U500', '2009', '-', '310010200266', '-', 'Rusak Berat', '2', 'GUDANG PBJ', 'GUDANG PBJ', NULL),
('BRG-0761', 'LTP', 'Lenovo/Thinkpad L412', '2011', '-', '3100102002550', '0', 'Rusak Berat', '0', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0762', 'LTP', 'Lenovo/Thinkpad L412', '2011', 'BPS Pusat', '3100102002551', '0', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0763', 'LTP', 'Fujitsu/Lifebook T580', '2011', '-', '3100102002552', 'Q0Y02200', 'Baik', '2', 'RUANG KABID NERWILIS', 'RUANG KABID NERWILIS', NULL),
('BRG-0764', 'LTP', 'Fujitsu/Lifebook T580', '2011', '-', '3100102002553', '0', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0765', 'LTP', 'Fujitsu/Lifebook T580', '2011', '-', '3100102002554', '0', 'Rusak', '2', 'RUANG KABID DISTRIBUSI', 'RUANG KABID DISTRIBUSI', NULL),
('BRG-0766', 'LTP', 'Fujitsu/Lifebook T580', '2011', '-', '3100102002555', 'C10Z52570Y', 'Baik', '2', 'RUANG KABID STAT. PRODUKSI', 'RUANG KABID STAT. PRODUKSI', NULL),
('BRG-0767', 'LTP', 'Fujitsu/Lifebook T580', '2011', '-', '3100102002556', '0', 'Baik', '2', 'RUANG KABID STAT. SOSIAL', 'RUANG KABID STAT. SOSIAL', NULL),
('BRG-0768', 'LTP', 'LENOVO/THINKPAD T420', '2012', '-', '3100102002628', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0769', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002629', '0', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0770', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002630', '0', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0771', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002631', '0', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0772', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002632', '0', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0773', 'LTP', 'Pavilion 14/v043tx', '2014', 'Internal', '3100102002633', '0', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0774', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002634', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0775', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002635', '0', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0776', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002636', '5CD445F207', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0777', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002637', '5CD445BTXW', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0778', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002638', '0', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0779', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002639', 'F24006143803696', 'Rusak', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0780', 'LTP', 'Pavilion 14/v043tx', '2014', 'Internal', '3100102002640', 'F24006132700627', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0781', 'LTP', 'Pavilion 14/v043tx', '2014', 'Internal', '3100102002641', '0', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0782', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002642', '0', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0783', 'LTP', 'Pavilion 14/v043tx', '2014', 'Internal', '3100102002643', '0', 'Rusak', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0784', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002644', '5CD445FZ4J', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0785', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002645', '0', 'Rusak', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0786', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002646', '5CD445FZ59', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0787', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002647', '5CD445F25D', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0788', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002648', '5CD445F25F', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0789', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002649', '5CD445FZ5G', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0790', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002650', '0', 'Baik', '1', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0791', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002651', '0', 'Rusak', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0792', 'LTP', 'Pavilion 14/v043tx', '2014', '-', '3100102002652', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0793', 'LTP', 'Pavilion 14/v043tx', '2014', 'BPS Pusat', '3100102002653', '0', 'Rusak', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0794', 'LTP', 'Panasonic', '2011', '-', '310010200336', 'DFQX3A14XB', 'Rusak', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0795', 'LTP', 'Panasonic', '2011', '-', '310010200337', '0', 'Baik', '2', 'RUANG KABID DISTRIBUSI', 'RUANG KABID DISTRIBUSI', NULL),
('BRG-0796', 'LTP', 'Panasonic', '2011', '-', '310010200338', '0', 'Baik', '2', 'RUANG KABID IPDS', 'RUANG KABID IPDS', NULL),
('BRG-0797', 'LTP', 'Panasonic', '2011', '-', '310010200339', '0', 'Baik', '2', 'RUANG KABID STAT. PRODUKSI', 'RUANG KABID STAT. PRODUKSI', NULL),
('BRG-0798', 'LTP', 'Panasonic', '2011', '-', '310010200340', 'CF19CFHICFS9CFU', 'Baik', '2', 'RUANG KABID STAT. SOSIAL', 'RUANG KABID STAT. SOSIAL', NULL),
('BRG-0799', 'LTP', 'Panasonic', '2011', '-', '310010200341', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0800', 'LTP', 'Panasonic', '2011', '-', '310010200342', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0801', 'LTP', 'Fujitsu/T-580', '2011', '-', '310010200391', 'QOYO2049', 'Rusak', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0802', 'LTP', 'Fujitsu/SH 782', '2013', 'BPS Pusat', '3100102003162', 'R3300266', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0803', 'LTP', 'Fujitsu/SH 782', '2013', 'BPS Pusat', '3100102003163', '0', 'Baik', '0', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0804', 'LTP', 'Fujitsu/SH 782', '2013', 'BPS Pusat', '3100102003164', '0', 'Baik', '0', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0805', 'LTP', 'HP Pavilion 14-v200', '2015', '-', '3100102003165', 'SCD5133HXP', 'Baik', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0806', 'LTP', 'HP Pavilion 14-v200', '2015', 'BPS Pusat', '3100102003166', '0', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0807', 'LTP', 'Fujitsu M532', '2013', '-', '31001020081115', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0808', 'LTP', 'Fujitsu M532', '2013', '-', '31001020081116', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0809', 'LTP', 'Fujitsu M532', '2013', '-', '31001020081117', '-', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0810', 'LTP', 'Fujitsu M532', '2013', '-', '31001020081118', '-', 'Rusak Berat', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0811', 'LTP', 'Fujitsu M532', '2013', '-', '31001020081119', '-', 'Rusak Berat', '2', 'RUANG KEPALA BPS PROV. JATENG', 'RUANG KEPALA BPS PROV. JATENG', NULL),
('BRG-0812', 'LTP', 'DELL LATITUDE 10', '2013', '-', '31001020081179', '0', 'Rusak Berat', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0813', 'SM', 'Fujitsu/LT20', '2010', '-', '31002010041', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0814', 'SM', 'Dell PowerEdge VRTX Rack Chassis Tipe A', '2015', '-', '31002010042', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0815', 'SH', 'Trendnet/TEG-S80g', '2010', '-', '31002020151', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0816', 'SH', 'Trendnet/TEG-S80g', '2010', '-', '31002020152', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0817', 'SH', 'Trendnet/TEG-S80g', '2010', '-', '31002020153', 'CA09398001067', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0818', 'SH', 'Trendnet/TEG-S80g', '2010', '-', '31002020154', '0', 'Baik', '2', 'RUANG KABID IPDS', 'RUANG KABID IPDS', NULL),
('BRG-0819', 'SH', 'Trendnet/TEG-S80g', '2010', '-', '31002020155', '0', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0820', 'SH', 'Trendnet/TEG-S80g', '2010', '-', '31002020156', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0821', 'SH', 'Trendnet/TEG-240WS', '2010', '-', '31002020157', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0822', 'SH', 'Trendnet/TEG-240WS', '2010', '-', '31002020158', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0823', 'PR', 'Fuji Xerox / Phaser 3428D', '2008', '-', '310020300333', '0', 'Baik', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0824', 'PR', 'HP COLOUR LASER JET 1600', '2008', '-', '310020300337', '-', 'Rusak', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0825', 'PR', 'Fuji Xerox / Ducoprint C3055DX', '2008', '-', '310020300340', '0', 'Rusak Ringan', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0826', 'PR', 'HP/LaserJet P4515X', '2010', '-', '310020300341', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0827', 'PR', 'HP/LaserJet P4515X', '2010', '-', '310020300342', '0', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0828', 'PR', 'HP/LaserJet P4515X', '2010', '-', '310020300343', '0', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0829', 'PR', 'HP Laser Jet P2055D', '2011', '-', '310020300344', 'CNCJ407202', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0830', 'PR', 'HP Laser Jet P2055D', '2011', 'BPS Pusat', '310020300345', '0', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0831', 'PR', 'HP Laser Jet P2055D', '2011', '-', '310020300346', '0', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0832', 'PR', 'HP Laser Jet P2055D', '2011', '-', '310020300347', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0833', 'PR', 'HP Laser Jet P2055D', '2011', '-', '310020300348', 'CNCJ307487', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0834', 'PR', 'HP Laser Jet P2055D', '2011', '-', '310020300349', 'CNCJ307510', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0835', 'PR', 'HP Colour LaserJet CP2025dn', '2011', '-', '310020300377', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0836', 'PR', 'HP LaserJet P2055dn', '2011', '-', '310020300378', '0', 'Baik', '2', 'RUANG KABID IPDS', 'RUANG KABID IPDS', NULL),
('BRG-0837', 'PR', 'HP LaserJet P2055dn', '2011', '-', '310020300379', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0838', 'PR', 'HP LaserJet P2055dn', '2011', '-', '310020300380', '0', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0839', 'PR', 'HP LaserJet P2055dn', '2011', '-', '310020300381', 'VNC3H02506', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0840', 'PR', 'HP2055DN', '2011', '-', '310020300382', 'TSH1361715', 'Baik', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0841', 'PR', 'Laserjet Pro M451 dn', '2014', '-', '310020300383', 'CNF6305167', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0842', 'PR', 'Laserjet Pro M451 dn', '2014', '-', '310020300384', 'CNF6305173', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0843', 'PR', 'Laserjet Pro M451 dn', '2014', '-', '310020300385', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0844', 'PR', 'Laserjet Pro M451 dn', '2014', '-', '310020300386', 'CNFG305290', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0845', 'PR', 'Laserjet Pro M451 dn', '2014', '-', '310020300387', 'CNFG305291', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0846', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300388', '0', 'Baik', '2', 'RUANG RAPAT PIMPINAN', 'RUANG RAPAT PIMPINAN', NULL),
('BRG-0847', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300389', '0', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0848', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300390', 'VNH4608474', 'Baik', '2', 'RUANG KABID STAT. SOSIAL', 'RUANG KABID STAT. SOSIAL', NULL),
('BRG-0849', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300391', 'VNH4608475', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0850', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300392', '0', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0851', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300393', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0852', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300394', '0', 'Baik', '2', 'RUANG KABID STAT. PRODUKSI', 'RUANG KABID STAT. PRODUKSI', NULL),
('BRG-0853', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300395', '0', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0854', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300396', 'VNH4608481', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0855', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300397', 'VNH4608508', 'Baik', '2', 'RUANG KABID DISTRIBUSI', 'RUANG KABID DISTRIBUSI', NULL),
('BRG-0856', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300398', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0857', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '310020300399', '0', 'Baik', '2', 'RUANG KEPALA BPS PROV. JATENG', 'RUANG KEPALA BPS PROV. JATENG', NULL),
('BRG-0858', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '3100203003100', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0859', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '3100203003101', 'VNH4605574', 'Baik', '2', 'RUANG KABID NERWILIS', 'RUANG KABID NERWILIS', NULL),
('BRG-0860', 'PR', 'Laserjet Pro M401 dw', '2014', '-', '3100203003102', '0', 'Rusak', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0861', 'SC', 'Canonscan CS8800F', '2008', '-', '31002030046', '0', 'Baik', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0862', 'SC', 'Fujitsu/Fi-6800', '2009', '-', '310020300412', '0', 'Rusak', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0863', 'SC', 'Fujitsu/Fi-6800', '2009', '-', '310020300413', '0', 'Baik', '2', 'Lantai Dasar', 'Lantai Dasar', NULL),
('BRG-0864', 'SC', 'Fujitsu/Fi-6800', '2009', '-', '310020300414', '-', 'Baik', '2', 'Lantai Dasar', 'Lantai Dasar', NULL),
('BRG-0865', 'SC', 'Fujitsu/Fi-6800', '2009', '-', '310020300415', '-', 'Rusak Ringan', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0866', 'SC', 'Fujitsu/Fi-6800', '2009', '-', '310020300416', '-', 'Rusak Berat', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0867', 'SC', 'Fujitsu Fi-6770', '2011', '-', '310020300424', '0', 'Rusak Berat', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0868', 'SC', 'HP Scanjet 5590', '2014', '-', '310020300425', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0869', 'SC', 'HP Scanjet 5590', '2014', '-', '310020300426', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0870', 'SC', 'HP Scanjet 5590', '2014', '-', '310020300427', 'CN454XH06C', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0871', 'SC', 'HP Scanjet 5590', '2014', '-', '310020300428', '0', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0872', 'SC', 'HP Scanjet 5590', '2014', '-', '310020300429', 'CN454XH03Z', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0873', 'SC', 'Fujitsu Document Scanner fi-5950', '2015', '-', '310020300430', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0874', 'SC', 'Fujitsu Document Scanner fi-5950', '2015', '-', '310020300431', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0875', 'SC', 'Fujitsu Image Scanner fi-7260', '2015', '-', '310020300432', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0876', 'PLT', 'HP/Design Jet T610 (44 inch)', '2008', '-', '31002030051', '0', 'Baik', '2', 'GUDANG IPDS', 'GUDANG IPDS', NULL),
('BRG-0877', 'LCD', 'Toshiba', '2006', '-', '31002030061', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0878', 'LCD', 'Toshiba', '2006', '-', '31002030062', '0', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0879', 'LCD', 'EPSON EMP S5/X5', '2008', '-', '31002030064', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0880', 'LCD', 'EPSON EMP S5/X5', '2008', '-', '31002030065', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0881', 'LCD', 'EPSON EMP S5/X5', '2008', '-', '31002030066', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0882', 'LCD', 'EPSON EMP S5/X5', '2008', '-', '31002030068', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0883', 'LCD', 'Epson / EB-X6', '2008', '-', '310020300610', '0', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0884', 'LCD', 'Epson / EB-X6', '2008', '-', '310020300611', '0', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0885', 'LCD', 'Epson EB-X24', '2015', 'BPS Pusat', '310020300614', '0', 'Baik', '0', 'Ruang Aula', 'Ruang Aula', NULL),
('BRG-0886', 'LCD', 'Epson EB-X24', '2015', '-', '310020300615', '0', 'Baik', '1', 'Ruang Aula', 'Ruang Aula', NULL),
('BRG-0887', 'LCD', 'Epson EB-X24', '2015', 'BPS Pusat', '310020300616', '0', 'Baik', '1', 'RUANG RAPAT PIMPINAN', 'RUANG RAPAT PIMPINAN', NULL),
('BRG-0888', 'HD_E', 'Buffalo / HD-HS500U2', '2008', '-', '31002030071', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0889', 'HD_E', 'Seagate', '2010', '-', '31002030072', '0', 'Rusak', '0', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0890', 'HD_E', 'TRANSCEND', '2010', 'BPS Pusat', '31002030075', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0891', 'HD_E', 'TRANSCEND', '2010', '-', '31002030076', '0', 'Baik', '2', 'RUANG KABID STAT. SOSIAL', 'RUANG KABID STAT. SOSIAL', NULL),
('BRG-0892', 'HD_E', 'TRANSCEND', '2010', '-', '31002030077', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0893', 'HD_E', 'TRANSCEND', '2010', '-', '31002030078', '0', 'Baik', '2', 'RUANG KABID DISTRIBUSI', 'RUANG KABID DISTRIBUSI', NULL),
('BRG-0894', 'HD_E', 'TOSHIBA RATIO', '2010', '-', '310020300710', '0', 'Baik', '2', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', 'RUANG SEKRETARIS KEPALA BPS PROV. JATENG', NULL),
('BRG-0895', 'HD_E', 'TOSHIBA RATIO', '2010', '-', '310020300711', '0', 'Baik', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0896', 'HD_E', 'Samsung/Slim External DVD Writer', '2011', '-', '310020300746', '0', 'Baik', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0897', 'HD_E', 'Samsung/Slim External DVD Writer', '2011', '-', '310020300747', '0', 'Baik', '2', 'RUANG KEPALA BPS PROV. JATENG', 'RUANG KEPALA BPS PROV. JATENG', NULL),
('BRG-0898', 'HD_E', 'Samsung/Slim External DVD Writer', '2011', '-', '310020300748', '0', 'Baik', '2', 'RUANG KABID DISTRIBUSI', 'RUANG KABID DISTRIBUSI', NULL),
('BRG-0899', 'HD_E', 'Samsung/Slim External DVD Writer', '2011', '-', '310020300749', '-', 'Baik', '2', 'RUANG KABID STAT. SOSIAL', 'RUANG KABID STAT. SOSIAL', NULL),
('BRG-0900', 'HD_E', 'Samsung/Slim External DVD Writer', '2011', '-', '310020300750', '0', 'Rusak Berat', '2', 'RUANG KABID STAT. PRODUKSI', 'RUANG KABID STAT. PRODUKSI', NULL),
('BRG-0901', 'HD_E', 'Buffalo/Drivestation', '2011', '-', '310020300786', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0902', 'HD_E', 'Buffalo/HD PXT1TU2', '2011', '-', '310020300787', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0903', 'HD_E', 'Buffalo/HD PXT1TU2', '2011', '-', '310020300788', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0904', 'HD_E', 'Buffalo/HD PXT1TU2', '2011', '-', '310020300789', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0905', 'HD_E', 'Buffalo/HD PXT1TU2', '2011', '-', '310020300790', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0906', 'HD_E', 'Buffalo/HD PXT1TU2', '2011', '-', '310020300791', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0907', 'HD_E', 'Buffalo/HD PXT1TU2', '2011', '-', '310020300792', '0', 'Baik', '2', 'RUANG KEPALA BPS PROV. JATENG', 'RUANG KEPALA BPS PROV. JATENG', NULL),
('BRG-0908', 'HD_E', 'Buffalo/MinistationHD-PXT500U2', '2011', '-', '3100203007128', '0', 'Baik', '2', 'RUANG KABAG TATA USAHA', 'RUANG KABAG TATA USAHA', NULL),
('BRG-0909', 'HD_E', 'Buffalo/MinistationHD-PXT500U2', '2011', '-', '3100203007129', '0', 'Baik', '2', 'RUANG KABID STAT. PRODUKSI', 'RUANG KABID STAT. PRODUKSI', NULL),
('BRG-0910', 'HD_E', 'Buffalo/MinistationHD-PXT500U2', '2011', '-', '3100203007130', '0', 'Baik', '2', 'RUANG KABID DISTRIBUSI', 'RUANG KABID DISTRIBUSI', NULL),
('BRG-0911', 'HD_E', 'Buffalo/MinistationHD-PXT500U2', '2011', '-', '3100203007131', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0912', 'HD_E', 'Buffalo/MinistationHD-PXT500U2', '2011', '-', '3100203007132', '7.56E+13', 'Baik', '2', 'RUANG KABID NERWILIS', 'RUANG KABID NERWILIS', NULL),
('BRG-0913', 'HD_E', 'Buffalo/MinistationHD-PXT500U2', '2011', '-', '3100203007133', '0', 'Baik', '2', 'RUANG KABID STAT. SOSIAL', 'RUANG KABID STAT. SOSIAL', NULL),
('BRG-0914', 'HD_E', 'Buffalo/Ministation HD-PXT500U2', '2010', '-', '3100203007134', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0915', 'HD_E', 'Buffalo/Ministation HD-PXT500U2', '2010', '-', '3100203007135', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0916', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007136', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0917', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007137', '0', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0918', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007138', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0919', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007139', '0', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0920', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007140', '0', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0921', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007141', 'WCC4NGTYTSXL', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0922', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007142', '7.56E+13', 'Rusak', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-0923', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007143', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0924', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007144', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0925', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007145', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0926', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007146', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0927', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007147', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0928', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007148', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0929', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007149', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0930', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007150', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0931', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007151', 'WCC4N6TYT7A3', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0932', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007152', 'WCC4N6TYT7A3', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0933', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007153', 'WCC4NNARET4R', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0934', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007154', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0935', 'HD_E', 'WD ( Western Digital)', '2014', '-', '3100203007155', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0936', 'HD_E', 'Buffalo HD-PXT500U2', '2010', '-', '3100203007156', '0', 'Baik', '2', 'Uraian Ruang Tidak Ada', 'Uraian Ruang Tidak Ada', NULL),
('BRG-0937', 'SRV', 'FUJITSU/RX300S5', '2010', '-', '31002040014', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0938', 'SRV', 'FUJITSU/RX300S5', '2010', '-', '31002040015', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0939', 'SRV', 'FUJITSU/RX300S5', '2010', '-', '31002040016', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0940', 'SRV', 'FUJITSU/RX300S5 DATA CAPTURE B6', '2010', '-', '31002040017', '-', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0941', 'SRV', 'FUJITSU/PYTX300S5', '2010', '-', '31002040018', '-', 'Rusak Ringan', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0942', 'SRV', 'Dell Power Edge M520 Server Node for VRTX Chassis', '2015', '-', '31002040019', '0', 'Rusak Ringan', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0943', 'SRV', 'Dell Power Edge M520 Server Node for VRTX Chassis', '2015', '-', '310020400110', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0944', 'SRV', 'Dell Power Edge M520 Server Node for VRTX Chassis', '2015', '-', '310020400111', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0945', 'SRV', 'Dell Power Edge M520 Server Node for VRTX Chassis', '2015', '-', '310020400112', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0946', 'RTR', 'Mikrotik RB1100', '2011', '-', '31002040021', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0947', 'SH', 'TRENDNET TEG-160 WS', '2010', '-', '31002040032', '-', 'Baik', '2', '#N/A', '#N/A', NULL),
('BRG-0948', 'SH', 'TRENDNET TEG-160 WS', '2010', '-', '31002040033', '-', 'Rusak Ringan', '0', '#N/A', '#N/A', NULL),
('BRG-0949', 'SH', 'TRENDNET TEG-160 WS', '2010', '-', '31002040034', '0', 'Rusak Berat', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0950', 'SH', 'TRENDNET TEG-240 WS', '2010', '-', '31002040035', '0', 'Rusak Berat', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0951', 'SH', 'TRENDNET TEG-240 WS', '2010', '-', '31002040036', '0', 'Baik', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-0952', 'SH', 'TRENDNET TEG-240 WS', '2010', '-', '31002040037', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0953', 'SH', 'DGS-1008D', '2011', '-', '31002040038', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0954', 'SH', 'DGS-1008D', '2011', '-', '31002040039', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0955', 'SH', 'DGS-1008D', '2011', '-', '310020400310', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0956', 'SH', 'DGS-1008D', '2011', '-', '310020400311', '0', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-0957', 'SH', 'DGS-1008D', '2011', '-', '310020400312', '0', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0958', 'SH', 'DGS-1008D', '2011', '-', '310020400313', '0', 'Baik', '2', 'RUANG SUBBAG KEPEGAWAIAN', 'RUANG SUBBAG KEPEGAWAIAN', NULL),
('BRG-0959', 'SH', 'DGS-1008D', '2011', '-', '310020400314', '0', 'Baik', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0960', 'SH', 'DGS-1008D', '2011', '-', '310020400315', '0', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-0961', 'SH', 'DGS-1008D', '2011', '-', '310020400316', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0962', 'SH', 'DGS-1008D', '2011', '-', '310020400317', '0', 'Baik', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-0963', 'SH', 'DGS-1008D', '2011', '-', '310020400318', 'CA0948W639177', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0964', 'SH', 'DGS-1008D', '2011', '-', '310020400319', 'F3709BB001152', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-0965', 'SH', 'DGS-1008D', '2011', '-', '310020400320', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0966', 'SH', 'DGS-1008D', '2011', '-', '310020400321', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0967', 'SH', 'DGS-1008D', '2011', '-', '310020400322', '0', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-0968', 'SH', 'DGS-1008D', '2011', '-', '310020400323', '0', 'Baik', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-0969', 'SH', 'DGS-1008D', '2011', '-', '310020400324', '0', 'Baik', '2', 'Ruang Aula', 'Ruang Aula', NULL),
('BRG-0970', 'SH', 'Linksys E3000', '2011', '-', '310020400325', '0', 'Baik', '2', 'RUANG PERPUSTAKAAN', 'RUANG PERPUSTAKAAN', NULL),
('BRG-0971', 'SH', 'Linksys E3000', '2011', '-', '310020400326', '0', 'Baik', '2', 'RUANG RAPAT PIMPINAN', 'RUANG RAPAT PIMPINAN', NULL),
('BRG-0972', 'SH', 'Linksys E3000', '2011', '-', '310020400327', '0', 'Baik', '2', 'Ruang Aula', 'Ruang Aula', NULL),
('BRG-0973', 'Rak', 'Rak Server', '2011', '-', '31002040141', '-', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0974', 'Rak', 'ABBA Rack 19\",', '2015', '-', '31002040142', '-', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0975', 'Firewa', 'Dell SonicWALL NSA 2600', '2015', '-', '310020401512', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0976', 'Rak', 'Rak Switch', '2011', '-', '31002040161', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0977', 'Rak', 'Rak Switch', '2011', '-', '31002040162', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0978', 'Rak', 'Rak Switch', '2011', '-', '31002040163', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0979', 'WAP', 'Dell SonicPoint Ace', '2015', '-', '31002040231', '0', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0980', 'WAP', 'Dell SonicPoint Ace', '2015', '-', '31002040232', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0981', 'SH', 'axway/57X0 appliance', '2012', '-', '31002040241', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0982', 'SH', 'axway/47X0 appliance', '2012', '-', '31002040242', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0983', 'SH', 'riverbed/steelhead 550M', '2012', '-', '31002040243', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0984', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '31002040244', 'Y08X587CIN4CY', 'Baik', '2', 'RUANG BIDANG IPDS', 'RUANG BIDANG IPDS', NULL),
('BRG-0985', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '31002040245', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0986', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '31002040246', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0987', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '31002040247', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0988', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '31002040248', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0989', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '31002040249', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0990', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402410', '0', 'Baik', '2', 'KAB. BREBES', 'KAB. BREBES', NULL),
('BRG-0991', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402411', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0992', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402412', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0993', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402413', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0994', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402414', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0995', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402415', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0996', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402416', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0997', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402417', '0', 'Baik', '2', 'KAB. KLATEN', 'KAB. KLATEN', NULL),
('BRG-0998', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402418', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-0999', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402419', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1000', 'SH', 'Dell/Power Connect 2800 series (2842)', '2013', '-', '310020402420', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1001', 'SH', 'Dell Networking X1026', '2015', '-', '310020402456', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1002', 'SH', 'Dell Networking X1026', '2015', '-', '310020402457', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1003', 'SH', 'Dell Networking X1026', '2015', '-', '310020402458', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1004', 'SH', 'Dell Networking X1026', '2015', '-', '310020402459', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1005', 'SH', 'Dell Networking X1026', '2015', '-', '310020402460', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1006', 'SH', 'Dell Networking X1026', '2015', '-', '310020402461', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1007', 'SH', 'Dell Networking X1026', '2015', '-', '310020402462', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1008', 'SH', 'Dell Networking X1026', '2015', '-', '310020402463', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1009', 'SH', 'Dell Networking X1018', '2015', '-', '310020402464', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1010', 'SH', 'Dell Networking X1018', '2015', '-', '310020402465', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1011', 'SH', 'Dell Networking X1018', '2015', '-', '310020402466', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1012', 'SH', 'Dell Networking X1018', '2015', '-', '310020402467', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1013', 'SH', 'Dell Networking X1018', '2015', '-', '310020402468', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1014', 'SH', 'Dell Networking X1026P Smart Web Managed Switch', '2015', '-', '310020402469', '0', 'Baik', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1015', 'PC', 'DELL/OPTIPLEX 780', '2009', 'BPS Pusat', '3100102001115', 'GMVJ32S', 'Baik', '2', 'RUANG BIDANG STAT. PRODUKSI', '196602031994011001', NULL),
('BRG-1016', 'LTP', 'DELL-XPS-15-9570', '2018', 'Internal', '', '1CKXMQ2', 'Rusak', '2', 'RUANG BIDANG NERWILIS', '197405141994031003', NULL),
('BRG-1017', 'LTP', 'DELL-XPS-15-9570', '2018', 'Internal', '3.10.01.02.002.698', '3HHVMQ2', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', '--Pilih NIP--', NULL),
('BRG-1018', 'UPS', 'Vektor Ablerex', '2013', 'BPS Pusat', '30050206017946', '', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', '197909162000121003', NULL),
('BRG-1019', 'UPS', 'Vektor Ablerex', '2013', 'BPS Pusat', ' 3050206017951', '', 'Rusak', '2', 'RUANG KABID STAT. PRODUKSI', '196504191988021001', NULL),
('BRG-1020', 'UPS', 'Vektor Ablerex', '2013', 'BPS Pusat', ' 3050206017951', '', 'Rusak', '2', 'RUANG KABID STAT. PRODUKSI', '196504191988021001', NULL),
('BRG-1021', 'LTP', 'DELL XPS 15 9570', '2018', 'Internal', '31001020002701', '5ZQXMQ2', 'Baik', '2', 'RUANG KABID STAT. PRODUKSI', '196504191988021001', NULL),
('BRG-1022', 'LCD', 'NEC VT460', '1989', 'Internal', '31002030063', '', 'Baik', '0', 'RUANG SERVER', '--Pilih NIP--', NULL),
('BRG-1023', 'LCD', 'Epson EB 1725', '2010', 'Internal', '30501050481', 'KYWF9Y0031L', 'Baik', '2', 'RUANG SERVER', '', NULL),
('BRG-1024', 'PR', 'HP Laserjet Pro 400 Color M451dn', '2014', 'Internal', '310020300383', '', 'Rusak', '0', 'RUANG KEPALA BPS PROV. JATENG', '--Pilih NIP--', NULL);
INSERT INTO `barang` (`id_barang`, `id_jenis`, `merk`, `tahun_perolehan`, `asal`, `NIB`, `serial_number`, `ket`, `status`, `lokasi`, `pemegang`, `Catatan`) VALUES
('BRG-1025', 'SC', 'Brother ADS-2400N', '2018', 'Internal', '310020300473', 'E75521F8G229005', 'Baik', '2', 'RUANG BIDANG STAT. SOSIAL', '--Pilih NIP--', NULL),
('BRG-1026', 'LTP', 'HP Probook', '2018', 'BPS Pusat', '3100102002693', '5CD8327X8L', 'Rusak', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1027', 'LTP', 'HP Pavilion 14', '2016', 'Internal', '3.10.01.02.002.639', '5CD445FZ19', 'Baik', '1', 'RUANG BIDANG STAT. SOSIAL', '198202272004122002', NULL),
('BRG-1028', 'PR', 'HP Color Laserjet Pro M452nw', '2017', 'BPS Pusat', '3100203003172', 'VNC3Q02627', 'Rusak', '0', 'RUANG PERPUSTAKAAN', '--Pilih NIP--', NULL),
('BRG-1029', 'PR', 'HP COlor Laserjet Pro M452dn', '2018', NULL, '3100203003188', '', NULL, '0', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-1030', 'LTP', 'HP', '2018', 'Internal', '3100102002693', 'XXX', 'Rusak', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1031', 'PC', 'DELL/OPTOPLEX 780', '2010', 'BPS Pusat', '3100102011017', '0', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', '196408101991022001', NULL),
('BRG-1032', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', ' 3100102001146', 'XXX', 'Baik', '2', 'RUANG BIDANG NERWILIS', '196709251994012001', NULL),
('BRG-1033', 'PC', 'Dell Optiplex 3020M', '2015', 'BPS Pusat', ' 3100102001145', 'XXX', 'Baik', '2', 'RUANG BIDANG NERWILIS', '198708292009122003', NULL),
('BRG-1034', 'LTP', 'HP Pavilion ', '2014', 'Internal', '3100102003165', 'xxx', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', '198204262011012009', NULL),
('BRG-1035', 'LTP', 'HP Pavilion', '2014', 'Internal', '-', '-', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', '197710061998031002', NULL),
('BRG-1036', 'LTP', 'HP', '2018', 'BPS Pusat', '3100102002691', '0', 'Rusak', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1037', 'LTP', 'HP Pavilion', '2014', 'Internal', '3100102002630', '-', 'Rusak', '2', 'RUANG SUBBAG PBJ', '197711021999121001', NULL),
('BRG-1038', 'SC', 'brother', '2018', 'Internal', '310020300472', 'E75521G8G230885', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', '198105292003122002', NULL),
('BRG-1039', 'LTP', 'HP Probook 440 G5 (1MJ83AV)', '2018', 'BPS Pusat', '3100102002692', '1MJ83AV', 'Baik', '1', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1040', 'UPS', 'Eaton 5E650IUSB', '2020', 'Internal', '3060101048221', 'PA62L05HL1', 'Baik', '0', 'RUANG SERVER', '--Pilih NIP--', NULL),
('BRG-1041', 'PC', 'Lenovo', '2019', 'BPS Pusat', '31001020011174', 'xxx', 'Rusak', '2', 'RUANG PERPUSTAKAAN', '', NULL),
('BRG-1042', 'PR', 'HP Laserjet Pro Color M 452DN', '2018', 'Internal', '3100203003182', '', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', '196607171989031002', NULL),
('BRG-1043', 'LTP', 'Fujitsu', '2011', 'BPS Pusat', '3100102002554', ' ', 'Rusak', '2', 'RUANG SERVER', '--Pilih NIP--', NULL),
('BRG-1044', 'PR', 'HP', '2018', 'Internal', '3100203003', '-', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'RUANG SUBBAG PBJ', NULL),
('BRG-1045', 'LTP', 'HP ProBook', '2018', 'BPS Pusat', '3100102002690', '-', 'Rusak', '2', 'RUANG SERVER', 'RUANG SERVER', NULL),
('BRG-1046', 'LTP', 'HP', '2015', 'Internal', '3100102002635', '', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'Staf Distribusi', NULL),
('BRG-1047', 'LTP', 'HP Pavilion 15-DK1041TX', '2020', 'Internal', '3100102002733', '', 'Rusak', '2', 'RUANG SUBBAG PBJ', '', NULL),
('BRG-1048', 'HD_E', 'SEAGATE', '2019', 'Internal', '3100203007186', '', 'Rusak', '2', 'RUANG SUBBAG PBJ', 'SUBBAG PBJ', NULL),
('BRG-1049', 'RTR', 'Linksys', '2020', 'Internal', '3100204002', '-', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-1050', 'LTP', 'Lenovo _thinkpad_Yoga_L13', '2020', 'Internal', '3100102002729', '-', 'Rusak', '2', 'RUANG KABID NERWILIS', 'RUANG KABID NERWILIS', NULL),
('BRG-1051', 'PR', 'HP Laserjet Pro Color M452', '2018', 'Internal', '3100203003', '-', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-1052', 'LTP', 'HP Pavilion 15-dk1041TX', '2020', 'Internal', '3100102002706', '-', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-1053', 'LTP', 'HP', '2018', 'BPS Pusat', '3100102003168', '', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-1054', 'PC', 'Lenovo ThinkCenter M720t', '2019', 'BPS Pusat', '31001020011214', '', 'Rusak', '2', 'RUANG KEPALA BPS PROV. JATENG', 'RUANG KEPALA BPS PROV. JATENG', NULL),
('BRG-1055', 'PR', 'HP Laserjet Pro 400', '2014', 'Internal', '3100203003', '-', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-1056', 'LTP', 'HP Pavilion 15-DK1041TX', '2020', 'Internal', '3100102002711', '-', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-1057', 'LTP', 'HP Pavilion 15', '2020', 'Internal', '3100102002709', '-', 'Baik', '1', 'RUANG SERVER', '--Pilih NIP--', NULL),
('BRG-1058', 'LTP', 'Dell XPS', '2018', 'Internal', '3100102002699', '', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-1059', 'UPS', 'EATON', '2020', 'Internal', '3060101048252', '', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-1060', 'UPS', 'EATON', '2020', 'Internal', '3060101048223', '', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-1061', 'UPS', 'EATON', '2020', 'Internal', '3060101048290', '', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-1062', 'UPS', 'EATON', '2020', 'Internal', '3060101048287', '', 'Baik', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-1063', 'UPS', 'Vektor Ablerex Vesto 625', '2020', 'BPS Pusat', '306010104819', '', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-1064', 'UPS', 'Vektor Ablerex Vesto 625', '2015', 'BPS Pusat', '306010104814', '', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-1065', 'UPS', 'Vektor Ablerex Vesto 625', '2015', 'BPS Pusat', '3060101048150', '', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL),
('BRG-1066', 'UPS', 'Vektor Ablerex', '2015', 'BPS Pusat', '306010104856', '', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-1067', 'PR', 'HP Laserjet P2055D', '2011', 'Internal', '310020300345', '-', 'Rusak', '2', 'RUANG SUBBAG KEUANGAN', 'RUANG SUBBAG KEUANGAN', NULL),
('BRG-1068', 'LTP', 'HP Pavilion 15-DK1041TX', '2020', 'Internal', '3100102002706', '', 'Baik', '1', 'RUANG SUBBAG KEUANGAN', '198004292006042010', NULL),
('BRG-1069', 'LTP', 'HP Pavilion 15-DK1041TX', '2020', 'Internal', '3100102002711', '', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-1070', 'SH', 'Dlink', '2011', 'Internal', '310020100324', '', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-1071', 'UPS', 'Vektor Ablerex', '2015', 'BPS Pusat', '3060101048137', '', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-1072', 'LTP', 'HP 240 G8', '2021', 'Internal', '3100102002785', '', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-1073', 'LTP', 'HP Pavilion 15-DK1041TX', '2020', 'Internal', '3100102002721', '', 'Rusak', '2', 'RUANG BIDANG NERWILIS', 'RUANG BIDANG NERWILIS', NULL),
('BRG-1074', 'LTP', 'HP 240 G8', '2021', 'Internal', '3100102002812', '', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-1075', 'LTP', 'HP 240 G8', '2021', 'Internal', '3100102002800', '', 'Rusak', '2', 'RUANG BIDANG STAT. PRODUKSI', 'RUANG BIDANG STAT. PRODUKSI', NULL),
('BRG-1076', 'LTP', 'NB Thinkpad L13 Gen2 16G 1T', '2021', 'Internal', '31001020032005', '', 'Rusak', '2', 'RUANG SUBBAG BINAGRAM', 'RUANG SUBBAG BINAGRAM', NULL),
('BRG-1077', 'RTR', 'Wifi Akses Point TPLink TL-WA901ND', '2020', 'Internal', '31002040237', '', 'Rusak', '2', 'RUANG SUBBAG URUSAN DALAM', 'RUANG SUBBAG URUSAN DALAM', NULL),
('BRG-1078', 'RTR', 'Wifi Akses Point TPLink TL-WA901ND', '2020', 'Internal', '31002040236', '', 'Rusak', '2', 'POS SATPAM', 'POS SATPAM', NULL),
('BRG-1079', 'LTP', 'HP 240 G8', '2021', 'Internal', '3100102002784', '', 'Rusak', '2', 'RUANG BIDANG STAT. SOSIAL', 'RUANG BIDANG STAT. SOSIAL', NULL),
('BRG-1080', 'RTR', 'LINKSYS Mark Stream', '2020', 'Internal', '31002040023', '', 'Rusak', '2', 'RUANG BIDANG STAT. DISTRIBUSI', 'RUANG BIDANG STAT. DISTRIBUSI', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bidang`
--

CREATE TABLE `bidang` (
  `id_bidang` int NOT NULL,
  `nm_bidang` varchar(31) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bidang`
--

INSERT INTO `bidang` (`id_bidang`, `nm_bidang`) VALUES
(1, 'Subbagian Bina Program'),
(2, 'Subbagian Urusan Dalam'),
(3, 'Subbagian Kepegawaian dan Hukum'),
(4, 'Subbagian Keuangan'),
(5, 'Subbagian Perlengkapan'),
(6, 'Bidang Statistik Sosial'),
(7, 'Bidang Statistik Produksi'),
(8, 'Bidang Statistik Distribusi'),
(9, 'Bidang Nerwilis'),
(10, 'Bidang IPDS'),
(11, 'Bagian Tata Usaha');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gangguan`
--

CREATE TABLE `gangguan` (
  `id_gangguan` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `id_barang` varchar(8) COLLATE utf8mb4_general_ci NOT NULL,
  `nip` varchar(18) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `unit_kerja` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jenis_laporan` enum('gangguan_jaringan','setting_jaringan','gangguan_perangkat') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pilih_perangkat` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi_gangguan` text COLLATE utf8mb4_general_ci,
  `lokasi_setting` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jumlah_perangkat` int DEFAULT NULL,
  `tanggal_penggunaan` date DEFAULT NULL,
  `deskripsi_setting` text COLLATE utf8mb4_general_ci,
  `deskripsi_perangkat` text COLLATE utf8mb4_general_ci,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `status` enum('Pending','Proses','Selesai') COLLATE utf8mb4_general_ci DEFAULT 'Pending',
  `file_lampiran` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal_lapor` date NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ganti`
--

CREATE TABLE `ganti` (
  `id_ganti` varchar(8) NOT NULL,
  `id_barang` varchar(15) NOT NULL,
  `NIB` varchar(25) NOT NULL,
  `nip` varchar(20) NOT NULL,
  `id_barang_pengganti` varchar(15) NOT NULL,
  `ket` text,
  `tgl_ganti` date DEFAULT NULL,
  `petugas` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ganti`
--

INSERT INTO `ganti` (`id_ganti`, `id_barang`, `NIB`, `nip`, `id_barang_pengganti`, `ket`, `tgl_ganti`, `petugas`) VALUES
('GNT-0001', ' BRG-0090', ' 3050206017213', ' 196405161992031001', '', 'UPS Vektor Ablerex', '2019-01-03', 'septyaji'),
('GNT-0002', ' BRG-0521', ' 3100102001972', ' 196406191987022001', '', '', '2019-03-15', 'aris'),
('GNT-0003', ' BRG-0427', ' 3100102001188', ' 196910191992122001', '', 'ganti PSU', '2019-03-19', 'aris'),
('GNT-0004', ' BRG-0788', ' 3100102002648', ' 196709251994012001', '', 'ganti batre', '2019-06-22', 'aris'),
('GNT-0005', ' BRG-0788', ' 3100102002648', ' 196709251994012001', '', 'ganti batre ', '2019-06-24', 'aris');

-- --------------------------------------------------------

--
-- Table structure for table `jabatan`
--

CREATE TABLE `jabatan` (
  `id_jabatan` varchar(10) NOT NULL,
  `id_bidang` varchar(10) NOT NULL,
  `nm_jabatan` varchar(51) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `jabatan`
--

INSERT INTO `jabatan` (`id_jabatan`, `id_bidang`, `nm_jabatan`) VALUES
('11', '1', 'Kasubbag Bina Program'),
('12', '1', 'Staff Bina Program'),
('13', '2', 'Kasubbag Urusan Dalam'),
('14', '2', 'Staff Urusan Dalam'),
('15', '3', 'Kasubbag Kepegawaian dan Hukum'),
('16', '3', 'Staff Kepegawaian dan Hukum'),
('17', '4', 'Kasubbag Keuangan'),
('18', '4', 'Staff Keuangan'),
('19', '5', 'Kasubbag Perlengkapan'),
('20', '5', 'Staff Perlengkapan'),
('21', '6', 'Kabid Sosial'),
('22', '6', 'Kasi Kependudukan'),
('23', '6', 'Kasi Kesejahteraan Rakyat'),
('24', '6', 'Kasi Ketahanan Sosial'),
('25', '6', 'Staff Seksi Kependudukan'),
('26', '6', 'Staff Seksi Kesejahteraan Rakyat'),
('27', '6', 'Staff Seksi Ketahanan Sosial'),
('28', '7', 'Kabid Produksi'),
('29', '7', 'Kasi Pertanian'),
('30', '7', 'Kasi Industri'),
('31', '7', 'Kasi PEK'),
('32', '7', 'Staff Pertanian'),
('33', '7', 'Staff Industri'),
('34', '7', 'Staff PEK'),
('35', '8', 'Kabid Distribusi'),
('36', '8', 'Kasi Harga Konsumen'),
('37', '8', 'Kasi Keuangan dan Harga Produsen'),
('38', '8', 'Kasi Niaga dan Jasa'),
('39', '8', 'Staff Harga Konsumen'),
('40', '8', 'Staff Keuangan dan Harga Produsen'),
('41', '8', 'Staff Niaga dan Jasa'),
('42', '9', 'Kabid Nerwilis'),
('43', '9', 'Kasi Neraca Produksi'),
('44', '9', 'Kasi Neraca Konsumsi'),
('45', '9', 'Kasi Analisis Statistik Lintas Sektor'),
('46', '9', 'Staff Neraca Produksi'),
('47', '9', 'Staff Neraca Konsumsi'),
('48', '9', 'Staff Analisis Statistik Lintas Sektor'),
('49', '10', 'Kabid IPDS'),
('50', '10', 'Kasi IPD'),
('51', '10', 'Kasi JRS'),
('52', '10', 'Kasi DLS'),
('53', '10', 'Staff IPD'),
('54', '10', 'Staff JRS'),
('55', '10', 'Staff DLS');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_barang`
--

CREATE TABLE `jenis_barang` (
  `id_jenis` varchar(10) NOT NULL,
  `nm_jenis` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `jenis_barang`
--

INSERT INTO `jenis_barang` (`id_jenis`, `nm_jenis`) VALUES
('CHD', 'Camera dan Handycam'),
('Firewall', 'Firewall'),
('HD_E', 'HD External'),
('LCD', 'LCD Proyektor/Viewer'),
('LP', 'Laser Pointer'),
('LTP', 'Laptop'),
('MD', 'Modem'),
('PC', 'PC'),
('PLT', 'Plotter'),
('PR', 'Printer'),
('Rak', 'Rak Server'),
('RTR', 'Router'),
('SC', 'Scanner'),
('SH', 'Switch Hub'),
('SM', 'Storage Modul Disk'),
('SRV', 'Server'),
('Tang', 'Tang Kombinasi'),
('TBL', 'Tablet'),
('UPS', 'Unit Power Supply'),
('WAP', 'Wireless Access Point'),
('WS', 'Workstation');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kerusakan`
--

CREATE TABLE `kerusakan` (
  `id_rusak` bigint UNSIGNED NOT NULL,
  `id_barang` bigint UNSIGNED DEFAULT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `petugas_penerima` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lapor` date DEFAULT NULL,
  `deskripsi_rusak` text COLLATE utf8mb4_unicode_ci,
  `petugas_kembali` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `petugas_perbaikan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penanganan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unduh_cetak` tinyint(1) NOT NULL DEFAULT '0',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_08_064722_create_kerusakans_table', 1),
(5, '2025_09_03_021811_add_remember_token_to_m_pegawai_table', 1),
(6, '2025_09_03_023553_add_file_to_peminjaman_table', 2),
(7, '2025_09_03_032607_create_barang_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `m_bulan`
--

CREATE TABLE `m_bulan` (
  `id_bulan` varchar(2) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama_bulan` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `m_bulan`
--

INSERT INTO `m_bulan` (`id_bulan`, `nama_bulan`) VALUES
('01', 'Januari'),
('02', 'Februari'),
('03', 'Maret'),
('04', 'April'),
('05', 'Mei'),
('06', 'Juni'),
('07', 'Juli'),
('08', 'Agustus'),
('09', 'September'),
('10', 'Oktober'),
('11', 'November'),
('12', 'Desember'),
('01', 'Januari'),
('02', 'Februari'),
('03', 'Maret'),
('04', 'April'),
('05', 'Mei'),
('06', 'Juni'),
('07', 'Juli'),
('08', 'Agustus'),
('09', 'September'),
('10', 'Oktober'),
('11', 'November'),
('12', 'Desember');

-- --------------------------------------------------------

--
-- Table structure for table `m_golongan`
--

CREATE TABLE `m_golongan` (
  `id` int NOT NULL,
  `golongan` varchar(32) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m_golongan`
--

INSERT INTO `m_golongan` (`id`, `golongan`) VALUES
(11, 'I/a'),
(12, 'I/b'),
(13, 'I/c'),
(14, 'I/d'),
(21, 'II/a'),
(22, 'II/b'),
(23, 'II/c'),
(24, 'II/d'),
(31, 'III/a'),
(32, 'III/b'),
(33, 'III/c'),
(34, 'III/d'),
(41, 'IV/a'),
(42, 'IV/b'),
(43, 'IV/c'),
(44, 'IV/d'),
(45, 'IV/e');

-- --------------------------------------------------------

--
-- Table structure for table `m_lokasi`
--

CREATE TABLE `m_lokasi` (
  `id_lokasi` varchar(4) NOT NULL,
  `nama_lokasi` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `m_pegawai`
--

CREATE TABLE `m_pegawai` (
  `id` int NOT NULL,
  `nip` varchar(9) NOT NULL,
  `nama_pegawai` varchar(32) NOT NULL,
  `nipbaru` varchar(18) NOT NULL,
  `id_golongan` int DEFAULT NULL,
  `id_unitkerja` int DEFAULT NULL,
  `id_eselon` int NOT NULL DEFAULT '0',
  `is_aktif` smallint NOT NULL DEFAULT '1',
  `is_admin` tinyint(1) NOT NULL,
  `username` varchar(64) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m_pegawai`
--

INSERT INTO `m_pegawai` (`id`, `nip`, `nama_pegawai`, `nipbaru`, `id_golongan`, `id_unitkerja`, `id_eselon`, `is_aktif`, `is_admin`, `username`, `password`, `remember_token`) VALUES
(1, '340011680', 'Dr. MARGO YUWONO,S.Si, M.Si ', '196306051987021001', 43, 9200, 2, 1, 0, 'margo', '$2y$12$cZKQaWG9F.2SdpEiF1.9H./4Lse3t.26LuA2RzzuHezarKx4yUc6.', NULL),
(2, '340011847', 'ATAS PARLINDUNGAN L, S.Si, M.Si', '196412141988021001', 42, 9210, 3, 1, 0, 'atas', '$2y$12$RimpLcrll9z4OcNa5ZjjUe2moQjncbZhxz.1w.Rv58VIAwYYuCQ4W', NULL),
(3, '340013245', 'HERMANU TRI HANDOYO,SE,MM', '196405161992031001', 41, 9214, 4, 1, 0, 'hermanu', '$2y$12$yN5R2Rk.gJPevoK/XwK0OOyAohPHSuODWeJEy3LunKtVo1p4N4UlK', NULL),
(4, '340012002', 'NURROCHMAN', '196103231988121001', 21, 9214, 0, 1, 0, 'nurrochman', '$2y$12$8K/d.kKYeqFS8SAsHpLxW.y6rQEZPrz/VNQA4Imd4WfJdnZQ4DvF2', NULL),
(5, '340019095', 'SUYUTH', '196002292006041006', 21, 9214, 0, 1, 0, 'suyuth', '$2y$12$rJtrYwJrbfkel96.QfRLGetab/V0gYa0tGKNS7qHQXDPJDJLqJmFe', NULL),
(6, '340053052', 'SUNARTO ', '198211232009111001', 22, 9214, 0, 1, 0, 'sunarto', '$2y$12$gtAkigDW.33VVV2COgFK5eOTMJNSdJ.KzUOojZV1dg.iwVBhyCSUu', NULL),
(7, '340051067', 'BUDHI LISTYARAYANI, S.Si.', '198207232009022010', 32, 9214, 0, 1, 0, 'yani', '$2y$12$CiFmBONmmUOwn03DKq0OAOPhsW7zzs6Y5NlvPvyBvKqg2RN7YeTwu', NULL),
(8, '340055031', 'HENDRO DEASMARAN, A.Md.', '198012222011011008', 24, 9214, 0, 1, 0, 'hendro', '$2y$12$ULIGkBT9ldgdEvzW1tBPou3WjR9bmVO8fBeyynEbRj2YQfTQOQH1i', NULL),
(9, '340020128', 'LAELA ANISATIN', '198803142008012003', 23, 9214, 0, 1, 0, 'laela', '$2y$12$RYnlrmYn9EvatsOp00nBo.njIGCEwU9NqPSXBZ.u/EGuHfL0YiTq.', NULL),
(10, '340051167', 'HYAS AMAYSTA NUNING R, A.Md', '198605182009022010', 24, 9214, 0, 1, 0, 'hyas', '$2y$12$oaNE.0zW3VgDwZ8NR6JlCeSDXPin9EQZXgQ056GulLZWtYH8Iwkiu', NULL),
(11, '340015178', 'RUKHEDI, S.Si, MSE', '197402261995121001', 41, 9250, 4, 1, 0, 'rukhedi', '$2y$12$SyrQCaIyQZpiKlwvjKKe8.QwOXSxokuqb1thEG2uRACGHu.9jXgMO', NULL),
(12, '340007845', 'LILIK HARTATI', '196008031980122001', 32, 9212, 0, 1, 0, 'lilik', '$2y$12$Ik7DLpWs0s5c6r5MS7vKr.flDml9xio12AF6swksTmW9QHPWaFvdG', NULL),
(13, '340007859', 'MURTIAH', '196001111980122001', 32, 9212, 0, 1, 0, 'murtiah', '$2y$12$mP58P87NrNSVXeAD8ktc.e22s0H2qimXwP10R0/T2SYJ5Q7gwvZ1G', NULL),
(14, '340011710', 'DARTO YUGO SUBROTO', '196510191987031001', 33, 9212, 0, 1, 0, 'darto', '$2y$12$jw0I5g6XCwHtZY0fg.dtTebNtGdrh7MXSbfB2gS4RVS7DJy26Lmbu', NULL),
(15, '340016730', 'NOOR AISYAH, A.Md', '198110152002122001', 32, 9212, 0, 1, 0, 'noor', '$2y$12$y5DNtfjeVvrRGa6.6xT/d.D9HUZ.uS2t7mgPVWUrmcJw6ju1nnkqC', NULL),
(16, '340016626', 'MUHAMAD SOBIRIN,S.Si', '197806262002121003', 34, 9212, 0, 1, 0, 'sobirin', '$2y$12$XIaXqRlKJ2cQqV4ysJgx7.sWtaAzeaunBgdqQZvVVFBhWjYnHBWzq', NULL),
(17, '340014552', 'SUPRI TUTI EKAWATI,SE', '196901271994032002', 34, 9212, 0, 1, 0, 'tutut', '$2y$12$.MNJAy42F6iehjB9a1TmYefRldA/nUhUlNp1RI93obWKg9JuESDMS', NULL),
(18, '340012525', 'Drs. TEJO HARYOKO', '195906181990031002', 42, 9212, 0, 1, 0, 'tejo', '$2y$12$YxVwUSpvKDVBQz3ZONBSi.xY9vJmksMOZrFFOIA3C.tH5H1Sygg7.', NULL),
(19, '340055081', 'WIHARYATI, S.H.', '198403222011012013', 32, 9212, 0, 1, 0, 'wiwie', '$2y$12$pUcxteiWMX2sCqbEGdjVFOkrsRmCWHT.m5jJvd/DBxzUuQfRg6us2', NULL),
(20, '340055058', 'RENNY WIDYANINGRUM, S.Psi', '198709202011012017', 32, 9212, 0, 1, 0, 'renny', '$2y$12$hGSy0UjxnQiwO6VOJa10yOs/BL4Bi7kGOD/gRuKVVbatvoy9vcA/2', NULL),
(21, '340016072', 'LESTARI UTAMININGSIH S.ST', '197710132000022000', 33, 9212, 0, 1, 0, 'utami', '$2y$12$j0V/Ml6ReBqWy.5mpo4AkuY3J1jBE.HVAk4EVkutIui8tASCFkQ6m', NULL),
(22, '340007263', 'R. DEWI UMARAKTI, S.Si', '196006181980022001', 34, 9213, 4, 1, 0, 'dewi', '$2y$12$Q.mANbKDgsdR3jUm3RAozOHkpBMulsoCOUZitYSI/u956D0U4ZcAi', NULL),
(23, '340009959', 'IMAN AGUS WISMONO', '196108271983011001', 32, 9213, 0, 1, 0, 'agus', '$2y$12$HvKY9HqEyN1.695jICCQCuIkdUzq/TkKUGV4FOcEMEgbiW0pQ/ByC', NULL),
(24, '340012312', 'BAMBANG BUDI RUSANTO', '196607171989031002', 32, 9213, 0, 1, 0, 'rusanto', '$2y$12$lPbdM9pLEFnczix9Zo.D/.iTN64afNCHFaOLfFmdM9ChX0AW1XBvS', NULL),
(25, '340014625', 'AKSIONO NUSWANTORO, SE', '196806031994031006', 34, 9213, 0, 1, 0, 'aksi', '$2y$12$pxwRzVfX4ya4.by.Tzl18uiM.LHT2Psch6qwdGIGEW0HVuQg.zGDW', NULL),
(26, '340051192', 'KHANI FATUR ROSYIDAH, A.Md', '198506202009022004', 24, 9213, 0, 1, 0, 'khani', '$2y$12$a00Ts5Y4ssnaHxgSCrATZ.pfH0dw51tZq.ILk8NIqSoojKJJBZipe', NULL),
(27, '340051264', 'PRIYONO, A.Md', '198704092009021004', 24, 9213, 0, 1, 0, 'priyono', '$2y$12$4oE4i6Bt7gqbZIE0oxlayeQsJVyfxQds8AA3EWhIErfLvVpcLw13q', NULL),
(28, '340018743', 'ISMUNARTO', '197605142006041016', 23, 9213, 0, 1, 0, 'ismu', '$2y$12$aHuV.WkWSna2iWjli7rI8OdWpnmHYWKIA6TqXa2Ur7DqZduSG..8C', NULL),
(29, '340018980', 'EVY KUSETYANINGRUM, A.Md', '198004292006042010', 31, 9213, 0, 1, 0, 'evy', '$2y$12$07PjheNNOpUI.mOTYPwVberbOnklELSMWLea3H7UBvA.6A4oH/9WW', NULL),
(30, '340051062', 'AYU RACHMAWATI,A.Md', '198605312009022007', 24, 9213, 0, 1, 0, 'ayu', '$2y$12$dENkspZ/g5g2RORplJjk3eb8qBe9F2y8KX6P/UfFox1nzQXiDJH.K', NULL),
(31, '340012519', 'Dra. V. ICHIEK NUGRAHATINING R', '196412211990032001', 34, 9215, 4, 1, 0, 'ichiek', '$2y$12$erqJZlK7q.mA3yOUk0g0w.fTiHAH7f.aYs6/K1tVgLntjnPpkmnMq', NULL),
(32, '340012313', 'SANIMAN, SH', '196911261989031001', 33, 9215, 0, 1, 0, 'saniman', '$2y$12$S0khfpVQFnKL85yaCbln8uEac4cViICDyFMm0yNuLio77Y0uOVo7K', NULL),
(33, '340017172', 'GANES MAHENDRATI YEKTI', '198105292003122002', 24, 9215, 0, 1, 0, 'ganes', '$2y$12$ymJdvAZr24ikRuMJPm1TNuV05IKH1TUe23UyhvehO7xrjR3IgpJsq', NULL),
(34, '340016057', 'WIWID BUDI SANTOSO,S.ST', '197711021999121001', 34, 9215, 0, 1, 0, 'wiwid', '$2y$12$iZ8CuPSA7EUE6oFVrvBCI.rVacyJOchmIqbpNNStZCPM5mGz0nEZe', NULL),
(35, '340051138', 'FITRI WAHYUNI, A.Md', '198612052009022010', 24, 9215, 0, 1, 0, 'fitri', '$2y$12$srhq/L1pgbZKr9.K01tEGu/9OqMSJjczaDLAmdwF1fmybcNB4KcxG', NULL),
(36, '340018286', 'RINA AMBAR SARI', '198609222006042001', 23, 9214, 0, 1, 0, 'ambar', '$2y$12$re1ac2XsLJTeWxc.azjwTeRbw3Kw6Ce08xhi63UQ1/ZmeDECgB3Aa', NULL),
(37, '340020203', 'FENDY ARDYANTO, S.ST', '198502232008011003', 33, 9211, 0, 1, 0, 'fendy', '$2y$12$LBwiDwkLGzU2aWotq5XgBeDZK7vT3qZ9g57hr3wpQ1PTtqjKPwrkW', NULL),
(38, '340018266', 'ONE DWI ENDARNINGTYAS', '198712022006042002', 23, 9215, 0, 1, 0, 'one', '$2y$12$pGGpT8bNfXgUEPvH0qGIB.85OFd4X7kQbSTa0OOJ7.YbSkLXj/Qc.', NULL),
(39, '340055018', 'CHRISTINA LIA HUWAE, A.Md', '198204262011012009', 24, 9215, 0, 1, 0, 'lia', '$2y$12$OPaY/BWCMpbxpGdWFQnch.vLdUEKyhN4nTw/Gsj0JcXhCJWusgxA2', NULL),
(40, '340014940', 'DRA. UMMI HASTUTI,M.Si', '196604241994032003', 41, 9211, 4, 1, 0, 'ummi', '$2y$12$pvz55GZtBYqqXSK4fCKMC.Meqqb4vf9HAPoaPFColBt4rwwhTWHV6', NULL),
(41, '340015233', 'SRI GAYANTI PUJI L, S.Si, M.M', '197404281996032001', 33, 9211, 0, 1, 0, 'gayanti', '$2y$12$IutKsJAw9YZ47G/8WJgnye5H7dQfwF5.7T40tEKRK9SXKBVibYNt2', NULL),
(42, '340014619', 'AGUS SUPRIANTA', '196908171994031008', 32, 9211, 0, 1, 0, 'suprianta', '$2y$12$xgIpV2zQhf3VNEQrvV98M.UGOPfpJaWmVABiNxo.6UrctfVYaEQBa', NULL),
(43, '340015664', 'ANING WIDIYATMI, SE', '197412171998032004', 32, 9211, 0, 1, 0, 'aning', '$2y$12$PcQK3u1yOZVvqfPCmVPjzeNbzpYA.oJx/6KTY2a7MeH21Fima1tIi', NULL),
(44, '340018560', 'IKA BUDI AMBARYANTI, SE', '198110052006042035', 31, 9211, 0, 1, 0, 'ika', '$2y$12$/R7M9QCi1.jQKKqjKDmw0uaO87t9xUasT6C9KU4vO73kJUwJqH0Y6', NULL),
(45, '340015017', 'SAMIRAN, S.Si, MT', '197305121994121001', 42, 9250, 3, 1, 0, 'samiran', '$2y$12$2eTdvn8hZWfYMHb69MHmgu/S2lYybRdFDIYxM8Sr5Kak/tWgPtz02', NULL),
(46, '340014616', 'MATHIUS SAMUHARWADI S.ST', '196909031994031006', 34, 9251, 4, 1, 0, 'samu', '$2y$12$UNir/O0ZUWw/WNnBy9U6JeMh392ulAs8mU6USKYAOjwzo8LYv4YOS', NULL),
(47, '340016205', 'RENALDHI PRIYANTOMO, S.ST', '197803132000121001', 34, 9251, 0, 1, 0, 'renaldhi', '$2y$12$N6AORjlhdGdHp.nXZqqUcO.edJ.I.VKX.S7o7MRELGL.bN6YtPyPa', NULL),
(48, '340053285', 'SANTI WIDYASTUTI, S.ST', '198708292009122003', 32, 9251, 0, 1, 0, 'santi', '$2y$12$izQpV57XRb8bXCqKOTJ6VuBIRIDb3P1mCxoHrQBCRN2Ks7LyXhlNC', NULL),
(49, '340014349', 'Ir. RIZKIE ARUMINGTYAS, MM', '196709251994012001', 41, 9252, 4, 1, 0, 'rizkie', '$2y$12$zvqT0EsBgspK8Ckg1zk4K.HfMZXDay.egu.9bsQHsAebpqwYb3cLq', NULL),
(50, '340014943', 'IR ENDANG WIDOWATI', '196611161994032003', 34, 9252, 0, 1, 0, 'endangwido', '$2y$12$rEBe/ChmvV6hhxY58X7ky.utrJoQK.vm7Y104f1Fok1C28y6Lb2Ny', NULL),
(51, '340016180', 'WIWIT SANTI WAHYUNINGSIH, S.ST', '197811062000122001', 33, 9252, 0, 1, 0, 'wiwit', '$2y$12$ciUJiABnU5eakw4k9VtXwuXqLcQiT7D6YbIMkfsu794gmBUz9sHUm', NULL),
(52, '340014463', 'DRA. ENY PRAMUDYASTUTI', '196902241994022001', 34, 9253, 4, 1, 0, 'eny', '$2y$12$dD8FXDGX1R8nffRXxf0HAeHGz8UfpVzEaBlmNkfuWdfCmXNbCv92W', NULL),
(53, '340014621', 'JOKO MULYONO', '197405141994031003', 32, 9253, 0, 1, 0, 'joko', '$2y$12$G5hyvXmFAgBXe9Wf.LAL.OO/brA3Hly06OkH0UdtMGtFsKy4lgJdK', NULL),
(54, '340015506', 'RIO BASUNINDYA GUNAWAN, S.ST', '197603151997121001', 34, 9263, 0, 1, 0, 'rio', '$2y$12$VZh2O2pWzY6NEEOnzzAMm.sjDoM0HB0uiaNIqSebxmblsVMu3q7cK', NULL),
(55, '340056354', 'MAHARANNY DIWID P, SST', '199006052013112001', 31, 9253, 0, 1, 0, 'ranny', '$2y$12$03cj.v36IrSP8pfEJsJXtuEeH9vWDLWE6mgscGFt1U90sVMKsdklm', NULL),
(56, '340011848', 'TOTOK TAVIRIJANTO, S.Si', '196504191988021001', 42, 9230, 3, 1, 0, 'totok', '$2y$12$MRKNs8u9C0tXGKoT5i42.u1S79gSmWagsus6JdBfKtuGJYxmggWFi', NULL),
(57, '340013610', 'IR. SRI DIASTUTI, MM', '196809291993022001', 41, 9231, 4, 1, 0, 'dias', '$2y$12$Rzupdfs7RRyLIe7MJylVVeQgk1fV6KCJ3BsBhS/yZ/..I0FEIvdT2', NULL),
(58, '340014238', 'IR. M TAUFIQURROCHMAN', '196602031994011001', 34, 9231, 0, 1, 0, 'taufiq', '$2y$12$lWZLFqMEjY0t5uzcNgNWaOGb3EGOHRVz1r.IcReHQpWjs1WqZPLke', NULL),
(59, '340007853', 'SARTINI', '196007091980122001', 32, 9231, 0, 1, 0, 'sartini', '$2y$12$P/hTtoRHLt035tKkhh0FJuot98.6ehxJXUfCdWQQSpKim7wPvAuNe', NULL),
(60, '340018259', 'LESTANIA JAYANTI, S.Pt', '198207082006042002', 31, 9231, 0, 1, 0, 'lestania', '$2y$12$Bx5u9t8m2HRwQkmYTZCqtO4uOdc/UG47avcgvi.9AdG.JqX7osWXm', NULL),
(61, '340015890', 'KHARIS KOMARUDIN,S.ST,M.Stat', '197607171999031003', 41, 9231, 0, 1, 0, 'kharis', '$2y$12$vVZjwbwkDUhdtwY8F.PG3uN67FDJ.YrGP.2FWLm0psPAbRKbtRBy.', NULL),
(62, '340017697', 'ARI SUSANTO, A.Md', '198302212005021002', 31, 9231, 0, 1, 0, 'ari', '$2y$12$Har1f4XABM/RwBmQFVp0vOmT9koTMwt/KCESgkbiVdk8Jhj/89NNa', NULL),
(63, '340012830', 'DRA. CHAJU RATNA LATIFADEWI', '196408101991022001', 34, 9232, 4, 1, 0, 'chaju', '$2y$12$ppXjaLfuZLcVqTIqYNMPaOG1RBruZPw5fGkIckFov7b0fhLoZB3fy', NULL),
(64, '340018554', 'ETIKAWATI DATIEK PRATIWI, A.Md', '198201282006042015', 31, 9232, 0, 1, 0, 'etika', '$2y$12$k12mHw1sU6cWs1JRaZFjx..9yJJNJfaIyFgb9.xwTZzUWxrmp6mMa', NULL),
(65, '340015672', 'NUGROHO IMAN DARODJAT, S.ST', '197710061998031006', 32, 9232, 0, 1, 0, 'nugroho', '$2y$12$duQxpWo9KzPEqn.8140bV.N0cTSPDb0epIP8aKe9m4sm0a/ueaI.W', NULL),
(66, '340013452', 'SRI MURTINI, SE', '196507301992122001', 34, 9233, 4, 1, 0, 'murtini', '$2y$12$YxZJ.KQKn20ukqZ8qsGmq.lhU2VisFefwt/PO3YV.2f4VwtwU6hVC', NULL),
(67, '340014632', 'TRI KARJONO, S.Pi', '197208281994031005', 34, 9233, 0, 1, 0, 'tri', '$2y$12$r9PSpGaGkvAqaAvWXwh1AON/iUHw9L47TN.u6vHhU9uetFznLm/H6', NULL),
(68, '340011671', 'MARSUDIJONO, S.Si., MM', '196408141987021001', 42, 9260, 3, 1, 1, 'marsudijono', '$2y$12$GZYXqIqy1TUBYHO.eHHxpuMH0AEYivrj.vF/P4QIxH/uXbva.Clni', NULL),
(69, '340015750', 'SUMBODO AJI CAHYONO, S.Si, MA', '197703081999011001', 41, 9261, 4, 1, 0, 'sumbodo', '$2y$12$qlKklpcyAUjLUdYryCH7mOdoYBKbR3pyF1TuoDjYG6Z.GTlBT0w1S', NULL),
(70, '340018258', 'TRIYOGA PRAPTO WIDODO, ST', '197604122006041004', 32, 9261, 0, 1, 0, 'yoga', '$2y$12$vvk91zvrj6k9Wa7CTgtqvuQApSXQo6.XcUJxvDLgtg5g8yVebPMDW', NULL),
(71, '340051163', 'HESTI PRAMUDYASTI,S.Si', '197909252009022005', 32, 9261, 0, 1, 0, 'hesti', '$2y$12$WWCJcxu8Y00Z9qkPiUF6Zeqb1Kvvg1qrsyvi0/Fy1D3JOjoI3wQxm', NULL),
(72, '340018527', 'MAHMUDA ARIYADI, S. Kom', '197111172006041010', 32, 9261, 0, 1, 0, 'ariyadi', '$2y$12$0Rvn4KYth9d7Ltghp06DeuadDwZTicYoae8m3IS.Gu.dvVoTklPfq', NULL),
(73, '340050297', 'YULI PURWITASARI, SST', '198707082009022002', 32, 9261, 0, 1, 0, 'yuli', '$2y$12$1boAgE7Z0s8NTnyFVv8uNe9Qfr84Bj.Rn/p8v/EWstCl/mMxG49FW', NULL),
(74, '340013451', 'ZIDNI AMIN, SE', '196505101992121001', 34, 9262, 4, 1, 1, 'zidni', '$2y$12$XrDX81LQrM8RMwIkIWO.7uZPAe2EGiK4.aObt73pRzcWOyAyIKfsW', NULL),
(75, '340014617', 'ARIS ARIANTO', '197505291994031002', 32, 9262, 0, 1, 1, 'aris', '$2y$12$mOm0Jp7LGWSHAChHkB3Su.3fO1nvp1rp3PM9MjGr4MX35wcxyrx3e', NULL),
(76, '340050116', 'HERMAWAN PRASETYO,S.ST', '198610082009021005', 32, 9262, 0, 1, 1, 'pras', '$2y$12$/9q/A2I8YlK6Haxee6z8ru6Ze9/FN0lZGhyOndxB4yAgrHgNIjJwW', NULL),
(77, '340053222', 'RIZCHI EKA WAHYUNI, SST', '198701042009122002', 32, 9262, 0, 1, 1, 'rizchi', '$2y$12$eBXSstLzj/phpS3nSKWBX.w4nUw/GQSPwSz9AJwrQccjalnazNZ22', NULL),
(78, '340054063', 'SEPTYAJI BANGUN ANARGI, S.Si', '198409092010031002', 33, 9262, 0, 1, 1, 'aji', '$2y$12$Sa6vX87ZU1sLRmCWs6ywnusWln8tdz3mdPqTqJeuKL8rRqTMhkVzi', NULL),
(79, '340014500', 'ASIS PURNOMO, S.Pi', '196602031994021001', 34, 9263, 4, 1, 0, 'asis', '$2y$12$wrihYrl1/T93eEeMXlMWrupKk42YmTSD6WI1/lL1fCeEwF553Qh1a', NULL),
(80, '340018744', 'YUN RESTIANTO', '197406132006041014', 23, 9263, 0, 1, 0, 'nanang', '$2y$12$rSvYOu7CboSO7G9OlOFlpus7wr3PvptJ62BRtifGDSvxdrn465frK', NULL),
(81, '340018263', 'INDAH PURNAMASARI, SE', '198501252006042001', 32, 9263, 0, 1, 0, 'indah', '$2y$12$mn.gKExkol6XOxmnLCt/HeYIMH4VGYHfzIn./1mQDXY1SL.WNnjui', NULL),
(82, '340015882', 'DARYANTO, S.ST', '197603051999031004', 33, 9263, 0, 1, 0, 'daryanto', '$2y$12$bRvlw0z0YmExa/HfE2x.oepZmcgogk/J2CTu6nZD/4PLZ67B2dzjm', NULL),
(83, '340012855', 'DRA RITA UMAMI,MM', '195904231991032001', 41, 9241, 4, 1, 0, 'rita', '$2y$12$6Ulfv3fnb6wbtgTa0f9GUe97WjU2Jejw/9wTXJETrP68dtYnDI3PG', NULL),
(84, '340009652', 'GANIYANTO', '196108151982031007', 33, 9241, 0, 1, 0, 'gani', '$2y$12$pbZVGRJ4vg3gW.8rnV7c0u.gtSeaXjVD0DMpNIH0xqrx6QGwrLoaG', NULL),
(85, '340016458', 'RULLY SUTANSYAH EFFENDY,S.ST', '197906262002121003', 33, 9241, 0, 1, 0, 'rully', '$2y$12$deYk7h7pIdhz46gMd/V0/ezMM54Qj7ggrmCCFrHZrdDyhVr1PSTUq', NULL),
(86, '340015229', 'DYAH INDAH RAHMAWATI, S.ST', '197201231996032001', 34, 9241, 0, 1, 0, 'dyah', '$2y$12$Vz87IkVlvdgjHROFNFdOROSTx0uOCdp5VwENpwmmG7zgJ5icpY1PS', NULL),
(87, '340014357', 'IES DRIARTI, SE', '196702041994012001', 41, 9241, 0, 1, 0, 'indri', '$2y$12$PVc5FVZu4xp8N9gkxZSrkeMWRVZRmU.7paaYi7Gaozt9GcsqfYUWu', NULL),
(88, '340007448', 'KUSNO UTOMO, SIP', '195904281980031002', 34, 9242, 4, 1, 0, 'kusno', '$2y$12$Hl.4HQ6nlV7Nk0iDpdhiseYXMo.eICxbHAwbDRl9aWBwRTTW8ep5u', NULL),
(89, '340013617', 'JUNIARTI HARTINDAH, SE', '196506221993032001', 34, 9242, 0, 1, 0, 'juni', '$2y$12$VLDFeel4IYagsaIfSiB7eOeM9bjsKWZAse/k1HBBs/BiANSmVrlfG', NULL),
(90, '340009448', 'ANTONIUS TRIYUSANTO, SE', '196104161982031001', 34, 9242, 0, 1, 0, 'anton', '$2y$12$5VgLPAGDddmLj9Zf.t8EtekKj3CLFY/tLj9KBG4A9OxtX9Ns52fMy', NULL),
(91, '340016077', 'TRI MULYANINGSIH, S.ST', '197705282000022001', 34, 9242, 0, 1, 0, 'trimulya', '$2y$12$nKG832BYdVspaNrxJ72.neL5hunAP3wMHHPAOnVLYMuKxkEMAWtim', NULL),
(92, '340011669', 'IR. SRI ENDANG SULISTIOWATI', '196406191987022001', 34, 9243, 4, 1, 0, 'endangsulis', '$2y$12$3WV/xO.jy2OAiSed.7k68ueLOp2AQrHFGHwINylTpMrzkjkcIP2Z6', NULL),
(93, '340015965', 'YUSNITA DEWANTI, SST', '197712091999122001', 33, 9243, 0, 1, 0, 'yusnita', '$2y$12$uYEfzVJMdzJEmhrhPdID5.urbyl3T1PoIUcz4u81giUAQKYFFaQ6e', NULL),
(94, '340015904', 'IRMA NUR AFIFAH', '197512011999032003', 34, 9243, 0, 1, 0, 'irma', '$2y$12$0koJlx2juFc3ITh2KTWBdOY9.nNjTKFDwbKNeeHsCsp3ctVfVEzY6', NULL),
(95, '340013580', 'ISON DARSONO, SE, MM', '197112291993021001', 34, 9243, 0, 1, 0, 'ison', '$2y$12$2BZ3gkyQ3bAKN36rFPjHuui6MVxL8migQq9.vO/1vGkBJXFLKbF7.', NULL),
(96, '340011694', 'ERISMAN,M.Si', '196411021987021001', 42, 9220, 3, 1, 0, 'erisman', '$2y$12$UqfKy.agdIPB9kYkPvtN/elEUpKUEDCk614qemVRllGY2Z5ktaybu', NULL),
(97, '340006731', 'UNTUNG RAHARDJO, SE', '196101241979121001', 34, 9223, 4, 1, 0, 'untung', '$2y$12$yrAF3hiMGLao9pSBX.F/oOdVaSU4C2JNmLCSkod1WG4hKKjpe5.xK', NULL),
(98, '340017351', 'MEDHA WARDHANY, S.ST', '198202272004122002', 33, 9263, 4, 1, 0, 'medha', '$2y$12$y85LPMftoJ4WF9YQSAsToe4ZLCnxPU86BMYnlJ1spA16TaPWan9RK', '4AU85IqU4QKBNs3ZMxQYohRM91yDA96kNbzl3DVXvleiiwXNallEP5TgnN3H'),
(99, '340018852', 'FAUZIYAH SELOWATI, S.Si', '198109272006042021', 31, 9223, 0, 1, 0, 'lolo', '$2y$12$E0tN7MOHAQtehmUZEVGpke5cbAn3UEbiJ7JOHmkavyqiIBzFzsM3m', NULL),
(100, '340016239', 'SRININGSIH, S.ST, M.Si', '197907152000122001', 34, 9223, 0, 1, 0, 'sriningsih', '$2y$12$14k8KNDwJS22B3q9x8lMT.DaXwc6b3O2JGFjoie6FPuoWw4X4Ys56', NULL),
(101, '340013091', 'Ir. SUTIRIN, M.Si', '196702061992022001', 41, 9222, 4, 1, 0, 'sutirin', '$2y$12$rPFpaNiZC3Z4CMyE9nB2Cu4.dZCP30b5Uh7CnhgWBGMqOI0ovkKS6', NULL),
(102, '340015474', 'HERLINA,S.ST', '197606271997122001', 33, 9222, 0, 1, 0, 'herlina', '$2y$12$UvdTW/WvaRVlqBb74R3MzuvpjbI91gveJgwNCtBXuvZVpLeawDX1K', NULL),
(103, '340019190', 'RINA KARTININGRUM, S.ST', '198404202007012006', 32, 9222, 0, 1, 0, 'rina', '$2y$12$/63Q90fJD.F/VhFx.kIYUu4NY3oq9Hfdxz9CLInBDxGOK6V9HIh5G', NULL),
(104, '340014613', 'NOVIANTO WIJOKO', '196911291994031006', 32, 9222, 0, 1, 0, 'novi', '$2y$12$bI.ABCXLcEYstqw4yfM4MOLcO5U0qYe55x09sHTHOm7RfRasoDXLe', NULL),
(105, '340013450', 'DRA MINATUS SANIYAH', '196910191992122001', 34, 9221, 4, 1, 0, 'mimin', '$2y$12$pTkJgdWcFDjbGYJuVLodTuqRqGAmFIytlQZ7oyqnaHwZmH4xdSdmC', NULL),
(106, '340011491', 'PONO', '196309041986031004', 32, 9221, 0, 1, 0, 'pono', '$2y$12$IqjKca5rQUV/rXm2ZCPuVeHRdcZkpL84qT1CZ2F55sI8vATL7zaDW', NULL),
(107, '340014627', 'MUGIYANA, SE', '197312241994031002', 32, 9221, 0, 1, 0, 'mugi', '$2y$12$uSjWEnAidd1az2L4GRW7wOzdFruzX4TI.ON4Zb5/LhKu547x14S6W', NULL),
(108, '340012639', 'MA RIFAH NOOR ELYAH ', '196804151991012002', 33, 9221, 0, 1, 0, 'rifah', '$2y$12$xQc1SyJhQp5uq9iYk2Jh1OMlQlw1QUmTrWirZiArwcnhMna.rfXC.', NULL),
(109, '340016250', 'MERYANTI SRI W, S.ST, M.Si', '197903062000122002', 34, 9221, 0, 1, 0, 'mery', '$2y$12$Voidw8JU7Biu3OAYH9KmGev4NQFpT5Y8zWdgGzJxYtAjvRLgttQc6', NULL),
(111, '340013585', 'Pudyastuti Saptaningsih SE', '196706141993022001', 41, 9231, 0, 1, 0, 'tuti', '$2y$12$aqoF.q8IF92kMwoDT01IrO6EU.lBc2t7Ysy.sX/nw6L7Ncgj3KQjW', NULL),
(112, '340054814', 'Fetia Nursih Handayani SP', '198502162011012011', 32, 9231, 0, 1, 0, 'fetia', '$2y$12$MMkBK0XX038kvIfBmyIUg.ERtKvRcnpxF7VCQSMKoJtE1x5FM7phO', NULL),
(113, '340054287', 'Hadi Lestiyono SST', '198607012010121003', 32, 9211, 0, 1, 0, 'hadi', '$2y$12$6Vmc0XaBBfsTGfYeJnJNzOIni/NaxBKgBHWhKuS/6qOgTJ1sEi.Ay', NULL),
(114, '340053337', 'Dwi Indriastuti Yulianingsih S.S', '198607022009122004', 32, 9243, 0, 1, 0, 'dwiindri', '$2y$12$8gdOdB9lcXo7TwDs3KotP.9mjw.7Dg.basDlPwLk165wydgUtgHMa', NULL),
(115, '340014956', 'IR DWI RAHAYU, MM', '196409021994032001', 34, 9212, 0, 1, 0, 'dwirahayu', '$2y$12$cWRPdQgmtYFcPeegdtVpceWFACRUk7jXRkqjkQMLDaDKLVCmOF/Zm', NULL),
(116, '340015182', 'Ade Sandi Parwoto SST.,MM', '197303291995121001', 34, 9243, 4, 1, 0, 'adesandi', '$2y$12$KIZr65SbH73WQPFkL8iGauwlYbPG8BPkplFXO8zvpStiyumS2N9Le', NULL),
(117, '340015400', 'Moh. Fatichuddin SSi, M.Eng', '197508031996121001', 34, 9231, 4, 1, 0, 'fatich', '$2y$12$9C3RfO1LDXXe2zIm.g5SFOrLzpYMjnBiJoWO.9NUpbfcSB.URKzF2', NULL),
(118, '340056246', 'Dewi Agita Pradaningtyas SST', '199011182013112001', 32, 9241, 0, 1, 0, 'agita', '$2y$12$mrDKtO56xwhuJBpxigLBsuhuE.hVWvf./8RvyL2r6DIHvtieY2m.a', NULL),
(119, '340020059', 'DHINTA MAYASARI,S.ST', '198507242008012003', 33, 9211, 0, 1, 0, 'dhinta', '$2y$12$.MENvgNz2HedCRympR6HnOTJ5kcxviwfY4iooOpuEuGbpDdAiR.mW', NULL),
(120, '340011681', 'LAELI SUGIYONO', '196304041987021001', 41, 9250, 0, 1, 0, 'laeli', '$2y$12$yNjzZDlt.oV3/KnkvcRCpu/Qx.TGr14MbGk2atMfRuxVI4HpFeXk2', NULL),
(122, '340018283', 'Herry Kusmaiwanto S.Si', '197205242006041002', 32, 9263, 0, 1, 0, 'herry', '$2y$12$5qA8CaRA7r2adgMKuyf5pOw5cjuA0W5vz8hXLcz5wmrlbl4JHlKbm', NULL),
(123, '3400', 'guest', '', 11, 9200, 0, 1, 0, 'guest', '$2y$12$tXVhkaR8NiApQ.wn59RUouQQOkXOhe6QLx3sQyCuKz/fJ.ORjCBZ6', NULL),
(124, '340018438', 'Tuti Dwijayanti SE', '198405192006042004', 33, 9213, 0, 1, 0, 'tuti', '$2y$12$C30tteIfIXMQp33PogM00.GC8AzgIn4AZqLRA2EvQm713DOIv8bVm', NULL),
(125, '340016124', 'Suci Budi Utami SST', '197811262000122001', 34, 9213, 4, 1, 0, 'suci', '$2y$12$SlU0S.OPxb7AzdRDhFI8Cu9WeBy929X2xSCMc42kHZfRyp2YZoRY2', NULL),
(126, '340010093', 'Sentot Bangun Widoyono M.A.', '196109041983021001', 42, 9200, 2, 1, 0, 'sentot', '$2y$12$djtmSpsBIRap1MUSdTu.bO3MYVt7TK0azTzvhzdzRMfw6eC/fmdJC', NULL),
(127, '340014510', 'Isnaini SST, M.M.', '197406031994021002', 34, 9211, 4, 1, 0, 'isnaini', '$2y$12$fA5Un32I822M0UPam8G/HeJ9j/QaLOIV.JOXttSuxzJY.RBIuV0rO', NULL),
(128, '340016099', 'Eko Suharto SST.,M.Si', '197706152000031002', 41, 9243, 0, 1, 0, 'eko', '$2y$12$AqD/x8j/xPvENC0zcKKWcek11cwysB28eD3e9rFjQShxjrq.ENqae', NULL),
(129, '340016203', 'Iskandar SST.,M.S.E', '197806072000121002', 41, 9231, 0, 1, 0, 'iskandar', '$2y$12$SZNtYQFpERbToSuv745mQ.yCmINv0DgwM/DZMjiaoAsp7FbpGFc.O', NULL),
(132, '340056062', 'Dwi Agus Wahyu Riyadi', '198805212012121003', 24, 9262, 0, 1, 1, 'dwi', '$2y$12$m9P8tPctKSK6qte0J4NcQ.5RAUnW0i2p69hGxKG2JpuoTqK3.YUTe', NULL),
(133, '340012563', 'Martin Suanta S.E.,M.Si', '196603271990031002', 41, 9220, 3, 1, 0, 'martin', '$2y$12$G3jNhFYWAuk6IosB/R5EROoK2F4KyKlq2fl/IKaL66IIX6BAv9Xs.', NULL),
(135, '340016193', 'Dody Saputro SST, M.Si.', '197909162000121003', 0, 9231, 4, 1, 0, 'dody', '$2y$12$DUviUpisU0KTRh5XyIw6Ie3tE5KYzBjlv9riNMQbpNiKYLgmmCSwi', NULL),
(136, '340055839', 'Metriana Jovanika SST', '198909222012112001', 32, 9251, 0, 1, 0, 'metri', '$2y$12$EPAdI9uy7Ed4gXApTMEcQ.DfTiIAowb/S0m3sL85Sq6XyOTmYtB9e', NULL),
(138, '340016052', 'Diana Dwi Susanti SST', '197601041999122001', 34, 9252, 0, 1, 0, 'diana', '$2y$12$OHoKctwVAPYKPbSsN4UvBudai/tl0U.Ptk0UW3YRFphpYsObkUiyi', NULL),
(139, '340056363', 'Mira Ayu Isnainy SST', '199003222013112001', 32, 9223, 0, 1, 0, 'mira', '$2y$12$C0NBhFbed8rUoOxPhIaUuuAVWNeC3B5QDHhyj5pmU/qypNJ.pMWHq', NULL),
(140, '340017801', 'Hendrawan Toni', '198304072006021002', 33, 9253, 0, 1, 0, 'toni', '$2y$12$n0bZ13x0VadPChvf4ud5z.5.dWC8N2TgQ6K5ZZmLVIsVgZd2Vo1iS', NULL),
(142, '340019204', 'Ruskin Ristiana SST, M.Si', '198504272007012002', 33, 9231, 0, 1, 0, 'ruskin', '$2y$12$o9TnhNpr8euep84PhaB.ee9WGFFy0YzomsDlO1s89vTFjQ5NMSpzm', NULL),
(143, '340016580', 'Yayan Arum Wulandari SE', '197901102002122005', 34, 9243, 0, 1, 0, 'yayan', '$2y$12$5n8ER77//j1cPaGAZHjQeeMAEqaqs1VC60SOfUy.c0v5HABEnyBoK', NULL),
(144, '340054208', 'Pristiana Diah Ariyantika SST', '198907112010122003', 32, 9263, 0, 1, 0, 'pristiana', '$2y$12$z/2sk70obHtTs0uzbiI.0OXtbSoXYbelljW9E4ZoE9wayThgPh6sW', NULL),
(145, '340013380', 'Muh Saichudin S.Si, M.Si', '197109071992111001', 41, 9220, 3, 1, 0, 'saichudin', '$2y$12$fZHfetz644ncxOY90h95aOAHB8hmhfxftAryVOfFU1FkYeE.3Ucva', NULL),
(146, '340013741', 'Joko Suwarjo S.Si, M.Si', '197106131993121001', 42, 9210, 3, 1, 0, 'j.suwarjo', '$2y$12$7Wz.jJ527Div.mxKfZvEtOtknt6Whg6xpCu7EsIg4calg/hHPXoNS', NULL),
(147, '340051373', 'Wahyu Tri Wibowo A.Md', '198501082009021007', 33, 9221, 0, 1, 0, 'wahyu', '$2y$12$IwiE5jNsdGuHVcSqjqttAOyHn2tHcmx5.nX0w7NFQj/gWZJIPpbYe', NULL),
(148, '340056926', 'Asna Mega Prabandari SST', '199007302014102001', 32, 9223, 0, 1, 0, 'asna', '$2y$12$p3cWxJbC6pYqWkhqz8bdg.sA0jMsfG36kqjYmsqjqKJJo.cEuDKyu', NULL),
(149, '340053192', 'Adibatul Hasanah SST', '198707282009122003', 32, 9231, 0, 1, 0, 'adibatul', '$2y$12$IEwS1DgKRafg6V7d1BWwrOObyW6xjHTOZwgfYD3eFaqPkkX77CyPi', NULL),
(150, '340020068', 'Dian Eka Putri SST', '198607092008012003', 33, 9232, 0, 1, 0, 'dian', '$2y$12$3qsx64wOnXjvovksnWf6jO2v.F5CZJNGtvwC3TuR.0dB05GpqAhiC', NULL),
(151, '340057947', 'Imandini Zulfa Shofihana SST', '199403072017012001', 31, 9233, 0, 1, 0, 'imandini', '$2y$12$qnY.ML4859kc3zL5kA5NL.zie7Hz/BGyFNIXdi71U17BIlLe5yJFe', NULL),
(152, '340056774', 'Tegar Prasojo SST', '199105302014101001', 32, 9241, 0, 1, 0, 'tegar', '$2y$12$44PNvL2r5vVoWn665kVtMuahqYejrPX3WKEh1X8.Z3UOatOXqRM3e', NULL),
(153, '340056063', 'Fitra Eka Nurfarid A.Md', '198912242012121002', 33, 9242, 0, 1, 0, 'fitra', '$2y$12$KNncram8oenJkKbwpRRHOe1B93X9OlivuVyKTHh.4INhPrYfm9ruW', NULL),
(154, '340056905', 'Uswatun Khasanah SST', '199110252014102001', 32, 9242, 0, 1, 0, 'uswatun', '$2y$12$/TIbGemsaNCGpAb0UWIXMeQa6D8x9hIWoLl.me3nr5ngYXj/ArRdS', NULL),
(155, '340017015', 'Lilis Anisah SST.,M.Si', '197905042003122005', 34, 9251, 0, 1, 0, 'lilis', '$2y$12$5Tby8VjCMAQQJFxpIx8oxu1jVukIeeTrZoJfOCVEMn0/Va1Mwkuqu', NULL),
(157, '340015491', 'Hayu Wuranti S.Si.', '197504111997122001', 41, 9252, 0, 1, 0, 'hayu', '$2y$12$t2OTssnJk8VXfngID9B5/u.MJiUNvLxUFD8SzxGp2FshMSP0MnVYC', NULL),
(158, '340050159', 'Mufti Ramadhan SST.,MT', '198605222009021002', 33, 9261, 0, 1, 0, 'mufti', '$2y$12$kOkCc3dwtc19anOvkHqOl.uXJtwSbXL6y/LxQKFoj6OtUSLV3vNyq', NULL),
(159, '340051201', 'Lastri S.Ak', '198606082009022011', 33, 9213, 0, 1, 0, 'lastri', '$2y$12$NK0jizwkBCQgiG5v/jSLYejxfvRI/J.Az.nBio7F4aF6NO/8pNYqS', NULL),
(160, '340013740', 'Erli Widhi Astuti S.Si, M.Si.', '197111181993122001', 41, 9222, 4, 1, 0, 'erli', '$2y$12$b6E2RBm277FfJDjphAbpHeh3KoXhsFIIhEzWCj6X0xTiQqEnj0QL.', NULL),
(164, '197106131', 'JOKO SUJARWO,S.Si.,M.Si.', '197106131993121001', 42, 9200, 3, 1, 0, 'joko_sujarwo', '$2y$12$yvtb3yB/a54r7g1zCqJahOCGSyH2zNjC5kRm9LKl3P2ysEjf0ae8q', NULL),
(166, '340055840', 'METRIANA JOVANIKA SST', '198909222012112001', 32, 9251, 0, 1, 0, 'metri', '$2y$12$MwUvu4sGaDnUeohSF1fghOKZWA1kZTS1U3OzlnWstP7oQz.9sFn.q', NULL),
(167, '340017911', 'Wisnu Nurdiyanto SST, MT', '198306252006021003', 41, 9221, 4, 1, 0, 'wisnurdi', '$2y$12$jLhret1AU.ltNKQEFUiC2uQYimInp2VxD2Y1nyPFB87ESWhOLh9IK', NULL),
(168, '340016063', 'Rifki Sunu Wibowo SST, M.Si', '197607242000021001', 34, 9223, 0, 1, 0, 'rifki', '$2y$12$QM3PvWrriYCuPubMECJF7.Pt4yNVHG2ojVaFDLVXOb0cfizSf/C0e', NULL),
(170, '340053329', 'Netri Dewantari S.ST, M.Ec.Dev.', '198706122009122004', 33, 9243, 0, 1, 0, 'netri', '$2y$12$Zc9krpLUAh6Y1IvHrRH6UOy5XmtrIQ2D38spAKFICMggOb4O3X62O', NULL),
(171, '340016511', 'Puguh Raharjo SST.,MT', '198010022002121005', 41, 9261, 4, 1, 0, 'puguh.raharjo', '$2y$12$5AKOUG6y75xcWkBHsBnMQOl85uJfMOM.1yLm5Wpi5FwPTyqDq1p0.', NULL),
(173, '340018282', 'DINA ADRIANA, S.Pi', '198006172006042004', 33, 9215, 0, 1, 0, 'dina', '$2y$12$diG.K/uD/lvfwGGBYZyPXOz0L6wRN6agVMaRek71cKTfboKBSFjHi', NULL),
(174, '340056401', 'PUTRI DASA RATIH,S.ST', '199110212013112001', 33, 9213, 0, 1, 0, 'putri', '$2y$12$ZQK9T7my188910qWeL0r5.f0wmOAnUZKrmTmArCfZBj2MgYhT.rEu', NULL),
(175, '340018498', 'SAIFUDIN ZUHRI, SE,M.Acc', '197702022006041006', 41, 9215, 0, 1, 0, 'saifudin', '$2y$12$OQJIUhIQIdaOREkSLKnrcebwveVnMysuOxLXKelni33G7h/n/h/qy', NULL),
(176, '340014439', 'Ir. RIZKIE ARUMINGTYAS, MM', '196709251994012001', 41, 9215, 0, 1, 0, 'rizkie', '$2y$12$GqJE5mmpI.wyJsvZI8WW0.uYvyloGqOXvBFy0EiLRCvhgduvSHIrS', NULL),
(177, '340015747', 'DANISWORO, S.Si. M.Si.', '197906101999011001', 41, 9231, 0, 1, 0, 'danisworo', '$2y$12$TRAPEoDYSFfra5yBnFrBM.K.7ZLPWI3W8.5vGhzZHxuQP4kDQRtk6', NULL),
(178, '340056968', 'Azri Noor Taqiyah Zamania SST', '199111042014122001', 33, 9251, 0, 1, 0, 'azri', '$2y$12$6KPgxfAGt8tKQNlgdgNKiuZhan2ggT5Y3W0l.MEvD..yKVYiMWKMy', NULL),
(179, '340015968', 'Aidzin SE., M.A., M.Eng.', '197711271999121001', 41, 9251, 0, 1, 0, 'ai', '$2y$12$mI5cIRUqda35yBY6xeS0EuP2cPCuCiGD7vkr1WLBf6pqEIPk.m9by', NULL),
(180, '340018418', 'Kristiyanto Sambodo SE', '197805232006041004', 34, 9214, 0, 1, 0, 'kris', '$2y$12$LPbGbmwsy50ozqSnPAIJBulv5hMzcir/RX1BjV4B.9dLQ3LZ4VH7G', NULL),
(182, '340053430', 'FIRDA NI MATUL CHUSNA, SE.', '198707122010032003', 34, 9215, 0, 1, 0, 'firda', '$2y$12$GwAopEuJfBYqcEHFvF8tde0R8.I2/xAYN4byEhgmFI8O4D.JsiRHK', NULL),
(183, '340059249', 'SISCA AGUSTIN DIANI B, S.Si.', '199408162019032001', 32, 9212, 0, 1, 0, 'sisca', '$2y$12$fXsW4gdk5vyhfy9sFMi8Bey20fbSXBwXL/J023lPdyABi5iyvxfRi', NULL),
(185, '340059938', 'Dody Sofyan A.P.Kb.N.', '199912202019121002', 23, 9213, 0, 1, 0, 'dody', '$2y$12$9wMm6E3FnW8EVmrsnS0EUeJVtgZJEAa.7b6wLcd6OeitqAJKJtsPW', NULL),
(186, '340056960', 'Hesti Susilowati SST', '199102242014102001', 32, 9252, 0, 1, 0, 'hesti', '$2y$12$GWNyKHqiN8WiAkxsSnEK/.LkC1sSifZwfYrJmPKHYuoNYO1msUFA.', NULL),
(187, '340058360', 'Moh. Muhriz Alhakim SST', '199601192018021001', 32, 9252, 0, 1, 0, 'muhriz', '$2y$12$NM.4Yn2AMDhXdp4V8NugXejfWJtTaNZhHpo8H5jknaxdQEqjfNfQe', NULL),
(188, '340061240', 'Destya Winda Kholifah S.Ak.', '199712192022032021', 31, 9215, 0, 1, 0, 'destya', '$2y$12$nry88z8.dQiAkcSh1A3lCOiVWEN7UCxVY669C0SCcf.st9R8GE9eW', NULL),
(189, '340016235', 'jubaedi', '197812222000120001', 34, 9262, 0, 1, 1, 'jube', '$2y$12$dO2HeoBj36rzg334eAl42emouC6lOdAHsCMRxDRj0dVfNrvgwhyrO', NULL),
(191, '340016269', 'DEWI NOVITA SARI SST', '197908312000122002', 41, 9251, 0, 1, 0, 'dewi', '$2y$12$/eoHdpTmnVKzmlGhSiASa.sFzeh8JmWFIT0Nyhn/zGC4uMYKnwNwK', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `m_unitkerja`
--

CREATE TABLE `m_unitkerja` (
  `id` bigint NOT NULL,
  `unitkerja` varchar(50) NOT NULL,
  `lokasi` varchar(75) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m_unitkerja`
--

INSERT INTO `m_unitkerja` (`id`, `unitkerja`, `lokasi`) VALUES
(9200, 'BPS Provinsi', 'RUANG KEPALA BPS PROV. JATENG'),
(9210, 'Bagian Tata Usaha', 'RUANG KABAG TATA USAHA'),
(9211, 'Subbag Bina Program', 'RUANG SUBBAG BINAGRAM'),
(9212, 'Subbag Kepegawaian', 'RUANG SUBBAG KEPEGAWAIAN'),
(9213, 'Subbag Keuangan', 'RUANG SUBBAG KEUANGAN'),
(9214, 'Subbag Umum', 'RUANG SUBBAG URUSAN DALAM'),
(9215, 'Subbag Pengadaan Barang dan Jasa', 'RUANG SUBBAG PBJ'),
(9220, 'Bidang Statistik Sosial', 'RUANG BIDANG STAT. SOSIAL'),
(9221, 'Seksi Statistik Kependudukan', 'RUANG BIDANG STAT. SOSIAL'),
(9222, 'Seksi Statistik Ketahanan Sosial', 'RUANG BIDANG STAT. SOSIAL'),
(9223, 'Seksi Statistik Kesejahteraan Rakyat', 'RUANG BIDANG STAT. SOSIAL'),
(9230, 'Bidang Statistik Produksi', 'RUANG KABID STAT. PRODUKSI'),
(9231, 'Seksi Statistik Pertanian', 'RUANG BIDANG STAT. PRODUKSI'),
(9232, 'Seksi Statistik Industri', 'RUANG BIDANG STAT. PRODUKSI'),
(9233, 'Seksi Statistik Pertambangan Energi dan Konstruksi', 'RUANG BIDANG STAT. PRODUKSI'),
(9240, 'Bidang Statistik Distribusi', 'RUANG KABID DISTRIBUSI'),
(9241, 'Seksi Statistik HK dan HPB', 'RUANG BIDANG STAT. DISTRIBUSI'),
(9242, 'Seksi Statistik Keuangan dan HP', 'RUANG BIDANG STAT. DISTRIBUSI'),
(9243, 'Seksi Statistik Niaga Jasa', 'RUANG BIDANG STAT. DISTRIBUSI'),
(9250, 'Bidang Neraca Wilayah dan Analisis', 'RUANG KABID NERWILIS'),
(9251, 'Seksi Neraca Produksi', 'RUANG BIDANG NERWILIS'),
(9252, 'Seksi Neraca Konsumsi', 'RUANG BIDANG NERWILIS'),
(9253, 'Seksi Analisis Statistik Lintas Sektor', 'RUANG BIDANG NERWILIS'),
(9260, 'Bidang Integrasi Pengolahan dan Diseminasi Statist', 'RUANG KABID IPDS'),
(9261, 'Seksi Integrasi Pengolahan Data', 'RUANG BIDANG IPDS'),
(9262, 'Seksi Jaringan dan Rujukan Statistik', 'RUANG BIDANG IPDS'),
(9263, 'Seksi Diseminasi dan Layanan Statistik', 'RUANG PERPUSTAKAAN'),
(9280, 'BPS Kab/Kota', ''),
(9281, 'Subbag Tata Usaha', ''),
(9282, 'Seksi Statistik Sosial', ''),
(9283, 'Seksi Statistik Produksi', ''),
(9284, 'Seksi Statistik Distribusi', ''),
(9285, 'Seksi Nerwilis', ''),
(9286, 'Seksi IPDS', ''),
(9287, 'KSK', ''),
(9288, 'Mitra', '');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `nip` varchar(18) NOT NULL,
  `nama` varchar(40) DEFAULT NULL,
  `bidang` varchar(31) DEFAULT NULL,
  `jabatan` varchar(51) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`nip`, `nama`, `bidang`, `jabatan`) VALUES
('195805081980121001', 'PURWO SANTOSO', 'Bidang Statistik Sosial', 'STAF SEKSI STATISTIK KETAHANAN SOSIAL'),
('195805261982012001', 'SRI WAHYUTI', 'Bidang Nerwilis', 'STAF SEKSI NERACA PRODUKSI'),
('195807301980121002', 'RIARTO', 'Bidang Statistik Sosial', 'STAF SEKSI STATISTIK KESEJAHTERAAN RAKYAT'),
('195904231991032001', 'DRA RITA UMAMI,MM', 'Bidang Statistik Distribusi', 'KASI STATISTIK HARGA KONSUMEN DAN HARGA PERDAGANGAN'),
('195904281980031002', 'KUSNO UTOMO, SIP', 'Bidang Statistik Distribusi', 'KASI STATISTIK KEUANGAN DAN HARGA PRODUSEN'),
('195906181990031002', 'Drs. TEJO HARYOKO', 'Subbagian Kepegawaian dan Hukum', 'STAF SUBBAG KEPEGAWAIAN'),
('196001111980122001', 'MURTIAH', 'Subbagian Kepegawaian dan Hukum', 'STAF SUBBAG KEPEGAWAIAN'),
('196002292006041006', 'SUYUTH', 'Subbagian Urusan Dalam', 'STAF SUBBAG URUSAN DALAM'),
('196005031987021001', 'Bibit S.Si ', 'Bidang IPDS', 'Kepala Bidang IPDS'),
('196006181980022001', 'R. DEWI UMARAKTI, S.Si', 'Subbagian Keuangan', 'KASUBBAG KEUANGAN'),
('196007091980122001', 'SARTINI', 'Bidang Statistik Produksi', 'STAF SEKSI STATISTIK PERTANIAN'),
('196008031980122001', 'LILIK HARTATI', 'Subbagian Kepegawaian dan Hukum', 'STAF SUBBAG KEPEGAWAIAN'),
('196101241979121001', 'UNTUNG RAHARDJO, SE', 'Bidang Statistik Sosial', 'KASI STATISTIK KESEJAHTERAAN RAKYAT'),
('196103231988121001', 'NURROCHMAN', 'Subbagian Urusan Dalam', 'STAF SUBBAG URUSAN DALAM'),
('196104161982031001', 'ANTONIUS TRIYUSANTO, SE', 'Bidang Statistik Distribusi', 'STAF SEKSI STATISTIK KEUANGAN DAN HARGA PRODUSEN'),
('196108151982031007', 'GANIYANTO', 'Bidang Statistik Distribusi', 'STAF SEKSI STAT HARGA KONSUMEN DAN HARGA PERDAGANGA'),
('196108271983011001', 'IMAN AGUS WISMONO', 'Subbagian Keuangan', 'STAF SUBBAG KEUANGAN'),
('196207231991021001', 'Jam Jam Zamachsyari SE ', 'Bidang Statistik Distribusi ', 'Kepala Bidang Statistik Distribusi'),
('196208091986011001', 'Sarifuddin Nawie, S.Si, M.E.', 'Bidang Nerwilis', 'Kabid Nerwilis'),
('196309041986031004', 'PONO', 'Bidang Statistik Sosial', 'STAF SEKSI STATISTIK KEPENDUDUKAN'),
('196405161992031001', 'Hermanu Tri Handoyo, SE, MM', 'Subbagian Urusan Dalam', 'Kasubbag Urusan Dalam'),
('196406191987022001', 'IR. SRI ENDANG SULISTIOWATI', 'Bidang Statistik Distribusi', 'KASI STATISTIK NIAGA DAN JASA'),
('196408101991022001', 'DRA. CHAJU RATNA LATIFADEWI', 'Bidang Statistik Produksi', 'KASI STATISTIK INDUSTRI'),
('196411021987021001', 'Erisman M.Si ', 'Bidang Statistik Sosial ', 'Kepala Bidang Statistik Sosial'),
('196412141988021001', 'Atas Parlindungan Lubis S.Si, M.Si', 'Bagian Tata Usaha', 'Kepala Bagian Tata Usaha'),
('196412211990032001', 'Dra. V. Ichiek Nugrahatining Rudati', 'Subbagian Perlengkapan', 'Kasubbag Perlengkapan'),
('196504191988021001', 'Totok Tavirijanto S.Si.', 'Bidang Statistik Produksi ', 'Kepala BIdang Statistik Produksi'),
('196505101992121001', 'ZIDNI AMIN, SE', 'Bidang IPDS', 'KASI JARINGAN DAN RUJUKAN STATISTIK'),
('196506221993032001', 'JUNIARTI HARTINDAH, SE', 'Bidang Statistik Distribusi', 'STAF SEKSI STATISTIK KEUANGAN DAN HARGA PRODUSEN'),
('196507301992122001', 'SRI MURTINI, SE', 'Bidang Statistik Produksi', 'KASI STATISTIK PERTAMBANGAN ENERGI DAN KONSTRUKSI'),
('196508181986082001', 'FENNY AGUSTIN', 'Bidang IPDS', 'STAF SEKSI DISEMINASI DAN LAYANAN STATISTIK'),
('196510191987031001', 'DARTO YUGO SUBROTO', 'Subbagian Kepegawaian dan Hukum', 'STAF SUBBAG KEPEGAWAIAN'),
('196602031994011001', 'IR. M TAUFIQURROCHMAN', 'Bidang Statistik Produksi', 'STAF SEKSI STATISTIK PERTANIAN'),
('196602031994021001', 'ASIS PURNOMO, S.Pi', 'Bidang IPDS', 'KASI DISEMINASI DAN LAYANAN STATISTIK'),
('196604241994032003', 'DRA. UMMI HASTUTI,M.Si', 'Subbagian Bina Program', 'KASUBBAG BINA PROGRAM'),
('196607171989031002', 'BAMBANG BUDI RUSANTO', 'Subbagian Keuangan', 'STAF SUBBAG KEUANGAN'),
('196611161994032003', 'Ir. Endang Widyowati', 'Bidang Nerwilis', 'Staff Neraca Konsumsi'),
('196702041994012001', 'IES DRIARTI, SE', 'Subbagian Urusan Dalam', 'STAF SUBBAG URUSAN DALAM'),
('196702061992022001', 'Ir. SUTIRIN, M.Si', 'Bidang Statistik Sosial', 'KASI STATISTIK KETAHANAN SOSIAL'),
('196709251994012001', 'Ir. RIZKIE ARUMINGTYAS, MM', 'Bidang Nerwilis', 'KASI NERACA KONSUMSI'),
('196806031994031006', 'AKSIONO NUSWANTORO, SE', 'Subbagian Keuangan', 'STAF SUBBAG KEUANGAN'),
('196809291993022001', 'IR. SRI DIASTUTI, MM', 'Bidang Statistik Produksi', 'KASI STATISTIK PERTANIAN'),
('196901271994032002', 'SUPRI TUTI EKAWATI,SE', 'Subbagian Kepegawaian dan Hukum', 'STAF SUBBAG KEPEGAWAIAN'),
('196902241994022001', 'DRA. ENY PRAMUDYASTUTI', 'Bidang Nerwilis', 'KASI ANALISIS STATISTIK LINTAS SEKTOR'),
('196908171994031008', 'Agus Suprianta, A.Md', 'Subbagian Bina Program', 'Staff Bina Program'),
('196909031994031006', 'MATHIUS SAMUHARWADI S.ST', 'Bidang Nerwilis', 'KASI NERACA PRODUKSI'),
('196910191992122001', 'DRA MINATUS SANIYAH', 'Bidang Statistik Sosial', 'KASI STATISTIK KEPENDUDUKAN'),
('196911261989031001', 'SANIMAN, SH', 'Subbagian Perlengkapan', 'STAF SUBBAG PERLENGKAPAN'),
('196911291994031006', 'NOVIANTO WIJOKO', 'Bidang Statistik Sosial', 'STAF SEKSI STATISTIK KETAHANAN SOSIAL'),
('197111172006041010', 'MAHMUDA ARIYADI, S. Kom', 'Bidang IPDS', 'STAF SEKSI JARINGAN DAN RUJUKAN STATISTIK'),
('197112291993021001', 'ISON DARSONO, SE, MM', 'Bidang Statistik Distribusi', 'STAF SEKSI STATISTIK NIAGA DAN JASA'),
('197201231996032001', 'DYAH INDAH RAHMAWATI, S.ST', 'Bidang Statistik Distribusi', 'STAF SEKSI STAT HARGA KONSUMEN DAN HARGA PERDAGANGA'),
('197208281994031005', 'TRI KARJONO, S.Pi', 'Bidang Statistik Produksi', 'STAF STATISTIK PERTAMBANGAN ENERGI DAN KONSTRUKSI'),
('197312241994031002', 'MUGIYANA, SE', 'Bidang Statistik Sosial', 'STAF SEKSI STATISTIK KEPENDUDUKAN'),
('197402261995121001', 'RUKHEDI, S.Si, M.SE', 'Subbagian Kepegawaian dan Hukum', 'KASUBBAG KEPEGAWAIAN'),
('197404281996032001', 'SRI GAYANTI PUJI LESTARI, S.Si, MM', 'Subbagian Bina Program', 'STAF SUBBAG BINA PROGRAM'),
('197405141994031003', 'JOKO MULYONO', 'Bidang Nerwilis', 'STAF SEKSI ANALISIS STATISTIK LINTAS SEKTOR'),
('197406132006041014', 'YUN RESTIANTO', 'Bidang IPDS', 'STAF SEKSI DISEMINASI DAN LAYANAN STATISTIK'),
('197412171998032004', 'ANING WIDIYATMI, SE', 'Subbagian Bina Program', 'STAF SUBBAG BINA PROGRAM'),
('197505291994031002', 'ARIS ARIANTO', 'Bidang IPDS', 'STAF SEKSI JARINGAN DAN RUJUKAN STATISTIK'),
('197512011999032003', 'IRMA NUR AFIFAH', 'Bidang Statistik Distribusi', 'STAF SEKSI STATISTIK NIAGA DAN JASA'),
('197603051999031004', 'DARYANTO, S.ST', 'Bidang IPDS', 'STAF SEKSI INTEGRASI PENGOLAHAN DATA'),
('197603151997121001', 'RIO BASUNINDYA GUNAWAN, S.ST', 'Bidang IPDS', 'Kasi DLS'),
('197604122006041004', 'TRIYOGA PRAPTO WIDODO, ST', 'Bidang IPDS', 'STAF SEKSI INTEGRASI PENGOLAHAN DATA'),
('197605142006041016', 'ISMUNARTO', 'Subbagian Keuangan', 'STAF SUBBAG KEUANGAN'),
('197606271997122001', 'Herlina,S.ST', 'Bidang Statistik Sosial', 'Staf Ketahanan Sosial'),
('197607171999031003', 'KHARIS KOMARUDIN,S.ST,M.Stat', 'Bidang Statistik Produksi', 'STAF SEKSI STATISTIK PERTANIAN'),
('197703081999011001', 'SUMBODO AJI CAHYONO, S.Si, MA', 'Bidang IPDS', 'KASI INTEGRASI PENGOLAHAN DATA'),
('197705282000022001', 'TRI MULYANINGSIH, S.ST', 'Bidang Statistik Distribusi', 'STAF SEKSI STAT HARGA KONSUMEN DAN HARGA PERDAGANGA'),
('197710061998031002', 'NUGROHO IMAM DARODJAT, S.ST', 'Bidang Statistik Produksi', 'Kasi PEK'),
('197711021999121001', 'WIWID BUDI SANTOSO,S.ST', 'Subbagian Perlengkapan', 'STAF SUBBAG PERLENGKAPAN '),
('197712091999122001', 'YUSNITA DEWANTI', 'Bidang Statistik Distribusi', 'STAF SEKSI STATISTIK NIAGA DAN JASA'),
('197803132000121001', 'RENALDHI PRIYANTOMO, S.ST', 'Bidang Nerwilis', 'STAF SEKSI NERACA PRODUKSI'),
('197806262002121003', 'MUHAMAD SOBIRIN,S.Si', 'Subbagian Kepegawaian dan Hukum', 'STAF SUBBAG KEPEGAWAIAN'),
('197811062000122001', 'WIWIT SANTI WAHYUNINGSIH, S.ST', 'Bidang Nerwilis', 'STAF SEKSI NERACA KONSUMSI'),
('197903062000122002', 'MERYANTI SRI WULANDARI, S.ST, M.Si', 'Bidang Statistik Sosial', 'STAF SEKSI STATISTIK KEPENDUDUKAN'),
('197906262002121003', 'RULLY SUTANSYAH EFFENDY,S.ST', 'Bidang Statistik Distribusi', 'STAF SEKSI STAT HARGA KONSUMEN DAN HARGA PERDAGANGA'),
('197907152000122001', 'SRININGSIH, S.ST, M.Si', 'Bidang Statistik Sosial', 'STAF SEKSI STATISTIK KESEJAHTERAAN RAKYAT'),
('197909162000121003', 'DODY SAPUTRO, S.ST, M.Si', 'Bidang Statistik Produksi', 'STAF SEKSI STATISTIK PERTANIAN'),
('197909252009022005', 'HESTI PRAMUDYASTI,S.Si', 'Bidang IPDS', 'STAF SEKSI JARINGAN DAN RUJUKAN STATISTIK'),
('197912202003122006', 'ARINI ISMIATI, S.ST', 'Bidang Statistik Distribusi', 'STAF SEKSI STATISTIK KEUANGAN DAN HARGA PRODUSEN'),
('198004292006042010', 'EVY KUSETYANINGRUM, A.Md', 'Subbagian Keuangan', 'STAF SUBBAG KEUANGAN'),
('198012222011011008', 'HENDRO DEASMARAN, A.Md.', 'Subbagian Urusan Dalam', 'STAF SUBBAG URUSAN DALAM'),
('198105292003122002', 'GANES MAHENDRATI YEKTI', 'Subbagian Perlengkapan', 'STAF SUBBAG PERLENGKAPAN'),
('198109272006042021', 'FAUZIYAH SELOWATI, S.Si', 'Bidang Statistik Sosial', 'STAF SEKSI STATISTIK KESEJAHTERAAN RAKYAT'),
('198110052006042035', 'IKA BUDI AMBARYANTI, SE', 'Subbagian Bina Program', 'STAF SUBBAG BINA PROGRAM'),
('198110152002122001', 'NOOR AISYAH, A.Md', 'Subbagian Kepegawaian dan Hukum', 'STAF SUBBAG KEPEGAWAIAN'),
('198201282006042015', 'ETIKAWATI DATIEK PRATIWI, A.Md', 'Bidang Statistik Produksi', 'STAF STATISTIK INDUSTRI'),
('198202272004122002', 'MEDHA WARDHANY, S.ST', 'Bidang IPDS', 'Kasi DLS'),
('198204262011012009', 'CHRISTINA LIA HUWAE, A.Md', 'Subbagian Urusan Dalam', 'STAF SUBBAG URUSAN DALAM'),
('198207082006042002', 'LESTANIA JAYANTI, S.Pt', 'Bidang Statistik Produksi', 'STAF SEKSI STATISTIK PERTANIAN'),
('198207232009022010', 'BUDHI  LISTYARAYANI, S.Si.', 'Subbagian Urusan Dalam', 'STAF SUBBAG URUSAN DALAM'),
('198211232009111001', 'SUNARTO ', 'Subbagian Urusan Dalam', 'STAF SUBBAG URUSAN DALAM'),
('198302212005021002', 'ARI SUSANTO, A.Md', 'Bidang Statistik Produksi', 'STAF SEKSI STATISTIK PERTANIAN'),
('198403222011012013', 'WIHARYATI, S.H.', 'Subbagian Kepegawaian dan Hukum', 'STAF SUBBAG KEPEGAWAIAN'),
('198404202007012006', 'RINA KARTININGRUM, S.ST', 'Bidang Statistik Sosial', 'STAF SEKSI STATISTIK KETAHANAN SOSIAL'),
('198501252006042001', 'INDAH PURNAMASARI, SE', 'Bidang IPDS', 'STAF SEKSI DISEMINASI DAN LAYANAN STATISTIK'),
('198502232008011003', 'FENDY ARDYANTO, SST', 'Subbagian Perlengkapan', 'STAF SUBBAG PERLENGKAPAN'),
('198506202009022004', 'Khani Fatur Rosyidah, A.Md', 'Subbagian Keuangan', 'Staff Keuangan'),
('198605312009022007', 'AYU RACHMAWATI,A.Md', 'Subbagian Keuangan', 'STAF SUBBAG KEUANGAN'),
('198609222006042001', 'RINA AMBAR SARI', 'Subbagian Perlengkapan', 'STAF SUBBAG PERLENGKAPAN'),
('198610082009021005', 'HERMAWAN PRASETYO,S.ST', 'Bidang IPDS', 'STAF SEKSI JARINGAN DAN RUJUKAN STATISTIK'),
('19861122 201003 2 ', 'SARI NOVIANTI, S.Psi', 'Subbagian Kepegawaian dan Hukum', 'Dititipkan di Subbag Kepegawaian&Hukum BPS Prov.Jat'),
('198612052009022010', 'FITRI WAHYUNI, A.Md', 'Subbagian Perlengkapan', 'STAF SUBBAG PERLENGKAPAN'),
('198701042009122002', 'RIZCHI EKA WAHYUNI, S.ST', 'Bidang IPDS', 'STAF SEKSI JARINGAN DAN RUJUKAN STATISTIK'),
('198704092009021004', 'PRIYONO, A.Md', 'Subbagian Keuangan', 'STAF SUBBAG KEUANGAN'),
('198708292009122003', 'SANTI WIDYASTUTI, S.ST', 'Bidang Nerwilis', 'STAF SEKSI NERACA PRODUKSI'),
('198709202011012017', 'RENNY WIDYANINGRUM, S.Psi', 'Subbagian Kepegawaian dan Hukum', 'STAF SUBBAG KEPEGAWAIAN'),
('198712022006042002', 'One Dwi Endarningtyas', 'Subbagian Kepegawaian dan Hukum', 'Staff Kepegawaian dan Hukum'),
('198803142008012003', 'LAELA ANISATIN', 'Subbagian Urusan Dalam', 'STAF SUBBAG URUSAN DALAM');

-- --------------------------------------------------------

--
-- Table structure for table `pinjam_kembali`
--

CREATE TABLE `pinjam_kembali` (
  `id_pinjam` varchar(8) NOT NULL,
  `nip` varchar(18) NOT NULL,
  `tgl_pinjam` date DEFAULT NULL,
  `tgl_rencana_kembali` date NOT NULL,
  `keperluan` text,
  `file` varchar(255) DEFAULT NULL,
  `id_barang` varchar(8) NOT NULL,
  `petugas_pemberi` varchar(20) DEFAULT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `petugas_penerima` varchar(20) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pinjam_kembali`
--

INSERT INTO `pinjam_kembali` (`id_pinjam`, `nip`, `tgl_pinjam`, `tgl_rencana_kembali`, `keperluan`, `file`, `id_barang`, `petugas_pemberi`, `tgl_kembali`, `petugas_penerima`, `status`, `created_at`, `updated_at`) VALUES
('PNJ-001', '198202272004122002', '2025-09-10', '2025-09-12', 'bismillah', NULL, 'BRG-0382', NULL, NULL, NULL, 'Dipinjam', '2025-09-09 19:28:41', '2025-09-09 19:28:41'),
('PNJ-002', '198202272004122002', '2025-09-10', '2025-09-11', '22222222222222', NULL, 'BRG-0382', NULL, NULL, NULL, 'Dipinjam', '2025-09-09 19:58:58', '2025-09-09 19:58:58');

-- --------------------------------------------------------

--
-- Table structure for table `rusak`
--

CREATE TABLE `rusak` (
  `id_rusak` varchar(8) COLLATE utf8mb4_general_ci NOT NULL,
  `id_barang` varchar(8) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nip` varchar(18) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `petugas_penerima` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tgl_lapor` date DEFAULT NULL,
  `deskripsi_rusak` text COLLATE utf8mb4_general_ci,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `petugas_kembali` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `petugas_perbaikan` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `level` varchar(7) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `penanganan` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rusak`
--

INSERT INTO `rusak` (`id_rusak`, `id_barang`, `nip`, `petugas_penerima`, `tgl_lapor`, `deskripsi_rusak`, `gambar`, `petugas_kembali`, `petugas_perbaikan`, `level`, `penanganan`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
('RSK-001', NULL, '198202272004122002', NULL, '2025-09-02', 'kakak', NULL, NULL, NULL, NULL, 'Belum ditangani', 'pending', '2025-09-01 20:09:04', '2025-09-01 20:09:04', NULL),
('RSK-002', NULL, '198202272004122002', NULL, '2025-09-02', 'ada unit power suplai yang rusak', NULL, NULL, NULL, NULL, 'Belum ditangani', 'pending', '2025-09-01 20:11:54', '2025-09-01 20:11:54', NULL),
('RSK-003', 'BRG-0873', '197512011999032003', NULL, '2025-09-03', 'affa', '1756881756_Screenshot (4).png', NULL, NULL, NULL, 'Belum ditangani', 'pending', '2025-09-02 23:42:36', '2025-09-02 23:42:36', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tmp_pinjam`
--

CREATE TABLE `tmp_pinjam` (
  `id_barang` varchar(9) NOT NULL,
  `nm_jenis` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tmp_pinjam`
--

INSERT INTO `tmp_pinjam` (`id_barang`, `nm_jenis`) VALUES
('BRG-0803', 'LTP'),
('BRG-0885', 'LCD');

-- --------------------------------------------------------

--
-- Table structure for table `tmp_rusak`
--

CREATE TABLE `tmp_rusak` (
  `id_barang` varchar(9) NOT NULL,
  `deskripsi_rusak` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `username` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `level` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`username`, `password`, `level`) VALUES
('', '', ''),
(' rizkie', '19670925', 'user'),
('agus', '19690817', 'user'),
('aksiono', '19680603', 'user'),
('aning', '19741217', 'user'),
('antonius', '19610416', 'user'),
('arini', '19791220', 'user'),
('aris', '19750529', 'admin'),
('arisusanto', '19830221', 'user'),
('ariyadi', '19711117', 'admin'),
('asis', '19660203', 'admin'),
('atas', 'atas', 'admin'),
('ayu', '19860531', 'user'),
('bambang', '19660717', 'user'),
('bibit', 'bibit', 'admin'),
('chaju', '19640810', 'user'),
('darto', '19651019', 'user'),
('daryanto', '19760305', 'user'),
('dewi', '19600618', 'user'),
('diastuti', '19680929', 'user'),
('dody', '19790916', 'user'),
('dyah', '19720123', 'user'),
('endang', '19640619', 'user'),
('eny', '19690224', 'user'),
('etikawati', '19820128', 'user'),
('evy', '19800429', 'user'),
('fendy', '19850223', 'user'),
('fenny', '19650818', 'user'),
('fitri', '19861205', 'user'),
('ganes', '19810529', 'user'),
('ganiyanto', '19610815', 'user'),
('guest', 'guest', 'user'),
('hendro', '19801222', 'user'),
('herlina', '19760627', 'user'),
('hesti', '19790925', 'admin'),
('iesdriarti', '19670204', 'user'),
('ika', '19811005', 'user'),
('iman', '19610827', 'user'),
('indah', '19850125', 'user'),
('irma', '19751201', 'user'),
('ismunarto', '19760514', 'user'),
('ison', '19711229', 'user'),
('joko', '19740514', 'user'),
('juniarti', '19650622', 'user'),
('kharis', '19760717', 'user'),
('kinan', 'kinan', NULL),
('kusno', '19590428', 'user'),
('laela', '19880314', 'user'),
('lestania', '19820708', 'user'),
('liahuwae', '19820426', 'user'),
('lilik', '19600803', 'user'),
('listyarayani', '19820723', 'user'),
('lolo', '19810927', 'user'),
('marifah', '19680415', 'user'),
('mathius', '19690903', 'user'),
('medha', '19820227', 'user'),
('meryanti', '19790306', 'user'),
('mimin', '19691019', 'user'),
('mugi', '19731224', 'user'),
('mulyaningsih', '19770528', 'user'),
('murtiah', '19600111', 'user'),
('murtini', '19650730', 'user'),
('nooraisyah', '19811015', 'user'),
('novianto', '19691129', 'user'),
('nugroho', '19771006', 'user'),
('nurrochman', '19610323', 'user'),
('one', '19871202', 'user'),
('pono', '19630904', 'user'),
('pras', '19861008', 'admin'),
('priyono', '19870409', 'user'),
('puji', '19740428', 'user'),
('purwo', '19580508', 'user'),
('renaldhi', '19780313', 'user'),
('renny', '19870920', 'user'),
('riarto', '19580730', 'user'),
('rina', '19840420', 'user'),
('rinaambar', '19860922', 'user'),
('rio', '19760315', 'user'),
('rita', '19590423', 'user'),
('rizchi', '19870104', 'admin'),
('rukhedi', '19740226', 'user'),
('rully', '19790626', 'user'),
('saniman', '19691126', 'user'),
('santi', '19870829', 'user'),
('sarinovianti', '19861122', 'user'),
('sartini', '19600709', 'user'),
('sobirin', '19780626', 'user'),
('sriningsih', '19790715', 'user'),
('sriwahyuti', '19580526', 'user'),
('sumbodo', '19770308', 'admin'),
('sunarto ', '19821123', 'user'),
('suprituti', '19690127', 'user'),
('sutirin', '19670206', 'user'),
('suyuth', '19600229', 'user'),
('taufiq', '19660203', 'user'),
('tejo', '19590618', 'user'),
('trikarjono', '19720828', 'user'),
('triyoga', '19760412', 'admin'),
('ummi', '19660424', 'user'),
('untung', '19610124', 'user'),
('user', 'user', 'user'),
('wiharyati', '19840322', 'user'),
('wiwid', '19771102', 'user'),
('wiwitsanti', '19781106', 'user'),
('yuli', '19870708', 'admin'),
('yunr', '19740613', 'user'),
('yusnita', '19771209', 'user'),
('zidni', 'zz', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bidang`
--
ALTER TABLE `bidang`
  ADD PRIMARY KEY (`id_bidang`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gangguan`
--
ALTER TABLE `gangguan`
  ADD PRIMARY KEY (`id_gangguan`);

--
-- Indexes for table `ganti`
--
ALTER TABLE `ganti`
  ADD PRIMARY KEY (`id_ganti`,`id_barang`,`nip`,`id_barang_pengganti`);

--
-- Indexes for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id_jabatan`,`id_bidang`);

--
-- Indexes for table `jenis_barang`
--
ALTER TABLE `jenis_barang`
  ADD PRIMARY KEY (`id_jenis`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kerusakan`
--
ALTER TABLE `kerusakan`
  ADD PRIMARY KEY (`id_rusak`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_golongan`
--
ALTER TABLE `m_golongan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_pegawai`
--
ALTER TABLE `m_pegawai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indexes for table `m_unitkerja`
--
ALTER TABLE `m_unitkerja`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`nip`);

--
-- Indexes for table `pinjam_kembali`
--
ALTER TABLE `pinjam_kembali`
  ADD PRIMARY KEY (`id_pinjam`,`nip`,`id_barang`);

--
-- Indexes for table `rusak`
--
ALTER TABLE `rusak`
  ADD PRIMARY KEY (`id_rusak`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tmp_pinjam`
--
ALTER TABLE `tmp_pinjam`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `tmp_rusak`
--
ALTER TABLE `tmp_rusak`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kerusakan`
--
ALTER TABLE `kerusakan`
  MODIFY `id_rusak` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `m_pegawai`
--
ALTER TABLE `m_pegawai`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=192;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
