<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card table-card">
    <div class="card-header">
        <h6 class="mb-0" style="font-weight:600;">Edit User</h6>
    </div>
    <div class="card-body">
        <form action="/users/update/<?= $user['id'] ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control"
                        value="<?= old('username', $user['username']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= old('email', $user['email']) ?>"
                        required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password <small class="text-muted">(kosongkan jika tidak
                            diubah)</small></label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="operator" <?= old('role', $user['role']) === 'operator' ? 'selected' : '' ?>
                            >Operator</option>
                        <option value="admin" <?= old('role', $user['role']) === 'admin' ? 'selected' : '' ?>>Admin
                        </option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i>
                    Update</button>
                <a href="/users" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>