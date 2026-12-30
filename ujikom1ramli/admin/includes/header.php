<?php
require_once __DIR__ . '/../../config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Helper to determine active class in admin panel
function is_admin_active($page_name) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page == $page_name) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Kec.Maja</title>
    <!-- FontAwesome CDN for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Kantor Kec.Maja</h3>
            <p>Panel Administrator</p>
        </div>
        <ul class="sidebar-menu">
            <li class="<?php echo is_admin_active('dashboard.php'); ?>">
                <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            </li>
            <li class="<?php echo is_admin_active('manage-news.php') || is_admin_active('add-news.php') || is_admin_active('edit-news.php') ? 'active' : ''; ?>">
                <a href="manage-news.php"><i class="fa-solid fa-newspaper"></i> Kelola Berita</a>
            </li>
            <li class="<?php echo is_admin_active('manage-messages.php'); ?>">
                <a href="manage-messages.php"><i class="fa-solid fa-envelope"></i> Pesan Masuk</a>
            </li>
            <li>
                <a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Lihat Website</a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="admin-header">
            <h2>
                <?php
                // Dynamic title based on page
                $current_page = basename($_SERVER['PHP_SELF']);
                switch ($current_page) {
                    case 'dashboard.php':
                        echo 'Dashboard';
                        break;
                    case 'manage-news.php':
                        echo 'Kelola Berita & Pengumuman';
                        break;
                    case 'add-news.php':
                        echo 'Tambah Berita Baru';
                        break;
                    case 'edit-news.php':
                        echo 'Edit Berita';
                        break;
                    case 'manage-messages.php':
                        echo 'Pesan Masuk';
                        break;
                    default:
                        echo 'Panel Admin';
                }
                ?>
            </h2>
            <div class="user-info">
                <i class="fa-solid fa-user-shield"></i> <?php echo htmlspecialchars($_SESSION['admin_fullname']); ?>
            </div>
        </header>
