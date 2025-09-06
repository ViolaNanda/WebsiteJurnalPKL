-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Jun 2025 pada 14.14
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_jurnal`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurnal`
--

CREATE TABLE `jurnal` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `kelas` enum('XII PPLG A','XII PPLG B','XII PPLG C') NOT NULL,
  `pembimbing` enum('Dwi Esti Wardani','Kurniasari','Hilma Gustami','Agus Maryanto') NOT NULL,
  `tanggal` date NOT NULL,
  `tempat_pkl` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `dokumentasi` varchar(255) DEFAULT NULL,
  `status` enum('pengajuan','setuju') NOT NULL,
  `waktu_input` timestamp NOT NULL DEFAULT current_timestamp(),
  `waktu_setuju` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `level` enum('admin','anggota') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `tgl_lahir`, `level`) VALUES
(1, 'admin', '$2y$10$FPOuEOcsDkFuioSK13xCzO0kLoZZtdh6U7JbhMt4e2wPwPXAM4pPe', 'admin', '2025-04-01', 'admin'),
(23310, 'Abdul', '$2y$10$HJhdMdKhgID1K8qlMUFmzuUnx/mzJjLz38WIwgCkV4qhyGMzCHwUW', 'Abdul Aziz Choirudin', '0000-00-00', 'anggota'),
(23311, 'Abel', '$2y$10$RabBnR8fsiv/Q43KNdwZOO.lXRqs1m8JehvwkEc2bZiO7s.BJIrPS', 'Abel Fayza Abimanyu', '0000-00-00', 'anggota'),
(23312, 'Aditya', '$2y$10$Vhb.j4AHDRYEGSKAUs87lOA4nPt6rzUK65aT.85KnNJ1FE78bJKNG', 'Aditya Rizqi Faizzaky', '0000-00-00', 'anggota'),
(23313, 'Aghni', '$2y$10$2neDI6EhKsm5yw02dsK0L.4AMmeVEOMoPhD/zeCKLvZg0Hi3jkdY2', 'Aghni Pramestika Sari Dewi', '0000-00-00', 'anggota'),
(23314, 'Ahmad', '$2y$10$Jt7Kj.1M59lEk3hFVBbefe4O2UByudk5jW25sp8mYLXcxa/ujoxj2', 'Ahmad Nabil Athaaillah', '0000-00-00', 'anggota'),
(23315, 'Alvin', '$2y$10$KrY0WppPX.C7VI4n.A49webCl7kDh1uqk9uIZbF/It.TuufF/33D6', 'Alvin Rendi Oktavian', '0000-00-00', 'anggota'),
(23316, 'Athala', '$2y$10$/yneoESifCtDUSic1XgTRel.4nfe3UMoRvOXdKTvfRyAkJqV86ad2', 'Athala Wiksa Pradipta', '0000-00-00', 'anggota'),
(23317, 'Azza', '$2y$10$X2hCx50R9OR4PVrJupcl9uJ/6M661yIUWKmRWDZuDPZQkkG2DNBxe', 'Azza Tegar Naufal Ataullah', '0000-00-00', 'anggota'),
(23318, 'Davan', '$2y$10$X/YrQAXEzrFcAWTfxOB4P.xUTUjP.Td9HO61pqHA26XW0tp8i6bNi', 'Davan Chandra Kusuma', '0000-00-00', 'anggota'),
(23319, 'Fachri', '$2y$10$fi0P9FZz6oLI8t5iHKboRu/q2SO.6NTeCJc2g2RUW3AF1wFgn7TeK', 'Fachri Muhammad Ilham', '0000-00-00', 'anggota'),
(23320, 'Fadi', '$2y$10$JRY/cFq5LcrHrsDDP3n5JOhmwR1jKwT2SOKBwZgQ7mYs3Uop0ba5u', 'Fadi Ehsan Islam Ameera', '0000-00-00', 'anggota'),
(23321, 'Fairley', '$2y$10$KEicpX.IyYR66MDJo4sJfuEd4pTZ1i3CoV3J2QAadRgZmeuyh.l8a', 'Fairley Alwan Mualana', '0000-00-00', 'anggota'),
(23322, 'Fakhry', '$2y$10$T3cSSaQiG4AIKu78F.zGjuNmyKkNYhNxrgyzwftSMMsjyWGlfrJrS', 'Fakhry  Al Fatih Hartono', '0000-00-00', 'anggota'),
(23323, 'Farrel', '$2y$10$SkmLMxgffAa7D6jkknTJeuN4And3q0jLP.WgasQ95ETV8fDPihzAG', 'Farrel Ardan Putra Wijanantya', '0000-00-00', 'anggota'),
(23324, 'Fauzi', '$2y$10$Viu5X7jM69e2LjVCCkGdl.J05TK09zRLNF/qmjEJGExEBrfv3tmxu', 'Fauzi Hafiz Fadillah', '0000-00-00', 'anggota'),
(23325, 'Gilang', '$2y$10$5jWexiIUkNztcH4xjP9Od.ws2mLII7fXwyhGxOmdnT5OwWqeaxisC', 'Gilang Setya Saputra', '0000-00-00', 'anggota'),
(23326, 'Hafizh', '$2y$10$zGTGb5kLAXtt8iFbM4jD9ObmOKurtkTWbB0OsJQyi.6vNrr2brySa', 'Hafizh Izdihar Bintang Santoso', '0000-00-00', 'anggota'),
(23327, 'Mahendra', '$2y$10$S.fFmrjCRh39W6L3vm3HlOw5AaqZKeew5/3qjl6IRx/CqdGS7/Y1W', 'Mahendra Pratama Adi Negara', '0000-00-00', 'anggota'),
(23328, 'Merisa', '$2y$10$qXGjE8LtNxopveNmbJu/V.WlumlolyC6zBlBaOV.ov8Na9hpSRpTK', 'Merisa Rahmadani', '0000-00-00', 'anggota'),
(23329, 'Rizky', '$2y$10$u1BimPy.UrMYwW/CGsO0Z.DyuKNr1xmLlQxsDT/DP0R/UeBarRgU2', 'Muh Rizky Putra Mahendra', '0000-00-00', 'anggota'),
(23330, 'Prakusya', '$2y$10$5.tXVpPa/az4L8Bg1G8SPusIlNEkBAL.3H9beCr2ru3SCNBLG7Ahy', 'Muhammad Anindya Prakusya', '0000-00-00', 'anggota'),
(23331, 'Mirza', '$2y$10$M.8kKa6/fbUDQmo4sygGTOZME4h3xDmsR5VH2Nor5mdht0e80GK8q', 'Muhammad Mirza Alvaro Sunarmo', '0000-00-00', 'anggota'),
(23332, 'Rifqi', '$2y$10$XJV13HEbvXzAActT70Jg1O5bJHQ8UiTClseZMXc810KJNgVHW6C/K', 'Muhammad Rifqi Padantya', '0000-00-00', 'anggota'),
(23333, 'Mustafa', '$2y$10$Mm0YCjdxAxEqdHYXQ4gqHOvExertvYopmQ4obaUNXJJv8Bq76RFLq', 'Mustafa', '0000-00-00', 'anggota'),
(23334, 'Nabil', '$2y$10$RArxCErB30XME1j4./caPO.wO/MP9luEi9OEO7zn3onqqQvcULDD6', 'Nabil Irsyad Putra Satriya', '0000-00-00', 'anggota'),
(23335, 'Nicholas', '$2y$10$HoFishs.F/KHFRfLj5YZGeaXr.BkTOz2INpZa08G8h67PWB46r.2e', 'Nicholas Farel Alfiano', '0000-00-00', 'anggota'),
(23336, 'Okky', '$2y$10$9mRnspNlwZm4JFIcEZJMuuQEiOc/kCpFjIhq29aNL2xiFAYiWuIyy', 'Okky Candra Hellyno', '0000-00-00', 'anggota'),
(23337, 'Raditya', '$2y$10$pRlPVtPfM6MFuTbannpg3.sE793FIR2PtvAbmxAKQBlxgqYNANfoS', 'Raditya Miftakhul Munaf', '0000-00-00', 'anggota'),
(23338, 'Rahmat', '$2y$10$v7o.l.TBKbusXtIAdD9H5OTIzx5082k2cln4gu2ywU6x4en3Tn2HW', 'Rahmat Bayu Tirta', '0000-00-00', 'anggota'),
(23339, 'Rayvant', '$2y$10$GQz0uD0aXyNXVf4FO9qJNO0nvThTHi31Klh5gN.mlxViQt2SRLh6.', 'Rayvant Adi Satria', '0000-00-00', 'anggota'),
(23340, 'Rayhan', '$2y$10$sw6WYP5ikMSu0aAQvqrQ4u4lemrgc8Z77iLc/2aLBKzSpWQN6pPL2', 'Reyhan Adrea Pratama', '0000-00-00', 'anggota'),
(23341, 'Satria', '$2y$10$v4uyox3Z2fdIwKrEvgyWbuCQc6//bW6/VY2ig5/hQ/jbda5yimGpi', 'Satria Pratama', '0000-00-00', 'anggota'),
(23342, 'Gio', '$2y$10$oRI3ZBRrEsZxpwcAkNWglO/IaLi4Idbdm9l7.HxNU7C8ThzJF5/IC', 'Syahverghio Atala Putra Johny', '0000-00-00', 'anggota'),
(23343, 'Viola', '$2y$10$lVfELlwwj3IlOrWpbCfyce6vhiFXnAb.HeK3nYRuW0AvBP.yJNmpS', 'Viola Nanda Hasnia', '0000-00-00', 'anggota'),
(23344, 'GRPL01', '$2y$10$LgLmM6kubhdpcgT//cHI5.gwDKxHOqIj/.ub8nk.Cj.LBQ/HLu.WK', 'Dwi Esti Wardani', '0000-00-00', 'admin'),
(23345, 'GRPL02', '$2y$10$5C009WTfh4DfVmzzz3VKiOkDh.T4mJ/hKa2neGiQUeTYC3N/3KNzm', 'Agus Maryanto', '0000-00-00', 'admin'),
(23346, 'GRPL03', '$2y$10$2To6dX4CHZO3YJmdqfgCXOztRQgv1fdTC4s29dHJE1BeHUbvN.C4K', 'Kurniasari', '0000-00-00', 'admin'),
(23347, 'GRPL04', '$2y$10$MMIUoH6VaLfdmaIVN7RLVeqG9z2vetrTtxK8vtXOllACAUlVXDpUu', 'Hilma Gustami', '0000-00-00', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `jurnal`
--
ALTER TABLE `jurnal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `jurnal`
--
ALTER TABLE `jurnal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23348;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
