<?php

$title = 'Pengaduan';

require_once 'app/views/admin/layouts/header.php';

?>

<div class="card shadow-sm">

    <!-- HEADER -->
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0">

            <i class="bi bi-chat-dots"></i>
            Data Pengaduan

        </h5>

    </div>

    <!-- BODY -->
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle"
                id="tablePengaduan">

                <thead>

                    <tr>

                        <th width="5%">No</th>

                        <th>Nama</th>

                        <th>Email</th>

                        <th>Subjek</th>

                        <th width="12%">Gambar</th>

                        <th width="12%">Status</th>

                        <th width="15%">Tanggal</th>

                        <th width="18%">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($pengaduan)) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($pengaduan as $p) : ?>

                            <tr>

                                <!-- NO -->
                                <td>

                                    <?= $no++; ?>

                                </td>

                                <!-- NAMA -->
                                <td>

                                    <?= htmlspecialchars($p['nama']); ?>

                                </td>

                                <!-- EMAIL -->
                                <td>

                                    <?= htmlspecialchars($p['email']); ?>

                                </td>

                                <!-- SUBJEK -->
                                <td>

                                    <?= htmlspecialchars($p['subjek']); ?>

                                </td>

                                <!-- GAMBAR -->
                                <td class="text-center">

                                    <?php if (!empty($p['gambar'])) : ?>

                                        <img src="public/uploads/pengaduan/<?= htmlspecialchars($p['gambar']); ?>"
                                            alt="gambar"
                                            class="img-fluid rounded shadow-sm"
                                            style="max-width:70px; max-height:70px; object-fit:cover;">

                                    <?php else : ?>

                                        <span class="text-muted small">

                                            Tidak ada

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- STATUS -->
                                <td class="text-center">

                                    <?php if ($p['status'] === 'baru') : ?>

                                        <span class="badge bg-danger">

                                            Baru

                                        </span>

                                    <?php elseif ($p['status'] === 'dibaca') : ?>

                                        <span class="badge bg-warning text-dark">

                                            Dibaca

                                        </span>

                                    <?php elseif ($p['status'] === 'dibalas') : ?>

                                        <span class="badge bg-success">

                                            Dibalas

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- TANGGAL -->
                                <td>

                                    <?= date('d M Y H:i', strtotime($p['created_at'])); ?>

                                </td>

                                <!-- AKSI -->
                                <td>

                                    <div class="d-flex gap-2 flex-wrap">

                                        <!-- DETAIL -->
                                        <a href="index.php?url=pengaduan/detail/<?= $p['id']; ?>"
                                            class="btn btn-info btn-sm text-white">

                                            <i class="bi bi-eye"></i>
                                            Detail

                                        </a>

                                        <!-- HAPUS -->
                                        <a href="index.php?url=pengaduan/hapus/<?= $p['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus pengaduan ini?')">

                                            <i class="bi bi-trash"></i>
                                            Hapus

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>

                            <td colspan="8"
                                class="text-center text-muted">

                                Belum ada data pengaduan

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    $(document).ready(function() {

        $('#tablePengaduan').DataTable({

            responsive: true

        });

    });
</script>

<?php require_once 'app/views/admin/layouts/footer.php'; ?>