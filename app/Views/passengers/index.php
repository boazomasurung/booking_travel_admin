<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0" style="font-weight:600;">Daftar Penumpang</h6>
    <a href="/passengers/create" class="btn btn-primary-gradient"><i class="bi bi-plus-lg me-1"></i> Tambah Penumpang</a>
</div>
<div class="card table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>#</th><th>Nama</th><th>Telepon</th><th>Email</th><th>No. KTP</th><th>Gender</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($passengers as $i => $p) : ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= esc($p['name']) ?></td>
                            <td><?= esc($p['phone'] ?? '-') ?></td>
                            <td><?= esc($p['email'] ?? '-') ?></td>
                            <td><?= esc($p['id_number'] ?? '-') ?></td>
                            <td><span class="badge <?= $p['gender'] === 'L' ? 'bg-primary' : 'bg-pink' ?> badge-status" style="<?= $p['gender'] === 'P' ? 'background:#ec4899;' : '' ?>"><?= $p['gender'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></span></td>
                            <td>
                                <a href="/passengers/edit/<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <a href="/passengers/delete/<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus penumpang ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
