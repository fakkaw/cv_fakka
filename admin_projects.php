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
            $nama_projek = $conn->real_escape_string($_POST['nama_projek']);
            $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
            $link = $conn->real_escape_string($_POST['link']);
            $thumbnail = '';

            // Handle thumbnail upload
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
                $target_dir = "assets/images/";
                $target_file = $target_dir . basename($_FILES['thumbnail']['name']);
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                $check = getimagesize($_FILES['thumbnail']['tmp_name']);
                if ($check !== false) {
                    if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target_file)) {
                        $thumbnail = $target_file;
                    } else {
                        $message .= "<p class='error-message'>Maaf, ada kesalahan saat mengunggah thumbnail Anda.</p>";
                    }
                } else {
                    $message .= "<p class='error-message'>File thumbnail bukan gambar.</p>";
                }
            } else if ($action == 'edit' && isset($_POST['current_thumbnail'])) {
                $thumbnail = $conn->real_escape_string($_POST['current_thumbnail']); // Keep existing if no new upload
            }

            if ($action == 'add') {
                $sql = "INSERT INTO projek (nama_projek, deskripsi, link, thumbnail) VALUES ('$nama_projek', '$deskripsi', '$link', '$thumbnail')";
            } else { // edit
                $id = (int)$_POST['id'];
                $sql = "UPDATE projek SET nama_projek='$nama_projek', deskripsi='$deskripsi', link='$link', thumbnail='$thumbnail' WHERE id=$id";
            }

            if ($conn->query($sql) === TRUE) {
                $message .= "<p class='success-message'>Projek berhasil " . ($action == 'add' ? 'ditambahkan' : 'diperbarui') . "!</p>";
            } else {
                $message .= "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        } else if ($action == 'delete') {
            $id = (int)$_POST['id'];
            $sql = "DELETE FROM projek WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                $message .= "<p class='success-message'>Projek berhasil dihapus!</p>";
            } else {
                $message .= "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        }
    }
}

// Fetch projects for listing
$projects = [];
$result = $conn->query("SELECT * FROM projek ORDER BY id DESC");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $projects[] = $row;
    }
}

// Fetch project for editing if ID is provided in GET request
$edit_project = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM projek WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_project = $result->fetch_assoc();
}

?>

<main class="container">
    <section class="section admin-section">
        <h2 class="section-title">Manajemen Projek</h2>
        <div class="card">
            <?= $message ?>

            <h3><?= $edit_project ? 'Edit Projek' : 'Tambah Projek Baru' ?></h3>
            <form action="admin_projects.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?= $edit_project ? 'edit' : 'add' ?>">
                <?php if ($edit_project): ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($edit_project['id']) ?>">
                    <input type="hidden" name="current_thumbnail" value="<?= htmlspecialchars($edit_project['thumbnail']) ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama_projek">Nama Projek:</label>
                    <input type="text" id="nama_projek" name="nama_projek" value="<?= htmlspecialchars($edit_project['nama_projek'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required><?= htmlspecialchars($edit_project['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="link">Link Projek (URL):</label>
                    <input type="url" id="link" name="link" value="<?= htmlspecialchars($edit_project['link'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="thumbnail">Thumbnail:</label>
                    <?php if ($edit_project && !empty($edit_project['thumbnail'])): ?>
                        <img src="<?= htmlspecialchars($edit_project['thumbnail']) ?>" alt="Current Thumbnail" style="max-width: 150px; height: auto; display: block; margin-bottom: 10px;">
                        <p>Current: <?= htmlspecialchars($edit_project['thumbnail']) ?></p>
                    <?php endif; ?>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
                </div>
                <button type="submit" class="btn">Simpan Projek</button>
                <?php if ($edit_project): ?>
                    <a href="admin_projects.php" class="btn secondary" style="margin-left: 10px;">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card" style="margin-top: 30px;">
            <h3>Daftar Projek</h3>
            <?php if (empty($projects)): ?>
                <p>Belum ada projek.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Projek</th>
                            <th>Link</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $project): ?>
                            <tr>
                                <td><?= htmlspecialchars($project['id']) ?></td>
                                <td><?= htmlspecialchars($project['nama_projek']) ?></td>
                                <td><a href="<?= htmlspecialchars($project['link']) ?>" target="_blank">Link</a></td>
                                <td>
                                    <a href="admin_projects.php?edit_id=<?= $project['id'] ?>" class="btn">Edit</a>
                                    <form action="admin_projects.php" method="post" style="display:inline-block; margin-left: 5px;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $project['id'] ?>">
                                        <button type="submit" class="btn secondary" onclick="return confirm('Anda yakin ingin menghapus projek ini?');">Hapus</button>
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
