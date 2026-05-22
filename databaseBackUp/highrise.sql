-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2026 at 04:17 PM
-- Server version: 8.0.31
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `highrise`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `aid` int NOT NULL,
  `cid` int DEFAULT NULL,
  `stuusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `attend` set('Present','Absent') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`aid`, `cid`, `stuusername`, `attend`, `date`) VALUES
(69, 14, 'zayyarmin', 'Present', '2024-09-06'),
(70, 14, 'htetwaiyanhtun', 'Present', '2024-09-06'),
(77, 32, 'zayyarmin', 'Present', '2024-09-05'),
(78, 32, 'htetwaiyanhtun', 'Present', '2024-09-05'),
(79, 32, 'testaccount2', 'Present', '2024-09-05'),
(98, 15, 'zayyarmin', 'Present', '2024-09-09'),
(99, 15, 'htetwaiyanhtun', 'Present', '2024-09-09'),
(100, 15, 'sanyenaung', 'Present', '2024-09-09'),
(113, 36, 'zayyarmin', 'Present', '2024-09-20'),
(114, 36, 'aungaung', 'Present', '2024-09-20');

-- --------------------------------------------------------

--
-- Table structure for table `changesemtemp`
--

CREATE TABLE `changesemtemp` (
  `tpid` int NOT NULL,
  `stuusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `eduyear` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sem` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `changesemtemp`
--

INSERT INTO `changesemtemp` (`tpid`, `stuusername`, `eduyear`, `sem`) VALUES
(15, 'aungaung', '2024-2025', 'Sem-V');

-- --------------------------------------------------------

--
-- Table structure for table `classteacher`
--

CREATE TABLE `classteacher` (
  `ctrid` int NOT NULL,
  `semester` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classteacher`
--

INSERT INTO `classteacher` (`ctrid`, `semester`, `trusername`) VALUES
(1, 'Sem-V', 'Brown'),
(5, 'Sem-IV', 'Davis');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `cid` int NOT NULL,
  `ccode` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `trusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `csem` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cphoto` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`cid`, `ccode`, `cname`, `trusername`, `csem`, `cphoto`) VALUES
