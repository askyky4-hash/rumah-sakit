-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 03:10 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rumah_sakit`
--

-- --------------------------------------------------------

--
-- Table structure for table `asuransi`
--

CREATE TABLE `asuransi` (
  `id_asuransi` varchar(30) NOT NULL,
  `nama_asuransi` varchar(25) DEFAULT NULL,
  `tipe` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asuransi`
--

INSERT INTO `asuransi` (`id_asuransi`, `nama_asuransi`, `tipe`) VALUES
('A001', 'BPJS Kesehatan', 'Pemerintah'),
('A002', 'Allianz', 'Swasta'),
('A003', 'Prudential', 'Swasta'),
('A004', 'AIA', 'Swasta'),
('A005', 'Mandiri InHealth', 'Swasta'),
('A006', 'Sinarmas', 'Swasta'),
('A007', 'AXA', 'Swasta'),
('A008', 'Lippo Insurance', 'Swasta'),
('A009', 'Chubb', 'Swasta'),
('A010', 'AdMedika', 'Swasta'),
('A011', 'Manulife', 'Swasta'),
('A012', 'Tokio Marine', 'Swasta'),
('A013', 'BNI Life', 'Swasta'),
('A014', 'BCA Life', 'Swasta'),
('A015', 'BRIngin Life', 'Swasta');

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` varchar(30) NOT NULL,
  `nama_dokter` varchar(25) DEFAULT NULL,
  `spesialis` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama_dokter`, `spesialis`) VALUES
('D001', 'dr. Bima Prasetyo', 'Umum'),
('D002', 'dr. Santi Kusuma', 'Anak'),
('D003', 'dr. Rendi Firmansyah', 'Bedah'),
('D004', 'dr. Citra Wulandari', 'Gigi'),
('D005', 'dr. Rudi Hartono', 'Kulit'),
('D006', 'dr. Amelia Pratiwi', 'THT'),
('D007', 'dr. Yudi Prakoso', 'Saraf'),
('D008', 'dr. Vina Lestari', 'Kandungan'),
('D009', 'dr. Doni Maulana', 'Jantung'),
('D010', 'dr. Rahmawati', 'Mata'),
('D011', 'dr. Andika Saputra', 'Paru'),
('D012', 'dr. Mega Sihombing', 'Orthopedi'),
('D013', 'dr. Yusuf Hamzah', 'Psikiater'),
('D014', 'dr. Lilis Suryani', 'Gizi'),
('D015', 'dr. Kresna Aditya', 'Radiologi');

-- --------------------------------------------------------

--
-- Table structure for table `obat`
--

