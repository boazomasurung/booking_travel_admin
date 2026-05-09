<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0" style="font-weight:600;">Daftar Rute Perjalanan</h6>
    <a href="/routes/create" class="btn btn-primary-gradient"><i class="bi bi-plus-lg me-1"></i> Tambah Rute</a>
</div>
<div class="card table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Asal</th>
                        <th>Tujuan</th>
                        <th>Jarak (km)</th>
                        <th>Harga Dasar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($routes as $i => $r): ?>
                        <tr>
                            <td>
                                <?= $i + 1 ?>
                            </td>
                            <td class="fw-semibold">
                                <?= esc($r['origin']) ?>
                            </td>
                            <td class="fw-semibold">
                                <?= esc($r['destination']) ?>
                            </td>
                            <td>
                                <?= number_format($r['distance_km']) ?> km
                            </td>
                            <td>Rp
                                <?= number_format($r['base_price'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <a href="/routes/edit/<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary"><i
                                        class="bi bi-pencil"></i></a>
                                <a href="/routes/delete/<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Hapus rute ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>