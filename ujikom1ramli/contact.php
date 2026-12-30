<?php
require_once 'includes/header.php';

$success_msg = '';
$error_msg = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_msg = 'Semua kolom formulir wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Format email tidak valid!';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success_msg = 'Pesan Anda berhasil dikirim! Terima kasih telah menghubungi kami.';
            // Clear form values
            $name = $email = $subject = $message = '';
        } catch (PDOException $e) {
            $error_msg = 'Gagal mengirim pesan. Silakan coba lagi nanti.';
        }
    }
}
?>

<!-- Page Header -->
<section style="background-color: var(--primary-color); color: var(--text-light); padding: 40px 0; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.2rem; margin-bottom: 10px;">Hubungi Kami</h2>
        <p style="color: var(--secondary-color);">Kami siap melayani pertanyaan, saran, dan masukan Anda</p>
    </div>
</section>

<!-- Contact Section -->
<section>
    <div class="container">
        <div class="contact-wrapper">
            <!-- Contact Info -->
            <div class="contact-info">
                <h3>Informasi Kontak</h3>
                <p style="margin-bottom: 30px; color: var(--text-muted);">Silakan hubungi kami melalui kontak di bawah ini atau kirimkan pesan langsung melalui formulir yang tersedia.</p>
                
                <div class="contact-info-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <h4 style="color: var(--primary-color);">Alamat Kantor Kec.Maja</h4>
                        <p>Jl.pasukan singkasih-maja utara-maja</p>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <i class="fa-solid fa-phone"></i>
                    <div>
                        <h4 style="color: var(--primary-color);">Telepon / Fax</h4>
                        <p>(021) 081959827836</p>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <i class="fa-solid fa-envelope"></i>
                    <div>
                        <h4 style="color: var(--primary-color);">Email Resmi</h4>
                        <p>@kec.Maja,Kab,majalengka</p>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <i class="fa-solid fa-clock"></i>
                    <div>
                        <h4 style="color: var(--primary-color);">Jam Operasional</h4>
                        <p>Senin - Jumat: 08.00 - 16.00 WIB</p>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div>
                <div class="contact-form">
                    <h3 style="color: var(--primary-color); margin-bottom: 20px;">Kirim Pesan</h3>
                    
                    <?php if (!empty($success_msg)): ?>
                        <div class="alert alert-success">
                            <i class="fa-solid fa-circle-check"></i> <?php echo $success_msg; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($error_msg)): ?>
                        <div class="alert alert-danger">
                            <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error_msg; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="contact.php" method="POST">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subjek / Perihal</label>
                            <input type="text" id="subject" name="subject" class="form-control" value="<?php echo isset($subject) ? htmlspecialchars($subject) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Isi Pesan</label>
                            <textarea id="message" name="message" rows="5" class="form-control" required><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1rem;"><i class="fa-solid fa-paper-plane"></i> Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
