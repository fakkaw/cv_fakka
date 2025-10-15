<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

include 'includes/db.php';
include 'includes/header.php';

$message = '';

// Handle Delete operation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id = (int)$_POST['id'];
    $sql = "DELETE FROM pesan_kontak WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $message .= "<p class='success-message'>Pesan berhasil dihapus!</p>";
    } else {
        $message .= "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
    }
}

// Fetch messages for listing
$messages = [];
$result = $conn->query("SELECT * FROM pesan_kontak ORDER BY created_at DESC");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}

?>

<main class="container">
    <section class="section admin-section">
        <h2 class="section-title">Manajemen Pesan Kontak</h2>
        <div class="card">
            <?= $message ?>

            <h3>Daftar Pesan</h3>
            <?php if (empty($messages)): ?>
                <p>Belum ada pesan kontak.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Subjek</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                            <tr>
                                <td><?= htmlspecialchars($msg['id']) ?></td>
                                <td><?= htmlspecialchars($msg['nama_lengkap']) ?></td>
                                <td><?= htmlspecialchars($msg['email']) ?></td>
                                <td><?= htmlspecialchars($msg['subjek']) ?></td>
                                <td><?= nl2br(htmlspecialchars(substr($msg['pesan'], 0, 100))) ?>...</td>
                                <td><?= date('d M Y H:i', strtotime($msg['created_at'])) ?></td>
                                <td>
                                    <form action="admin_contact.php" method="post" style="display:inline-block;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                        <button type="submit" class="btn secondary" onclick="return confirm('Anda yakin ingin menghapus pesan ini?');">Hapus</button>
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
