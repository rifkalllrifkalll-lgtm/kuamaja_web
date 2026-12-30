<?php
require_once 'includes/header.php';

// Fetch statistics
try {
    // Count news
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM news");
    $total_news = $stmt->fetch()['total'];

    // Count messages
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM messages");
    $total_messages = $stmt->fetch()['total'];

    // Fetch latest 3 messages
    $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 3");
    $latest_messages = $stmt->fetchAll();
} catch (PDOException $e) {
    $total_news = 0;
    $total_messages = 0;
    $latest_messages = [];
}
?>

<!-- Welcome Banner -->
<div style="background-color: var(--bg-white); padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px;">
    <h3 style="color: var(--primary-color); margin-bottom: 10px;">Selamat Datang Kembali, <?php echo htmlspecialchars($_SESSION['admin_fullname']); ?>!</h3>
    <p style="color: var(--text-muted);">"Pelayanan Cepat Tepat dan Ramah".</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h4>Total Berita</h4>
            <p><?php echo $total_news; ?></p>
        </div>
        <div class="stat-icon" style="color: var(--primary-color);">
            <i class="fa-solid fa-newspaper"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h4>Pesan Masuk</h4>
            <p><?php echo $total_messages; ?></p>
        </div>
        <div class="stat-icon" style="color: var(--success-color);">
            <i class="fa-solid fa-envelope"></i>
        </div>
    </div>
</div>

<!-- Quick Actions & Latest Messages -->
<div style="display: flex; flex-wrap: wrap; gap: 30px;">
    <!-- Quick Actions -->
    <div style="flex: 1; min-width: 300px; background-color: var(--bg-white); padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="color: var(--text-dark); margin-bottom: 20px; font-size: 1.2rem; border-bottom: 2px solid var(--bg-light); padding-bottom: 10px;">Akses Cepat</h3>
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <a href="add-news.php" class="btn-admin btn-admin-primary" style="text-align: center; text-decoration: none;">
                <i class="fa-solid fa-plus"></i> Tambah Berita Baru
            </a>
            <a href="manage-news.php" class="btn-admin btn-admin-warning" style="text-align: center; text-decoration: none; color: white;">
                <i class="fa-solid fa-list"></i> Kelola Semua Berita
            </a>
            <a href="manage-messages.php" class="btn-admin btn-admin-success" style="text-align: center; text-decoration: none;">
                <i class="fa-solid fa-envelope-open-text"></i> Lihat Semua Pesan
            </a>
        </div>
    </div>

    <!-- Latest Messages -->
    <div style="flex: 2; min-width: 300px; background-color: var(--bg-white); padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="color: var(--text-dark); margin-bottom: 20px; font-size: 1.2rem; border-bottom: 2px solid var(--bg-light); padding-bottom: 10px;">Pesan Masuk Terbaru</h3>
        
        <?php if (empty($latest_messages)): ?>
            <p style="color: var(--text-muted); text-align: center; padding: 20px 0;">Belum ada pesan masuk.</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($latest_messages as $msg): ?>
                    <div style="border-left: 4px solid var(--primary-color); padding-left: 15px; background-color: #f8fafc; padding: 12px 15px; border-radius: 0 6px 6px 0;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($msg['name']); ?></strong>
                            <span style="font-size: 0.8rem; color: var(--text-muted);"><?php echo date('d M Y H:i', strtotime($msg['created_at'])); ?></span>
                        </div>
                        <p style="font-size: 0.9rem; font-weight: 600; color: var(--primary-color); margin-bottom: 5px;"><?php echo htmlspecialchars($msg['subject']); ?></p>
                        <p style="font-size: 0.9rem; color: #444;"><?php echo htmlspecialchars(substr($msg['message'], 0, 100)) . (strlen($msg['message']) > 100 ? '...' : ''); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: right; margin-top: 15px;">
                <a href="manage-messages.php" style="color: var(--primary-color); font-size: 0.9rem; font-weight: 600;">Lihat Semua Pesan <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
