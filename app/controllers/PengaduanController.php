<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class PengaduanController extends Controller
{
    // ==========================
    // AUTH ADMIN
    // ==========================
    private function checkAdmin()
    {
        checkRole('admin');
    }

    // ==========================
    // INDEX ADMIN
    // ==========================
    public function index()
    {
        $this->checkAdmin();

        $model = $this->model('PengaduanModel');

        $data['title'] = 'Pengaduan';
        $data['pengaduan'] = $model->getAll();

        $this->view('admin/pengaduan/index', $data);
    }

    // ==========================
    // DETAIL
    // ==========================
    public function detail($id)
    {
        $this->checkAdmin();

        $model = $this->model('PengaduanModel');

        $pengaduan = $model->find($id);

        // VALIDASI DATA
        if (!$pengaduan) {

            setFlash('danger', 'Data pengaduan tidak ditemukan');

            redirect('pengaduan/index');
        }

        // UPDATE STATUS JIKA MASIH BARU
        if ($pengaduan['status'] === 'baru') {

            $model->updateStatus($id, 'dibaca');
        }

        $data['title'] = 'Detail Pengaduan';
        $data['pengaduan'] = $model->find($id);

        $this->view('admin/pengaduan/detail', $data);
    }

    // ==========================
    // FORM BALAS
    // ==========================
    public function balas($id)
    {
        $this->checkAdmin();

        $model = $this->model('PengaduanModel');

        $pengaduan = $model->find($id);

        // VALIDASI DATA
        if (!$pengaduan) {

            setFlash('danger', 'Data pengaduan tidak ditemukan');

            redirect('pengaduan/index');
        }

        $data['title'] = 'Balas Pengaduan';
        $data['pengaduan'] = $pengaduan;

        $this->view('admin/pengaduan/balas', $data);
    }

    // ==========================
    // KIRIM BALASAN
    // ==========================
    public function kirimBalasan($id)
    {
        $this->checkAdmin();

        // VALIDASI METHOD
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            redirect('pengaduan/index');
        }

        $balasan = trim($_POST['balasan'] ?? '');

        // VALIDASI INPUT
        if (empty($balasan)) {

            setFlash('danger', 'Balasan wajib diisi');

            redirect('pengaduan/balas/' . $id);
        }

        $model = $this->model('PengaduanModel');

        $pengaduan = $model->find($id);

        // VALIDASI DATA
        if (!$pengaduan) {

            setFlash('danger', 'Data pengaduan tidak ditemukan');

            redirect('pengaduan/index');
        }

        // =====================================
        // KIRIM EMAIL
        // =====================================
        $mail = new PHPMailer(true);

        try {

            // SERVER
            $mail->isSMTP();

            $mail->Host       = 'smtp.gmail.com';

            $mail->SMTPAuth   = true;

            $mail->Username   = 'humas@sman1cigombong.sch.id';

            $mail->Password   = 'eiga qepk znsm ceye';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

            $mail->Port       = 587;

            // PENGIRIM
            $mail->setFrom(
                'humas@sman1cigombong.sch.id',
                '@Humassmancigo24'
            );

            // PENERIMA
            $mail->addAddress(
                $pengaduan['email'],
                $pengaduan['nama']
            );

            // FORMAT
            $mail->isHTML(true);

            $mail->Subject = 'Balasan Pengaduan - ' . $pengaduan['subjek'];

           $mail->Body = '
            <div style="
                font-family:Arial;
                line-height:1.6;
            ">

                <h2 style="color:#2563eb;">
                    SPMB SMAN 1 Cigombong
                </h2>

                <p>
                    Halo <b>' . htmlspecialchars($pengaduan['nama']) . '</b>,
                </p>

                <p>
                    Terima kasih telah menghubungi layanan pengaduan
                    SPMB SMAN 1 Cigombong.
                </p>

                <p>
                    Berikut tanggapan dari admin:
                </p>

                <div style="
                    background:#f3f4f6;
                    padding:15px;
                    border-radius:10px;
                    border-left:4px solid #2563eb;
                ">
                    ' . nl2br(htmlspecialchars($balasan)) . '
                </div>

                <br>

                <p>
                    Jika ada pertanyaan lebih lanjut,
                    silakan hubungi kembali layanan kami.
                </p>

                <p>
                    Hormat kami,<br>
                    <b>Admin SPMB SMAN 1 Cigombong</b>
                </p>

            </div>
            ';

            // KIRIM
            $mail->send();

        } catch (Exception $e) {

            setFlash(
                'danger',
                'Email gagal dikirim: ' . $mail->ErrorInfo
            );

            redirect('pengaduan/balas/' . $id);
        }

                // UPDATE STATUS & BALASAN
                $model->simpanBalasan($id, [
                    'balasan'      => $balasan,
                    'dibalas_oleh' => $_SESSION['user']['nama']
                ]);

                setFlash('success', 'Balasan berhasil dikirim');

                redirect('pengaduan/detail/' . $id);
            }


        // ==========================
    // KIRIM PENGADUAN FRONTEND
    // ==========================
    public function kirim()
    {
        // VALIDASI METHOD
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            redirect('pengaduan');
        }

        $nama   = trim($_POST['nama'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $subjek = trim($_POST['subjek'] ?? '');
        $pesan  = trim($_POST['pesan'] ?? '');

        // VALIDASI INPUT
        if (
            empty($nama) ||
            empty($email) ||
            empty($subjek) ||
            empty($pesan)
        ) {

            setFlash('danger', 'Semua field wajib diisi');

            redirect('pengaduan');
        }

        // ==========================
        // UPLOAD GAMBAR
        // ==========================
        $gambar = null;

        if (
            isset($_FILES['gambar']) &&
            $_FILES['gambar']['error'] === 0
        ) {

            $fileTmp  = $_FILES['gambar']['tmp_name'];
            $fileName = $_FILES['gambar']['name'];
            $fileSize = $_FILES['gambar']['size'];

            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            // VALIDASI FORMAT
            if (!in_array($ext, $allowed)) {

                setFlash(
                    'danger',
                    'Format gambar tidak valid'
                );

                redirect('pengaduan');
            }

            // VALIDASI SIZE
            if ($fileSize > 2 * 1024 * 1024) {

                setFlash(
                    'danger',
                    'Ukuran gambar maksimal 2MB'
                );

                redirect('pengaduan');
            }

            // GENERATE FILE NAME
            $gambar = time() . '_' . uniqid() . '.' . $ext;

            $uploadPath = 'public/uploads/pengaduan/' . $gambar;

            move_uploaded_file($fileTmp, $uploadPath);
        }

        // ==========================
        // SIMPAN DATABASE
        // ==========================
        $model = $this->model('PengaduanModel');

        $model->insert([
            'nama'   => htmlspecialchars($nama),
            'email'  => htmlspecialchars($email),
            'subjek' => htmlspecialchars($subjek),
            'pesan'  => htmlspecialchars($pesan),
            'gambar' => $gambar
        ]);

        setFlash(
            'success',
            'Pengaduan berhasil dikirim'
        );

        redirect('pengaduan');
    }

    // ==========================
    // HAPUS
    // ==========================
    public function hapus($id)
    {
        $this->checkAdmin();

        $model = $this->model('PengaduanModel');

        $pengaduan = $model->find($id);

        // VALIDASI DATA
        if (!$pengaduan) {

            setFlash('danger', 'Data pengaduan tidak ditemukan');

            redirect('pengaduan/index');
        }

        // HAPUS FILE GAMBAR
        if (!empty($pengaduan['gambar'])) {

            $path = 'public/uploads/pengaduan/' . $pengaduan['gambar'];

            if (file_exists($path)) {

                unlink($path);
            }
        }

        // HAPUS DATABASE
        $model->delete($id);

        setFlash('success', 'Pengaduan berhasil dihapus');

        redirect('pengaduan/index');
    }
}