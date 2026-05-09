<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card table-card">
    <div class="card-header">
        <h6 class="mb-0" style="font-weight:600;">Edit Jadwal</h6>
    </div>
    <div class="card-body">
        <form action="/schedules/update/<?= $schedule['id'] ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Rute</label>
                    <select name="route_id" class="form-select" required>
                        <?php foreach ($routes as $r): ?>
                            <option value="<?= $r['id'] ?>" <?= old('route_id', $schedule['route_id']) == $r['id'] ? 'selected' : '' ?>>
                                <?= esc($r['origin']) ?> →
                                <?= esc($r['destination']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Kendaraan</label>
                    <input type="text" name="vehicle_name" class="form-control"
                        value="<?= old('vehicle_name', $schedule['vehicle_name']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Berangkat</label>
                    <input type="date" name="departure_date" class="form-control"
                        value="<?= old('departure_date', $schedule['departure_date']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jam Berangkat</label>
                    <input type="time" name="departure_time" class="form-control"
                        value="<?= old('departure_time', $schedule['departure_time']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kapasitas Kursi</label>
                    <input type="number" name="seat_capacity" class="form-control"
                        value="<?= old('seat_capacity', $schedule['seat_capacity']) ?>" min="1" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kursi Tersedia</label>
                    <input type="number" name="available_seats" class="form-control"
                        value="<?= old('available_seats', $schedule['available_seats']) ?>" min="0" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active" <?= old('status', $schedule['status']) === 'active' ? 'selected' : '' ?>
                            >Active</option>
                        <option value="cancelled" <?= old('status', $schedule['status']) === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        <option value="completed" <?= old('status', $schedule['status']) === 'completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i>
                    Update</button>
                <a href="/schedules" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>