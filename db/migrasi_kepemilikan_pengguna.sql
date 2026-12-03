-- Data kendaraan lama dibiarkan tanpa pemilik karena akun pembuatnya tidak diketahui.
-- Data tanpa pemilik tidak akan ditampilkan kepada akun mana pun.
ALTER TABLE `kendaraan`
  ADD COLUMN `id_pengguna` int DEFAULT NULL AFTER `id_kendaraan`,
  DROP INDEX `no_polisi`,
  ADD KEY `idx_kendaraan_id_pengguna` (`id_pengguna`),
  ADD UNIQUE KEY `uq_kendaraan_pengguna_polisi` (`id_pengguna`, `no_polisi`),
  ADD CONSTRAINT `fk_kendaraan_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);
