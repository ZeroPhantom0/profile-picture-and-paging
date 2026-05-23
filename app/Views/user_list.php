<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<style>
    .header-block {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }
    .header-block h1 { margin-bottom: 0; }
    
    .search-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 24px;
    }
    .search-form {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    .search-input {
        flex: 1;
        min-width: 260px;
    }
    
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
    }
    th, td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }
    th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    tr:last-child td { border-bottom: none; }
    tr:hover { background-color: #f8fafc; }
    
    .action-cell {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .action-cell .btn {
        padding: 6px 12px;
        font-size: 0.85rem;
    }
    
    .pagination-wrapper {
        margin-top: 32px;
        display: flex;
        justify-content: center;
        width: 100%;
    }
</style>

<div class="header-block">
    <h1>Users</h1>
    <a href="/users/create" class="btn btn-success">+ Add New User</a>
</div>

<div class="search-card">
    <form method="get" action="/users" class="search-form">
        <input type="text" name="search" class="form-control search-input" placeholder="Search by username or email..." value="<?= esc($search ?? '') ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if(isset($search) && $search): ?>
            <a href="/users" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th style="width: 80px;">Avatar</th>
                <th>Username</th>
                <th>Email</th>
                <th>Created At</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($users)): ?>
                <?php foreach($users as $user): ?>
                <tr>
                    <td>
                        <?php if(!empty($user['avatar']) && file_exists(FCPATH . $user['avatar'])): ?>
                            <img src="<?= base_url($user['avatar']) ?>" class="avatar" alt="Avatar">
                        <?php else: ?>
                            <div class="avatar-placeholder">
                                <?= strtoupper(substr($user['username'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight: 500; color: #0f172a;"><?= esc($user['username']) ?></td>
                    <td style="color: #475569;"><?= esc($user['email']) ?></td>
                    <td style="color: #64748b;"><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <div class="action-cell" style="justify-content: flex-end;">
                            <a href="/users/edit/<?= $user['id'] ?>" class="btn btn-outline">Edit</a>
                            <a href="/users/delete/<?= $user['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b; padding: 32px 16px;">No users found matching your criteria.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if (isset($pager)): ?>
<div class="pagination-wrapper">
    <?= $pager->links() ?>
</div>
<?php endif; ?>

<?= $this->endSection() ?>