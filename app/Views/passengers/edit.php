<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card table-card">
    <div class="card-header">
        <h6 class="mb-0" style="font-weight:600;">Edit Penumpang</h6>
    </div>
    <div class="card-body">
        <form action="/passengers/update/<?= $passenger['id'] ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="<?= old('name', $passenger['name']) ?>"
                        required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. KTP / ID</label>
                    <input type="text" name="id_number" class="form-control"
                        value="<?= old('id_number', $passenger['id_number']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" class="form-control"
                        value="<?= old('phone', $passenger['phone']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= old('email', $passenger['email']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="L" <?= old('gender', $passenger['gender']) === 'L' ? 'selected' : '' ?>>Laki-laki
                        </option>
                        <option value="P" <?= old('gender', $passenger['gender']) === 'P' ? 'selected' : '' ?>>Perempuan
                        </option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control"
                        rows="2"><?= old('address', $passenger['address']) ?></textarea>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-gradient"><i class="bi bi-check-lg me-1"></i>
                    Update</button>
                <a href="/passengers" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>