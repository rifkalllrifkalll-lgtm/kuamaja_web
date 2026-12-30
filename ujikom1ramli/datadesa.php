<?php include 'includes/header.php'; ?>

<style>
    .data-desa-section {
        padding: 60px 20px;
        background-color: #f7f7f7;
    }
    .section-title {
        text-align: center;
        font-size: 2rem;
        color: var(--primary-color);
        margin-bottom: 40px;
    }
    .desa-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        max-width: 1200px;
        margin: 0 auto;
    }
    .desa-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: transform 0.3s ease;
    }
    .desa-card:hover {
        transform: translateY(-5px);
    }
    .desa-card h3 {
        color: var(--primary-color);
        margin-bottom: 15px;
        font-size: 1.3rem;
    }
    .desa-card p {
        margin: 8px 0;
        color: #555;
        font-size: 0.95rem;
    }
    .desa-card p strong {
        color: #222;
    }
    .info-box {
        max-width: 800px;
        margin: 0 auto 40px;
        text-align: center;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
</style>

<section class="data-desa-section">
    <h2 class="section-title">📊 Data Desa — Kecamatan Maja</h2>
    
    <div class="info-box">
        <p>Kecamatan Maja terdiri dari <strong>12 Desa</strong> yang terbagi di wilayah Kabupaten Majalengka, Jawa Barat. Berikut adalah data desa-desa di Kecamatan Maja:</p>
    </div>

    <div class="desa-grid">
        <!-- Desa 1 -->
        <div class="desa-card">
            <h3>🏘️ Desa Malampong</h3>
            <p><strong>Kode Desa:</strong> 3210010001</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 4.500 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 3,20 km²</p>
        </div>

        <!-- Desa 2 -->
        <div class="desa-card">
            <h3>🏘️ Desa Ciomas</h3>
            <p><strong>Kode Desa:</strong> 3210010002</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 3.800 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,85 km²</p>
        </div>

        <!-- Desa 3 -->
        <div class="desa-card">
            <h3>🏘️ Desa Sukamulya</h3>
            <p><strong>Kode Desa:</strong> 3210010003</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 3.200 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,50 km²</p>
        </div>

        <!-- Desa 4 -->
        <div class="desa-card">
            <h3>🏘️ Desa Cieriuh</h3>
            <p><strong>Kode Desa:</strong> 3210010004</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 2.900 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,30 km²</p>
        </div>

        <!-- Desa 5 -->
        <div class="desa-card">
            <h3>🏘️ Desa Kertabasuki</h3>
            <p><strong>Kode Desa:</strong> 3210010005</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 3.100 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,60 km²</p>
        </div>

        <!-- Desa 6 -->
        <div class="desa-card">
            <h3>🏘️ Desa Pangsangrahan</h3>
            <p><strong>Kode Desa:</strong> 3210010006</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 2.700 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,15 km²</p>
        </div>

        <!-- Desa 7 -->
        <div class="desa-card">
            <h3>🏘️ Desa Sindangkerta</h3>
            <p><strong>Kode Desa:</strong> 3210010007</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 3.400 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,75 km²</p>
        </div>

        <!-- Desa 8 -->
        <div class="desa-card">
            <h3>🏘️ Desa Banjaran</h3>
            <p><strong>Kode Desa:</strong> 3210010008</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 2.600 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,05 km²</p>
        </div>

        <!-- Desa 9 -->
        <div class="desa-card">
            <h3>🏘️ Desa Cicalung</h3>
            <p><strong>Kode Desa:</strong> 3210010009</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 2.850 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,40 km²</p>
        </div>

        <!-- Desa 10 -->
        <div class="desa-card">
            <h3>🏘️ Desa Gumulung</h3>
            <p><strong>Kode Desa:</strong> 3210010010</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 3.000 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,55 km²</p>
        </div>

        <!-- Desa 2 -->
        <div class="desa-card">
            <h3>🏘️ Desa sukamenak</h3>
            <p><strong>Kode Desa:</strong> 3210010002</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 3.800 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,85 km²</p>
        </div>

        <!-- Desa 2 -->
        <div class="desa-card">
            <h3>🏘️ Desa padahanten</h3>
            <p><strong>Kode Desa:</strong> 3210010002</p>
            <p><strong>Kepala Desa:</strong> —</p>
            <p><strong>Jumlah Penduduk:</strong> ± 3.800 jiwa</p>
            <p><strong>Luas Wilayah:</strong> 2,85 km²</p>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>