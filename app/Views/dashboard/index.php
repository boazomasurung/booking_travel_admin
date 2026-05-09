<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(99,102,241,0.1); color:#6366f1;">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:0.75rem; font-weight:500;">Total Booking</div>
                        <div style="font-size:1.35rem; font-weight:700; color:#1e293b;">
                            <?= $total_bookings ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(245,158,11,0.1); color:#f59e0b;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:0.75rem; font-weight:500;">Pending</div>
                        <div style="font-size:1.35rem; font-weight:700; color:#1e293b;">
                            <?= $pending_bookings ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.1); color:#10b981;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:0.75rem; font-weight:500;">Pendapatan</div>
                        <div style="font-size:1.1rem; font-weight:700; color:#1e293b;">Rp
                            <?= number_format($total_revenue, 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(236,72,153,0.1); color:#ec4899;">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:0.75rem; font-weight:500;">Penumpang</div>
                        <div style="font-size:1.35rem; font-weight:700; color:#1e293b;">
                            <?= $total_passengers ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(14,165,233,0.1); color:#0ea5e9;">
                        <i class="bi bi-signpost-split"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:0.75rem; font-weight:500;">Rute</div>
                        <div style="font-size:1.35rem; font-weight:700; color:#1e293b;">
                            <?= $total_routes ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:rgba(168,85,247,0.1); color:#a855f7;">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <div>
                        <div class="text-muted" style="font-size:0.75rem; font-weight:500;">Jadwal</div>
                        <div style="font-size:1.35rem; font-weight:700; color:#1e293b;">
                            <?= $total_schedules ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0" style="font-weight:600; color:#1e293b;">Booking Terbaru</h6>
        <a href="/bookings" class="btn btn-sm btn-primary-gradient">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Penumpang</th>
                        <th>Rute</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent_bookings)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada booking</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recent_bookings as $b): ?>
                            <tr>
                                <td><span class="fw-semibold">
                                        <?= esc($b['booking_code']) ?>
                                    </span></td>
                                <td>
                                    <?= esc($b['passenger_name']) ?>
                                </td>
                                <td>
                                    <?= esc($b['origin']) ?> →
                                    <?= esc($b['destination']) ?>
                                </td>
                                <td>Rp
                                    <?= number_format($b['total_price'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'pending' => 'bg-warning text-dark',
                                        'confirmed' => 'bg-primary',
                                        'completed' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                    ];
                                    $cls = $statusColors[$b['status']] ?? 'bg-secondary';
                                    ?>
                                    <span class="badge badge-status <?= $cls ?>">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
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