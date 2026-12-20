<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../sinkron.php';

$statusList = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];

$resCust = pg_query($conn, "SELECT id_customer, nama FROM customer ORDER BY nama");
$customers = $resCust ? (pg_fetch_all($resCust) ?: []) : [];

$resEmp = pg_query($conn, "SELECT id_employee, nama FROM employee ORDER BY nama");
$employees = $resEmp ? (pg_fetch_all($resEmp) ?: []) : [];

$resVar = pg_query($conn, "
    SELECT v.id_product, v.kondisi, p.nama_produk, v.ukuran_porsi, v.harga, v.stok
    FROM product_variant v
    JOIN product p ON p.id_product = v.id_product
    WHERE p.status_aktif = TRUE
    ORDER BY p.nama_produk ASC, v.kondisi ASC
");
$varianList = $resVar ? (pg_fetch_all($resVar) ?: []) : [];

$data = [
    'id_customer'   => '',
    'id_employee'   => (string)(pengguna()['id_employee'] ?? ''),
    'tanggal_order' => date('Y-m-d\TH:i'),
    'status_order'  => 'Pending',
    'catatan'       => '',
];
$itemRows = [['varian' => '', 'kuantitas' => '1']];
$errors = [];
$bolehSelesai = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) {
        $data[$k] = trim($_POST[$k] ?? '');
    }

    if ($data['id_customer'] === '' || !ctype_digit($data['id_customer'])) $errors['id_customer'] = 'Pelanggan wajib dipilih.';
    if ($data['id_employee'] === '' || !ctype_digit($data['id_employee'])) $errors['id_employee'] = 'Karyawan wajib dipilih.';
    if ($data['tanggal_order'] === '' || !strtotime($data['tanggal_order'])) $errors['tanggal_order'] = 'Tanggal order wajib diisi.';
    if (!in_array($data['status_order'], $statusList, true)) $errors['status_order'] = 'Status tidak valid.';
    elseif ($data['status_order'] === 'Selesai') $errors['status_order'] = 'Pesanan baru belum punya pembayaran Lunas, status Selesai belum bisa dipilih.';

    $postVarian = $_POST['varian'] ?? [];
    $postQty    = $_POST['kuantitas'] ?? [];
    $itemRows   = [];
    $aggregated = [];

    foreach ($postVarian as $idx => $rawVar) {
        $vStr = trim((string)$rawVar);
        $qStr = trim((string)($postQty[$idx] ?? ''));
        $itemRows[] = ['varian' => $vStr, 'kuantitas' => $qStr];

        if ($vStr === '' && ($qStr === '' || $qStr === '1')) {
            continue;
        }

        $parts = explode('|', $vStr, 2);
        $idProd = $parts[0] ?? '';
        $kondisi = $parts[1] ?? '';

        if (!ctype_digit($idProd) || !in_array($kondisi, ['Matang', 'Frozen'], true)) {
            $errors['items'] = 'Pilih produk dan varian yang valid pada setiap baris.';
            break;
        }
        if (!ctype_digit($qStr) || (int)$qStr < 1) {
            $errors['items'] = 'Kuantitas setiap item minimal 1.';
            break;
        }

        $key = $idProd . '|' . $kondisi;
        $aggregated[$key] = ($aggregated[$key] ?? 0) + (int)$qStr;
    }

    if (empty($itemRows)) {
        $itemRows = [['varian' => '', 'kuantitas' => '1']];
    }
    if (!isset($errors['items']) && empty($aggregated)) {
        $errors['items'] = 'Minimal tambahkan 1 item produk ke dalam pesanan.';
    }

    if (!$errors) {
        pg_query($conn, 'BEGIN');
        $resOrder = pg_query_params($conn,
            "INSERT INTO orders (id_customer, id_employee, tanggal_order, status_order, catatan)
             VALUES ($1, $2, $3, $4, $5)
             RETURNING id_order",
            [
                (int)$data['id_customer'],
                (int)$data['id_employee'],
                date('Y-m-d H:i:s', strtotime($data['tanggal_order'])),
                $data['status_order'],
                $data['catatan'] === '' ? null : $data['catatan'],
            ]
        );

        $ok = false;
        $newId = 0;
        if ($resOrder && ($orderRow = pg_fetch_assoc($resOrder))) {
            $newId = (int)$orderRow['id_order'];
            $ok = true;
            $noBaris = 1;

            foreach ($aggregated as $key => $qty) {
                [$idProd, $kondisi] = explode('|', $key, 2);
                $resHarga = pg_query_params($conn,
                    "SELECT harga FROM product_variant WHERE id_product = $1 AND kondisi = $2",
                    [(int)$idProd, $kondisi]
                );
                $vRow = $resHarga ? pg_fetch_assoc($resHarga) : false;

                if (!$vRow) {
                    $ok = false;
                    break;
                }

                $insItem = pg_query_params($conn,
                    "INSERT INTO order_item (id_order, no_baris, id_product, kondisi, kuantitas, harga_saat_order)
                     VALUES ($1, $2, $3, $4, $5, $6)",
                    [$newId, $noBaris, (int)$idProd, $kondisi, $qty, $vRow['harga']]
                );
                if (!$insItem) {
                    $ok = false;
                    break;
                }
                $noBaris++;
            }
        }
        if ($ok) {
            pg_query($conn, 'COMMIT');
            header('Location: index.php?msg=' . urlencode("Pesanan #$newId beserta item berhasil ditambahkan."));
            exit;
        }

        $errors['db'] = pg_last_error($conn) ?: 'Gagal menyimpan item pesanan.';
        pg_query($conn, 'ROLLBACK');
    }
}

$judul = 'Tambah Pesanan';
$aktif = 'orders';
require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <h1>Tambah Pesanan</h1>
</div>
<?php if (isset($errors['db'])): ?><div class="flash err"><?= e($errors['db']) ?></div><?php endif; ?>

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

    <h2 class="sec">Item Pesanan *</h2>
    <?php if (isset($errors['items'])): ?><div class="err-text" style="margin-bottom:8px"><?= e($errors['items']) ?></div><?php endif; ?>

    <div id="item-list">
        <?php foreach ($itemRows as $row): ?>
        <div class="grid-form item-row" style="margin-bottom:10px">
            <div style="grid-column: span 2">
                <label>Produk & Varian</label>
                <select name="varian[]">
                    <option value="">-- Pilih produk --</option>
                    <?php foreach ($varianList as $v): ?>
                        <?php $val = (int)$v['id_product'] . '|' . $v['kondisi']; ?>
                        <option value="<?= e($val) ?>" <?= $row['varian'] === $val ? 'selected' : '' ?>>
                            <?= e($v['nama_produk']) ?> - <?= e($v['kondisi']) ?> (<?= e($v['ukuran_porsi']) ?>) — <?= rupiah($v['harga']) ?> [Stok: <?= e($v['stok']) ?>]
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Kuantitas</label>
                <input type="number" name="kuantitas[]" min="1" value="<?= e($row['kuantitas']) ?>">
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top:8px">
        <button type="button" class="btn gray" onclick="tambahBarisItem()">+ Tambah Baris Item</button>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Simpan Pesanan</button>
        <a class="btn gray" href="index.php">Batal</a>
    </div>
</form>
</div>

<script>
function tambahBarisItem() {
    const list = document.getElementById('item-list');
    const first = list.querySelector('.item-row');
    const clone = first.cloneNode(true);
    clone.querySelector('select').selectedIndex = 0;
    clone.querySelector('input[type="number"]').value = '1';
    list.appendChild(clone);
}
</script>
<?php require __DIR__ . '/../layout/footer.php'; ?>