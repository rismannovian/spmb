<?php
function getPDO()
{
    static $pdo = null;
    if ($pdo === null) {
        $host = 'spmb.sman1cigombong.sch.id';
        $db   = 'smak5943_spmb';
        $user = 'smak5943_smak5945';
        $pass = 'v(-M!^fbICAf6zNN';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        try {
            $pdo = new PDO($dsn, $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Koneksi gagal: " . $e->getMessage());
        }
    }
    return $pdo;
}
