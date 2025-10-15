<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

include 'includes/db.php';
include 'includes/header.php';

$message = '';

// Handle Add/Edit/Delete operations
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action == 'add' || $action == 'edit') {
            $nama_sekolah = $conn->real_escape_string($_POST['nama_sekolah']);
            $jurusan = $conn->real_escape_string($_POST['jurusan']);
            $tahun_mulai = (int)$_POST['tahun_mulai'];
            $tahun_selesai = (int)$_POST['tahun_selesai'];

            if ($action == 'add') {
                $sql = "INSERT INTO pendidikan (nama_sekolah, jurusan, tahun_mulai, tahun_selesai) VALUES ('$nama_sekolah', '$jurusan', $tahun_mulai, $tahun_selesai)";
            } else { // edit
                $id = (int)$_POST['id'];
                $sql = "UPDATE pendidikan SET nama_sekolah='$nama_sekolah', jurusan='$jurusan', tahun_mulai=$tahun_mulai, tahun_selesai=$tahun_selesai WHERE id=$id";
            }

            if ($conn->query($sql) === TRUE) {
                $message .= "<p class='success-message'>Data pendidikan berhasil " . ($action == 'add' ? 'ditambahkan' : 'diperbarui') . "!</p>";
            } else {
                $message .= "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        } else if ($action == 'delete') {
            $id = (int)$_POST['id'];
            $sql = "DELETE FROM pendidikan WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                $message .= "<p class='success-message'>Data pendidikan berhasil dihapus!</p>";
            } else {
                $message .= "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        }
    }
}

// Fetch education entries for listing
$education_entries = [];
$result = $conn->query("SELECT * FROM pendidikan ORDER BY tahun_selesai DESC");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $education_entries[] = $row;
    }
}

// Fetch entry for editing if ID is provided in GET request
$edit_entry = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM pendidikan WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_entry = $result->fetch_assoc();
}

?>

<main class="container">
    <section class="section admin-section">
        <h2 class="section-title">Manajemen Pendidikan</h2>
        <div class="card">
            <?= $message ?>

            <h3><?= $edit_entry ? 'Edit Data Pendidikan' : 'Tambah Data Pendidikan Baru' ?></h3>
            <form action="admin_education.php" method="post">
                <input type="hidden" name="action" value="<?= $edit_entry ? 'edit' : 'add' ?>">
                <?php if ($edit_entry): ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($edit_entry['id']) ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama_sekolah">Nama Sekolah/Institusi:</label>
                    <input type="text" id="nama_sekolah" name="nama_sekolah" value="<?= htmlspecialchars($edit_entry['nama_sekolah'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="jurusan">Jurusan/Program Studi:</label>
                    <input type="text" id="jurusan" name="jurusan" value="<?= htmlspecialchars($edit_entry['jurusan'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="tahun_mulai">Tahun Mulai:</label>
                    <input type="number" id="tahun_mulai" name="tahun_mulai" value="<?= htmlspecialchars($edit_entry['tahun_mulai'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="tahun_selesai">Tahun Selesai (isi tahun sekarang jika masih berjalan):</label>
                    <input type="number" id="tahun_selesai" name="tahun_selesai" value="<?= htmlspecialchars($edit_entry['tahun_selesai'] ?? '') ?>" required>
                </div>
                <button type="submit" class="btn">Simpan Data Pendidikan</button>
                <?php if ($edit_entry): ?>
                    <a href="admin_education.php" class="btn secondary" style="margin-left: 10px;">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card" style="margin-top: 30px;">
            <h3>Daftar Pendidikan</h3>
            <?php if (empty($education_entries)): ?>
                <p>Belum ada data pendidikan.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Sekolah</th>
                            <th>Jurusan</th>
                            <th>Tahun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($education_entries as $entry): ?>
                            <tr>
                                <td><?= htmlspecialchars($entry['id']) ?></td>
                                <td><?= htmlspecialchars($entry['nama_sekolah']) ?></td>
                                <td><?= htmlspecialchars($entry['jurusan']) ?></td>
                                <td><?= htmlspecialchars($entry['tahun_mulai']) ?> - <?= htmlspecialchars($entry['tahun_selesai']) ?></td>
                                <td>
                                    <a href="admin_education.php?edit_id=<?= $entry['id'] ?>" class="btn">Edit</a>
                                    <form action="admin_education.php" method="post" style="display:inline-block; margin-left: 5px;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $entry['id'] ?>">
                                        <button type="submit" class="btn secondary" onclick="return confirm('Anda yakin ingin menghapus data pendidikan ini?');">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div style="margin-top: 20px;">
            <a href="admin_dashboard.php" class="btn secondary">Kembali ke Dashboard</a>
        </div>
    </section>
</main>

<?php
include 'includes/footer.php';
?>
