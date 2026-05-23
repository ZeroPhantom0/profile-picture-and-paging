<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<h1>Edit User</h1>

<form action="/users/update/<?= $user['id'] ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="form-group">
        <label>Username *</label>
        <input type="text" name="username" class="form-control" value="<?= old('username', $user['username']) ?>" required>
        <?php if(session()->has('errors') && isset(session('errors')['username'])): ?>
            <div class="field-error-msg"><?= session('errors')['username'] ?></div>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label>Email Address *</label>
        <input type="email" name="email" class="form-control" value="<?= old('email', $user['email']) ?>" required>
        <?php if(session()->has('errors') && isset(session('errors')['email'])): ?>
            <div class="field-error-msg"><?= session('errors')['email'] ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group" style="margin-top: 24px;">
        <label>User Avatar</label>
        
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px; background-color: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
            <?php if(!empty($user['avatar']) && file_exists(FCPATH . $user['avatar'])): ?>
                <img src="<?= base_url($user['avatar']) ?>" alt="Current Avatar" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover;">
            <?php else: ?>
                <div class="avatar-placeholder" style="width: 64px; height: 64px; font-size: 1.5rem;">
                    <?= strtoupper(substr($user['username'], 0, 1)) ?>
                </div>
            <?php endif; ?>
            <div>
                <span style="font-size: 0.85rem; font-weight: 600; color: #475569; display: block;">Current Image</span>
                <span style="font-size: 0.8rem; color: #64748b;">This asset will update instantly upon saving form changes.</span>
            </div>
        </div>

        <div class="form-file-container">
            <input type="file" name="avatar" class="form-file-input" accept="image/*">
            <small class="help-text">Accepted formats: JPG, PNG, GIF, WebP</small>
        </div>
        
        <?php if(session()->has('errors') && isset(session('errors')['avatar'])): ?>
            <div class="field-error-msg"><?= session('errors')['avatar'] ?></div>
        <?php endif; ?>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-success">Update User</button>
        <a href="/users" class="btn btn-outline">Cancel</a>
    </div>
</form>

<?= $this->endSection() ?>