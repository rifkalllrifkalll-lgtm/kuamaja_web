<?php
require_once __DIR__ . '/../config.php';

// Helper to determine active class
function is_active($page_name)
{
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page == $page_name) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantor Kec.Maja</title>
    <!-- FontAwesome CDN for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <!-- We can use a placeholder or text logo if image is not present -->
                    <div class="logo-text">
                        <h1><i class="fa-solid fa-house"></i>Kecamatan Maja</h1>
                        <p>Melayani Masyarakat Dengan Tulus</p>
                    </div>
                </div>
                <ul class="nav-links">
                    <li><a href="index.php" class="<?php echo is_active('index.php'); ?>">Beranda</a></li>
                    <li><a href="about.php" class="<?php echo is_active('about.php'); ?>">Tentang Kami</a></li>
                    <li><a href="news.php" class="<?php echo is_active('news.php') || is_active('news-detail.php') ? 'active' : ''; ?>">Berita & Pengumuman</a></li>
                    <li><a href="contact.php" class="<?php echo is_active('contact.php'); ?>">Hubungi Kami</a></li>
                   <li><a href="datadesa.php" class="<?php echo is_active('datadesa.php'); ?>">Data Desa</a></li>
                    <?php if (is_logged_in()): ?>
                        <li><a href="admin/dashboard.php" class="login-btn"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="admin/login.php" class="login-btn"><i class="fa-solid fa-right-to-bracket"></i> Login Admin</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>