<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siakad extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form']);
        $this->load->model('Mahasiswa_model', 'dataAkademik');
    }

    public function index()
    {
        $messages = [
            'tambah' => 'Mahasiswa berhasil ditambahkan.',
            'ubah' => 'Mahasiswa berhasil diperbarui.',
            'hapus' => 'Mahasiswa berhasil dihapus.',
        ];
        $status = $this->input->get('status');
        $this->tampilkan(is_string($status) ? ($messages[$status] ?? '') : '');
    }

    public function tambah()
    {
        $this->simpan(null);
    }

    public function ubah($id)
    {
        $this->wajibPost();
        if (!$this->dataAkademik->tersedia((int) $id)) {
            show_404();
        }
        $this->simpan((int) $id);
    }

    public function hapus($id)
    {
        $this->wajibPost();
        if (!$this->dataAkademik->hapus((int) $id)) {
            show_404();
        }
        redirect('siakad?status=hapus', 'location', 303);
    }

    private function wajibPost(): void
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }
    }

    private function simpan(?int $id): void
    {
        $this->wajibPost();
        $data = [];
        foreach (['nrp', 'nama', 'prodi'] as $field) {
            $value = $this->input->post($field);
            $data[$field] = is_string($value) ? trim($value) : '';
        }

        if (!preg_match('/\A[0-9]{10}\z/', $data['nrp'])
            || $data['nama'] === '' || mb_strlen($data['nama']) > 100
            || $data['prodi'] === '' || mb_strlen($data['prodi']) > 100) {
            $this->gagal('Isi NRP dengan 10 angka serta nama dan program studi maksimal 100 karakter.', 422, $data, $id);
            return;
        }
        try {
            $this->dataAkademik->simpan($data, $id);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            $this->gagal('NRP sudah terdaftar. Gunakan NRP lain.', 409, $data, $id);
            return;
        }
        redirect('siakad?status=' . ($id === null ? 'tambah' : 'ubah'), 'location', 303);
    }

    private function gagal(string $pesan, int $status, array $data, ?int $id): void
    {
        $this->output->set_status_header($status);
        $this->tampilkan($pesan, $data, $id);
    }

    private function tampilkan(string $pesan, array $input = [], ?int $id = null): void
    {
        $this->load->view('siakad', [
            'mahasiswa' => $this->dataAkademik->mahasiswa(),
            'mataKuliah' => $this->dataAkademik->mataKuliah(),
            'krs' => $this->dataAkademik->krs(),
            'pesan' => $pesan,
            'input' => $input,
            'idForm' => $id,
        ]);
    }
}