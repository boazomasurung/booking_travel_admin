<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card table-card">
    <div class="card-header">
        <h6 class="mb-0" style="font-weight:600;">Catat Pembayaran Baru</h6>
    </div>
    <div class="card-body">
        <form action="/payments/store" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Booking</label>
                    <select name="booking_id" class="form-select" required>
                        <option value="">-- Pilih Booking --</option>
                        <?php foreach ($bookings as $b): ?>
                            <option value="<?= $b['id'] ?>" <?= old('booking_id') == $b['id'] ? 'selected' : '' ?>>
                                <?= esc($b['booking_code']) ?> —
                                <?= esc($b['passenger_name']) ?> (Rp
                                <?= number_format($b['total_price'], 0, ',', '.') ?>)
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="Transfer Bank" <?= old('payment_method') === 'Transfer Bank' ? 'selected' : '' ?>
                            >Transfer Bank</option>
                        <option value="E-Wallet" <?= old('payment_method') === 'E-Wallet' ? 'selected' : '' ?>>E-Wallet
                        </option>
                        <option value="Cash" <?= old('payment_method') === 'Cash' ? 'selected' : '' ?>>Cash</option>
                        <option value="Kartu Kredit" <?= old('payment_method') === 'Kartu Kredit' ? 'selected' : '' ?>
                            >Kartu Kredit</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Referensi <small class="text-muted">(opsional)</small></label>
                    <input type="text" name="reference_number" class="form-control"
                        value="<?= old('reference_number') ?>" placeholder="Contoh: TRF-20260225-001">
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i> Simpan
                    Pembayaran</button>
                <a href="/payments" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>