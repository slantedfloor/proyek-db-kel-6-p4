<div class="page-head"><h1><?= e($judulForm) ?></h1></div>
<div class="panel">
<form class="f" method="post" novalidate>
    <label for="id_order">Pesanan *</label>
    <select name="id_order" id="id_order">
        <option value="">-- Pilih pesanan --</option>
        <?php foreach ($orders as $o): ?>
            <option value="<?= (int)$o['id_order'] ?>" <?= (string)$data['id_order'] === (string)$o['id_order'] ? 'selected' : '' ?>>
                #<?= e($o['id_order']) ?> - <?= e($o['nama']) ?> (<?= rupiah($o['total']) ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <div class="hint">Satu pesanan hanya boleh punya satu pembayaran (relasi 1:1).</div>
    <?php if (isset($errors['id_order'])): ?><div class="err-text"><?= e($errors['id_order']) ?></div><?php endif; ?>

    <label for="jumlah">Jumlah (Rp) *</label>
    <input type="number" name="jumlah" id="jumlah" min="0" step="any" value="<?= e($data['jumlah']) ?>">
    <?php if (isset($errors['jumlah'])): ?><div class="err-text"><?= e($errors['jumlah']) ?></div><?php endif; ?>

    <label for="metode_pembayaran">Metode Pembayaran *</label>
    <input type="text" name="metode_pembayaran" id="metode_pembayaran" maxlength="20" list="metode" value="<?= e($data['metode_pembayaran']) ?>">
    <datalist id="metode">
        <option value="Tunai"><option value="Transfer"><option value="QRIS"><option value="GoPay"><option value="GoFood">
    </datalist>
    <?php if (isset($errors['metode_pembayaran'])): ?><div class="err-text"><?= e($errors['metode_pembayaran']) ?></div><?php endif; ?>

    <label for="status">Status *</label>
    <select name="status" id="status">
        <option value="Pending" <?= $data['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
        <option value="Lunas" <?= $data['status'] === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
    </select>
    <?php if (isset($errors['status'])): ?><div class="err-text"><?= e($errors['status']) ?></div><?php endif; ?>

    <label for="tanggal_bayar">Tanggal Bayar</label>
    <input type="datetime-local" name="tanggal_bayar" id="tanggal_bayar" value="<?= e($data['tanggal_bayar']) ?>">
    <div class="hint">Wajib diisi jika status Lunas. Dikosongkan otomatis jika status Pending.</div>
    <?php if (isset($errors['tanggal_bayar'])): ?><div class="err-text"><?= e($errors['tanggal_bayar']) ?></div><?php endif; ?>

    <div class="form-actions">
        <button type="submit" class="btn">Simpan</button>
        <a class="btn gray" href="index.php">Batal</a>
    </div>
</form>
</div>
