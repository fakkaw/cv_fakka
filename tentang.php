<?php
include 'includes/db.php';
include 'includes/header.php';

// Fetch data for the about me page
$result = $conn->query("SELECT * FROM tentang_saya LIMIT 1");
$about = $result->fetch_assoc();

// --- PARSE SKILLS ---
$skills = [];
if (!empty($about['keahlian'])) {
    $skills_array = explode(',', $about['keahlian']);
    // Assign arbitrary percentages for visual effect
    $percentages = ['HTML' => 95, 'CSS' => 90, 'JavaScript' => 80, 'AI Tools' => 85, 'Figma' => 75, 'PHP' => 70, 'MySQL' => 70];
    foreach ($skills_array as $skill) {
        $skill = trim($skill);
        $skills[$skill] = $percentages[$skill] ?? 60; // Default to 60% if not in map
    }
}
?>

<section class="section">
    <h2 class="section-title">Tentang Saya</h2>
    <div class="card">
        <div style="display: flex; flex-wrap: wrap; align-items: flex-start; gap: 40px;">
            <!-- Kolom Gambar & Info -->
            <div style="flex: 1; min-width: 250px; text-align: center;">
                <?php 
                if ($about && !empty($about['foto_profil'])):
                    $foto_profil = $about['foto_profil'];
                    if (strpos($foto_profil, 'assets/') === false) { $foto_profil = 'assets/' . $foto_profil; }
                ?>
                    <img src="<?= htmlspecialchars($foto_profil) ?>" alt="Foto Profil" style="max-width: 200px; height: 200px; object-fit: cover; border-radius: 50%; border: 5px solid #4A90E2; margin-bottom: 20px;">
                <?php else: ?>
                    <div style="width: 200px; height: 200px; border-radius: 50%; background-color: #ccc; margin: auto; display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 20px;">?</div>
                <?php endif; ?>
                
                <ul style="list-style: none; padding: 0; text-align: left;">
                    <li style="margin-bottom: 10px;"><strong>📍 Lokasi:</strong> Banjarnegara, Jateng</li>
                    <li style="margin-bottom: 10px;"><strong>🎓 Sekolah:</strong> <?= htmlspecialchars($about['sekolah'] ?? 'Belum diisi') ?></li>
                    <li style="margin-bottom: 10px;"><strong>🎨 Hobi:</strong> <?= htmlspecialchars($about['hobi'] ?? 'Belum diisi') ?></li>
                </ul>
            </div>
            
            <!-- Kolom Deskripsi & Keahlian -->
            <div style="flex: 2; min-width: 300px;">
                <h2><?= htmlspecialchars($about['nama'] ?? 'Nama Anda') ?></h2>
                <p style="font-style: italic; color: white; font-size: 1.1em;">"<?= htmlspecialchars($about['deskripsi'] ?? 'Deskripsi singkat tentang Anda.') ?>"</p>
                
                <div class="skills-section">
                    <h3 style="border-bottom: 2px solid #4A90E2; padding-bottom: 5px; margin-bottom: 20px; color: white;">Keahlian Saya</h3>
                    <?php if (!empty($skills)): ?>
                        <div class="skill-tags">
                            <?php foreach (array_keys($skills) as $skill_name): ?>
                                <span class="skill-tag"><?= htmlspecialchars($skill_name) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p>Data keahlian belum diisi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.skill-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 10px;
}
.skill-tag {
    background-color: #4A90E2;
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9em;
    font-weight: 500;
}
</style>

<?php
include 'includes/footer.php';
?>