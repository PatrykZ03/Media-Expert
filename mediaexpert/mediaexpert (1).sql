-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Czas generowania: 28 Lis 2022, 21:03
-- Wersja serwera: 10.4.14-MariaDB
-- Wersja PHP: 7.4.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Baza danych: `mediaexpert`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `lista`
--

CREATE TABLE `lista` (
  `id` int(5) NOT NULL,
  `nazwa_sprzętu` varchar(200) NOT NULL,
  `typ` varchar(100) NOT NULL,
  `cena` float NOT NULL,
  `opis` varchar(400) NOT NULL,
  `zdjecie` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `lista`
--

INSERT INTO `lista` (`id`, `nazwa_sprzętu`, `typ`, `cena`, `opis`, `zdjecie`) VALUES
(1, 'Laptop LENOVO IdeaPad 5 15ALC05 15.6', 'Laptopy', 3299, 'Laptop LENOVO IdeaPad 5 jest typowym, uniwersalnym komputerem o bardzo dużych możliwościach obliczeniowych. Jak na profesjonalistę przystało, posiada on aż procesor AMD Ryzen, 512 GB wolnej przestrzeni dyskowej i duży, bo aż 15.6-calowy ekran o rozdzielczości 1920', 'laptoplenovo.jpg'),
(2, 'Telewizor SAMSUNG QE55Q77B 55\" QLED 4K 120HZ Tizen TV DVB-T2/HEVC/H.265', 'Telewizory', 3499, 'Przekonaj się, czym jest wysoka jakość obrazu dzięki inteligentnemu procesorowi AI korzystającemu z technologii głębokiego uczenia się. Procesor analizuje oglądane treści, optymalizuje je, udoskonala i skaluje do rozdzielczości zbliżonej do 4K.* Zaznaj wrażeń, jakich dostarcza zachwycający obraz.', 'tvsamsung.jpg'),
(3, 'Smartfon APPLE iPhone 14 128GB 5G 6.1\" Północ', 'Smartfony', 5149, 'iPhone 14 wyposażono w ten sam czip A15 Bionic, który użyty został w iPhone 13 Pro. Czip ten napędza wszystkie funkcje iPhone’a i sprawia, że gry i aplikacje działają z wysoką płynnością. Cała ta zabawa potrwa długo dzięki zwiększonej wydajności termicznej wewnętrznej konstrukcji iPhone’a.', 'ip14.jpg');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `logowanie`
--

CREATE TABLE `logowanie` (
  `id` int(3) NOT NULL,
  `login` varchar(50) NOT NULL,
  `haslo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Zrzut danych tabeli `logowanie`
--

INSERT INTO `logowanie` (`id`, `login`, `haslo`) VALUES
(1, 'patryk', 'patryk');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `lista`
--
ALTER TABLE `lista`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `logowanie`
--
ALTER TABLE `logowanie`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT dla tabeli `lista`
--
ALTER TABLE `lista`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT dla tabeli `logowanie`
--
ALTER TABLE `logowanie`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
