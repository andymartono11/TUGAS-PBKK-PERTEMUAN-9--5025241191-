<?php $this->load->view('header', ['judul' => 'Biodata']); ?>
<section class="hero">
    <p class="eyebrow">Implementasi Framework CodeIgniter</p>
    <h1>Selamat datang!</h1>
    <p>Halo, saya <?= html_escape($nama) ?>.</p>
    <dl class="profile">
        <div><dt>NRP</dt><dd><?= html_escape($nrp) ?></dd></div>
        <div><dt>Kelas</dt><dd><?= html_escape($kelas) ?></dd></div>
    </dl>
    <a class="action" href="<?= html_escape(site_url('siakad')) ?>">Buka SIAKAD →</a>
</section>
<?php $this->load->view('footer'); ?>