<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0" style="font-weight:600;">Daftar Booking</h6>
    <a href="/bookings/create" class="btn btn-primary-gradient"><i class="bi bi-plus-lg me-1"></i> Buat Booking</a>
</div>
<div class="card table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>#</th><th>Kode</th><th>Penumpang</th><th>Rute</th><th>Kursi</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)) : ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data booking</td></tr>
                    <?php else : ?>
                        <?php foreach ($bookings as $i => $b) : ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><span class="fw-semibold"><?= esc($b['booking_code']) ?></span></td>
                                <td><?= esc($b['passenger_name']) ?></td>
                                <td><?= esc($b['origin']) ?> → <?= esc($b['destination']) ?></td>
                                <td><?= $b['seat_count'] ?></td>
                                <td>Rp <?= number_format($b['total_price'], 0, ',', '.') ?></td>
                                <td>
                                    <?php
                                    $cls = match($b['status']) {
                                        'pending'   => 'bg-warning text-dark',
                                        'confirmed' => 'bg-primary',
                                        'completed' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                        default     => 'bg-secondary',
                                    };
                                    ?>
                                    <span class="badge badge-status <?= $cls ?>"><?= ucfirst($b['status']) ?></span>
                                </td>
                                <td>
                                    <a href="/bookings/edit/<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <a href="/bookings/delete/<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus booking ini?')"><i class="bi bi-trash"></i></a>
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
