<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

include 'includes/db.php';
include 'includes/header.php';

$message = '';

// Fetch existing data
$result = $conn->query("SELECT * FROM tentang_saya LIMIT 1");
$about = $result->fetch_assoc();

// If no data exists, initialize with empty values
if (!$about) {
    $about = [
        'nama' => '',
        'deskripsi' => '',
        'foto_profil' => '',
        'sekolah' => '',
        'hobi' => '',
        'keahlian' => '',
    ];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $conn->real_escape_string($_POST['nama']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $sekolah = $conn->real_escape_string($_POST['sekolah']);
    $hobi = $conn->real_escape_string($_POST['hobi']);
    $keahlian = $conn->real_escape_string($_POST['keahlian']);
    $email_kontak = $conn->real_escape_string($_POST['email_kontak']);
    $telepon_kontak = $conn->real_escape_string($_POST['telepon_kontak']);
    $lokasi_kontak = $conn->real_escape_string($_POST['lokasi_kontak']);

    // Handle profile picture upload
    $foto_profil = $about['foto_profil']; // Keep existing if not updated
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        $target_dir = "assets/images/";
        $target_file = $target_dir . basename($_FILES['foto_profil']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $check = getimagesize($_FILES['foto_profil']['tmp_name']);
        if ($check !== false) {
            if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target_file)) {
                $foto_profil = $target_file; // Update with new file path
            } else {
                $message .= "<p class='error-message'>Maaf, ada kesalahan saat mengunggah file Anda.</p>";
            }
        } else {
            $message .= "<p class='error-message'>File bukan gambar.</p>";
        }
    }

    if ($about['nama'] == '') { // No existing record, so insert
        $sql = "INSERT INTO tentang_saya (nama, deskripsi, foto_profil, sekolah, hobi, keahlian, email_kontak, telepon_kontak, lokasi_kontak) VALUES ('$nama', '$deskripsi', '$foto_profil', '$sekolah', '$hobi', '$keahlian', '$email_kontak', '$telepon_kontak', '$lokasi_kontak')";
    } else { // Existing record, so update
        $sql = "UPDATE tentang_saya SET nama='$nama', deskripsi='$deskripsi', foto_profil='$foto_profil', sekolah='$sekolah', hobi='$hobi', keahlian='$keahlian', email_kontak='$email_kontak', telepon_kontak='$telepon_kontak', lokasi_kontak='$lokasi_kontak' LIMIT 1";
    }

    if ($conn->query($sql) === TRUE) {
        $message .= "<p class='success-message'>Data 'Tentang Saya' berhasil diperbarui!</p>";
        // Re-fetch data to show updated values immediately
        $result = $conn->query("SELECT * FROM tentang_saya LIMIT 1");
        $about = $result->fetch_assoc();
    } else {
        $message .= "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
    }
}
?>

<main class="container">
    <section class="section admin-section">
        <h2 class="section-title">Edit Tentang Saya</h2>
        <div class="card">
            <?= $message ?>
            <form action="admin_about.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama">Nama:</label>
                    <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($about['nama'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required><?= htmlspecialchars($about['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="foto_profil">Foto Profil:</label>
                    <?php if (!empty($about['foto_profil'])): ?>
                        <img src="<?= htmlspecialchars($about['foto_profil']) ?>" alt="Current Profile" style="max-width: 150px; height: auto; display: block; margin-bottom: 10px;">
                        <p>Current: <?= htmlspecialchars($about['foto_profil']) ?></p>
                    <?php endif; ?>
                    <input type="file" id="foto_profil" name="foto_profil" accept="image/*">
                </div>
                <div class="form-group">
                    <label for="sekolah">Sekolah:</label>
                    <input type="text" id="sekolah" name="sekolah" value="<?= htmlspecialchars($about['sekolah'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="hobi">Hobi:</label>
                    <input type="text" id="hobi" name="hobi" value="<?= htmlspecialchars($about['hobi'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="keahlian">Keahlian:</label>
                    <input type="text" id="keahlian" name="keahlian" value="<?= htmlspecialchars($about['keahlian'] ?? '') ?>">
                </div>
                <hr style="margin: 30px 0; border-color: #404552;">
                <h3>Informasi Kontak</h3>
                <div class="form-group">
                    <label for="email_kontak">Email Kontak:</label>
                    <input type="email" id="email_kontak" name="email_kontak" value="<?= htmlspecialchars($about['email_kontak'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="telepon_kontak">Telepon Kontak:</label>
                    <input type="text" id="telepon_kontak" name="telepon_kontak" value="<?= htmlspecialchars($about['telepon_kontak'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="lokasi_kontak">Lokasi Kontak:</label>
                    <input type="text" id="lokasi_kontak" name="lokasi_kontak" value="<?= htmlspecialchars($about['lokasi_kontak'] ?? '') ?>">
                </div>
                <button type="submit" class="btn">Simpan Perubahan</button>
            </form>
        </div>
        <div style="margin-top: 20px;">
            <a href="admin_dashboard.php" class="btn secondary">Kembali ke Dashboard</a>
        </div>
    </section>
</main>

<?php
include 'includes/footer.php';
?>