CREATE TABLE `obat` (
  `id_obat` varchar(30) NOT NULL,
  `nama_obat` varchar(25) DEFAULT NULL,
  `jenis` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `obat`
--

INSERT INTO `obat` (`id_obat`, `nama_obat`, `jenis`) VALUES
('O001', 'Paracetamol', 'Tablet'),
('O002', 'Amoxicillin', 'Kapsul'),
('O003', 'Ibuprofen', 'Tablet'),
('O004', 'Antasida', 'Sirup'),
('O005', 'Betadine', 'Cair'),
('O006', 'CTM', 'Tablet'),
('O007', 'Vitamin C', 'Tablet'),
('O008', 'Cefadroxil', 'Kapsul'),
('O009', 'Omeprazole', 'Kapsul'),
('O010', 'ORS', 'Serbuk'),
('O011', 'Salep Gentamicin', 'Salep'),
('O012', 'Zinc', 'Tablet'),
('O013', 'Sanmol Sirup', 'Sirup'),
('O014', 'Bodrex', 'Tablet'),
('O015', 'Dexamethasone', 'Tablet');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` varchar(30) NOT NULL,
  `nama_pasien` varchar(25) DEFAULT NULL,
  `umur` varchar(10) DEFAULT NULL,
  `jenis_kelamin` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `nama_pasien`, `umur`, `jenis_kelamin`) VALUES
('P001', 'Andi Saputra', '34', 'L'),
('P002', 'Siti Nurjanah', '29', 'P'),
('P003', 'Rafi Setiawan', '42', 'L'),
('P004', 'Nabila Auliya', '37', 'P'),
('P005', 'Yoga Pratama', '25', 'L'),
('P006', 'Dewi Lestari', '31', 'P'),
('P007', 'Indra Purnama', '45', 'L'),
('P008', 'Maya Sari', '22', 'P'),
('P009', 'Fajar Nugraha', '39', 'L'),
('P010', 'Rina Wijaya', '28', 'P'),
('P011', 'Galih Santoso', '33', 'L'),
('P012', 'Dinda Putri', '27', 'P'),
('P013', 'Ahmad Fauzi', '52', 'L'),
('P014', 'Tiara Kusuma', '24', 'P'),
('P015', 'Putra Halim', '41', 'L');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id_petugas` varchar(20) NOT NULL,
  `nama_petugas` varchar(25) DEFAULT NULL,
  `jabatan` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id_petugas`, `nama_petugas`, `jabatan`) VALUES
('PT001', 'Budi Santoso', 'Administrasi'),
('PT002', 'Lina Kartika', 'Kasir'),
('PT003', 'Fajar Hendra', 'Perawat'),
('PT004', 'Rina Amelia', 'Farmasi'),
('PT005', 'Yoga Andika', 'Radiologi'),
('PT006', 'Rudi Susanto', 'Laboratorium'),
('PT007', 'Ayu Sari', 'Perawat'),
('PT008', 'Iwan Firdaus', 'Security'),
('PT009', 'Leli Marlina', 'Administrasi'),
('PT010', 'Doni Wibowo', 'IT Support'),
('PT011', 'Lusi Permata', 'Gizi'),
('PT012', 'Rani Meisari', 'Kebersihan'),
('PT013', 'Andre Putra', 'Perawat'),
('PT014', 'Dian Lestari', 'Farmasi'),
('PT015', 'Felix Hartanto', 'Keuangan');

-- --------------------------------------------------------

--
-- Table structure for table `poli`
--

CREATE TABLE `poli` (
  `id_poli` varchar(30) NOT NULL,
  `nama_poli` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `poli`
--

INSERT INTO `poli` (`id_poli`, `nama_poli`) VALUES
('PL01', 'Poli Umum'),
('PL02', 'Poli Anak'),
('PL03', 'Poli Gigi'),
('PL04', 'Poli Bedah'),
('PL05', 'Poli Kulit'),
('PL06', 'Poli THT'),
('PL07', 'Poli Saraf'),
('PL08', 'Poli Kandungan'),
('PL09', 'Poli Mata'),
('PL10', 'Poli Jantung'),
('PL11', 'Poli Paru'),
('PL12', 'Poli Psikiatri'),
('PL13', 'Poli Gizi'),
('PL14', 'Poli Radiologi'),
('PL15', 'Poli Ortopedi');

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE `ruangan` (
  `id_ruang` varchar(30) NOT NULL,
  `nama_ruangan` varchar(25) DEFAULT NULL,
  `tipe` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id_ruang`, `nama_ruangan`, `tipe`) VALUES
('R001', 'Mawar', 'Kelas 1'),
('R002', 'Melati', 'Kelas 2'),
('R003', 'Anggrek', 'VIP'),
('R004', 'ICU', 'Intensif'),
('R005', 'UGD', 'Darurat'),
('R006', 'Flamboyan', 'Kelas 3'),
('R007', 'Tulip', 'Kelas 1'),
('R008', 'Lily', 'VIP'),
('R009', 'Dahlia', 'Kelas 2'),
('R010', 'Seruni', 'Kelas 1'),
('R011', 'Melur', 'Kelas 3'),
('R012', 'Nusa Indah', 'VIP'),
('R013', 'ICU2', 'Intensif'),
('R014', 'Perawatan Bayi', 'Khusus'),
('R015', 'Ruang Isolasi', 'Intensif');

-- --------------------------------------------------------

--
-- Table structure for table `tindakan`
--

