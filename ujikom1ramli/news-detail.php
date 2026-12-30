<?php
require_once 'includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$news_item = null;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
        $stmt->execute([$id]);
        $news_item = $stmt->fetch();
    } catch (PDOException $e) {
        // Handle error
    }
}

if (!$news_item) {
    // Redirect or show error
    redirect('news.php');
}
?>

<!-- Page Header -->
<section style="background-color: var(--primary-color); color: var(--text-light); padding: 40px 0; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.2rem; margin-bottom: 10px;">Detail Berita</h2>
        <p style="color: var(--secondary-color);">KANTOR KECAMATAN MAJA</p>
    </div>
</section>

<!-- News Detail Content -->
<section>
    <div class="container" style="max-width: 800px;">
        <a href="news.php" style="display: inline-flex; align-items: center; gap: 8px; color: var(--primary-color); font-weight: 600; margin-bottom: 25px;">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Berita
        </a>
        
        <article>
            <h1 style="font-size: 2.2rem; color: var(--primary-color); line-height: 1.3; margin-bottom: 15px; font-weight: 700;">
                <?php echo htmlspecialchars($news_item['title']); ?>
            </h1>
            
            <div style="display: flex; gap: 20px; color: var(--text-muted); font-size: 0.9rem; margin-bottom: 25px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">
                <span><i class="fa-regular fa-calendar"></i> <?php echo date('d F Y', strtotime($news_item['created_at'])); ?></span>
                <span><i class="fa-regular fa-user"></i> Ditulis oleh: <?php echo htmlspecialchars($news_item['author']); ?></span>
            </div>
            
            <?php if (!empty($news_item['image'])): ?>
                <div style="margin-bottom: 30px; text-align: center;">
                    <img src="uploads/<?php echo htmlspecialchars($news_item['image']); ?>" alt="<?php echo htmlspecialchars($news_item['title']); ?>" style="width: 100%; max-height: 450px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                </div>
            <?php endif; ?>
            
            <div style="font-size: 1.1rem; line-height: 1.8; color: #333; text-align: justify; white-space: pre-line;">
                <?php echo htmlspecialchars($news_item['content']); ?>
            </div>
        </article>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
