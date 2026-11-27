-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 27 Kas 2026, 19:32:42
-- Sunucu sürümü: 10.11.19-MariaDB
-- PHP Sürümü: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `canli_mac_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `canli_kanallar`
--

CREATE TABLE `canli_kanallar` (
  `id` int(11) NOT NULL,
  `kanal_adi` varchar(100) NOT NULL,
  `aciklama` varchar(150) DEFAULT '7/24 Canlı Spor Yayını',
  `yayin_url` text NOT NULL,
  `aktif_mi` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `canli_kanallar`
--

INSERT INTO `canli_kanallar` (`id`, `kanal_adi`, `aciklama`, `yayin_url`, `aktif_mi`) VALUES
(1, 'TRT Spor', 'Resmi 7/24 Canlı Spor Yayını (HD)', 'https://tv-trtspor1.medya.trt.com.tr/master.m3u8', 1),
(2, 'TRT Spor Yıldız', 'Resmi 7/24 Canlı Spor Yayını (HD)', 'https://tv-trtspor2.medya.trt.com.tr/master.m3u8', 1),
(3, 'TRT 1', 'Avrupa & Milli Maçlar • Canlı Yayın (HD)', 'https://tv-trt1.medya.trt.com.tr/master.m3u8', 1),
(4, 'TRT Haber', '7/24 Canlı Haber & Spor Bültenleri (HD)', 'https://tv-trthaber.medya.trt.com.tr/master.m3u8', 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `kullanici_adi` varchar(50) NOT NULL,
  `eposta` varchar(100) NOT NULL,
  `sifre_hash` varchar(255) NOT NULL,
  `rol` enum('izleyici','vip','admin') DEFAULT 'izleyici',
  `olusturulma_tarihi` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ligler`
--

