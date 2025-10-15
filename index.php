<?php
include 'includes/db.php';
include 'includes/header.php';

// Fetch data for the page
$result_about = $conn->query("SELECT nama, deskripsi, foto_profil FROM tentang_saya LIMIT 1");
$about = $result_about->fetch_assoc();

$result_proj = $conn->query("SELECT * FROM projek ORDER BY id DESC LIMIT 3");
$result_artikel = $conn->query("SELECT * FROM artikel ORDER BY tanggal DESC LIMIT 2");

?>
<canvas id="particle-canvas"></canvas>
<!-- New Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <div class="hero-text">
            <h1>Halo, saya<br><?= htmlspecialchars($about['nama'] ?? 'Nama Anda') ?></h1>
            <p class="subtitle">Web Developer & AI Enthusiast</p>
            <p><?= htmlspecialchars($about['deskripsi'] ?? 'Deskripsi singkat tentang Anda.') ?></p>
            <div class="hero-buttons">
                <a href="projek.php" class="btn">Lihat Projek</a>
                <a href="kontak.php" class="btn secondary">Hubungi Saya</a>
            </div>
        </div>
        <div class="hero-image">
            <?php if ($about && !empty($about['foto_profil'])):
                $foto_profil = $about['foto_profil'];
                if (strpos($foto_profil, 'assets/') === false) { $foto_profil = 'assets/' . $foto_profil; }
            ?>
                <img src="<?= htmlspecialchars($foto_profil) ?>" alt="Foto Profil">
            <?php else: ?>
                 <img src="https://via.placeholder.com/250" alt="Placeholder Foto Profil">
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Summary Sections -->
<div class="container">

    <!-- Projects Summary -->
    <section class="section">
        <h2 class="section-title">Projek Terbaru</h2>
        <div class="project-grid">
            <?php while($proj = $result_proj->fetch_assoc()): ?>
            <div class="card project-card">
                <img src="<?= htmlspecialchars($proj['thumbnail']) ?>" alt="<?= htmlspecialchars($proj['nama_projek']) ?>">
                <h3><?= htmlspecialchars($proj['nama_projek']) ?></h3>
                <p><?= htmlspecialchars(substr($proj['deskripsi'], 0, 100)) ?>...</p>
                <a href="projek.php" class="btn">Selengkapnya</a>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Articles Summary -->
    <section class="section">
        <h2 class="section-title">Artikel Terbaru</h2>
        <div class="project-grid">
            <?php while($artikel = $result_artikel->fetch_assoc()): ?>
            <div class="card">
                <img src="<?= htmlspecialchars($artikel['thumbnail']) ?>" alt="<?= htmlspecialchars($artikel['judul']) ?>">
                <h3><?= htmlspecialchars($artikel['judul']) ?></h3>
                <p><small><?= date('d F Y', strtotime($artikel['tanggal'])) ?></small></p>
                <a href="artikel.php?id=<?= $artikel['id'] ?>" class="btn">Baca Selengkapnya</a>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

</div>

<?php
include 'includes/footer.php';
?>
<script>
    const canvas = document.getElementById('particle-canvas');
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    let particlesArray;

    // Mouse position
    const mouse = {
        x: null,
        y: null,
        radius: (canvas.height/110) * (canvas.width/110)
    }

    window.addEventListener('mousemove', 
        function(event) {
            mouse.x = event.x;
            mouse.y = event.y;
        }
    );

    // Particle class
    class Particle {
        constructor(x, y, directionX, directionY, size, color) {
            this.x = x;
            this.y = y;
            this.directionX = directionX;
            this.directionY = directionY;
            this.size = size;
            this.color = color;
        }
        // Method to draw individual particle
        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2, false);
            ctx.fillStyle = '#A9A9A9'; // Light grey particles
            ctx.fill();
        }
        // Check particle position, mouse position, move the particle, and draw it
        update() {
            if (this.x > canvas.width || this.x < 0) {
                this.directionX = -this.directionX;
            }
            if (this.y > canvas.height || this.y < 0) {
                this.directionY = -this.directionY;
            }

            // Move particle
            this.x += this.directionX;
            this.y += this.directionY;
            // Draw particle
            this.draw();
        }
    }

    // Create particle array
    function init() {
        particlesArray = [];
        let numberOfParticles = (canvas.height * canvas.width) / 9000;
        for (let i = 0; i < numberOfParticles; i++) {
            let size = (Math.random() * 2) + 1;
            let x = (Math.random() * ((innerWidth - size * 2) - (size * 2)) + size * 2);
            let y = (Math.random() * ((innerHeight - size * 2) - (size * 2)) + size * 2);
            let directionX = (Math.random() * .4) - 0.2;
            let directionY = (Math.random() * .4) - 0.2;
            let color = '#A9A9A9';

            particlesArray.push(new Particle(x, y, directionX, directionY, size, color));
        }
    }

    // Animation loop
    function animate() {
        requestAnimationFrame(animate);
        ctx.clearRect(0,0,innerWidth, innerHeight);

        for (let i = 0; i < particlesArray.length; i++) {
            particlesArray[i].update();
        }
        connect();
    }

    // Check if particles are close enough to draw a line between them and to the mouse
    function connect(){
        let opacityValue = 1;
        for (let a = 0; a < particlesArray.length; a++) {
            for (let b = a; b < particlesArray.length; b++) {
                let distance = ((particlesArray[a].x - particlesArray[b].x) * (particlesArray[a].x - particlesArray[b].x))
                + ((particlesArray[a].y - particlesArray[b].y) * (particlesArray[a].y - particlesArray[b].y));
                
                if (distance < (canvas.width/7) * (canvas.height/7)) {
                    opacityValue = 1 - (distance/20000);
                    ctx.strokeStyle='rgba(169,169,169,' + opacityValue + ')';
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
                    ctx.lineTo(particlesArray[b].x, particlesArray[b].y);
                    ctx.stroke();
                }
            }
        }
        // Connect to mouse
        let mouseDistance = ((mouse.x - particlesArray[0].x) * (mouse.x - particlesArray[0].x)) + ((mouse.y - particlesArray[0].y) * (mouse.y - particlesArray[0].y));
        if (mouseDistance < (canvas.width/4) * (canvas.height/4)) {
             for (let i = 0; i < particlesArray.length; i++) {
                let dx = mouse.x - particlesArray[i].x;
                let dy = mouse.y - particlesArray[i].y;
                let distance = Math.sqrt(dx*dx + dy*dy);
                if(distance < mouse.radius){
                    ctx.strokeStyle = 'rgba(141, 110, 99, 0.2)'; // Faint brown line to mouse
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(mouse.x, mouse.y);
                    ctx.lineTo(particlesArray[i].x, particlesArray[i].y);
                    ctx.stroke();
                }
            }
        }
    }

    // Resize event
    window.addEventListener('resize', 
        function(){
            canvas.width = innerWidth;
            canvas.height = innerHeight;
            mouse.radius = ((canvas.height/110) * (canvas.width/110));
            init();
        }
    );

    // Mouse out event
    window.addEventListener('mouseout', 
        function(){
            mouse.x = undefined;
            mouse.y = undefined;
        }
    )

    init();
    animate();
</script>