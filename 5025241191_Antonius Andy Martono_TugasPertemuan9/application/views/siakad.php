<?php $this->load->view('header', ['judul' => 'SIAKAD']); ?>
<section class="hero compact">
    <p class="eyebrow">Sistem Informasi Akademik</p>
    <h1>SIAKAD</h1>
    <p>Kelola data mahasiswa dan lihat daftar mata kuliah serta Kartu Rencana Studi (KRS).</p>
    <div class="nav-links">
        <a href="#mahasiswa">Mahasiswa</a>
        <a href="#mata-kuliah">Mata kuliah</a>
        <a href="#krs">KRS</a>
    </div>
</section>

<?php if ($pesan !== ''): ?>
    <p class="notice" role="status"><?= html_escape($pesan) ?></p>
<?php endif; ?>

<section class="panel" id="mahasiswa">
    <h2>Mahasiswa <small><?= count($mahasiswa) ?> data</small></h2>
    <details <?= $idForm === null && $input !== [] ? 'open' : '' ?>>
        <summary>Tambah mahasiswa</summary>
        <?= form_open('siakad/tambah') ?>
        <?php $this->load->view('mahasiswa_fields', ['values' => $idForm === null ? $input : []]); ?>
        <button class="action" type="submit">Simpan mahasiswa</button>
        <?= form_close() ?>
    </details>
    <div class="table-scroll">
        <table>
            <thead><tr><th scope="col">NRP</th><th scope="col">Nama</th><th scope="col">Program studi</th><th scope="col">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($mahasiswa as $row): ?>
                <tr>
                    <td><?= html_escape($row['nrp']) ?></td>
                    <td><?= html_escape($row['nama']) ?></td>
                    <td><?= html_escape($row['prodi']) ?></td>
                    <td>
                        <details <?= $idForm === (int) $row['id'] ? 'open' : '' ?>>
                            <summary>Ubah</summary>
                            <?= form_open('siakad/ubah/' . $row['id']) ?>
                            <?php $this->load->view('mahasiswa_fields', [
                                'values' => $idForm === (int) $row['id'] ? $input : $row,
                            ]); ?>
                            <button class="action" type="submit">Simpan perubahan</button>
                            <?= form_close() ?>
                        </details>
                        <?= form_open('siakad/hapus/' . $row['id'], ['onsubmit' => "return confirm('Hapus mahasiswa ini beserta KRS terkait?');"]) ?>
                        <button class="danger" type="submit">Hapus</button>
                        <?= form_close() ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($mahasiswa === []): ?>
                <tr><td colspan="4">Belum ada data mahasiswa.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel" id="mata-kuliah">
    <h2>Mata kuliah <small><?= count($mataKuliah) ?> data</small></h2>
    <div class="table-scroll">
        <table>
            <thead><tr><th scope="col">Kode</th><th scope="col">Mata kuliah</th><th scope="col">SKS</th></tr></thead>
            <tbody>
            <?php foreach ($mataKuliah as $row): ?>
                <tr>
                    <td><?= html_escape($row['kode']) ?></td>
                    <td><?= html_escape($row['nama']) ?></td>
                    <td><?= html_escape($row['sks']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel" id="krs">
    <h2>Kartu Rencana Studi <small><?= count($krs) ?> data</small></h2>
    <div class="table-scroll">
        <table>
            <thead><tr><th scope="col">NRP</th><th scope="col">Mahasiswa</th><th scope="col">Mata kuliah</th><th scope="col">SKS</th><th scope="col">Semester</th></tr></thead>
            <tbody>
            <?php foreach ($krs as $row): ?>
                <tr>
                    <td><?= html_escape($row['nrp']) ?></td>
                    <td><?= html_escape($row['mahasiswa']) ?></td>
                    <td><?= html_escape($row['mata_kuliah']) ?></td>
                    <td><?= html_escape($row['sks']) ?></td>
                    <td><?= html_escape($row['semester']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($krs === []): ?>
                <tr><td colspan="5">Belum ada data KRS.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php $this->load->view('footer'); ?>