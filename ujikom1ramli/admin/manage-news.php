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

// Get status messages from session
$success_msg = $_SESSION['success_msg'] ?? '';
$error_msg = $_SESSION['error_msg'] ?? '';
unset($_SESSION['success_msg'], $_SESSION['error_msg']);
?>

<!-- Alerts -->
<?php if (!empty($success_msg)): ?>
    <div class="admin-alert admin-alert-success">
        <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success_msg); ?>
    </div>
<?php endif; ?>

<?php if (!empty($error_msg)): ?>
    <div class="admin-alert admin-alert-danger">
        <i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error_msg); ?>
    </div>
<?php endif; ?>

<!-- Action Bar -->
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px;">
    <a href="add-news.php" class="btn-admin btn-admin-primary" style="text-decoration: none;">
        <i class="fa-solid fa-plus"></i> Tambah Berita Baru
    </a>
    
    <form action="manage-news.php" method="GET" style="display: flex; gap: 10px; max-width: 400px; width: 100%;">
        <input type="text" name="search" placeholder="Cari berita..." value="<?php echo htmlspecialchars($search); ?>" class="admin-form-control" style="padding: 8px 12px;">
        <button type="submit" class="btn-admin btn-admin-primary"><i class="fa-solid fa-magnifying-glass"></i></button>
        <?php if (!empty($search)): ?>
            <a href="manage-news.php" class="btn-admin btn-admin-danger" style="text-decoration: none; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-xmark"></i></a>
        <?php endif; ?>
    </form>
</div>

<!-- News Table -->
<div class="table-container">
    <?php if (empty($news_list)): ?>
        <p style="text-align: center; padding: 30px; color: var(--text-muted);">Tidak ada berita atau pengumuman ditemukan.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">No</th>
                    <th style="width: 100px;">Gambar</th>
                    <th>Judul Berita</th>
                    <th style="width: 120px;">Penulis</th>
                    <th style="width: 150px;">Tanggal Dibuat</th>
                    <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($news_list as $item): 
                ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?php echo $no++; ?></td>
                        <td>
                            <?php if (!empty($item['image'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="News Image" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <div style="width: 80px; height: 50px; background-color: #e2e8f0; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.8rem;">
                                    No Image
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: 600; color: var(--primary-color);">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($item['author']); ?></td>
                        <td><?php echo date('d M Y H:i', strtotime($item['created_at'])); ?></td>
                        <td>
                            <div class="action-btns" style="justify-content: center;">
                                <a href="edit-news.php?id=<?php echo $item['id']; ?>" class="btn-admin btn-admin-warning" style="text-decoration: none; color: white; padding: 6px 12px; font-size: 0.85rem;">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                <a href="delete-news.php?id=<?php echo $item['id']; ?>" class="btn-admin btn-admin-danger" style="text-decoration: none; padding: 6px 12px; font-size: 0.85rem;" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?');">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>
