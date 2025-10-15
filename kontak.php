<?php
include 'includes/db.php';

// Fetch contact info from tentang_saya table
$result_contact_info = $conn->query("SELECT email_kontak, telepon_kontak, lokasi_kontak FROM tentang_saya LIMIT 1");
$contact_info = $result_contact_info->fetch_assoc();

$message = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $conn->real_escape_string($_POST['nama_lengkap']);
    $email = $conn->real_escape_string($_POST['email']);
    $subjek = $conn->real_escape_string($_POST['subjek']);
    $pesan = $conn->real_escape_string($_POST['pesan']);

    $sql = "INSERT INTO pesan_kontak (nama_lengkap, email, subjek, pesan) VALUES ('$nama_lengkap', '$email', '$subjek', '$pesan')";

    if ($conn->query($sql) === TRUE) {
        $message = "<p class='success-message'>Pesan Anda telah berhasil dikirim!</p>";

        // Email sending functionality
        $to = "ghanirindra63@gmail.com";
        $email_subject = "Pesan Baru dari Formulir Kontak: " . $subjek;
        $email_body = "Anda telah menerima pesan baru dari formulir kontak CV Fakkar.\n\n".
                      "Nama Lengkap: $nama_lengkap\n".
                      "Email: $email\n".
                      "Subjek: $subjek\n".
                      "Pesan:\n$pesan";
        $headers = "From: $email \r\n";
        $headers .= "Reply-To: $email \r\n";
        $headers .= "Content-type: text/plain; charset=UTF-8\r\n";

        // if (mail($to, $email_subject, $email_body, $headers)) {
        //     // Email sent successfully (optional: log this)
        // } else {
        //     // Email failed to send (optional: log this or notify admin)
        //     // error_log("Failed to send email from contact form. Details: " . print_r($_POST, true));
        // }

    } else {
        $message = "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
    }
}

include 'includes/header.php';
?>

<main class="container">
    <section class="section contact-section">
        <h2 class="section-title">Hubungi Saya</h2>
        <div class="contact-grid">
            <!-- Contact Form -->
            <div class="card contact-form-card">
                <h3>Kirim Pesan</h3>
                <?= $message ?>
                <form action="kontak.php" method="post" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="subjek">Subjek</label>
                        <input type="text" id="subjek" name="subjek" required>
                    </div>
                    <div class="form-group">
                        <label for="pesan">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn">Kirim Pesan</button>
                </form>
            </div>

            <!-- Contact Info & Map -->
            <div class="contact-info-map">
                <div class="card contact-info-card">
                    <h3>Informasi Kontak</h3>
                    <p>Jangan ragu untuk menghubungi saya untuk kolaborasi atau pertanyaan.</p>
                    <ul class="contact-details">
                        <li>
                            <span class="icon">📧</span>
                            <a href="mailto:<?= htmlspecialchars($contact_info['email_kontak'] ?? '') ?>"><?= htmlspecialchars($contact_info['email_kontak'] ?? '') ?></a>
                        </li>
                        <li>
                            <span class="icon">☎️</span>
                            <span><?= htmlspecialchars($contact_info['telepon_kontak'] ?? '') ?></span>
                        </li>
                        <li>
                            <span class="icon">📍</span>
                            <span><?= htmlspecialchars($contact_info['lokasi_kontak'] ?? '') ?></span>
                        </li>
                        <li>
                            <span class="icon" style="width: 24px; height: 24px; display: inline-block; vertical-align: middle;">
                              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                              </svg>
                            </span>
                            <a href="https://www.instagram.com/ghani_rindra5/" target="_blank" rel="noopener noreferrer">ghani_rindra5</a>
                        </li>
                    </ul>
                </div>
                <div class="card map-card">
                    <h3>Lokasi Saya</h3>
                    <div class="map-container">
                        <iframe src="https://maps.google.com/maps?q=-7.39125339,109.72229594&z=15&output=embed" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
$show_admin_link_in_footer = true;
include 'includes/footer.php';
?>
