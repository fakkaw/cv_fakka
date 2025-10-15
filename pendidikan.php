<?php
include 'includes/db.php';
include 'includes/header.php';

// Fetch personal data
$result_about = $conn->query("SELECT nama FROM tentang_saya LIMIT 1");
$about = $result_about->fetch_assoc();

// Fetch education data
$result = $conn->query("SELECT * FROM pendidikan ORDER BY tahun_selesai DESC");
?>

<section class="section">
    <h2 class="section-title">Riwayat Pendidikan</h2>

    <div class="timeline-intro">
        <h3><?= htmlspecialchars($about['nama'] ?? 'Nama Anda') ?></h3>
        <p>"Perjalanan edukasi saya dari awal hingga saat ini."</p>
    </div>

    <div class="timeline">
        <?php 
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $is_current = (strpos(strtolower($row['nama_sekolah']), 'smkn') !== false && $row['tahun_selesai'] >= date("Y"));
        ?>
            <div class="timeline-item">
                <div class="timeline-content <?= $is_current ? 'timeline-content-current' : '' ?>">
                    <h3>
                        <?php
                        $school_name = strtolower($row['nama_sekolah']);
                        $style = 'style="vertical-align: -6px; margin-right: 8px;"';
                        if (strpos($school_name, 'sd') !== false || strpos($school_name, 'smp') !== false) {
                            // Icon for Primary/Secondary School with class
                            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" class="timeline-svg-icon-school" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" '.$style.'><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>';
                        } else {
                            // Icon for Higher Education / Vocational School with class
                            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" class="timeline-svg-icon-gradcap" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" '.$style.'><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.084a1 1 0 0 0 0 1.838l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>';
                        }
                        ?>
                        <?php
                        $school_name_text = htmlspecialchars($row['nama_sekolah']);
                        $school_name_lower = trim(strtolower($row['nama_sekolah']));

                        $links = [
                            'smkn 1 bawang' => 'https://www.google.com/search?gs_ssp=eJzj4tFP1zc0LLIwKKpKyTFgtFI1qDBKNU9MTEo1t0hKNEkxMk-xMqhIMzAzNTQzNzc1M0lJtEhK9eItzs3OUzBUSEosT8xLBwChphQG&q=smkn+1+bawang&oq=smk&gs_lcrp=EgZjaHJvbWUqFQgBEC4YJxivARjHARiABBiKBRiOBTIPCAAQRRg5GLEDGMkDGIAEMhUIARAuGCcYrwEYxwEYgAQYigUYjgUyDQgCEAAYkgMYgAQYigUyDQgDEAAYkgMYgAQYigUyDQgEEC4YrwEYxwEYgAQyDQgFEC4YrwEYxwEYgAQyDQgGEC4YrwEYxwEYgAQyBggHEEUYPNIBCDI0OTVqMGo3qAIAsAIA&sourceid=chrome&ie=UTF-8',
                            'smpn 1 banjarnegara' => 'https://www.google.com/search?q=smp+1+banjarnegara&sca_esv=a40d7e7b6a25306b&sxsrf=AE3TifOsr6v8FhY49D7aK4y2iq6lHFsdrw%3A1759983542861&ei=tjfnaNyuNOuhseMP-NiEmA0&gs_ssp=eJzj4tVP1zc0zEgpNC8xLDE1YLRSNagwSjVPTLRMMzO2NEs1MU9JszKoME82TTM1szAxTDIyS040NvQSKs4tUDBUSErMy0osyktNTyxKBAANkBXk&oq=smpn+1+ban&gs_lp=Egxnd3Mtd2l6LXNlcnAiCnNtcG4gMSBiYW4qAggAMhAQLhiABBjHARgKGI4FGK8BMgsQLhiABBjHARivATILEC4YgAQYxwEYrwEyCxAuGIAEGMcBGK8BMgsQLhiABBjHARivATILEC4YgAQYxwEYrwEyCxAuGIAEGMcBGK8BMg4QLhiABBjHARiOBRivATILEC4YgAQYxwEYrwEyBRAAGIAEMh8QLhiABBjHARgKGI4FGK8BGJcFGNwEGN4EGOAE2AEBSINeUOgJWMtMcAR4AZABAJgBpgGgAZELqgEDMi45uAEByAEA-AEBmAIPoALaC8ICChAAGLADGNYEGEfCAhYQLhiABBiwAxhDGMcBGIoFGI4FGK8BwgINEAAYgAQYsAMYQxiKBcICExAuGIAEGMcBGCcYigUYjgUYrwHCAgoQIxiABBgnGIoFwgIEECMYJ8ICExAuGIAEGEMYxwEYigUYjgUYrwHCAgoQABiABBhDGIoFwgIgEC4YgAQYxwEYigUYjgUYrwEYlwUY3AQY3gQY4ATYAQHCAhUQLhiABBhDGMcBGIoFGAoYjgUYrwHCAhAQLhiABBhDGMcBGIoFGK8BwgIOEAAYgAQYsQMYgwEYigXCAg0QABiABBhDGMkDGIoFwgIKEAAYgAQYsQMYCsICDBAAGIAEGEMYigUYCsICIhAuGIAEGEMYxwEYigUYjgUYrwEYlwUY3AQY3gQY4ATYAQHCAhYQLhiABBixAxiDARjHARiKBRgKGK8BwgINEC4YgAQYxwEYChivAcICBhAAGBYYHsICCBAAGIAEGKIEwgIaEC4YgAQYxwEYrwEYlwUY3AQY3gQY4ATYAQGYAwCIBgGQBgq6BgYIARABGBSSBwM2LjmgB8DfArIHAzIuObgHxwvCBwYwLjMuMTLIBzk&sclient=gws-wiz-serp',
                            'sdn 1 krandegan' => 'https://www.google.com/search?q=sdn+1+krandegan&sca_esv=a40d7e7b6a25306b&sxsrf=AE3TifMUkAm-1mFvFjw4Dd97on4LPR1LYA%3A1759983712411&ei=YDjnaPvtGMeVseMPhf7FuAg&gs_ssp=eJzj4tVP1zc0TM4pzyuosiw2YLRSNagwSjVPTLQ0NE9Ns7QwTTGwtDKoSDVKSko1MUw0NbJIMTVKMvLiL07JUzBUyC5KzEtJTU_MAwDwfBVQ&oq=sdn+1+kran&gs_lp=Egxnd3Mtd2l6LXNlcnAiCnNkbiAxIGtyYW4qAggAMg4QLhiABBjHARiOBRivATILEC4YgAQYxwEYrwEyCxAuGIAEGMcBGK8BMgUQABiABDIIEAAYFhgKGB4yBhAAGBYYHjIGEAAYFhgeMgYQABgWGB4yBhAAGBYYHjIGEAAYFhgeMh0QLhiABBjHARiOBRivARiXBRjcBBjeBBjgBNgBAUjtQlDWCFiDOHABeAGQAQCYAaYBoAG4FaoBBTEyLjE0uAEByAEA-AEBmAISoALWD8ICChAAGLADGNYEGEfCAg0QABiABBiwAxhDGIoFwgITEC4YgAQYxwEYJxiKBRiOBRivAcICIBAuGIAEGMcBGIoFGI4FGK8BGJcFGNwEGN4EGOAE2AEBwgIUEC4YgAQYsQMYgwEYxwEYigUYrwHCAgQQIxgnwgITEC4YgAQYQxjHARiKBRiOBRivAcICChAAGIAEGEMYigXCAgoQIxiABBgnGIoFwgIKECMY8AUYJxjJAsICEBAuGIAEGEMYxwEYigUYrwHCAgsQABiABBixAxiDAcICCBAAGIAEGLEDwgIIEAAYgAQYyQOYAwCIBgGQBgm6BgYIARABGBSSBwQ1LjEzoAfZlgayBwQ0LjEzuAfSD8IHBjAuMi4xNsgHQg&sclient=gws-wiz-serp'
                        ];

                        if (isset($links[$school_name_lower])) {
                            echo '<a href="' . $links[$school_name_lower] . '" target="_blank" rel="noopener noreferrer">' . $school_name_text . '</a>';
                        } else {
                            echo $school_name_text;
                        }
                        ?>
                    </h3>
                    <?php if (!empty($row['jurusan'])):
                    ?>
                        <p><strong>Jurusan:</strong> <?= htmlspecialchars($row['jurusan']) ?></p>
                    <?php endif; ?>
                    <p><strong>Tahun:</strong> <?= $row['tahun_mulai'] ?> - <?= $row['tahun_selesai'] ?></p>
                    <?php if($is_current): ?>
                        <span class="timeline-badge">Sekarang</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php 
            }
        } else {
            echo "<p style='text-align:center;'>Data pendidikan tidak ditemukan.</p>";
        }
        ?>
    </div>
</section>

<?php
include 'includes/footer.php';
?>