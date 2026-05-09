<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0" style="font-weight:600;">Daftar Pembayaran</h6>
    <a href="/payments/create" class="btn btn-primary-gradient"><i class="bi bi-plus-lg me-1"></i> Catat Pembayaran</a>
</div>
<div class="card table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>#</th><th>Kode Booking</th><th>Penumpang</th><th>Jumlah</th><th>Metode</th><th>Referensi</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)) : ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pembayaran</td></tr>
                    <?php else : ?>
                        <?php foreach ($payments as $i => $p) : ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td class="fw-semibold"><?= esc($p['booking_code']) ?></td>
                                <td><?= esc($p['passenger_name']) ?></td>
                                <td>Rp <?= number_format($p['amount'], 0, ',', '.') ?></td>
                                <td><?= esc($p['payment_method']) ?></td>
                                <td><?= esc($p['reference_number'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $cls = match($p['status']) {
                                        'pending'  => 'bg-warning text-dark',
                                        'paid'     => 'bg-success',
                                        'failed'   => 'bg-danger',
                                        'refunded' => 'bg-info',
                                        default    => 'bg-secondary',
                                    };
                                    ?>
                                    <span class="badge badge-status <?= $cls ?>"><?= ucfirst($p['status']) ?></span>
                                </td>
                                <td>
                                    <a href="/payments/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <a href="/payments/delete/<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pembayaran ini?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
