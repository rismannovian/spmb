<?php

$title = 'Pengaduan';

require_once 'app/views/frontend/layouts/header.php';

?>

<!-- HEADER -->
<section class="informasi-header">

    <div class="container text-center">

        <h1>Pengaduan & Bantuan</h1>

        <p>
            Sampaikan kritik, saran, kendala,
            atau laporan kepada SMAN 1 Cigombong
        </p>

    </div>

</section>

<!-- PENGADUAN -->
<section class="py-5">

    <div class="container">

        <div class="row g-4">

            <!-- INFORMASI -->
            <div class="col-lg-5">

                <div class="card berita-card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">
                            Informasi Pengaduan
                        </h4>

                        <!-- PETUNJUK -->
                        <div class="mb-4">

                            <h6 class="fw-semibold">

                                <i class="bi bi-info-circle-fill text-primary"></i>

                                Petunjuk

                            </h6>

                            <p class="text-muted mb-0">

                                Silakan isi formulir pengaduan
                                dengan lengkap dan jelas.
                                Jika diperlukan, Anda dapat
                                melampirkan screenshot atau
                                bukti pendukung untuk membantu
                                proses verifikasi laporan.

                            </p>

                        </div>

                        <!-- LAMPIRAN -->
                        <div class="mb-4">

                            <h6 class="fw-semibold">

                                <i class="bi bi-image-fill text-primary"></i>

                                Lampiran Gambar

                            </h6>

                            <p class="text-muted mb-0">

                                Format gambar yang diperbolehkan:
                                JPG, JPEG, PNG, dan WEBP
                                dengan ukuran maksimal 2MB.

                            </p>

                        </div>

                        <!-- BALASAN -->
                        <div class="mb-4">

                            <h6 class="fw-semibold">

                                <i class="bi bi-envelope-fill text-primary"></i>

                                Balasan Admin

                            </h6>

                            <p class="text-muted mb-0">

                                Balasan pengaduan akan dikirim
                                melalui email yang Anda masukkan.
                                Pastikan alamat email aktif dan benar.
                                Jika balasan tidak ditemukan di Inbox,
                                silakan periksa folder Spam atau Promosi
                                pada email Anda.

                            </p>

                        </div>

                        <!-- JAM -->
                        <div>

                            <h6 class="fw-semibold">

                                <i class="bi bi-clock-fill text-primary"></i>

                                Jam Pelayanan

                            </h6>

                            <p class="text-muted mb-0">

                                Senin - Jumat<br>
                                08.00 - 15.00 WIB

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- FORM -->
            <div class="col-lg-7">

                <div class="card berita-card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">
                            Form Pengaduan
                        </h4>

                        <?php flash(); ?>

                        <form action="index.php?url=pengaduan/kirim"
                            method="POST"
                            enctype="multipart/form-data">

                            <div class="row">

                                <!-- NAMA -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Nama Lengkap
                                    </label>

                                    <input type="text"
                                        name="nama"
                                        class="form-control"
                                        placeholder="Masukkan nama lengkap"
                                        required>

                                </div>

                                <!-- EMAIL -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="Masukkan email aktif"
                                        required>

                                </div>

                            </div>

                            <!-- SUBJEK -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Subjek Pengaduan
                                </label>

                                <input type="text"
                                    name="subjek"
                                    class="form-control"
                                    placeholder="Masukkan subjek pengaduan"
                                    required>

                            </div>

                            <!-- PESAN -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Isi Pengaduan
                                </label>

                                <textarea name="pesan"
                                    class="form-control"
                                    rows="6"
                                    placeholder="Tulis pengaduan Anda secara lengkap..."
                                    required></textarea>

                            </div>

                            <!-- GAMBAR -->
                            <div class="mb-4">

                                <label class="form-label">
                                    Upload Gambar (Opsional)
                                </label>

                                <input type="file"
                                    name="gambar"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    id="gambarInput">

                                <small class="text-muted">

                                    Maksimal ukuran gambar 2MB

                                </small>

                            </div>

                            <!-- PREVIEW -->
                            <div class="mb-4 d-none"
                                id="previewContainer">

                                <label class="form-label">
                                    Preview Gambar
                                </label>

                                <div>

                                    <img id="previewImage"
                                        src="#"
                                        alt="Preview"
                                        class="img-fluid rounded shadow-sm"
                                        style="max-height:300px; object-fit:cover;">

                                </div>

                            </div>

                            <!-- BUTTON -->
                            <button type="submit"
                                class="btn btn-primary rounded-pill px-4">

                                <i class="bi bi-send-fill"></i>

                                Kirim Pengaduan

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- PREVIEW IMAGE -->
<script>
    const gambarInput = document.getElementById('gambarInput');

    const previewContainer = document.getElementById('previewContainer');

    const previewImage = document.getElementById('previewImage');

    gambarInput.addEventListener('change', function(e) {

        const file = e.target.files[0];

        if (file) {

            previewImage.src = URL.createObjectURL(file);

            previewContainer.classList.remove('d-none');

        } else {

            previewContainer.classList.add('d-none');
        }
    });
</script>

<?php require_once 'app/views/frontend/layouts/footer.php'; ?>