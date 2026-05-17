<?php

$title = 'Informasi';

require_once 'app/views/frontend/layouts/header.php';

?>

<!-- HEADER -->
<section class="informasi-header">

    <div class="container text-center">

        <h1>Informasi Sekolah</h1>

        <p>
            Kumpulan informasi dan berita terbaru sekolah
        </p>

    </div>

</section>

<!-- INFORMASI -->
<section class="py-5">

    <div class="container">

        <div class="row g-4">

            <?php if (!empty($informasi)) : ?>

                <?php foreach ($informasi as $i) : ?>

                    <div class="col-md-4">

                        <div class="card berita-card border-0 shadow-sm h-100">

                           <!-- GAMBAR -->
                            <div class="berita-image-wrapper">

                                <?php

                                // DEFAULT IMAGE
                               $thumbnail = 'assets/img/default-news.png';

                                // =========================
                                // JIKA ADA GAMBAR UPLOAD
                                // =========================
                                if (!empty($i['gambar'])) {

                                    $thumbnail =
                                        'public/uploads/' .
                                        htmlspecialchars($i['gambar']);
                                }

                                // =========================
                                // JIKA TIDAK ADA GAMBAR
                                // CARI VIDEO YOUTUBE
                                // =========================
                                else {

                                    // Cari oembed dari CKEditor
                                    if (
                                        preg_match(
                                            '/<oembed url="(.*?)"><\/oembed>/',
                                            $i['isi'],
                                            $matches
                                        )
                                    ) {

                                        $url = $matches[1];

                                        // Ambil VIDEO ID
                                        preg_match(
                                            '/(?:youtu\.be\/|youtube\.com\/watch\?v=)([^&\?]+)/',
                                            $url,
                                            $videoId
                                        );

                                        // Jika ditemukan video
                                        if (!empty($videoId[1])) {

                                            $thumbnail =
                                                'https://img.youtube.com/vi/' .
                                                $videoId[1] .
                                                '/hqdefault.jpg';
                                        }
                                    }
                                }

                                ?>

                                <!-- THUMBNAIL -->
                                <img
                                    src="<?= $thumbnail; ?>"
                                    class="card-img-top berita-img"
                                    alt="<?= htmlspecialchars($i['judul']); ?>"
                                    style="
                                        height:220px;
                                        object-fit:cover;
                                    "
                                >

                                <!-- KATEGORI -->
                                <span class="badge kategori-badge">

                                    <?= htmlspecialchars($i['nama_kategori']); ?>

                                </span>

                            </div>

                            <div class="card-body d-flex flex-column">

                                <!-- JUDUL -->
                                <h5 class="fw-bold berita-title mb-3">

                                    <?= htmlspecialchars($i['judul']); ?>

                                </h5>

                                <!-- ISI -->
                                <p class="text-muted berita-text flex-grow-1">

                                    <?= substr(strip_tags($i['isi']), 0, 120); ?>...

                                </p>

                                <!-- FOOTER -->
                                <div class="d-flex justify-content-between align-items-center mt-3">

                                    <!-- TANGGAL -->
                                    <small class="text-muted">

                                        <i class="bi bi-calendar-event"></i>

                                        <?= !empty($i['created_at'])
                                            ? date('d M Y', strtotime($i['created_at']))
                                            : '-'; ?>

                                    </small>

                                    <small class="text-muted d-block mt-1">

                                        <i class="bi bi-person"></i>

                                        <?= htmlspecialchars($i['penulis']); ?>

                                    </small>

                                    <!-- DETAIL -->
                                    <a href="index.php?url=informasi/<?= htmlspecialchars($i['slug']); ?>"
                                        class="btn btn-primary btn-sm rounded-pill px-3">

                                        Baca

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else : ?>

                <div class="col-12">

                    <div class="alert alert-info text-center shadow-sm rounded-4">

                        <i class="bi bi-info-circle"></i>

                        Belum ada informasi tersedia.

                    </div>

                </div>

            <?php endif; ?>

        </div>
    </div>

</section>

<?php require_once 'app/views/frontend/layouts/footer.php'; ?>