-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Nov 2025 pada 16.23
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chatcrypto_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `message_cipher` text DEFAULT NULL,
  `algorithm` varchar(50) DEFAULT 'plaintext',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `message_cipher`, `algorithm`, `created_at`) VALUES
(19, 2, 1, 'halloo bibil apa kabar?', 'FiYJjlqudoqtV6BYkVzoN49PLCXQW9MWdloB+p/3tUM=', '3des', '2025-11-06 14:47:24'),
(20, 2, 1, 'aku mau kasih tau kamu pesan rahasia! nanti kamu bisa dekripsikannya pesan aku di menu yang ada di aplikasi ini yaaa', 'NNE/4KHlMEscaaSy8KZfemtOQp/vAtY/tjSzeHtnBlrAoQxd3BfuuO4Vejpv9l9DGFH8Jgg6Wd0SjX2gwEh6/SCBKG8ciSjhOoR3YTZ6IBNyeP0vj7uZ6tCeIu3a2luorr5oRyAqtDrsMziAG4BQ6GmUfXK6pn8+4eZ7cxxmQF8=', '3des', '2025-11-06 14:47:56'),
(21, 1, 2, 'halooo nayaa okee yuk mulai kirim pesan rahasianya!', 'RuOoFEFJXiFL6DSsN+iBgyE4vXIGexkuBmtNghIFtl4H61Clmt1VjOb5lfoL8pLr+NWMjMV3sto/gcjAKZJGkA==', '3des', '2025-11-06 14:48:55'),
(22, 1, 2, 'aku akan balas pesan kamu dengan pesan terenkripsi juga', 'B2uq7QF1Mh3gDlT5hBow7kJQxBlzzjdDuWg0irBcm4XhRobD3RWVzzDM8sCmKnMSJcRGINk8Tb7l+nUQZ1t7qQ==', '3des', '2025-11-06 14:49:35'),
(23, 1, 2, 'seru sekali hehe', 'FVxAkLIVBJed+JjqVXDXgPd65J0Lpc0chVP2tjRCNco=', '3des', '2025-11-06 14:49:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `created_at`) VALUES
(1, 'bibil', 'bebel@gmail.com', 'ffaacf0091cb5013572c8eb7a19ea3fc47c16b84d802e5be8b661a91a0f9a035432b0a925d4b1b1363f107d76b7f15517c8669cfbc1896e20fb7e27fd6353fee', '2025-11-04 18:18:53'),
(2, 'naya', 'naya@gmail.com', '481ee68610636d373ee4aa9acd86a4e9bb5e4c4d4506c3c969dae6604e7bfefa048f220f868910b0e344a481a9de75d4d6f782bfa428edd51a36bb09e293ed65', '2025-11-04 18:28:56'),
(3, 'bila', 'bila@gmail.com', 'fa585d89c851dd338a70dcf535aa2a92fee7836dd6aff1226583e88e0996293f16bc009c652826e0fc5c706695a03cddce372f139eff4d13959da6f1f5d3eabe', '2025-11-05 11:29:32');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