CREATE TABLE `tindakan` (
  `id_tindakan` varchar(30) NOT NULL,
  `nama_tindakan` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tindakan`
--

INSERT INTO `tindakan` (`id_tindakan`, `nama_tindakan`) VALUES
('T001', 'Pemeriksaan Umum'),
('T002', 'Nebulizer'),
('T003', 'Pembersihan Gigi'),
('T004', 'Operasi Ringan'),
('T005', 'Rawat Luka'),
('T006', 'USG'),
('T007', 'Rontgen'),
('T008', 'EKG'),
('T009', 'Perawatan Anak'),
('T010', 'Suntik Vitamin'),
('T011', 'Cek Darah'),
('T012', 'Scrubbing Luka'),
('T013', 'Cabut Gigi'),
('T014', 'Jahit Luka'),
('T015', 'Rehabilitasi Fisik');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_pembayaran`
--

CREATE TABLE `transaksi_pembayaran` (
  `id_bayar` varchar(20) NOT NULL,
  `id_pasien` varchar(25) DEFAULT NULL,
  `total` varchar(20) DEFAULT NULL,
  `metode` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_pembayaran`
--

INSERT INTO `transaksi_pembayaran` (`id_bayar`, `id_pasien`, `total`, `metode`) VALUES
('BY001', 'P001', '85000', 'Cash'),
('BY002', 'P005', '920000', 'Transfer'),
('BY003', 'P007', '180000', 'BPJS'),
('BY004', 'P003', '150000', 'Cash'),
('BY005', 'P010', '320000', 'Transfer'),
('BY006', 'P015', '90000', 'Cash'),
('BY007', 'P012', '250000', 'BPJS'),
('BY008', 'P008', '130000', 'Cash'),
('BY009', 'P011', '200000', 'Transfer'),
('BY010', 'P004', '700000', 'Cash'),
('BY011', 'P002', '110000', 'Cash'),
('BY012', 'P006', '450000', 'Transfer'),
('BY013', 'P009', '175000', 'Cash'),
('BY014', 'P013', '260000', 'BPJS'),
('BY015', 'P014', '98000', 'Cash'),
('BY016', 'P016', '320000', 'Transfer'),
('BY017', 'P017', '145000', 'Cash'),
('BY018', 'P018', '220000', 'BPJS'),
('BY019', 'P019', '185000', 'Transfer'),
('BY020', 'P020', '295000', 'Cash'),
('BY021', 'P021', '165000', 'Cash'),
('BY022', 'P022', '740000', 'Transfer'),
('BY023', 'P023', '90000', 'BPJS'),
('BY024', 'P024', '260000', 'Cash'),
('BY025', 'P025', '520000', 'Transfer'),
('BY026', 'P026', '110000', 'Cash'),
('BY027', 'P027', '125000', 'BPJS'),
('BY028', 'P028', '350000', 'Transfer'),
('BY029', 'P029', '150000', 'Cash'),
('BY030', 'P030', '480000', 'Cash'),
('BY031', 'P031', '215000', 'Transfer'),
('BY032', 'P032', '135000', 'Cash'),
('BY033', 'P033', '95000', 'BPJS'),
('BY034', 'P034', '160000', 'Transfer'),
('BY035', 'P035', '720000', 'Cash'),
('BY036', 'P036', '260000', 'BPJS'),
('BY037', 'P037', '185000', 'Cash'),
('BY038', 'P038', '910000', 'Transfer'),
('BY039', 'P039', '130000', 'Cash'),
('BY040', 'P040', '245000', 'BPJS'),
('BY041', 'P041', '78000', 'Cash'),
('BY042', 'P042', '315000', 'Transfer'),
('BY043', 'P043', '199000', 'Cash'),
('BY044', 'P044', '255000', 'BPJS'),
('BY045', 'P045', '68000', 'Cash'),
('BY046', 'P046', '410000', 'Transfer'),
('BY047', 'P047', '330000', 'Cash'),
('BY048', 'P048', '150000', 'Transfer'),
('BY049', 'P049', '260000', 'BPJS'),
('BY050', 'P050', '82000', 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_pendaftaran`
--

CREATE TABLE `transaksi_pendaftaran` (
  `id_daftar` varchar(20) NOT NULL,
  `id_pasien` varchar(25) DEFAULT NULL,
  `id_poli` varchar(20) DEFAULT NULL,
  `tanggal` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_pendaftaran`
--

INSERT INTO `transaksi_pendaftaran` (`id_daftar`, `id_pasien`, `id_poli`, `tanggal`) VALUES
('DF001', 'P001', 'PL01', '2025-01-01'),
('DF002', 'P005', 'PL04', '2025-01-02'),
('DF003', 'P007', 'PL02', '2025-01-02'),
('DF004', 'P003', 'PL03', '2025-01-03'),
('DF005', 'P010', 'PL10', '2025-01-04'),
('DF006', 'P015', 'PL05', '2025-01-04'),
('DF007', 'P009', 'PL01', '2025-01-05'),
('DF008', 'P006', 'PL06', '2025-01-05'),
('DF009', 'P008', 'PL09', '2025-01-05'),
('DF010', 'P012', 'PL11', '2025-01-06'),
('DF011', 'P002', 'PL02', '2025-01-06'),
('DF012', 'P004', 'PL07', '2025-01-07'),
('DF013', 'P011', 'PL08', '2025-01-07'),
('DF014', 'P013', 'PL03', '2025-01-08'),
('DF015', 'P014', 'PL12', '2025-01-08'),
('DF016', 'P016', 'PL05', '2025-01-09'),
('DF017', 'P017', 'PL10', '2025-01-09'),
('DF018', 'P018', 'PL06', '2025-01-10'),
('DF019', 'P019', 'PL09', '2025-01-10'),
('DF020', 'P020', 'PL14', '2025-01-10'),
('DF021', 'P021', 'PL01', '2025-01-11'),
('DF022', 'P022', 'PL02', '2025-01-11'),
('DF023', 'P023', 'PL15', '2025-01-12'),
('DF024', 'P024', 'PL04', '2025-01-12'),
('DF025', 'P025', 'PL06', '2025-01-12'),
('DF026', 'P026', 'PL08', '2025-01-13'),
('DF027', 'P027', 'PL07', '2025-01-13'),
('DF028', 'P028', 'PL13', '2025-01-14'),
('DF029', 'P029', 'PL03', '2025-01-14'),
('DF030', 'P030', 'PL02', '2025-01-14'),
('DF031', 'P031', 'PL11', '2025-01-15'),
('DF032', 'P032', 'PL05', '2025-01-15'),
('DF033', 'P033', 'PL10', '2025-01-15'),
('DF034', 'P034', 'PL14', '2025-01-16'),
('DF035', 'P035', 'PL09', '2025-01-16'),
('DF036', 'P036', 'PL01', '2025-01-17'),
('DF037', 'P037', 'PL07', '2025-01-17'),
('DF038', 'P038', 'PL12', '2025-01-17'),
('DF039', 'P039', 'PL15', '2025-01-18'),
('DF040', 'P040', 'PL04', '2025-01-18'),
('DF041', 'P041', 'PL05', '2025-01-19'),
('DF042', 'P042', 'PL03', '2025-01-19'),
('DF043', 'P043', 'PL06', '2025-01-19'),
('DF044', 'P044', 'PL08', '2025-01-20'),
('DF045', 'P045', 'PL09', '2025-01-20'),
('DF046', 'P046', 'PL02', '2025-01-21'),
('DF047', 'P047', 'PL13', '2025-01-21'),
('DF048', 'P048', 'PL10', '2025-01-21'),
('DF049', 'P049', 'PL11', '2025-01-22'),
('DF050', 'P050', 'PL01', '2025-01-22');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_periksa`
--

CREATE TABLE `transaksi_periksa` (
  `id_periksa` varchar(20) NOT NULL,
  `id_daftar` varchar(25) DEFAULT NULL,
  `id_dokter` varchar(20) DEFAULT NULL,
  `id_tindakan` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_periksa`
--

INSERT INTO `transaksi_periksa` (`id_periksa`, `id_daftar`, `id_dokter`, `id_tindakan`) VALUES
('PK001', 'DF001', 'D001', 'T001'),
('PK002', 'DF002', 'D003', 'T004'),
('PK003', 'DF003', 'D002', 'T009'),
('PK004', 'DF004', 'D004', 'T003'),
('PK005', 'DF005', 'D009', 'T008'),
('PK006', 'DF006', 'D005', 'T002'),
('PK007', 'DF007', 'D001', 'T001'),
('PK008', 'DF008', 'D006', 'T006'),
('PK009', 'DF009', 'D010', 'T011'),
('PK010', 'DF010', 'D011', 'T012'),
('PK011', 'DF011', 'D002', 'T005'),
('PK012', 'DF012', 'D007', 'T014'),
('PK013', 'DF013', 'D008', 'T003'),
('PK014', 'DF014', 'D004', 'T010'),
('PK015', 'DF015', 'D006', 'T002'),
('PK016', 'DF016', 'D012', 'T015'),
('PK017', 'DF017', 'D003', 'T004'),
('PK018', 'DF018', 'D009', 'T006'),
('PK019', 'DF019', 'D010', 'T001'),
('PK020', 'DF020', 'D013', 'T008'),
('PK021', 'DF021', 'D011', 'T007'),
('PK022', 'DF022', 'D004', 'T009'),
('PK023', 'DF023', 'D005', 'T002'),
('PK024', 'DF024', 'D007', 'T014'),
('PK025', 'DF025', 'D010', 'T013'),
('PK026', 'DF026', 'D014', 'T012'),
('PK027', 'DF027', 'D008', 'T005'),
('PK028', 'DF028', 'D012', 'T003'),
('PK029', 'DF029', 'D006', 'T001'),
('PK030', 'DF030', 'D001', 'T002'),
('PK031', 'DF031', 'D009', 'T015'),
('PK032', 'DF032', 'D013', 'T007'),
('PK033', 'DF033', 'D011', 'T010'),
('PK034', 'DF034', 'D015', 'T006'),
('PK035', 'DF035', 'D002', 'T004'),
('PK036', 'DF036', 'D003', 'T014'),
('PK037', 'DF037', 'D005', 'T009'),
('PK038', 'DF038', 'D007', 'T011'),
('PK039', 'DF039', 'D014', 'T008'),
('PK040', 'DF040', 'D006', 'T012'),
('PK041', 'DF041', 'D010', 'T003'),
('PK042', 'DF042', 'D004', 'T001'),
('PK043', 'DF043', 'D008', 'T013'),
('PK044', 'DF044', 'D012', 'T010'),
('PK045', 'DF045', 'D015', 'T015'),
('PK046', 'DF046', 'D002', 'T002'),
('PK047', 'DF047', 'D009', 'T005'),
('PK048', 'DF048', 'D011', 'T014'),
('PK049', 'DF049', 'D013', 'T009'),
('PK050', 'DF050', 'D001', 'T007');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_rawat_inap`
--

CREATE TABLE `transaksi_rawat_inap` (
  `id_rawat` varchar(20) NOT NULL,
  `id_pasien` varchar(25) DEFAULT NULL,
  `id_ruang` varchar(20) DEFAULT NULL,
  `lama_hari` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_rawat_inap`
--

INSERT INTO `transaksi_rawat_inap` (`id_rawat`, `id_pasien`, `id_ruang`, `lama_hari`) VALUES
('RI001', 'P003', 'R003', '3'),
('RI002', 'P007', 'R004', '5'),
('RI003', 'P014', 'R001', '2'),
('RI004', 'P009', 'R002', '4'),
('RI005', 'P012', 'R006', '1'),
('RI006', 'P010', 'R012', '2'),
('RI007', 'P002', 'R013', '3'),
('RI008', 'P015', 'R011', '2'),
('RI009', 'P008', 'R009', '3'),
('RI010', 'P004', 'R015', '5'),
('RI011', 'P001', 'R001', '2'),
('RI012', 'P005', 'R003', '4'),
('RI013', 'P006', 'R007', '3'),
('RI014', 'P011', 'R008', '1'),
('RI015', 'P013', 'R014', '6'),
('RI016', 'P002', 'R010', '2'),
('RI017', 'P010', 'R005', '3'),
('RI018', 'P007', 'R012', '4'),
('RI019', 'P009', 'R006', '2'),
('RI020', 'P015', 'R004', '3'),
('RI021', 'P003', 'R002', '5'),
('RI022', 'P014', 'R009', '2'),
('RI023', 'P008', 'R013', '4'),
('RI024', 'P011', 'R003', '1'),
('RI025', 'P006', 'R001', '3'),
('RI026', 'P005', 'R007', '2'),
('RI027', 'P012', 'R014', '4'),
('RI028', 'P002', 'R010', '3'),
('RI029', 'P004', 'R011', '2'),
('RI030', 'P013', 'R005', '6'),
('RI031', 'P010', 'R003', '3'),
('RI032', 'P001', 'R009', '5'),
('RI033', 'P007', 'R002', '2'),
('RI034', 'P009', 'R015', '4'),
('RI035', 'P014', 'R012', '3'),
('RI036', 'P015', 'R006', '1'),
('RI037', 'P003', 'R004', '6'),
('RI038', 'P011', 'R008', '2'),
('RI039', 'P006', 'R001', '4'),
('RI040', 'P008', 'R007', '3'),
('RI041', 'P005', 'R013', '2'),
('RI042', 'P012', 'R010', '5'),
('RI043', 'P002', 'R014', '4'),
('RI044', 'P004', 'R003', '2'),
('RI045', 'P009', 'R011', '6'),
('RI046', 'P010', 'R005', '3'),
('RI047', 'P015', 'R002', '4'),
('RI048', 'P007', 'R015', '2'),
('RI049', 'P013', 'R006', '3'),
('RI050', 'P001', 'R004', '1');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_resep`
--

CREATE TABLE `transaksi_resep` (
  `id_resep` varchar(20) NOT NULL,
  `id_periksa` varchar(25) DEFAULT NULL,
  `id_obat` varchar(20) DEFAULT NULL,
  `jumlah` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_resep`
--

INSERT INTO `transaksi_resep` (`id_resep`, `id_periksa`, `id_obat`, `jumlah`) VALUES
('RS001', 'PK001', 'O001', '10'),
('RS002', 'PK002', 'O003', '20'),
('RS003', 'PK003', 'O002', '10'),
('RS004', 'PK004', 'O011', '1'),
('RS005', 'PK005', 'O009', '14'),
('RS006', 'PK006', 'O005', '2'),
('RS007', 'PK007', 'O001', '10'),
('RS008', 'PK008', 'O013', '1'),
('RS009', 'PK009', 'O007', '10'),
('RS010', 'PK010', 'O004', '2'),
('RS011', 'PK011', 'O002', '5'),
('RS012', 'PK012', 'O014', '3'),
('RS013', 'PK013', 'O006', '10'),
('RS014', 'PK014', 'O010', '2'),
('RS015', 'PK015', 'O015', '7'),
('RS016', 'PK016', 'O003', '12'),
('RS017', 'PK017', 'O012', '4'),
('RS018', 'PK018', 'O001', '8'),
('RS019', 'PK019', 'O004', '6'),
('RS020', 'PK020', 'O009', '3'),
('RS021', 'PK021', 'O002', '10'),
('RS022', 'PK022', 'O005', '2'),
('RS023', 'PK023', 'O011', '1'),
('RS024', 'PK024', 'O008', '15'),
('RS025', 'PK025', 'O007', '7'),
('RS026', 'PK026', 'O003', '9'),
('RS027', 'PK027', 'O014', '3'),
('RS028', 'PK028', 'O015', '6'),
('RS029', 'PK029', 'O001', '10'),
('RS030', 'PK030', 'O010', '5'),
('RS031', 'PK031', 'O006', '2'),
('RS032', 'PK032', 'O009', '12'),
('RS033', 'PK033', 'O013', '1'),
('RS034', 'PK034', 'O012', '4'),
('RS035', 'PK035', 'O002', '8'),
('RS036', 'PK036', 'O004', '2'),
('RS037', 'PK037', 'O003', '10'),
('RS038', 'PK038', 'O007', '5'),
('RS039', 'PK039', 'O015', '4'),
('RS040', 'PK040', 'O010', '6'),
('RS041', 'PK041', 'O005', '3'),
('RS042', 'PK042', 'O001', '10'),
('RS043', 'PK043', 'O011', '1'),
('RS044', 'PK044', 'O014', '2'),
('RS045', 'PK045', 'O013', '1'),
('RS046', 'PK046', 'O002', '7'),
('RS047', 'PK047', 'O008', '12'),
('RS048', 'PK048', 'O009', '9'),
('RS049', 'PK049', 'O006', '4'),
('RS050', 'PK050', 'O003', '11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `asuransi`
--
ALTER TABLE `asuransi`
  ADD PRIMARY KEY (`id_asuransi`);

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indexes for table `obat`
--
ALTER TABLE `obat`
  ADD PRIMARY KEY (`id_obat`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- Indexes for table `poli`
--
ALTER TABLE `poli`
  ADD PRIMARY KEY (`id_poli`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id_ruang`);

--
-- Indexes for table `tindakan`
--
ALTER TABLE `tindakan`
  ADD PRIMARY KEY (`id_tindakan`);

--
-- Indexes for table `transaksi_pembayaran`
--
ALTER TABLE `transaksi_pembayaran`
  ADD PRIMARY KEY (`id_bayar`);

--
-- Indexes for table `transaksi_pendaftaran`
--
ALTER TABLE `transaksi_pendaftaran`
  ADD PRIMARY KEY (`id_daftar`);

--
-- Indexes for table `transaksi_periksa`
--
ALTER TABLE `transaksi_periksa`
  ADD PRIMARY KEY (`id_periksa`);

--
-- Indexes for table `transaksi_rawat_inap`
--
ALTER TABLE `transaksi_rawat_inap`
  ADD PRIMARY KEY (`id_rawat`);

--
-- Indexes for table `transaksi_resep`
--
ALTER TABLE `transaksi_resep`
  ADD PRIMARY KEY (`id_resep`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
