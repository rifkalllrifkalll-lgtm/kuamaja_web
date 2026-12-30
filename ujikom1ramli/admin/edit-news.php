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
    $_SESSION['error_msg'] = 'Berita tidak ditemukan!';
    redirect('manage-news.php');
}

$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $content = $_POST['content'] ?? ''; // Keep HTML/newlines
    $author = sanitize($_POST['author'] ?? 'Admin');
    $image_name = $news_item['image']; // Default to existing image

    if (empty($title) || empty($content)) {
        $error_msg = 'Judul dan isi berita wajib diisi!';
    } else {
        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['image'];
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $max_size = 2 * 1024 * 1024; // 2MB

            if (!in_array($file['type'], $allowed_types)) {
                $error_msg = 'Format gambar tidak valid! Hanya diperbolehkan JPG, JPEG, PNG, dan GIF.';
            } elseif ($file['size'] > $max_size) {
                $error_msg = 'Ukuran gambar terlalu besar! Maksimal 2MB.';
            } else {
                $upload_dir = __DIR__ . '/../uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                // Generate unique filename
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $new_image_name = time() . '_' . uniqid() . '.' . $ext;
                $target_path = $upload_dir . $new_image_name;

                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    // Delete old image if exists
                    if (!empty($news_item['image']) && file_exists($upload_dir . $news_item['image'])) {
                        unlink($upload_dir . $news_item['image']);
                    }
                    $image_name = $new_image_name;
                } else {
                    $error_msg = 'Gagal mengunggah gambar baru. Silakan coba lagi.';
                }
            }
        }

        // If no errors, update database
        if (empty($error_msg)) {
            try {
                $stmt = $pdo->prepare("UPDATE news SET title = ?, content = ?, image = ?, author = ? WHERE id = ?");
                $stmt->execute([$title, $content, $image_name, $author, $id]);

                $_SESSION['success_msg'] = 'Berita berhasil diperbarui!';
                redirect('manage-news.php');
            } catch (PDOException $e) {
                $error_msg = 'Gagal memperbarui berita: ' . $e->getMessage();
            }
        }
    }
}
?>

<!-- Back Button -->
<div style="margin-bottom: 25px;">
    <a href="manage-news.php" style="display: inline-flex; align-items: center; gap: 8px; color: var(--primary-color); font-weight: 600; text-decoration: none;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Kelola Berita
    </a>
</div>

<!-- Error Alert -->
<?php if (!empty($error_msg)): ?>
    <div class="admin-alert admin-alert-danger">
        <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error_msg; ?>
    </div>
<?php endif; ?>

<!-- Edit News Form -->
<div class="admin-form-container">
    <form action="edit-news.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <div class="admin-form-group">
            <label for="title">Judul Berita / Pengumuman</label>
            <input type="text" id="title" name="title" class="admin-form-control" value="<?php echo htmlspecialchars($news_item['title']); ?>" required placeholder="Masukkan judul berita">
        </div>

        <div class="admin-form-group">
            <label for="author">Penulis</label>
            <input type="text" id="author" name="author" class="admin-form-control" value="<?php echo htmlspecialchars($news_item['author']); ?>" required placeholder="Nama penulis">
        </div>

        <div class="admin-form-group">
            <label for="image">Gambar Utama (Opsional, Maksimal 2MB)</label>
            <?php if (!empty($news_item['image'])): ?>
                <div style="margin-bottom: 10px;">
                    <p style="font-size: 0.9rem; font-weight: 600; margin-bottom: 5px;">Gambar Saat Ini:</p>
                    <img src="../uploads/<?php echo htmlspecialchars($news_item['image']); ?>" alt="Current Image" style="width: 150px; height: 100px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color);">
                </div>
            <?php endif; ?>
            <input type="file" id="image" name="image" class="admin-form-control" accept="image/*">
            <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 5px;">Pilih file baru jika ingin mengganti gambar saat ini. Format: JPG, JPEG, PNG, GIF.</p>
        </div>

        <div class="admin-form-group">
            <label for="content">Isi Berita / Pengumuman</label>
            <textarea id="content" name="content" class="admin-form-control" required placeholder="Tulis isi berita di sini..."><?php echo htmlspecialchars($news_item['content']); ?></textarea>
        </div>

        <button type="submit" class="btn-admin btn-admin-primary" style="padding: 12px 24px; font-size: 1rem; font-weight: 600; border-radius: 6px;">
            <i class="fa-solid fa-floppy-disk"></i> Perbarui Berita
        </button>
    </form>
</div>

<?php
require_once 'includes/footer.php';
?>
