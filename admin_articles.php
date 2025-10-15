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
            $judul = $conn->real_escape_string($_POST['judul']);
            $konten = $conn->real_escape_string($_POST['konten']);
            $tanggal = date('Y-m-d H:i:s'); // Current timestamp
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
                $sql = "INSERT INTO artikel (judul, konten, tanggal, thumbnail) VALUES ('$judul', '$konten', '$tanggal', '$thumbnail')";
            } else { // edit
                $id = (int)$_POST['id'];
                $sql = "UPDATE artikel SET judul='$judul', konten='$konten', tanggal='$tanggal', thumbnail='$thumbnail' WHERE id=$id";
            }

            if ($conn->query($sql) === TRUE) {
                $message .= "<p class='success-message'>Artikel berhasil " . ($action == 'add' ? 'ditambahkan' : 'diperbarui') . "!</p>";
            } else {
                $message .= "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        } else if ($action == 'delete') {
            $id = (int)$_POST['id'];
            $sql = "DELETE FROM artikel WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                $message .= "<p class='success-message'>Artikel berhasil dihapus!</p>";
            } else {
                $message .= "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
            }
        }
    }
}

// Fetch articles for listing
$articles = [];
$result = $conn->query("SELECT * FROM artikel ORDER BY tanggal DESC");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
}

// Fetch article for editing if ID is provided in GET request
$edit_article = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM artikel WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_article = $result->fetch_assoc();
}

?>

<main class="container">
    <section class="section admin-section">
        <h2 class="section-title">Manajemen Artikel</h2>
        <div class="card">
            <?= $message ?>

            <h3><?= $edit_article ? 'Edit Artikel' : 'Tambah Artikel Baru' ?></h3>
            <form action="admin_articles.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?= $edit_article ? 'edit' : 'add' ?>">
                <?php if ($edit_article): ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($edit_article['id']) ?>">
                    <input type="hidden" name="current_thumbnail" value="<?= htmlspecialchars($edit_article['thumbnail']) ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="judul">Judul Artikel:</label>
                    <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($edit_article['judul'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="konten">Konten Artikel:</label>
                    <textarea id="konten" name="konten" rows="10" required><?= htmlspecialchars($edit_article['konten'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label for="thumbnail">Thumbnail:</label>
                    <?php if ($edit_article && !empty($edit_article['thumbnail'])): ?>
                        <img src="<?= htmlspecialchars($edit_article['thumbnail']) ?>" alt="Current Thumbnail" style="max-width: 150px; height: auto; display: block; margin-bottom: 10px;">
                        <p>Current: <?= htmlspecialchars($edit_article['thumbnail']) ?></p>
                    <?php endif; ?>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
                </div>
                <button type="submit" class="btn">Simpan Artikel</button>
                <?php if ($edit_article): ?>
                    <a href="admin_articles.php" class="btn secondary" style="margin-left: 10px;">Batal Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card" style="margin-top: 30px;">
            <h3>Daftar Artikel</h3>
            <?php if (empty($articles)): ?>
                <p>Belum ada artikel.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $article): ?>
                            <tr>
                                <td><?= htmlspecialchars($article['id']) ?></td>
                                <td><?= htmlspecialchars($article['judul']) ?></td>
                                <td><?= date('d M Y', strtotime($article['tanggal'])) ?></td>
                                <td>
                                    <a href="admin_articles.php?edit_id=<?= $article['id'] ?>" class="btn">Edit</a>
                                    <form action="admin_articles.php" method="post" style="display:inline-block; margin-left: 5px;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $article['id'] ?>">
                                        <button type="submit" class="btn secondary" onclick="return confirm('Anda yakin ingin menghapus artikel ini?');">Hapus</button>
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

<style>
    .admin-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    .admin-table th,
    .admin-table td {
        border: 1px solid #404552;
        padding: 10px;
        text-align: left;
    }
    .admin-table th {
        background-color: #3A404B;
        font-weight: 600;
    }
    .admin-table tr:nth-child(even) {
        background-color: #2A2F3A;
    }
    .admin-table tr:hover {
        background-color: #404552;
    }
</style>

<?php
include 'includes/footer.php';
?>
