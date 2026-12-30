<?php
require_once 'includes/header.php';

// Handle Message Deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if ($delete_id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
            $stmt->execute([$delete_id]);
            $_SESSION['success_msg'] = 'Pesan berhasil dihapus!';
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = 'Gagal menghapus pesan: ' . $e->getMessage();
        }
    }
    redirect('manage-messages.php');
}

// Fetch all messages
try {
    $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll();
} catch (PDOException $e) {
    $messages = [];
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

<!-- Messages Table -->
<div class="table-container">
    <?php if (empty($messages)): ?>
        <p style="text-align: center; padding: 30px; color: var(--text-muted);">Tidak ada pesan masuk saat ini.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">No</th>
                    <th style="width: 180px;">Pengirim</th>
                    <th style="width: 200px;">Subjek</th>
                    <th>Isi Pesan</th>
                    <th style="width: 150px;">Tanggal Masuk</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($messages as $msg): 
                ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?php echo $no++; ?></td>
                        <td>
                            <strong style="color: var(--text-dark);"><?php echo htmlspecialchars($msg['name']); ?></strong>
                            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 3px;">
                                <i class="fa-regular fa-envelope"></i> <?php echo htmlspecialchars($msg['email']); ?>
                            </div>
                        </td>
                        <td style="font-weight: 600; color: var(--primary-color);">
                            <?php echo htmlspecialchars($msg['subject']); ?>
                        </td>
                        <td style="white-space: pre-line; font-size: 0.9rem; color: #444; max-width: 300px;">
                            <?php echo htmlspecialchars($msg['message']); ?>
                        </td>
                        <td><?php echo date('d M Y H:i', strtotime($msg['created_at'])); ?></td>
                        <td style="text-align: center;">
                            <a href="manage-messages.php?delete_id=<?php echo $msg['id']; ?>" class="btn-admin btn-admin-danger" style="text-decoration: none; padding: 6px 12px; font-size: 0.85rem;" onclick="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </a>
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
