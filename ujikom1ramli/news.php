<?php
require_once 'includes/header.php';

// Handle Search
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

try {
    if (!empty($search)) {
        $stmt = $pdo->prepare("SELECT * FROM news WHERE title LIKE :search OR content LIKE :search ORDER BY created_at DESC");
        $stmt->execute(['search' => "%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
    }
    $news_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $news_list = [];
}
?>

<!-- Page Header -->
<section style="background-color: var(--primary-color); color: var(--text-light); padding: 40px 0; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.2rem; margin-bottom: 10px;">Berita & Pengumuman</h2>
        <p style="color: var(--secondary-color);">Informasi terbaru seputar kantor Kecamatan Maja</p>
    </div>
</section>

<!-- Search Bar Section -->
<section style="padding: 30px 0 10px 0;">
    <div class="container">
        <form action="news.php" method="GET" style="display: flex; max-width: 600px; margin: 0 auto; gap: 10px;">
            <input type="text" name="search" placeholder="Cari berita atau pengumuman..." value="<?php echo htmlspecialchars($search); ?>" class="form-control" style="flex-grow: 1;">
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            <?php if (!empty($search)): ?>
                <a href="news.php" class="btn btn-secondary" style="padding: 10px 20px; color: var(--primary-color); border-color: var(--primary-color);"><i class="fa-solid fa-xmark"></i> Reset</a>
            <?php endif; ?>
        </form>
    </div>
</section>

<!-- News Grid Section -->
<section>
    <div class="container">
        <?php if (empty($news_list)): ?>
            <div style="text-align: center; padding: 40px 0;">
                <i class="fa-regular fa-folder-open" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 20px;"></i>
                <p style="font-size: 1.2rem; color: var(--text-muted);">Tidak ada berita atau pengumuman yang ditemukan.</p>
            </div>
        <?php else: ?>
            <div class="news-grid">
                <?php foreach ($news_list as $item): ?>
                    <div class="news-card">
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
                                    if (strlen($excerpt) > 150) {
                                        echo substr($excerpt, 0, 150) . '...';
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
        <?php endif; ?>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
