<?php
include 'includes/header.php';
include 'includes/db.php'; // Include database connection

$article = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT id, judul, konten, tanggal, thumbnail FROM artikel WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result->fetch_assoc();
    $stmt->close();
}

// Close database connection
$conn->close();
?>

<main>
    <section class="article-detail-section">
        <div class="container">
            <?php if ($article): ?>
                <h1><?= htmlspecialchars($article['judul']); ?></h1>
                <p class="article-meta">Dipublikasikan pada: <?= date('d M Y', strtotime($article['tanggal'])); ?></p>
                <?php if (!empty($article['thumbnail'])): ?>
                    <img src="<?= htmlspecialchars($article['thumbnail']); ?>" alt="<?= htmlspecialchars($article['judul']); ?>" class="article-thumbnail">
                <?php endif; ?>
                <div class="article-content">
                    <?= nl2br(htmlspecialchars($article['konten'])); ?>
                </div>
                <a href="artikel.php" class="btn secondary" style="margin-top: 20px;">Kembali ke Daftar Artikel</a>
            <?php else: ?>
                <p>Artikel tidak ditemukan.</p>
                <a href="artikel.php" class="btn secondary" style="margin-top: 20px;">Kembali ke Daftar Artikel</a>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
include 'includes/footer.php';
?>

<style>
    .article-detail-section {
        padding: 60px 20px;
        max-width: 900px;
        margin: 0 auto;
        background-color: rgba(42, 47, 58, 0.8);
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #404552;
    }

    .article-detail-section h1 {
        color: #EAEAEA;
        margin-bottom: 10px;
        font-size: 2.2em;
    }

    .article-meta {
        color: #bbb;
        font-size: 0.9em;
        margin-bottom: 20px;
    }

    .article-thumbnail {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 20px auto;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    .article-content {
        color: #EAEAEA;
        line-height: 1.8;
        font-size: 1.1em;
    }

    .article-content p {
        margin-bottom: 1em;
    }
</style>