CREATE TABLE `ligler` (
  `id` int(11) NOT NULL,
  `spor_dali_id` int(11) NOT NULL,
  `ad` varchar(100) NOT NULL,
  `ulke` varchar(50) DEFAULT 'Uluslararası',
  `logo_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `ligler`
--

INSERT INTO `ligler` (`id`, `spor_dali_id`, `ad`, `ulke`, `logo_url`) VALUES
(1, 1, 'Süper Lig', 'Türkiye', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `maclar`
--

CREATE TABLE `maclar` (
  `id` int(11) NOT NULL,
  `lig_id` int(11) NOT NULL,
  `ev_sahibi_id` int(11) NOT NULL,
  `deplasman_id` int(11) NOT NULL,
  `mac_tarihi` datetime NOT NULL,
  `ev_sahibi_skor` tinyint(3) UNSIGNED DEFAULT 0,
  `deplasman_skor` tinyint(3) UNSIGNED DEFAULT 0,
  `dakika` varchar(10) DEFAULT NULL,
  `durum` enum('baslamadi','canli','devre_arasi','bitti','ertelendi') DEFAULT 'baslamadi',
  `anlik_izleyici` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `maclar`
--

INSERT INTO `maclar` (`id`, `lig_id`, `ev_sahibi_id`, `deplasman_id`, `mac_tarihi`, `ev_sahibi_skor`, `deplasman_skor`, `dakika`, `durum`, `anlik_izleyici`) VALUES
(1, 1, 1, 2, '2026-11-27 20:00:00', 3, 0, 'MS', 'bitti', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mac_sohbet`
--

CREATE TABLE `mac_sohbet` (
  `id` bigint(20) NOT NULL,
  `mac_id` int(11) NOT NULL,
  `kullanici_id` int(11) NOT NULL,
  `mesaj` varchar(300) NOT NULL,
  `gonderim_zamani` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `puan_durumu`
--

CREATE TABLE `puan_durumu` (
  `id` int(11) NOT NULL,
  `takim_adi` varchar(100) NOT NULL,
  `oynanan` int(11) DEFAULT 0,
  `galibiyet` int(11) DEFAULT 0,
  `beraberlik` int(11) DEFAULT 0,
  `maglubiyet` int(11) DEFAULT 0,
  `puan` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `puan_durumu`
--

INSERT INTO `puan_durumu` (`id`, `takim_adi`, `oynanan`, `galibiyet`, `beraberlik`, `maglubiyet`, `puan`) VALUES
(1, 'Galatasaray', 12, 10, 1, 1, 31),
(2, 'Trabzonspor', 12, 9, 1, 2, 28),
(3, 'Beşiktaş', 12, 8, 1, 3, 25),
(4, 'Fenerbahçe', 12, 7, 2, 3, 23),
(5, 'Başakşehir', 12, 6, 3, 3, 21),
(6, 'Samsunspor', 12, 6, 2, 4, 20),
(7, 'Göztepe', 12, 5, 4, 3, 19),
(8, 'Kasımpaşa', 12, 5, 3, 4, 18);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `spor_dallari`
--

CREATE TABLE `spor_dallari` (
  `id` int(11) NOT NULL,
  `ad` varchar(50) NOT NULL,
  `ikon_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `spor_dallari`
--

INSERT INTO `spor_dallari` (`id`, `ad`, `ikon_url`) VALUES
(1, 'Futbol', NULL),
(2, 'Basketbol', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `takimlar`
--

CREATE TABLE `takimlar` (
  `id` int(11) NOT NULL,
  `ad` varchar(100) NOT NULL,
  `kisa_ad` varchar(10) DEFAULT NULL,
  `logo_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `takimlar`
--

INSERT INTO `takimlar` (`id`, `ad`, `kisa_ad`, `logo_url`) VALUES
(1, 'Galatasaray', 'GS', NULL),
(2, 'Fenerbahçe', 'FB', NULL),
(3, 'Beşiktaş', 'BJK', NULL),
(4, 'Trabzonspor', 'TS', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yayin_kaynaklari`
--

CREATE TABLE `yayin_kaynaklari` (
  `id` int(11) NOT NULL,
  `mac_id` int(11) NOT NULL,
  `kaynak_adi` varchar(50) NOT NULL,
  `yayin_url` text NOT NULL,
  `kalite` enum('360p','480p','720p','1080p','4K') DEFAULT '1080p',
  `dil` varchar(30) DEFAULT 'Türkçe',
  `aktif_mi` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `yayin_kaynaklari`
--

INSERT INTO `yayin_kaynaklari` (`id`, `mac_id`, `kaynak_adi`, `yayin_url`, `kalite`, `dil`, `aktif_mi`) VALUES
(1, 1, 'Ana Yayın (HD)', 'https://www.youtube.com/embed/P0e7Equx4oA', '1080p', 'Türkçe', 1),
(2, 1, 'Yedek Yayın', 'https://ornek-sunucu.com/embed/mac1', '720p', 'Türkçe', 1);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `canli_kanallar`
--
ALTER TABLE `canli_kanallar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kullanici_adi` (`kullanici_adi`),
  ADD UNIQUE KEY `eposta` (`eposta`);

--
-- Tablo için indeksler `ligler`
--
ALTER TABLE `ligler`
  ADD PRIMARY KEY (`id`),
  ADD KEY `spor_dali_id` (`spor_dali_id`);

--
-- Tablo için indeksler `maclar`
--
ALTER TABLE `maclar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lig_id` (`lig_id`),
  ADD KEY `ev_sahibi_id` (`ev_sahibi_id`),
  ADD KEY `deplasman_id` (`deplasman_id`);

--
-- Tablo için indeksler `mac_sohbet`
--
ALTER TABLE `mac_sohbet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mac_id` (`mac_id`),
  ADD KEY `kullanici_id` (`kullanici_id`);

--
-- Tablo için indeksler `puan_durumu`
--
ALTER TABLE `puan_durumu`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `spor_dallari`
--
ALTER TABLE `spor_dallari`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ad` (`ad`);

--
-- Tablo için indeksler `takimlar`
--
ALTER TABLE `takimlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `yayin_kaynaklari`
--
ALTER TABLE `yayin_kaynaklari`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mac_id` (`mac_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `canli_kanallar`
--
ALTER TABLE `canli_kanallar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `ligler`
--
ALTER TABLE `ligler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `maclar`
--
ALTER TABLE `maclar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `mac_sohbet`
--
ALTER TABLE `mac_sohbet`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `puan_durumu`
--
ALTER TABLE `puan_durumu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `spor_dallari`
--
ALTER TABLE `spor_dallari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `takimlar`
--
ALTER TABLE `takimlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `yayin_kaynaklari`
--
ALTER TABLE `yayin_kaynaklari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `ligler`
--
ALTER TABLE `ligler`
  ADD CONSTRAINT `ligler_ibfk_1` FOREIGN KEY (`spor_dali_id`) REFERENCES `spor_dallari` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `maclar`
--
ALTER TABLE `maclar`
  ADD CONSTRAINT `maclar_ibfk_1` FOREIGN KEY (`lig_id`) REFERENCES `ligler` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `maclar_ibfk_2` FOREIGN KEY (`ev_sahibi_id`) REFERENCES `takimlar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `maclar_ibfk_3` FOREIGN KEY (`deplasman_id`) REFERENCES `takimlar` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `mac_sohbet`
--
ALTER TABLE `mac_sohbet`
  ADD CONSTRAINT `mac_sohbet_ibfk_1` FOREIGN KEY (`mac_id`) REFERENCES `maclar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mac_sohbet_ibfk_2` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `yayin_kaynaklari`
--
ALTER TABLE `yayin_kaynaklari`
  ADD CONSTRAINT `yayin_kaynaklari_ibfk_1` FOREIGN KEY (`mac_id`) REFERENCES `maclar` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
