<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<h1>Create New User</h1>

<form action="/users/store" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="form-group">
        <label>Username *</label>
        <input type="text" name="username" class="form-control" value="<?= old('username') ?>" required autocomplete="off">
        <?php if(session()->has('errors') && isset(session('errors')['username'])): ?>
            <div class="field-error-msg"><?= session('errors')['username'] ?></div>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label>Email Address *</label>
        <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required autocomplete="off">
        <?php if(session()->has('errors') && isset(session('errors')['email'])): ?>
            <div class="field-error-msg"><?= session('errors')['email'] ?></div>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label>Profile Picture <span style="font-weight: normal; color: #64748b;">(Optional)</span></label>
        <div class="form-file-container">
            <input type="file" name="avatar" class="form-file-input" accept="image/jpeg,image/png,image/webp">
            <small class="help-text">Max size 2MB. Accepted formats: JPG, PNG, WebP</small>
        </div>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-success">Create User</button>
        <a href="/users" class="btn btn-outline">Cancel</a>
    </div>
</form>

<?= $this->endSection() ?>