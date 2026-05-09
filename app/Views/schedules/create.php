<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card table-card">
    <div class="card-header">
        <h6 class="mb-0" style="font-weight:600;">Tambah Jadwal Baru</h6>
    </div>
    <div class="card-body">
        <form action="/schedules/store" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Rute</label>
                    <select name="route_id" class="form-select" required>
                        <option value="">-- Pilih Rute --</option>
                        <?php foreach ($routes as $r): ?>
                            <option value="<?= $r['id'] ?>" <?= old('route_id') == $r['id'] ? 'selected' : '' ?>>
                                <?= esc($r['origin']) ?> →
                                <?= esc($r['destination']) ?> (Rp
                                <?= number_format($r['base_price'], 0, ',', '.') ?>)
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Kendaraan</label>
                    <input type="text" name="vehicle_name" class="form-control" value="<?= old('vehicle_name') ?>"
                        placeholder="Contoh: Bus Eksekutif A1" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Berangkat</label>
                    <input type="date" name="departure_date" class="form-control" value="<?= old('departure_date') ?>"
                        required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jam Berangkat</label>
                    <input type="time" name="departure_time" class="form-control" value="<?= old('departure_time') ?>"
                        required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kapasitas Kursi</label>
                    <input type="number" name="seat_capacity" class="form-control" value="<?= old('seat_capacity') ?>"
                        min="1" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active" <?= old('status') === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="cancelled" <?= old('status') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        <option value="completed" <?= old('status') === 'completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i>
                    Simpan</button>
                <a href="/schedules" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>