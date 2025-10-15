<?php
include 'includes/header.php';
include 'includes/db.php'; // Include database connection

// Fetch articles from the database
$articles = [];
$sql = "SELECT id, judul, konten, tanggal, thumbnail FROM artikel ORDER BY tanggal DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
}

// Close database connection
$conn->close();
?>

<main>
    <section class="articles-section">
        <div class="container">
            <h1>Artikel Terbaru</h1>
            <?php if (empty($articles)): ?>
                <p>Belum ada artikel yang tersedia.</p>
            <?php else: ?>
                <div class="article-list">
                    <?php foreach ($articles as $article): ?>
                        <div class="article-item">
                            <?php if (!empty($article['thumbnail'])): ?>
                                <img src="<?= htmlspecialchars($article['thumbnail']); ?>" alt="<?= htmlspecialchars($article['judul']); ?>">
                            <?php endif; ?>
                            <div class="article-content-wrapper">
                                <h2><?= htmlspecialchars($article['judul']); ?></h2>
                                <p class="article-date"><?= date('d M Y', strtotime($article['tanggal'])); ?></p> <!-- Added date -->
                                <p><?= substr(htmlspecialchars($article['konten']), 0, 150); ?>...</p>
                                <a href="artikel_detail.php?id=<?= $article['id']; ?>">Baca Selengkapnya</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
include 'includes/footer.php';
?>