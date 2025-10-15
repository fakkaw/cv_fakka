<?php
include 'includes/db.php';

$sql_tentang_saya = "
CREATE TABLE IF NOT EXISTS tentang_saya (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    foto_profil VARCHAR(255),
    sekolah VARCHAR(255),
    hobi VARCHAR(255),
    keahlian TEXT,
    email_kontak VARCHAR(255),
    telepon_kontak VARCHAR(50),
    lokasi_kontak VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);";

if ($conn->query($sql_tentang_saya) === TRUE) {
    echo "Tabel 'tentang_saya' berhasil dibuat atau sudah ada.<br>";

    // Insert a default row if the table is empty
    $check_empty = $conn->query("SELECT COUNT(*) as count FROM tentang_saya");
    $row = $check_empty->fetch_assoc();
    if ($row['count'] == 0) {
        $insert_default = "INSERT INTO tentang_saya (nama, deskripsi, sekolah, hobi, keahlian) VALUES (
            'Ghani Fakka Rindra',
            'Seorang pengembang web yang bersemangat dengan fokus pada pembuatan pengalaman digital yang menarik dan fungsional.',
            'Universitas XYZ',
            'Coding, Membaca, Fotografi',
            'HTML,CSS,JavaScript,PHP,MySQL,Figma'
        )";
        if ($conn->query($insert_default) === TRUE) {
            echo "Data default berhasil dimasukkan ke tabel 'tentang_saya'.<br>";
        } else {
            echo "Error memasukkan data default: " . $conn->error . "<br>";
        }
    }

} else {
    echo "Error membuat tabel 'tentang_saya': " . $conn->error . "<br>";
}

// Also ensure the pesan_kontak table exists for the contact form
$sql_pesan_kontak = "
CREATE TABLE IF NOT EXISTS pesan_kontak (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subjek VARCHAR(255),
    pesan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

if ($conn->query($sql_pesan_kontak) === TRUE) {
    echo "Tabel 'pesan_kontak' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel 'pesan_kontak': " . $conn->error . "<br>";
}

// Ensure the artikel table exists
$sql_artikel = "
CREATE TABLE IF NOT EXISTS artikel (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    judul TEXT NOT NULL,
    konten TEXT NOT NULL,
    tanggal DATETIME NOT NULL,
    thumbnail VARCHAR(255)
);";

if ($conn->query($sql_artikel) === TRUE) {
    echo "Tabel 'artikel' berhasil dibuat atau sudah ada.<br>
} else {
    echo "Error membuat tabel 'artikel': " . $conn->error . "<br>";
}

// Ensure the projek table exists
$sql_projek = "
CREATE TABLE IF NOT EXISTS projek (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_projek VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    link VARCHAR(255),
    thumbnail VARCHAR(255)
);";

if ($conn->query($sql_projek) === TRUE) {
    echo "Tabel 'projek' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel 'projek': " . $conn->error . "<br>";
}

// Ensure the pendidikan table exists
$sql_pendidikan = "
CREATE TABLE IF NOT EXISTS pendidikan (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_sekolah VARCHAR(255) NOT NULL,
    jurusan VARCHAR(255),
    tahun_mulai INT(4) NOT NULL,
    tahun_selesai INT(4) NOT NULL
);";

if ($conn->query($sql_pendidikan) === TRUE) {
    echo "Tabel 'pendidikan' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel 'pendidikan': " . $conn->error . "<br>";
}


$conn->close();
?>