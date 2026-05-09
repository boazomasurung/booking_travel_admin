<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0" style="font-weight:600;">Daftar Jadwal Keberangkatan</h6>
    <a href="/schedules/create" class="btn btn-primary-gradient"><i class="bi bi-plus-lg me-1"></i> Tambah Jadwal</a>
</div>
<div class="card table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>#</th><th>Rute</th><th>Tanggal</th><th>Jam</th><th>Kendaraan</th><th>Kursi</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $i => $s) : ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= esc($s['origin']) ?> → <?= esc($s['destination']) ?></td>
                            <td><?= date('d M Y', strtotime($s['departure_date'])) ?></td>
                            <td><?= date('H:i', strtotime($s['departure_time'])) ?></td>
                            <td><?= esc($s['vehicle_name']) ?></td>
                            <td><?= $s['available_seats'] ?>/<?= $s['seat_capacity'] ?></td>
                            <td>
                                <?php
                                $cls = match($s['status']) {
                                    'active'    => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    'completed' => 'bg-secondary',
                                    default     => 'bg-info',
                                };
                                ?>
                                <span class="badge badge-status <?= $cls ?>"><?= ucfirst($s['status']) ?></span>
                            </td>
                            <td>
                                <a href="/schedules/edit/<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <a href="/schedules/delete/<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus jadwal ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