(14, 'CST(SK)-3156', 'Web Development PHP', 'Smith', 'Sem-V', 'files/coursephoto/viber_image_2024-08-31_21-32-42-670.jpg'),
(15, 'CST-3142', 'Differential Equations and Numerical Analysis', 'Brown', 'Sem-V', 'files/coursephoto/viber_image_2024-08-31_22-03-09-818.jpg'),
(19, 'IT-101', 'Information Technology', 'Millier', 'Sem-I', 'files/coursephoto/Information technology.jpg'),
(20, 'Phys-101', 'College Physics', 'Davis', 'Sem-I', 'files/coursephoto/College physics.jpg'),
(21, 'CM-111', 'Calculus', 'Johnson', 'Sem-I', 'files/coursephoto/Calculus.jpg'),
(22, 'CM-201', 'Discrete Mathematics', 'jane', 'Sem-II', 'files/coursephoto/Discrete mathematics.jpg'),
(23, 'CST-2124', 'Database', 'Jennifer', 'Sem-III', 'files/coursephoto/Database.jpg'),
(24, 'CST-2111', 'Java', 'Dennis', 'Sem-III', 'files/coursephoto/Java.jpg'),
(25, 'CST-2155', 'Html/CSS', 'Lucas', 'Sem-III', 'files/coursephoto/HTML css.jpg'),
(26, 'CST-2133', 'Digital', 'Cristine', 'Sem-III', 'files/coursephoto/Digital.jpg'),
(27, 'CST-2205', 'J2EE', 'Victor', 'Sem-IV', 'files/coursephoto/J2EE.jpg'),
(29, 'CST-2211', 'Data Structure', 'Jemmie', 'Sem-IV', 'files/coursephoto/Data structure.jpg'),
(31, 'CS-2254', 'Web Technology (Java Script Programming)', 'Smith', 'Sem-IV', 'files/coursephoto/Java script.jpg'),
(32, 'CS-2259', 'Test Subject', 'jonny', 'Sem-V', 'files/coursephoto/Accounting.jpg'),
(36, 'CST-3131', 'Artificial Intelligence', 'alexa', 'Sem-V', 'files/coursephoto/AI.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment`
--

CREATE TABLE `enrollment` (
  `eid` int NOT NULL,
  `cid` int DEFAULT NULL,
  `stuusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment`
--

INSERT INTO `enrollment` (`eid`, `cid`, `stuusername`) VALUES
(34, 14, 'zayyarmin'),
(35, 14, 'htetwaiyanhtun'),
(38, 15, 'zayyarmin'),
(39, 15, 'htetwaiyanhtun'),
(41, 32, 'zayyarmin'),
(42, 32, 'htetwaiyanhtun'),
(43, 32, 'testaccount2'),
(45, 31, 'testaccount2'),
(52, 36, 'zayyarmin'),
(53, 36, 'aungaung');

-- --------------------------------------------------------

--
-- Table structure for table `familyaccount`
--

CREATE TABLE `familyaccount` (
  `fmaccid` int NOT NULL,
  `fmusername` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fmpassword` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `fmfullname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fmphno` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fmemail` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stuusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `familyaccount`
--

INSERT INTO `familyaccount` (`fmaccid`, `fmusername`, `fmpassword`, `fmfullname`, `fmphno`, `fmemail`, `stuusername`) VALUES
(1, 'utint', 'utint123', 'U Tint', '091213456789', 'utint@gmail.com', 'zayyarmin'),
(4, 'uhla', 'uhla123', 'U Hla', '09123456789', 'uhla@gmail.com', 'htetwaiyanhtun'),
(5, 'testfather', 'testfather1', 'Test Father', '09987654321', 'testing@gmail.com', 'test1'),
(6, 'testfather2', 'testfather2', 'Test Father 2', '09123456789', 'test2@gmail.com', 'testaccount2'),
(9, 'uaung', 'uaung12', 'U Aung', '0923456789', 'uaung1@gmail.com', 'aungaung');

-- --------------------------------------------------------

--
-- Table structure for table `lecture`
--

CREATE TABLE `lecture` (
  `lid` int NOT NULL,
  `cid` int DEFAULT NULL,
  `lecturename` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `lecturefile` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `lecturefilename` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lecture`
--

INSERT INTO `lecture` (`lid`, `cid`, `lecturename`, `lecturefile`, `lecturefilename`) VALUES
(31, 14, 'Chapter 1+2', 'files/lectures/PHP-Introduction, Installation(Chapter 1+2).pptx', 'PHP-Introduction, Installation(Chapter 1+2).pptx'),
(32, 14, 'Chapter 3 Part 1', 'files/lectures/Chapter 3 Part I(GG).pptx', 'Chapter 3 Part I(GG).pptx'),
(38, 32, 'Chapter 4', 'files/lectures/Chapter 4 (GG).pptx', 'Chapter 4 (GG).pptx'),
(39, 14, 'Lecture 3 Part 2', 'files/lectures/Chapter 3 Part II(GG).pptx', 'Chapter 3 Part II(GG).pptx'),
(40, 15, 'Thomas Calculus', 'files/lectures/Thomas Calculus 14th Edition.pdf', 'Thomas Calculus 14th Edition.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `marks`
--

CREATE TABLE `marks` (
  `mid` int NOT NULL,
  `cid` int DEFAULT NULL,
  `markname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `markfilelocation` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `markfilename` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `marks`
--

INSERT INTO `marks` (`mid`, `cid`, `markname`, `markfilelocation`, `markfilename`) VALUES
(3, 14, 'Quiz 1', 'files/marks/Quiz 1.pdf', 'Quiz 1.pdf'),
(4, 32, 'Quiz 1', 'files/marks/Document.pdf', 'Document.pdf'),
(8, 15, 'Quiz 1', 'files/marks/Chapter 12 - Part I (GG).pdf', 'Chapter 12 - Part I (GG).pdf'),
(14, 36, 'Quiz 1', 'files/marks/Quiz 1.pdf', 'Quiz 1.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `moduleresult`
--

CREATE TABLE `moduleresult` (
  `rcid` int NOT NULL,
  `rcfilename` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rcfilelocation` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `semester` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stuusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `moduleresult`
--

INSERT INTO `moduleresult` (`rcid`, `rcfilename`, `rcfilelocation`, `semester`, `stuusername`) VALUES
(17, 'VCS-1 Module Result.pdf', 'files/reportcards/VCS-1 Module Result.pdf', 'Sem-V', 'zayyarmin'),
(18, 'VCS-16 Module Result.pdf', 'files/reportcards/VCS-16 Module Result.pdf', 'Sem-V', 'htetwaiyanhtun'),
(23, 'VCS-11 Module result.pdf', 'files/reportcards/VCS-11 Module result.pdf', 'Sem-V', 'aungaung');

-- --------------------------------------------------------

--
-- Table structure for table `studentaccount`
--

CREATE TABLE `studentaccount` (
  `stuusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stupassword` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stufullname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `approval` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studentaccount`
--

INSERT INTO `studentaccount` (`stuusername`, `stupassword`, `stufullname`, `approval`) VALUES
('aungaung', 'aung12', 'AungThu', 'approved'),
('htetwaiyanhtun', 'Htetwai123', 'Htet Wai Yan Tun', 'approved'),
('sanyenaung', 'sanye1', 'San Ye Naung', 'approved'),
('test1', 'test1', 'Test Account 1', 'waiting'),
('testaccount2', 'testaccount2', 'Test Account 2', 'waiting'),
('zayyarmin', 'zayyar1', 'Zay Yar Min', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `studentdetails`
--

CREATE TABLE `studentdetails` (
  `stuusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stunamemm` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stunameen` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stunationality` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stureligion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stutown` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sturegion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stunrc` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `emailphno` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `blood` enum('A','B','O','AB') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `exam` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stuplace` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `eduyear` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sem` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studentdetails`
--

INSERT INTO `studentdetails` (`stuusername`, `stunamemm`, `stunameen`, `stunationality`, `stureligion`, `stutown`, `sturegion`, `stunrc`, `birthday`, `emailphno`, `blood`, `exam`, `stuplace`, `eduyear`, `sem`) VALUES
('aungaung', 'အောင်အောင်', 'AungAung', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', '2004-08-28', 'aungaung@gmail.com\r\n09442149426', 'O', 'အသ-၁၂၂၆၊ ၂၀၁၉၊ အ.ထ.က (၉)\r\n', 'အောင်ချမ်းသာ ၅ လမ်း၊ ပုသိမ်မြို့။\r\n', '2024-2025', 'Sem-III'),
('htetwaiyanhtun', 'မောင်ထက်ဝေယံထွန်း', 'Mg htet wai yan tun', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', '2024-08-31', '1511515151', 'B', '15515151', '', '2024-2025', 'Sem-V'),
('test1', 'Test Account 1', 'Test Account 1', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', '2024-09-06', 'testing@gmail.com, 09987654321', 'O', 'အသ-၁၀၀၀၊ ၂၀၂၀၊ အ.ထ.က ၁၀', 'ပုသိမ်။', '2024-2025', 'Sem-IV'),
('testaccount2', 'Test Account 2', 'Test Account 2', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', '2024-09-07', 'testaccount2@gmail.com, 09987654321', 'B', 'asdfsadfasdf', 'asdfdsaf', '2024-2025', 'Sem-V'),
('zayyarmin', 'မောင်ဇေယျာမင်း', 'Mg Zay Yar Min', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', '2002-10-08', 'sniperagent.zay@gmail.com.\r\n09782134072', 'A', 'အသ-၈၁၂၊ ၂၀၁၈၊ အ.ထ.က. ၁၊ ပုသိမ်', 'ကင်မလင်းကျွန်း၊ ပုသိမ်။', '2024-2025', 'Sem-V');

-- --------------------------------------------------------

--
-- Table structure for table `studentfather`
--

CREATE TABLE `studentfather` (
  `stuusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stufnamemm` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stufnameen` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stufusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stufnationality` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stufreligion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stuftown` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stufregion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stufnrc` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stufjobs` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studentfather`
--

INSERT INTO `studentfather` (`stuusername`, `stufnamemm`, `stufnameen`, `stufusername`, `stufnationality`, `stufreligion`, `stuftown`, `stufregion`, `stufnrc`, `stufjobs`) VALUES
('aungaung', 'ဦးအောင်', 'U Aung', 'uaung', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', 'ကုန်သည်၊ အောင်ချမ်းသာ ၅ လမ်း၊ ပုသိမ်မြို့။\r\n'),
('htetwaiyanhtun', 'ဦးလှ', 'U Hla', 'uhla', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', 'kjkjklj'),
('test1', 'Test Father', 'Test Father', 'testfather', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', 'ဝန်ထမ်း၊ ပုသိမ်။'),
('testaccount2', 'Test Father 2', 'Test Father 2', 'testfather2', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', 'asdfsadf'),
('zayyarmin', 'ဦးတင့်', 'U Tint', 'utint', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆', 'စည်ပင်၊ ကင်မလင်းကျွန်း၊ ပုသိမ်။');

-- --------------------------------------------------------

--
-- Table structure for table `studentmother`
--

CREATE TABLE `studentmother` (
  `stuusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stumnamemm` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stumnameen` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stumusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stumnationality` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stumreligion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stumtown` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stumregion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stumnrc` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `studentmother`
--

INSERT INTO `studentmother` (`stuusername`, `stumnamemm`, `stumnameen`, `stumusername`, `stumnationality`, `stumreligion`, `stumtown`, `stumregion`, `stumnrc`) VALUES
('aungaung', 'ဒေါ်အေး', 'Daw Aye', 'dawaye', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆'),
('htetwaiyanhtun', 'ဒေါ်မြ', 'Daw Mya', 'dawmya', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆'),
('test1', 'Test Mother', 'Test Mother', 'testmother', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆'),
('testaccount2', 'Test Mother 2', 'Test Mother 2', 'testmother2', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆'),
('zayyarmin', 'ဒေါ်သင်း', 'Daw Thin', 'dawthin', 'ဗမာ', 'ဗုဒ္ဓ', 'ပုသိမ်', 'ဧရာဝတီတိုင်း', '၁၄/ပသန(နိုင်)၁၂၃၄၅၆');

-- --------------------------------------------------------

--
-- Table structure for table `teacheraccount`
--

CREATE TABLE `teacheraccount` (
  `trusername` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `trpassword` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `trfullname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `prefix` enum('Prof','Dr','Mr','Mrs') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `approval` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `trphno` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tremail` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacheraccount`
--

INSERT INTO `teacheraccount` (`trusername`, `trpassword`, `trfullname`, `prefix`, `approval`, `trphno`, `tremail`) VALUES
('alexa', 'alexa12', 'Alexa Rain', 'Dr', 'approved', '09420987654', 'alexarain@gmail.com'),
('Brown', 'brown123', 'Brown Redcliff', 'Mrs', 'approved', '09111111111', 'brown@ucspathein.edu.mm'),
('Cristine', 'cristine1', 'Cristine', 'Mrs', 'approved', '09656565656', 'cristine@gmail.com'),
('Davis', 'davis1', 'Davis Jones', 'Mr', 'approved', '09333333333', 'davisjones@ucspathein.edu.mm'),
('Dennis', 'dennis1', 'Dennis', 'Mr', 'waiting', '09888888888', 'dennis@gmail.com'),
('jane', 'jane1', 'Janes', 'Dr', 'approved', '09333333333', 'janes@gmail.com'),
('Jemmie', 'jemmie1', 'Jemmie', 'Dr', 'approved', '09646464646', 'jemmie@gmail.com'),
('Jennifer', 'jennifer1', 'Mrs.Jennifer', 'Dr', 'approved', '09646369577', 'jennifer@gmail.com'),
('Johnson', 'johnson1', 'Johnson', 'Dr', 'approved', '09444444444', 'johnson@uscpathein.edu.mm'),
('jonny', 'jonny1', 'Jonny', 'Prof', 'approved', '09555555555', 'jonny@gmail.com'),
('Lucas', 'lucas1', 'Lucas', 'Dr', 'approved', '09565656565', 'lucas@gmail.com'),
('LusCalista', 'luscalista1', 'LusCalista', 'Mrs', 'approved', '09323232323', 'luscalista@gmail.com'),
('Millier', 'millier1', 'Missy Millier', 'Mr', 'approved', '09555555555', 'millier@gmail.com'),
('Smith', 'smith1', 'Smith Danes', 'Mrs', 'approved', '09222222222', 'smith@ucspathein.edu.mm'),
('testtr', 'testtr1', 'Test Teacher', 'Dr', 'approved', '09123456789', 'testteacher@gmail.com'),
('Victor', 'victor1', 'Victor', 'Dr', 'approved', '09898989898', 'victor@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`aid`),
  ADD KEY `cid` (`cid`);

--
-- Indexes for table `changesemtemp`
--
ALTER TABLE `changesemtemp`
  ADD PRIMARY KEY (`tpid`);

--
-- Indexes for table `classteacher`
--
ALTER TABLE `classteacher`
  ADD PRIMARY KEY (`ctrid`),
  ADD KEY `trusername` (`trusername`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD PRIMARY KEY (`eid`),
  ADD KEY `cid` (`cid`);

--
-- Indexes for table `familyaccount`
--
ALTER TABLE `familyaccount`
  ADD PRIMARY KEY (`fmaccid`),
  ADD KEY `stuusername` (`stuusername`);

--
-- Indexes for table `lecture`
--
ALTER TABLE `lecture`
  ADD PRIMARY KEY (`lid`),
  ADD KEY `cid` (`cid`);

--
-- Indexes for table `marks`
--
ALTER TABLE `marks`
  ADD PRIMARY KEY (`mid`),
  ADD KEY `cid` (`cid`);

--
-- Indexes for table `moduleresult`
--
ALTER TABLE `moduleresult`
  ADD PRIMARY KEY (`rcid`),
  ADD KEY `stuusername` (`stuusername`);

--
-- Indexes for table `studentaccount`
--
ALTER TABLE `studentaccount`
  ADD PRIMARY KEY (`stuusername`);

--
-- Indexes for table `studentdetails`
--
ALTER TABLE `studentdetails`
  ADD PRIMARY KEY (`stuusername`);

--
-- Indexes for table `studentfather`
--
ALTER TABLE `studentfather`
  ADD PRIMARY KEY (`stuusername`);

--
-- Indexes for table `studentmother`
--
ALTER TABLE `studentmother`
  ADD PRIMARY KEY (`stuusername`);

--
-- Indexes for table `teacheraccount`
--
ALTER TABLE `teacheraccount`
  ADD PRIMARY KEY (`trusername`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `aid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `changesemtemp`
--
ALTER TABLE `changesemtemp`
  MODIFY `tpid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `classteacher`
--
ALTER TABLE `classteacher`
  MODIFY `ctrid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `cid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `enrollment`
--
ALTER TABLE `enrollment`
  MODIFY `eid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `familyaccount`
--
ALTER TABLE `familyaccount`
  MODIFY `fmaccid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `lecture`
--
ALTER TABLE `lecture`
  MODIFY `lid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `marks`
--
ALTER TABLE `marks`
  MODIFY `mid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `moduleresult`
--
ALTER TABLE `moduleresult`
  MODIFY `rcid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`cid`) REFERENCES `course` (`cid`);

--
-- Constraints for table `classteacher`
--
ALTER TABLE `classteacher`
  ADD CONSTRAINT `classteacher_ibfk_1` FOREIGN KEY (`trusername`) REFERENCES `teacheraccount` (`trusername`) ON DELETE CASCADE;

--
-- Constraints for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD CONSTRAINT `enrollment_ibfk_1` FOREIGN KEY (`cid`) REFERENCES `course` (`cid`) ON DELETE CASCADE;

--
-- Constraints for table `familyaccount`
--
ALTER TABLE `familyaccount`
  ADD CONSTRAINT `familyaccount_ibfk_1` FOREIGN KEY (`stuusername`) REFERENCES `studentaccount` (`stuusername`) ON DELETE CASCADE;

--
-- Constraints for table `lecture`
--
ALTER TABLE `lecture`
  ADD CONSTRAINT `lecture_ibfk_1` FOREIGN KEY (`cid`) REFERENCES `course` (`cid`) ON DELETE CASCADE;

--
-- Constraints for table `marks`
--
ALTER TABLE `marks`
  ADD CONSTRAINT `marks_ibfk_1` FOREIGN KEY (`cid`) REFERENCES `course` (`cid`);

--
-- Constraints for table `moduleresult`
--
ALTER TABLE `moduleresult`
  ADD CONSTRAINT `moduleresult_ibfk_1` FOREIGN KEY (`stuusername`) REFERENCES `studentaccount` (`stuusername`) ON DELETE CASCADE;

--
-- Constraints for table `studentdetails`
--
ALTER TABLE `studentdetails`
  ADD CONSTRAINT `studentdetails_ibfk_1` FOREIGN KEY (`stuusername`) REFERENCES `studentaccount` (`stuusername`);

--
-- Constraints for table `studentfather`
--
ALTER TABLE `studentfather`
  ADD CONSTRAINT `studentfather_ibfk_1` FOREIGN KEY (`stuusername`) REFERENCES `studentaccount` (`stuusername`);

--
-- Constraints for table `studentmother`
--
ALTER TABLE `studentmother`
  ADD CONSTRAINT `studentmother_ibfk_1` FOREIGN KEY (`stuusername`) REFERENCES `studentaccount` (`stuusername`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
