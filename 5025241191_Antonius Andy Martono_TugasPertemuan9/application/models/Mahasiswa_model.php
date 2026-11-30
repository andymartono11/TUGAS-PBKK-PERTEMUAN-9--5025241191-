<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    private PDO $database;

    public function __construct()
    {
        $path = dirname(APPPATH) . '/data/siakad.sqlite';
        if (!is_file($path)) {
            show_error('Jalankan php setup-database.php untuk menyiapkan database.', 503);
        }
        $this->database = new PDO('sqlite:' . $path, null, null, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $this->database->exec('PRAGMA foreign_keys = ON');
        $this->database->exec('PRAGMA busy_timeout = 5000');
    }

    public function mahasiswa(): array
    {
        return $this->database->query('SELECT * FROM mahasiswa ORDER BY nrp')->fetchAll();
    }

    public function mataKuliah(): array
    {
        return $this->database->query('SELECT * FROM mata_kuliah ORDER BY kode')->fetchAll();
    }

    public function krs(): array
    {
        return $this->database->query(
            'SELECT m.nrp, m.nama AS mahasiswa, mk.nama AS mata_kuliah, mk.sks, k.semester
             FROM krs k
             JOIN mahasiswa m ON m.id = k.mahasiswa_id
             JOIN mata_kuliah mk ON mk.kode = k.mata_kuliah_kode
             ORDER BY m.nrp, mk.kode'
        )->fetchAll();
    }

    public function simpan(array $data, ?int $id): void
    {
        $sql = 'INSERT INTO mahasiswa (nrp, nama, prodi) VALUES (:nrp, :nama, :prodi)';
        if ($id !== null) {
            $sql = 'UPDATE mahasiswa SET nrp = :nrp, nama = :nama, prodi = :prodi WHERE id = :id';
            $data['id'] = $id;
        }
        $this->database->prepare($sql)->execute($data);
    }

    public function hapus(int $id): bool
    {
        $statement = $this->database->prepare('DELETE FROM mahasiswa WHERE id = ?');
        $statement->execute([$id]);
        return $statement->rowCount() === 1;
    }

    public function tersedia(int $id): bool
    {
        $statement = $this->database->prepare('SELECT 1 FROM mahasiswa WHERE id = ?');
        $statement->execute([$id]);
        return (bool) $statement->fetchColumn();
    }
}