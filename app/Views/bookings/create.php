<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card table-card">
    <div class="card-header">
        <h6 class="mb-0" style="font-weight:600;">Buat Booking Baru</h6>
    </div>
    <div class="card-body">
        <form action="/bookings/store" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jadwal Keberangkatan</label>
                    <select name="schedule_id" class="form-select" required>
                        <option value="">-- Pilih Jadwal --</option>
                        <?php foreach ($schedules as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= old('schedule_id') == $s['id'] ? 'selected' : '' ?>>
                                <?= esc($s['origin']) ?> →
                                <?= esc($s['destination']) ?> |
                                <?= date('d M Y', strtotime($s['departure_date'])) ?>
                                <?= date('H:i', strtotime($s['departure_time'])) ?> | Tersedia:
                                <?= $s['available_seats'] ?> kursi
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Penumpang</label>
                    <select name="passenger_id" class="form-select" required>
                        <option value="">-- Pilih Penumpang --</option>
                        <?php foreach ($passengers as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= old('passenger_id') == $p['id'] ? 'selected' : '' ?>>
                                <?= esc($p['name']) ?> (
                                <?= esc($p['phone'] ?? '-') ?>)
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jumlah Kursi</label>
                    <input type="number" name="seat_count" class="form-control" value="<?= old('seat_count', 1) ?>"
                        min="1" required>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i> Buat
                    Booking</button>
                <a href="/bookings" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>