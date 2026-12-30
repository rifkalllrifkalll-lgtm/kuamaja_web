<?php
require_once __DIR__ . '/../config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    try {
        // Fetch news item to get image filename
        $stmt = $pdo->prepare("SELECT image FROM news WHERE id = ?");
        $stmt->execute([$id]);
        $news_item = $stmt->fetch();

        if ($news_item) {
            // Delete image file if exists
            if (!empty($news_item['image'])) {
                $image_path = __DIR__ . '/../uploads/' . $news_item['image'];
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }

            // Delete record from database
            $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
            $stmt->execute([$id]);

            $_SESSION['success_msg'] = 'Berita berhasil dihapus!';
        } else {
            $_SESSION['error_msg'] = 'Berita tidak ditemukan!';
        }
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = 'Gagal menghapus berita: ' . $e->getMessage();
    }
} else {
    $_SESSION['error_msg'] = 'ID berita tidak valid!';
}

redirect('manage-news.php');
?>
