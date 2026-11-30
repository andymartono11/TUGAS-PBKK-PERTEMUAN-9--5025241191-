<div class="fields">
    <label>NRP
        <input name="nrp" inputmode="numeric" pattern="[0-9]{10}" maxlength="10"
               required value="<?= html_escape($values['nrp'] ?? '') ?>">
    </label>
    <label>Nama
        <input name="nama" maxlength="100" required value="<?= html_escape($values['nama'] ?? '') ?>">
    </label>
    <label>Program studi
        <input name="prodi" maxlength="100" required value="<?= html_escape($values['prodi'] ?? '') ?>">
    </label>
</div>