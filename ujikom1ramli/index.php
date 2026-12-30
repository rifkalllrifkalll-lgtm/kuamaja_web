<?php
require_once 'includes/header.php';

// Fetch 3 latest news from database
try {
    $stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 3");
    $latest_news = $stmt->fetchAll();
} catch (PDOException $e) {
    $latest_news = [];
}
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h2>Selamat Datang di Kantor Kec.Maja</h2>
        <p>"Terwujudnya kec.Maja Langkung SAE(Sehat,Adil,Beroentasi Ke Depan,Dan Edukatif)".</p>
        <a href="about.php" class="btn btn-primary">Pelajari Lebih Lanjut</a>
        <a href="contact.php" class="btn btn-danger">Hubungi Kami</a>
    </div>
</section>

<!-- Principal Welcome Section -->
<section class="welcome">
    <div class="container">
        <div class="section-title">
            <h2>Sambutan kepada Yth Kepala Kantor Kec.Maja</h2>
        </div
        <div style="display: flex; flex-wrap: wrap; gap: 40px; align-items: center; margin-top: 30px;">
            <div style="flex: 1; min-width: 280px; text-align: center;">
                <!-- Placeholder principal image using FontAwesome or a styled box -->
                <div style="width: 200px; height: 200px; background-color: #080808; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; border: 5px solid var(--primary-color);">
                        <img src ="assets\image\bapakecamatan.jpg" style="witdht: 200px; height: 240px; border-radius: 50%">
                </div>
                <h3 style="margin-top: 15px; color: var(--primary-color);">H.Asep Zaki Mulyatno,S.KM.,M.KM.</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Kepala H.Asep Zaki Mulyatno,S.KM.,M.KM</p>
            </div>
            <div style="flex: 2; min-width: 300px;">
                <p style="font-size: 1.1rem; margin-bottom: 15px; font-style: italic; color: #0c0c0c;">"Assalamu'alaikum Warahmatullahi Wabarakatuh,"</p>
                <p style="margin-bottom: 15px;">Puji Syukur Kepada Tuhan Yang Maha Esa.</p>
                <p style="margin-bottom: 15px;">Saya Ucapkan Terima kasih dan Pengharggan Setinggi-tingginya kepada seluruh hadirin.sebagai camat, saya berjanji melayani dengan tulus,jujur,dan bertanggung jawab mari kita bersatu,bergotong royong,wujudkan kecamatan yang maju,aman,dan sejahtera bersama-sama.
                </p>
                <p>.</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section style="background-color: #f0edeb;">
    <div class="container">
        <div class="section-title">
            <h2>Keunggulan Kami</h2>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fa-solid fa-flask-vial"></i>
                <h3>Fasilitas Lengkap</h3>
                <p>Pusat Pelayanan Adminitrasi Kepundudukan (KTP),KK,KARTU KUNING) Dan Perizinan Lokal.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-award"></i>
                <h3>Prestasi Gemilang</h3>
                <p>Prestasi Bukan Hanya Milik Individu,tapi Kemegahan Seluruh Kecamatan.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-people-group"></i>
                <h3>Pelayanan</h3>
                <p>Pelayanan Prima, Wujub Kecamatan Yang Peduli.</p>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section>
    <div class="container">
        <div class="section-title">
            <h2>Berita & Pengumuman Terbaru</h2>
        </div>
        
        <?php if (empty($latest_news)): ?>
            <p style="text-align: center; color: var(--text-muted);">Belum ada berita atau pengumuman saat ini.</p>
        <?php else: ?>
            <div class="news-grid">
                <?php foreach ($latest_news as $item): ?>
                    <div class="news-card">
                        <!-- Placeholder image if no image uploaded -->
                        <div class="news-image" style="background-image: url('<?php echo !empty($item['image']) ? 'uploads/' . htmlspecialchars($item['image']) : 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?auto=format&fit=crop&w=600&q=80'; ?>');"></div>
                        <div class="news-content">
                            <div class="news-meta">
                                <span><i class="fa-regular fa-calendar"></i> <?php echo date('d M Y', strtotime($item['created_at'])); ?></span>
                                <span style="margin-left: 15px;"><i class="fa-regular fa-user"></i> <?php echo htmlspecialchars($item['author']); ?></span>
                            </div>
                            <h3 class="news-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p class="news-excerpt">
                                <?php 
                                    $excerpt = strip_tags($item['content']);
                                    if (strlen($excerpt) > 120) {
                                        echo substr($excerpt, 0, 120) . '...';
                                    } else {
                                        echo $excerpt;
                                    }
                                ?>
                            </p>
                            <a href="news-detail.php?id=<?php echo $item['id']; ?>" class="read-more">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 40px;">
                <a href="news.php" class="btn btn-primary">Lihat Semua Berita</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
