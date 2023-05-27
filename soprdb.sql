-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Май 27 2023 г., 09:14
-- Версия сервера: 8.0.32
-- Версия PHP: 8.2.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `soprdb`
--

-- --------------------------------------------------------

--
-- Структура таблицы `patientdb`
--

CREATE TABLE `patientdb` (
  `ID` int NOT NULL,
  `clinicname` text NOT NULL,
  `diagnosis` text NOT NULL,
  `icd10` text NOT NULL,
  `dateoffilling` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `specialtyofdoctor` text NOT NULL,
  `doctorname` text NOT NULL,
  `dateofdiagnosis` text NOT NULL,
  `primarydiagnosis` text NOT NULL,
  `typeoffinding` text NOT NULL,
  `startdispanser` text NOT NULL,
  `stopdispanser` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `stopreason` text NOT NULL,
  `patientname` text NOT NULL,
  `sex` text NOT NULL,
  `dob` text NOT NULL,
  `regsubj` text NOT NULL,
  `regstate` text NOT NULL,
  `city` text NOT NULL,
  `county` text NOT NULL,
  `street` text NOT NULL,
  `house` text NOT NULL,
  `flat` text NOT NULL,
  `phone` text NOT NULL,
  `lgota` text NOT NULL,
  `appoint1` text NOT NULL,
  `came1` text NOT NULL,
  `appoint2` text,
  `came2` text,
  `appoint3` text,
  `came3` text,
  `appoint4` text,
  `came4` text,
  `appoint5` text,
  `came5` text,
  `appoint6` text,
  `came6` text,
  `appoint7` text,
  `came7` text,
  `appoint8` text,
  `came8` text,
  `appoint9` text,
  `came9` text,
  `appoint10` text,
  `came10` text,
  `appoint11` text,
  `came11` text,
  `appoint12` text,
  `came12` text,
  `appoint13` text,
  `came13` text,
  `appoint14` text,
  `came14` text,
  `diagchdate1` text NOT NULL,
  `diagchdate2` text,
  `diagchdate3` text,
  `diagchform1` text NOT NULL,
  `diagchform2` text,
  `diagchform3` text,
  `diagchicd1` text NOT NULL,
  `diagchicd2` text,
  `diagchicd3` text,
  `diagchdoctor1` text NOT NULL,
  `diagchdoctor2` text,
  `diagchdoctor3` text,
  `complimentarydis` text NOT NULL,
  `event1` text NOT NULL,
  `event2` text,
  `event3` text,
  `event4` text,
  `event5` text,
  `event1start` text,
  `event2start` text,
  `event3start` text,
  `event4start` text,
  `event5start` text,
  `event1stop` text,
  `event2stop` text,
  `event3stop` text,
  `event4stop` text,
  `event5stop` text,
  `finmark1` text NOT NULL,
  `finmark2` text,
  `finmark3` text,
  `finmark4` text,
  `finmark5` text,
  `eventdoc1` text NOT NULL,
  `eventdoc2` text,
  `eventdoc3` text,
  `eventdoc4` text,
  `eventdoc5` text,
  `snils` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `patientdb`
--

INSERT INTO `patientdb` (`ID`, `clinicname`, `diagnosis`, `icd10`, `dateoffilling`, `specialtyofdoctor`, `doctorname`, `dateofdiagnosis`, `primarydiagnosis`, `typeoffinding`, `startdispanser`, `stopdispanser`, `stopreason`, `patientname`, `sex`, `dob`, `regsubj`, `regstate`, `city`, `county`, `street`, `house`, `flat`, `phone`, `lgota`, `appoint1`, `came1`, `appoint2`, `came2`, `appoint3`, `came3`, `appoint4`, `came4`, `appoint5`, `came5`, `appoint6`, `came6`, `appoint7`, `came7`, `appoint8`, `came8`, `appoint9`, `came9`, `appoint10`, `came10`, `appoint11`, `came11`, `appoint12`, `came12`, `appoint13`, `came13`, `appoint14`, `came14`, `diagchdate1`, `diagchdate2`, `diagchdate3`, `diagchform1`, `diagchform2`, `diagchform3`, `diagchicd1`, `diagchicd2`, `diagchicd3`, `diagchdoctor1`, `diagchdoctor2`, `diagchdoctor3`, `complimentarydis`, `event1`, `event2`, `event3`, `event4`, `event5`, `event1start`, `event2start`, `event3start`, `event4start`, `event5start`, `event1stop`, `event2stop`, `event3stop`, `event4stop`, `event5stop`, `finmark1`, `finmark2`, `finmark3`, `finmark4`, `finmark5`, `eventdoc1`, `eventdoc2`, `eventdoc3`, `eventdoc4`, `eventdoc5`, `snils`) VALUES
(11, 'Тестовая клиника', 'Красный плоский лишай', 'L43.0', '2023-05-27', 'стоматолог', 'Соловьёв Л.С.', '2023-05-27', 'Впервые - 1', 'Профилактическом осмотре - 2', '2023-05-27', '', '', 'Иванов Иван Иванович', 'Муж. - 1', '1998-08-07', 'Рязанская область', '', 'Рязань', '', 'Циолковского', '99', '23', '+79479473874', '', '2023-05-30', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, '', NULL, NULL, '', NULL, NULL, '', NULL, NULL, 'Отсутствуют', '', NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, '14367898740');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `patientdb`
--
ALTER TABLE `patientdb`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `patientdb`
--
ALTER TABLE `patientdb`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
