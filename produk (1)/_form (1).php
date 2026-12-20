<div class="page-head"><h1><?= e($judulForm) ?></h1></div>
<div class="panel">
<form class="f" method="post" novalidate>
    <label for="nama_produk">Nama Produk *</label>
    <input type="text" name="nama_produk" id="nama_produk" maxlength="100" value="<?= e($data['nama_produk']) ?>">
    <?php if (isset($errors['nama_produk'])): ?><div class="err-text"><?= e($errors['nama_produk']) ?></div><?php endif; ?>

    <label for="deskripsi">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi"><?= e($data['deskripsi']) ?></textarea>

    <label for="status_aktif">Status *</label>
    <select name="status_aktif" id="status_aktif">
        <option value="t" <?= $data['status_aktif'] === 't' ? 'selected' : '' ?>>Aktif</option>
        <option value="f" <?= $data['status_aktif'] === 'f' ? 'selected' : '' ?>>Nonaktif</option>
    </select>

    <div class="form-actions">
        <button type="submit" class="btn">Simpan</button>
        <a class="btn gray" href="index.php">Batal</a>
    </div>
</form>
</div>
