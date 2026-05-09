<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card table-card">
    <div class="card-header">
        <h6 class="mb-0" style="font-weight:600;">Edit Pembayaran</h6>
    </div>
    <div class="card-body">
        <form action="/payments/update/<?= $payment['id'] ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Booking</label>
                    <select name="booking_id" class="form-select" disabled>
                        <?php foreach ($bookings as $b): ?>
                            <option value="<?= $b['id'] ?>" <?= $payment['booking_id'] == $b['id'] ? 'selected' : '' ?>>
                                <?= esc($b['booking_code']) ?> —
                                <?= esc($b['passenger_name']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="text" class="form-control"
                        value="Rp <?= number_format($payment['amount'], 0, ',', '.') ?>" disabled>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select" required>
                        <?php foreach (['Transfer Bank', 'E-Wallet', 'Cash', 'Kartu Kredit'] as $m): ?>
                            <option value="<?= $m ?>" <?= old('payment_method', $payment['payment_method']) === $m ? 'selected' : '' ?>>
                                <?= $m ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Nomor Referensi</label>
                    <input type="text" name="reference_number" class="form-control"
                        value="<?= old('reference_number', $payment['reference_number']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <?php foreach (['pending', 'paid', 'failed', 'refunded'] as $st): ?>
                            <option value="<?= $st ?>" <?= old('status', $payment['status']) === $st ? 'selected' : '' ?>>
                                <?= ucfirst($st) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i>
                    Update</button>
                <a href="/payments" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>