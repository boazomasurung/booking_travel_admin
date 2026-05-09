<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card table-card">
    <div class="card-header">
        <h6 class="mb-0" style="font-weight:600;">Tambah Rute Baru</h6>
    </div>
    <div class="card-body">
        <form action="/routes/store" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kota Asal</label>
                    <input type="text" name="origin" class="form-control" value="<?= old('origin') ?>"
                        placeholder="Contoh: Jakarta" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kota Tujuan</label>
                    <input type="text" name="destination" class="form-control" value="<?= old('destination') ?>"
                        placeholder="Contoh: Bandung" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jarak (km)</label>
                    <input type="number" name="distance_km" class="form-control" value="<?= old('distance_km') ?>"
                        min="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Dasar (Rp)</label>
                    <input type="number" name="base_price" class="form-control" value="<?= old('base_price') ?>" min="1"
                        required>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i>
                    Simpan</button>
                <a href="/routes" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>