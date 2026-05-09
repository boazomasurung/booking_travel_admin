<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="mb-0" style="font-weight:600;">Daftar Users</h6>
    <a href="/users/create" class="btn btn-primary-gradient"><i class="bi bi-plus-lg me-1"></i> Tambah User</a>
</div>
<div class="card table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $i => $u): ?>
                        <tr>
                            <td>
                                <?= $i + 1 ?>
                            </td>
                            <td class="fw-semibold">
                                <?= esc($u['username']) ?>
                            </td>
                            <td>
                                <?= esc($u['email']) ?>
                            </td>
                            <td><span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-info' ?> badge-status">
                                    <?= ucfirst($u['role']) ?>
                                </span></td>
                            <td>
                                <?= date('d M Y', strtotime($u['created_at'])) ?>
                            </td>
                            <td>
                                <a href="/users/edit/<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary"><i
                                        class="bi bi-pencil"></i></a>
                                <a href="/users/delete/<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Hapus user ini?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>