-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2026. Jún 02. 17:12
-- Kiszolgáló verziója: 10.4.32-MariaDB
-- PHP verzió: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `szerviz_bolt`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `szervizlapok`
--

CREATE TABLE `szervizlapok` (
  `id` int(11) NOT NULL,
  `ugyfel_nev` varchar(100) NOT NULL,
  `gep_tipus` varchar(100) NOT NULL,
  `hiba_leiras` text NOT NULL,
  `statusz` varchar(50) DEFAULT 'Átvételre vár',
  `datum` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- A tábla adatainak kiíratása `szervizlapok`
--

INSERT INTO `szervizlapok` (`id`, `ugyfel_nev`, `gep_tipus`, `hiba_leiras`, `statusz`, `datum`) VALUES
(1, 'Kovács János', 'ASUS Laptop', 'Nem kapcsol be, töltésre nem reagál', 'Javítás alatt', '2026-06-02 14:29:26'),
(2, 'Nagy Szabina', 'Asztali PC', 'Játékok alatt kékhalál, valószínűleg túlmelegszik', 'Átvételre vár', '2026-06-02 14:29:26'),
(3, 'varga zoli', 'asfafassds', 'fdascasvaw', 'Átvételre vár', '2026-06-02 14:34:18'),
(4, 'hgjgj', 'ghjghjgh', 'jghjghjg', 'Átvételre vár', '2026-06-02 14:38:06'),
(5, 'varga zoli', 'ghjghjgh', 'l', 'Átvételre vár', '2026-06-02 14:40:22');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `termekek`
--

CREATE TABLE `termekek` (
  `id` int(11) NOT NULL,
  `nev` varchar(100) NOT NULL,
  `ar` int(11) NOT NULL,
  `keszlet` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- A tábla adatainak kiíratása `termekek`
--

INSERT INTO `termekek` (`id`, `nev`, `ar`, `keszlet`) VALUES
(1, 'Kingston Fury 16GB DDR4 RAM', 15000, 8),
(2, 'Samsung 980 1TB NVMe SSD', 28000, 5),
(3, 'ASUS Dual RTX 4060 8GB videokártya', 125000, 3),
(4, 'Intel Core i5-13400F processzor', 72000, 4),
(5, 'AMD Ryzen 7 5700X processzor', 68000, 6),
(6, 'Gigabyte B550M alaplap', 38000, 3),
(7, 'Corsair RM750x 750W tápegység', 45000, 5),
(8, 'NZXT H5 Flow számítógépház', 36000, 0),
(9, 'Logitech G502 Hero gamer egér', 22000, 12),
(10, 'Razer Cynosa V2 billentyűzet', 19000, 0);

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `szervizlapok`
--
ALTER TABLE `szervizlapok`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `termekek`
--
ALTER TABLE `termekek`
  ADD PRIMARY KEY (`id`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `szervizlapok`
--
ALTER TABLE `szervizlapok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT a táblához `termekek`
--
ALTER TABLE `termekek`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
