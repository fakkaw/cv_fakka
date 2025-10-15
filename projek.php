<?php
include 'includes/db.php';
include 'includes/header.php';

// Fetch data for the projects page
$result = $conn->query("SELECT * FROM projek ORDER BY id DESC");
?>

<section class="section">
    <h2 class="section-title">Projek Saya</h2>
    <div class="project-grid">
        <?php 
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
            <div class="card project-card">
                <?php if (!empty($row['thumbnail'])):
                    $thumbnail = $row['thumbnail'];
                    if (strpos($thumbnail, 'assets/') === false) {
                        $thumbnail = 'assets/' . $thumbnail;
                    }
                ?>
                    <img src="<?= htmlspecialchars($thumbnail) ?>" alt="<?= htmlspecialchars($row['nama_projek']) ?>">
                <?php endif; ?>
                <div class="card-content">
                    <h3><?= htmlspecialchars($row['nama_projek']) ?></h3>
                    <p><?= htmlspecialchars($row['deskripsi']) ?></p>
                    <?php if (!empty($row['link'])):
                    ?>
                        <a href="<?= htmlspecialchars($row['link']) ?>" class="btn" target="_blank" rel="noopener noreferrer" style="margin-top: auto;">Kunjungi</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php 
            }
        } else {
            echo "<p style='text-align:center;'>Belum ada projek untuk ditampilkan.</p>";
        }
        ?>
    </div>
</section>

<?php
include 'includes/footer.php';
?>