<?php
require_once __DIR__ . '/../config.php';

// Jika sudah login, redirect ke dashboard
if (is_logged_in()) {
    redirect('dashboard.php');
}

$error_msg = '';

// ===============================
// SISTEM BLOKIR LOGIN
// ===============================
$max_attempts = 3;
$block_time = 30; // dalam detik

// Inisialisasi session
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if (!isset($_SESSION['login_blocked_until'])) {
    $_SESSION['login_blocked_until'] = 0;
}

// ===============================
// CEK BLOKIR
// ===============================
$is_blocked = $_SESSION['login_blocked_until'] > time();

if ($is_blocked) {
    $remaining = $_SESSION['login_blocked_until'] - time();

    $error_msg = "Terlalu banyak percobaan login. Silakan tunggu {$remaining} detik.";
}

// ===============================
// HANDLE LOGIN
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$is_blocked) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error_msg = 'Username dan password wajib diisi!';

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT *
                 FROM users
                 WHERE username = ?
                 LIMIT 1"
            );

            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // ===============================
            // LOGIN BERHASIL
            // ===============================
            if ($user && password_verify($password, $user['password'])) {

                // Reset percobaan login
                $_SESSION['login_attempts'] = 0;
                $_SESSION['login_blocked_until'] = 0;

                // Regenerasi session ID setelah login
                session_regenerate_id(true);

                // Session admin
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_fullname'] = $user['full_name'];

                redirect('dashboard.php');
                exit;
            }

            // ===============================
            // LOGIN GAGAL
            // ===============================
            $_SESSION['login_attempts']++;

            if ($_SESSION['login_attempts'] >= $max_attempts) {

                // Blokir selama 30 detik
                $_SESSION['login_blocked_until'] = time() + $block_time;

                $error_msg =
                    "Terlalu banyak percobaan salah. " .
                    "Login diblokir selama {$block_time} detik.";

            } else {

                $remaining_attempts =
                    $max_attempts - $_SESSION['login_attempts'];

                $error_msg =
                    "Username atau password salah! " .
                    "Sisa percobaan: {$remaining_attempts}x.";
            }

        } catch (PDOException $e) {

            // Jangan tampilkan detail database
            $error_msg = 'Terjadi kesalahan sistem. Silakan coba lagi.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login Admin - KEC.MAJA</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Admin CSS -->
    <link rel="stylesheet"
          href="../assets/css/admin.css">

</head>

<body class="login-body">

<div class="login-card">

    <!-- ===============================
         HEADER
    ================================ -->
    <div class="login-header">

        <div style="
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        ">
            <i class="fa-solid fa-house"></i>
        </div>

        <h2>Login Admin</h2>

        <p>KECAMATAN MAJA</p>

    </div>


    <!-- ===============================
         ERROR MESSAGE
    ================================ -->
    <?php if (!empty($error_msg)): ?>

        <div class="admin-alert admin-alert-danger"
             style="
                padding: 10px 15px;
                font-size: 0.9rem;
                margin-bottom: 20px;
             ">

            <i class="fa-solid fa-circle-exclamation"></i>

            <span id="login-error">
                <?php echo htmlspecialchars(
                    $error_msg,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>
            </span>

        </div>

    <?php endif; ?>


    <!-- ===============================
         LOGIN FORM
    ================================ -->
    <form action="login.php" method="POST">

        <!-- USERNAME -->
        <div class="admin-form-group">

            <label for="username">
                Username
            </label>

            <div style="position: relative;">

                <i class="fa-solid fa-user"
                   style="
                       position: absolute;
                       left: 15px;
                       top: 14px;
                       color: var(--text-muted);
                   ">
                </i>

                <input
                    type="text"
                    id="username"
                    name="username"
                    class="admin-form-control"
                    style="padding-left: 40px;"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    required
                >

            </div>

        </div>


        <!-- PASSWORD -->
        <div class="admin-form-group"
             style="margin-bottom: 25px;">

            <label for="password">
                Password
            </label>

            <div style="position: relative;">

                <i class="fa-solid fa-lock"
                   style="
                       position: absolute;
                       left: 15px;
                       top: 14px;
                       color: var(--text-muted);
                   ">
                </i>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="admin-form-control"
                    style="padding-left: 40px;"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >

            </div>

        </div>


        <!-- ===============================
             LOGIN BUTTON
        ================================ -->
        <button
            type="submit"
            id="login-button"
            class="btn-admin btn-admin-primary"
            style="
                width: 100%;
                padding: 12px;
                font-size: 1rem;
                font-weight: 600;
                border-radius: 6px;
            "
            <?php echo ($is_blocked) ? 'disabled' : ''; ?>
        >

            <?php if ($is_blocked): ?>

                <i class="fa-solid fa-lock"></i>
                Tunggu <?php echo $remaining; ?> detik...

            <?php else: ?>

                <i class="fa-solid fa-right-to-bracket"></i>
                Masuk

            <?php endif; ?>

        </button>

    </form>


    <!-- ===============================
         BACK TO HOME
    ================================ -->
    <div style="
        text-align: center;
        margin-top: 20px;
    ">

        <a href="../index.php"
           style="
               color: var(--primary-color);
               font-size: 0.9rem;
               font-weight: 500;
           ">

            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Beranda

        </a>

    </div>

</div>


<!-- ===============================
     COUNTDOWN JAVASCRIPT
================================ -->
<script>

document.addEventListener('DOMContentLoaded', function () {

    // Waktu blokir dari PHP
    const blockedUntil =
        <?php echo (int) $_SESSION['login_blocked_until']; ?>;

    const button =
        document.getElementById('login-button');

    const errorText =
        document.getElementById('login-error');

    let countdown;


    function updateCountdown() {

        // Waktu sekarang dalam detik
        const now =
            Math.floor(Date.now() / 1000);

        // Hitung sisa waktu
        const remaining =
            blockedUntil - now;


        // ===============================
        // MASIH DIBLOKIR
        // ===============================
        if (remaining > 0) {

            if (button) {

                button.disabled = true;

                button.innerHTML =
                    '<i class="fa-solid fa-lock"></i> ' +
                    'Tunggu ' +
                    remaining +
                    ' detik...';
            }


            if (errorText) {

                errorText.innerHTML =
                    'Terlalu banyak percobaan login. ' +
                    'Silakan tunggu <strong>' +
                    remaining +
                    '</strong> detik.';
            }

        }


        // ===============================
        // BLOKIR SELESAI
        // ===============================
        else {

            if (button) {

                button.disabled = false;

                button.innerHTML =
                    '<i class="fa-solid fa-right-to-bracket"></i> ' +
                    'Masuk';
            }


            if (errorText) {

                errorText.innerHTML =
                    'Anda sudah bisa mencoba login kembali.';
            }


            // Hentikan timer
            clearInterval(countdown);
        }
    }


    // Jalankan langsung
    updateCountdown();


    // Update setiap 1 detik
    countdown =
        setInterval(updateCountdown, 1000);

});

</script>

</body>
</html>