<?php
$currentUrl = current_url();
$menu = [
    ['url' => '/dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
    ['url' => '/bookings', 'icon' => 'bi-ticket-perforated', 'label' => 'Booking'],
    ['url' => '/payments', 'icon' => 'bi-credit-card', 'label' => 'Pembayaran'],
    ['url' => '/schedules', 'icon' => 'bi-calendar-event', 'label' => 'Jadwal'],
    ['url' => '/routes', 'icon' => 'bi-signpost-split', 'label' => 'Rute'],
    ['url' => '/passengers', 'icon' => 'bi-people', 'label' => 'Penumpang'],
    ['url' => '/users', 'icon' => 'bi-person-gear', 'label' => 'Users'],
];
?>
<div class="sidebar">
    <div class="brand">
        <h4><i class="bi bi-bus-front me-2"></i>Travel Admin</h4>
        <small>Booking Management System</small>
    </div>
    <nav class="mt-3">
        <?php foreach ($menu as $item): ?>
            <a href="<?= $item['url'] ?>" class="nav-link <?= str_contains($currentUrl, $item['url']) ? 'active' : '' ?>">
                <i class="bi <?= $item['icon'] ?>"></i>
                <?= $item['label'] ?>
            </a>
        <?php endforeach ?>
    </nav>
</div>