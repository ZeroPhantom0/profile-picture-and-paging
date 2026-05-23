<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<style>
    .profile-card {
        text-align: center;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 32px 16px;
        margin-bottom: 32px;
    }
    
    .profile-card img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        margin-bottom: 16px;
    }
    
    .profile-card .avatar-placeholder {
        width: 120px;
        height: 120px;
        font-size: 3rem;
        margin: 0 auto 16px auto;
        border: 4px solid #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }

    .profile-card h2 {
        font-size: 1.5rem;
        color: #0f172a;
        margin-bottom: 4px;
    }

    .profile-meta {
        font-size: 0.9rem;
        color: #64748b;
        margin-top: 2px;
    }
    
    .upload-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 16px;
    }
</style>

<h1>User Profile</h1>

<div class="profile-card">
    <?php if(!empty($user['avatar']) && file_exists(FCPATH . $user['avatar'])): ?>
        <img src="<?= base_url($user['avatar']) ?>" alt="Profile Picture">
    <?php else: ?>
        <div class="avatar-placeholder">
            <?= strtoupper(substr($user['username'], 0, 1)) ?>
        </div>
    <?php endif; ?>
    
    <h2><?= esc($user['username']) ?></h2>
    <div class="profile-meta"><strong>Email:</strong> <?= esc($user['email']) ?></div>
    <div class="profile-meta"><strong>Member since:</strong> <?= date('F d, Y', strtotime($user['created_at'])) ?></div>
</div>

<h3 class="upload-section-title">Update Profile Picture</h3>

<form action="/users/uploadAvatar/<?= $user['id'] ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="form-group">
        <div class="form-file-container">
            <input type="file" name="avatar" class="form-file-input" accept="image/jpeg,image/png,image/webp" required>
            <small class="help-text">Recommended scale: Square resolution (e.g., 500x500px). Max size 2MB.</small>
        </div>
        <?php if(session()->has('errors') && isset(session('errors')['avatar'])): ?>
            <div class="field-error-msg"><?= session('errors')['avatar'] ?></div>
        <?php endif; ?>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-success">Upload Picture</button>
        <a href="/users" class="btn btn-outline">Back to List</a>
    </div>
</form>

<?= $this->endSection() ?>