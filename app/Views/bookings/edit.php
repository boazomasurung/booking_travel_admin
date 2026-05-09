<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card table-card">
    <div class="card-header">
        <h6 class="mb-0" style="font-weight:600;">Edit Booking —
            <?= esc($booking['booking_code']) ?>
        </h6>
    </div>
    <div class="card-body">
        <form action="/bookings/update/<?= $booking['id'] ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Booking</label>
                    <input type="text" class="form-control" value="<?= esc($booking['booking_code']) ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Total Harga</label>
                    <input type="text" class="form-control"
                        value="Rp <?= number_format($booking['total_price'], 0, ',', '.') ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah Kursi</label>
                    <input type="text" class="form-control" value="<?= $booking['seat_count'] ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <?php foreach (['pending', 'confirmed', 'cancelled', 'completed'] as $st): ?>
                            <option value="<?= $st ?>" <?= old('status', $booking['status']) === $st ? 'selected' : '' ?>>
                                <?= ucfirst($st) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i> Update
                    Status</button>
                <a href="/bookings" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>