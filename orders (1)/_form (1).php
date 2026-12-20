<div class="page-head"><h1><?= e($judulForm) ?></h1></div>
<div class="panel">
<form class="f" method="post" novalidate>
    <label for="id_customer">Pelanggan *</label>
    <select name="id_customer" id="id_customer">
        <option value="">-- Pilih pelanggan --</option>
        <?php foreach ($customers as $c): ?>
            <option value="<?= (int)$c['id_customer'] ?>" <?= (string)$data['id_customer'] === (string)$c['id_customer'] ? 'selected' : '' ?>><?= e($c['nama']) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['id_customer'])): ?><div class="err-text"><?= e($errors['id_customer']) ?></div><?php endif; ?>

    <label for="id_employee">Karyawan Pemroses *</label>
    <select name="id_employee" id="id_employee">
        <option value="">-- Pilih karyawan --</option>
        <?php foreach ($employees as $c): ?>
            <option value="<?= (int)$c['id_employee'] ?>" <?= (string)$data['id_employee'] === (string)$c['id_employee'] ? 'selected' : '' ?>><?= e($c['nama']) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['id_employee'])): ?><div class="err-text"><?= e($errors['id_employee']) ?></div><?php endif; ?>

    <label for="tanggal_order">Tanggal Order *</label>
    <input type="datetime-local" name="tanggal_order" id="tanggal_order" value="<?= e($data['tanggal_order']) ?>">
    <?php if (isset($errors['tanggal_order'])): ?><div class="err-text"><?= e($errors['tanggal_order']) ?></div><?php endif; ?>

    <label for="status_order">Status Order *</label>
    <select name="status_order" id="status_order">
        <?php foreach ($statusList as $s): ?>
            <?php $kunci = ($s === 'Selesai' && !$bolehSelesai); ?>
            <option value="<?= e($s) ?>" <?= $kunci ? 'disabled' : '' ?> <?= $data['status_order'] === $s ? 'selected' : '' ?>><?= e($s) ?><?= $kunci ? ' (butuh pembayaran Lunas)' : '' ?></option>
        <?php endforeach; ?>
    </select>
    <div class="hint">Status Selesai hanya bisa dipilih jika pembayaran pesanan sudah Lunas.</div>
    <?php if (isset($errors['status_order'])): ?><div class="err-text"><?= e($errors['status_order']) ?></div><?php endif; ?>

    <label for="catatan">Catatan</label>
    <textarea name="catatan" id="catatan"><?= e($data['catatan']) ?></textarea>

    <div class="form-actions">
        <button type="submit" class="btn">Simpan</button>
        <a class="btn gray" href="index.php">Batal</a>
    </div>
</form>
</div>
