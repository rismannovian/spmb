<?php

$title = 'Detail Pengaduan';

require_once 'app/views/admin/layouts/header.php';

// VALIDASI
if (empty($pengaduan)) {

    setFlash('danger', 'Data pengaduan tidak ditemukan');

    redirect('admin/pengaduan');
}

?>

<div class="card shadow-sm border-0">

    <!-- HEADER -->
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0">

            <i class="bi bi-chat-left-text"></i>
            Detail Pengaduan

        </h5>

        <a href="index.php?url=admin/pengaduan"
            class="btn btn-light btn-sm">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

    </div>

    <!-- BODY -->
    <div class="card-body">

        <div class="row g-4">

            <!-- INFORMASI -->
            <div class="col-lg-7">

                <!-- NAMA -->
                <div class="mb-3">

                    <label class="form-label fw-bold">

                        Nama Pengirim

                    </label>

                    <div class="form-control bg-light">

                        <?= htmlspecialchars($pengaduan['nama'] ?? '-'); ?>

                    </div>

                </div>

                <!-- EMAIL -->
                <div class="mb-3">

                    <label class="form-label fw-bold">

                        Email

                    </label>

                    <div class="form-control bg-light">

                        <?= htmlspecialchars($pengaduan['email'] ?? '-'); ?>

                    </div>

                </div>

                <!-- SUBJEK -->
                <div class="mb-3">

                    <label class="form-label fw-bold">

                        Subjek

                    </label>

                    <div class="form-control bg-light">

                        <?= htmlspecialchars($pengaduan['subjek'] ?? '-'); ?>

                    </div>

                </div>

                <!-- PESAN -->
                <div class="mb-3">

                    <label class="form-label fw-bold">

                        Isi Pengaduan

                    </label>

                    <div class="form-control bg-light"
                        style="min-height:180px; white-space:pre-line;">

                        <?= htmlspecialchars($pengaduan['pesan'] ?? '-'); ?>

                    </div>

                </div>

            </div>

            <!-- STATUS -->
            <div class="col-lg-5">

                <!-- STATUS CARD -->
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body">

                        <h6 class="fw-bold mb-3">

                            Status Pengaduan

                        </h6>

                        <?php if (($pengaduan['status'] ?? '') === 'baru') : ?>

                            <span class="badge bg-danger fs-6">

                                Baru

                            </span>

                        <?php elseif (($pengaduan['status'] ?? '') === 'dibaca') : ?>

                            <span class="badge bg-warning text-dark fs-6">

                                Dibaca

                            </span>

                        <?php elseif (($pengaduan['status'] ?? '') === 'dibalas') : ?>

                            <span class="badge bg-success fs-6">

                                Dibalas

                            </span>

                        <?php endif; ?>

                        <hr>

                        <small class="text-muted d-block mb-2">

                            <i class="bi bi-calendar-event"></i>

                            <?= !empty($pengaduan['created_at'])
                                ? date('d M Y H:i', strtotime($pengaduan['created_at']))
                                : '-'; ?>

                        </small>

                        <?php if (!empty($pengaduan['dibalas_pada'])) : ?>

                            <small class="text-success d-block">

                                <i class="bi bi-check-circle"></i>

                                Dibalas pada:
                                <?= date('d M Y H:i', strtotime($pengaduan['dibalas_pada'])); ?>

                            </small>

                        <?php endif; ?>

                    </div>

                </div>

                <!-- GAMBAR -->
                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <h6 class="fw-bold mb-3">

                            Lampiran Gambar

                        </h6>

                        <?php if (!empty($pengaduan['gambar'])) : ?>

                            <img src="public/uploads/pengaduan/<?= htmlspecialchars($pengaduan['gambar']); ?>"
                                alt="gambar pengaduan"
                                class="img-fluid rounded shadow-sm mb-3">

                            <a href="public/uploads/pengaduan/<?= htmlspecialchars($pengaduan['gambar']); ?>"
                                target="_blank"
                                class="btn btn-outline-primary btn-sm">

                                <i class="bi bi-arrows-fullscreen"></i>
                                Lihat Full

                            </a>

                        <?php else : ?>

                            <div class="alert alert-light border text-muted mb-0">

                                Tidak ada lampiran gambar

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

        <!-- BALASAN -->
        <?php if (!empty($pengaduan['balasan'])) : ?>

            <div class="card border-0 shadow-sm mt-4">

                <div class="card-header bg-success text-white">

                    <i class="bi bi-reply-fill"></i>
                    Balasan Admin

                </div>

                <div class="card-body">

                    <div style="white-space: pre-line;">

                        <?= htmlspecialchars($pengaduan['balasan']); ?>

                    </div>

                    <hr>

                    <small class="text-muted">

                        Dibalas oleh:
                        <strong>

                            <?= htmlspecialchars($pengaduan['dibalas_oleh'] ?? '-'); ?>

                        </strong>

                    </small>

                </div>

            </div>

        <?php endif; ?>

        <!-- ACTION -->
        <div class="mt-4 d-flex gap-2 flex-wrap">

            <!-- BALAS -->
            <?php if (($pengaduan['status'] ?? '') !== 'dibalas') : ?>

                <a href="index.php?url=admin/pengaduan/balas/<?= $pengaduan['id']; ?>"
                    class="btn btn-primary">

                    <i class="bi bi-envelope-paper"></i>
                    Balas Pengaduan

                </a>

            <?php endif; ?>

            <!-- HAPUS -->
            <a href="index.php?url=admin/pengaduan/hapus/<?= $pengaduan['id']; ?>"
                class="btn btn-danger"
                onclick="return confirm('Yakin ingin menghapus pengaduan ini?')">

                <i class="bi bi-trash"></i>
                Hapus

            </a>

        </div>

    </div>

</div>

<?php require_once 'app/views/admin/layouts/footer.php'; ?>