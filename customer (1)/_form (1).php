<div class="page-head"><h1><?= e($judulForm) ?></h1></div>
<div class="panel">
<form class="f" method="post" novalidate>
    <label for="nama">Nama *</label>
    <input type="text" name="nama" id="nama" maxlength="100" value="<?= e($data['nama']) ?>">
    <?php if (isset($errors['nama'])): ?><div class="err-text"><?= e($errors['nama']) ?></div><?php endif; ?>

    <label for="no_wa">No. WhatsApp *</label>
    <input type="text" name="no_wa" id="no_wa" maxlength="20" value="<?= e($data['no_wa']) ?>" placeholder="08123456789">
    <?php if (isset($errors['no_wa'])): ?><div class="err-text"><?= e($errors['no_wa']) ?></div><?php endif; ?>

    <label for="alamat">Alamat</label>
    <textarea name="alamat" id="alamat"><?= e($data['alamat']) ?></textarea>

    <div class="form-actions">
        <button type="submit" class="btn">Simpan</button>
        <a class="btn gray" href="index.php">Batal</a>
    </div>
</form>
</div>
