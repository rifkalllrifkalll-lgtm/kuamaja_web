<?php
require_once 'config.php';

try {
    $username = 'admin';
    $password = 'admin123';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $fullname = 'Administrator Utama';

    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        // Update existing user
        $stmt = $pdo->prepare("UPDATE users SET password = ?, full_name = ? WHERE username = ?");
        $stmt->execute([$hashed_password, $fullname, $username]);
        echo "<div style='font-family: sans-serif; padding: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px auto; max-width: 600px;'>
                <h3>Sukses!</h3>
                <p>Password untuk username <strong>admin</strong> telah berhasil diperbarui menjadi <strong>admin123</strong>.</p>
                <p><a href='admin/login.php' style='color: #155724; font-weight: bold;'>Klik di sini untuk Login</a></p>
              </div>";
    } else {
        // Insert new user if not exists
        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name) VALUES (?, ?, ?)");
        $stmt->execute([$username, $hashed_password, $fullname]);
        echo "<div style='font-family: sans-serif; padding: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px auto; max-width: 600px;'>
                <h3>Sukses!</h3>
                <p>User baru <strong>admin</strong> dengan password <strong>admin123</strong> berhasil dibuat.</p>
                <p><a href='admin/login.php' style='color: #155724; font-weight: bold;'>Klik di sini untuk Login</a></p>
              </div>";
    }
} catch (PDOException $e) {
    echo "<div style='font-family: sans-serif; padding: 20px; background: #f8d7da; color: #fdf4f5; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px auto; max-width: 600px;'>
            <h3>Error!</h3>
            <p>Gagal memperbarui password: " . $e->getMessage() . "</p>
          </div>";
}
?>
