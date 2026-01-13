CREATE TABLE tb_jalan (
    jalan_id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jalan VARCHAR(150) NOT NULL,
    kecamatan VARCHAR(100) NOT NULL,
    kelurahan VARCHAR(100) NOT NULL,
    panjang_jalan DECIMAL(6,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tb_laporan_kerusakan (
    laporan_id INT AUTO_INCREMENT PRIMARY KEY,
    jalan_id INT NOT NULL,
    tanggal_laporan DATE NOT NULL,
    jenis_kerusakan VARCHAR(100) NOT NULL,
    tingkat_kerusakan ENUM('ringan', 'sedang', 'berat') NOT NULL,
    keterangan TEXT,
    status_laporan ENUM('dilaporkan', 'diproses', 'selesai') DEFAULT 'dilaporkan',
    FOREIGN KEY (jalan_id) REFERENCES tb_jalan(jalan_id)
        ON DELETE CASCADE
);

CREATE TABLE tb_perbaikan_jalan (
    perbaikan_id INT AUTO_INCREMENT PRIMARY KEY,
    laporan_id INT NOT NULL,
    tanggal_perbaikan DATE,
    metode_perbaikan VARCHAR(150),
    biaya_perbaikan DECIMAL(12,2),
    keterangan TEXT,
    status_perbaikan ENUM('belum', 'proses', 'selesai') DEFAULT 'belum',
    FOREIGN KEY (laporan_id) REFERENCES tb_laporan_kerusakan(laporan_id)
        ON DELETE CASCADE
);
