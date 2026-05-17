<?php

class PengaduanModel
{
    private $pdo;

    public function __construct()
    {
        require_once __DIR__ . '/../core/Database.php';

        $this->pdo = Database::getInstance()->getConnection();
    }

    // ==========================
    // GET ALL
    // ==========================
    public function getAll()
    {
        $stmt = $this->pdo->query("
            SELECT *
            FROM pengaduan
            ORDER BY id DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================
    // INSERT
    // ==========================
    public function insert($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO pengaduan
            (
                nama,
                email,
                subjek,
                pesan,
                gambar
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                ?
            )
        ");

        return $stmt->execute([
            $data['nama'],
            $data['email'],
            $data['subjek'],
            $data['pesan'],
            $data['gambar']
        ]);
    }

    // ==========================
    // FIND BY ID
    // ==========================
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM pengaduan
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ==========================
    // UPDATE STATUS
    // ==========================
    public function updateStatus($id, $status)
    {
        $stmt = $this->pdo->prepare("
            UPDATE pengaduan
            SET status = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $status,
            $id
        ]);
    }

    // ==========================
    // SIMPAN BALASAN
    // ==========================
    public function simpanBalasan($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE pengaduan
            SET
                balasan = ?,
                status = 'dibalas',
                dibalas_oleh = ?,
                dibalas_pada = NOW()
            WHERE id = ?
        ");

        return $stmt->execute([
            $data['balasan'],
            $data['dibalas_oleh'],
            $id
        ]);
    }

    // ==========================
    // DELETE
    // ==========================
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM pengaduan
            WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }

    // ==========================
    // COUNT STATUS BARU
    // ==========================
    public function countBaru()
    {
        $stmt = $this->pdo->query("
            SELECT COUNT(*) as total
            FROM pengaduan
            WHERE status = 'baru'
        ");

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}