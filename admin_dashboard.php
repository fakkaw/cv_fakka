<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

// Include header for consistent styling
include 'includes/header.php';
?>

<main class="container">
    <section class="section admin-dashboard-section">
        <h2 class="section-title">Admin Dashboard</h2>
        <div class="admin-menu">
            <div class="card">
                <h3>Manajemen Artikel</h3>
                <p>Kelola postingan artikel di website.</p>
                <a href="admin_articles.php" class="btn">Kelola Artikel</a>
            </div>
            <div class="card">
                <h3>Manajemen Proyek</h3>
                <p>Kelola daftar proyek yang ditampilkan.</p>
                <a href="admin_projects.php" class="btn">Kelola Proyek</a>
            </div>
            <div class="card">
                <h3>Manajemen Pendidikan</h3>
                <p>Kelola riwayat pendidikan.</p>
                <a href="admin_education.php" class="btn">Kelola Pendidikan</a>
            </div>
            <div class="card">
                <h3>Manajemen Tentang Saya</h3>
                <p>Edit informasi di halaman 'Tentang Saya'.</p>
                <a href="admin_about.php" class="btn">Edit Tentang Saya</a>
            </div>
            <div class="card">
                <h3>Manajemen Kontak</h3>
                <p>Lihat pesan kontak dan edit detail kontak.</p>
                <a href="admin_contact.php" class="btn">Kelola Kontak</a>
            </div>

        </div>
        <div style="margin-top: 30px; text-align: center;">
            <a href="admin_logout.php" class="btn secondary">Logout</a>
        </div>
    </section>
</main>

<?php
// Include footer for consistent styling
include 'includes/footer.php';
?>
