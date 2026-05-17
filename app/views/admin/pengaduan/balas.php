<?php

$title = 'Balas Pengaduan';

require_once 'app/views/admin/layouts/header.php';

// VALIDASI
if (empty($pengaduan)) {

    setFlash('danger', 'Data pengaduan tidak ditemukan');

    redirect('admin/pengaduan');
}

?>

<div class="card shadow-sm">

    <!-- HEADER -->
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0">

            <i class="bi bi-reply-fill"></i>
            Balas Pengaduan

        </h5>

        <a href="index.php?url=pengaduan/detail/<?= $pengaduan['id']; ?>"
            class="btn btn-light btn-sm">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

    </div>

    <!-- BODY -->
    <div class="card-body">

        <div class="row g-4">

            <!-- INFORMASI PENGADUAN -->
            <div class="col-lg-5">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <h6 class="fw-bold mb-4">

                            Informasi Pengaduan

                        </h6>

                        <!-- NAMA -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Nama

                            </label>

                            <div class="form-control bg-light">

                                <?= htmlspecialchars($pengaduan['nama']); ?>

                            </div>

                        </div>

                        <!-- EMAIL -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Email

                            </label>

                            <div class="form-control bg-light">

                                <?= htmlspecialchars($pengaduan['email']); ?>

                            </div>

                        </div>

                        <!-- SUBJEK -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Subjek

                            </label>

                            <div class="form-control bg-light">

                                <?= htmlspecialchars($pengaduan['subjek']); ?>

                            </div>

                        </div>

                        <!-- PESAN -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Isi Pengaduan

                            </label>

                            <div class="form-control bg-light"
                                style="min-height:180px; white-space:pre-line;">

                                <?= htmlspecialchars($pengaduan['pesan']); ?>

                            </div>

                        </div>

                        <!-- GAMBAR -->
                        <?php if (!empty($pengaduan['gambar'])) : ?>

                            <div class="mb-3">

                                <label class="form-label fw-bold">

                                    Lampiran

                                </label>

                                <div>

                                    <img src="public/uploads/pengaduan/<?= htmlspecialchars($pengaduan['gambar']); ?>"
                                        alt="lampiran"
                                        class="img-fluid rounded shadow-sm">

                                </div>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <!-- FORM BALASAN -->
            <div class="col-lg-7">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <h6 class="fw-bold mb-4">

                            Form Balasan

                        </h6>

                        <form action="index.php?url=pengaduan/kirimBalasan/<?= $pengaduan['id']; ?>"
                            method="POST">

                            <!-- EMAIL TUJUAN -->
                            <div class="mb-3">

                                <label class="form-label fw-bold">

                                    Email Tujuan

                                </label>

                                <input type="email"
                                    class="form-control bg-light"
                                    value="<?= htmlspecialchars($pengaduan['email']); ?>"
                                    readonly>

                            </div>

                            <!-- SUBJEK -->
                            <div class="mb-3">

                                <label class="form-label fw-bold">

                                    Subjek Email

                                </label>

                                <input type="text"
                                    class="form-control bg-light"
                                    value="Balasan Pengaduan - <?= htmlspecialchars($pengaduan['subjek']); ?>"
                                    readonly>

                            </div>

                            <!-- BALASAN -->
                            <div class="mb-4">

                                <label class="form-label fw-bold">

                                    Isi Balasan

                                </label>

                                <textarea name="balasan"
                                    class="form-control"
                                    rows="10"
                                    placeholder="Tulis balasan pengaduan di sini..."
                                    required></textarea>

                            </div>

                            <!-- BUTTON -->
                            <div class="d-flex gap-2 flex-wrap">

                                <button type="submit"
                                    class="btn btn-primary">

                                    <i class="bi bi-send-fill"></i>
                                    Kirim Balasan

                                </button>

                                <a href="index.php?url=pengaduan/detail/<?= $pengaduan['id']; ?>"
                                    class="btn btn-secondary">

                                    Batal

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once 'app/views/admin/layouts/footer.php'; ?>