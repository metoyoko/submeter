<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .badge-superadmin {
        background: linear-gradient(135deg, #7c3aed 0%, #9333ea 100%);
        color: #ffffff;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    .badge-admin {
        background: #2563eb;
        color: #ffffff;
        font-weight: 600;
    }
    .badge-user {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        font-weight: 600;
    }
</style>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 animate-fade-in">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="fs-4 text-primary"><i class="bi bi-shield-lock-fill"></i></span>
            <h3 class="fw-bold text-dark mb-0">User & Role Management</h3>
        </div>
        <p class="text-muted small mb-0">
            Control platform access levels across <strong>Superadmin</strong>, <strong>Admin</strong>, and <strong>User</strong> roles.
        </p>
    </div>

    <div>
        <button class="btn btn-primary-custom rounded-pill px-4 shadow-sm w-100 w-sm-auto" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus-fill me-1"></i> Add New User
        </button>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4 animate-fade-in">
    <div class="col-6 col-lg-3">
        <div class="stat-card shadow-sm border-start border-4 border-primary">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total Accounts</span>
            <h3 class="fw-bold text-dark mb-0"><?= $stats['total_users'] ?></h3>
            <span class="text-muted small">Registered members</span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card shadow-sm border-start border-4 border-purple" style="border-left-color: #7c3aed !important;">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Superadmins</span>
            <h3 class="fw-bold mb-0" style="color: #7c3aed;"><?= $stats['superadmin_count'] ?></h3>
            <span class="text-muted small">Full system authority</span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card shadow-sm border-start border-4 border-info">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Admins</span>
            <h3 class="fw-bold text-info mb-0"><?= $stats['admin_count'] ?></h3>
            <span class="text-muted small">Platform managers</span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card shadow-sm border-start border-4 border-secondary">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Regular Users</span>
            <h3 class="fw-bold text-secondary mb-0"><?= $stats['user_count'] ?></h3>
            <span class="text-muted small">Landlords & property owners</span>
        </div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card card-custom shadow-sm border-0 mb-4 animate-fade-in">
    <div class="card-body p-3">
        <form action="<?= site_url('admin/users') ?>" method="GET" class="row g-2 align-items-center" data-no-spinner="true">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" value="<?= esc($search ?? '') ?>" placeholder="Search name or email...">
                </div>
            </div>
            <div class="col-6 col-md-4">
                <select class="form-select" name="role">
                    <option value="">All Roles</option>
                    <option value="superadmin" <?= ($roleFilter ?? '') === 'superadmin' ? 'selected' : '' ?>>Superadmin</option>
                    <option value="admin" <?= ($roleFilter ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="user" <?= ($roleFilter ?? '') === 'user' ? 'selected' : '' ?>>User</option>
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-fill rounded-pill">
                    Filter
                </button>
                <?php if (!empty($search) || !empty($roleFilter)): ?>
                    <a href="<?= site_url('admin/users') ?>" class="btn btn-outline-secondary rounded-pill" title="Reset Filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Users Table Card -->
<div class="card card-custom shadow-sm border-0 mb-4 animate-fade-in">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-people-fill me-2 text-primary"></i>System Users
            </h6>
        </div>
        <span class="badge bg-light text-dark border">
            Your Role: <strong class="text-uppercase"><?= esc($currentUserRole) ?></strong>
        </span>
    </div>

    <div class="card-body p-0">
        <?php if (empty($users)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                <h6 class="fw-bold text-dark">No users found</h6>
                <p class="small mb-0">Try clearing the search or role filter.</p>
            </div>
        <?php else: ?>
            <!-- Desktop Table View (Hidden on mobile) -->
            <div class="d-none d-md-block table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">User</th>
                            <th>Email</th>
                            <th>Assigned Role</th>
                            <th class="text-center">Submeters</th>
                            <th class="text-center">Bills Created</th>
                            <th>Joined Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="p-2 rounded-circle bg-light text-primary fw-bold" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                                            <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block">
                                                <?= esc($u['name']) ?>
                                                <?php if ((int)$u['id'] === (int)$currentUserId): ?>
                                                    <span class="badge bg-light text-primary border ms-1 small">You</span>
                                                <?php endif; ?>
                                            </strong>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted">
                                    <?= esc($u['email']) ?>
                                </td>
                                <td>
                                    <?php if ($u['role'] === 'superadmin'): ?>
                                        <span class="badge badge-superadmin rounded-pill px-3 py-1">
                                            <i class="bi bi-shield-fill-check me-1"></i> Superadmin
                                        </span>
                                    <?php elseif ($u['role'] === 'admin'): ?>
                                        <span class="badge badge-admin rounded-pill px-3 py-1">
                                            <i class="bi bi-shield-shaded me-1"></i> Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-user rounded-pill px-3 py-1">
                                            <i class="bi bi-person me-1"></i> User
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border"><?= $u['submeter_count'] ?> submeter(s)</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border"><?= $u['cycle_count'] ?> cycle(s)</span>
                                </td>
                                <td class="text-muted small">
                                    <?= date('M d, Y', strtotime($u['created_at'])) ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <?php if ($currentUserRole === 'superadmin'): ?>
                                            <button class="btn btn-light btn-sm text-primary border" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#changeRoleModal<?= $u['id'] ?>"
                                                    title="Change Role">
                                                <i class="bi bi-arrow-repeat me-1"></i> Role
                                            </button>
                                        <?php endif; ?>

                                        <?php if ((int)$u['id'] !== (int)$currentUserId && ($currentUserRole === 'superadmin' || ($currentUserRole === 'admin' && $u['role'] === 'user'))): ?>
                                            <button class="btn btn-light btn-sm text-danger border" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteUserModal<?= $u['id'] ?>"
                                                    title="Delete User">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View (Optimized for small screens) -->
            <div class="d-md-none p-3">
                <div class="row g-3">
                    <?php foreach ($users as $u): ?>
                        <div class="col-12">
                            <div class="card border rounded-3 p-3 shadow-none bg-white">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark">
                                            <?= esc($u['name']) ?>
                                            <?php if ((int)$u['id'] === (int)$currentUserId): ?>
                                                <span class="badge bg-light text-primary border ms-1 small">You</span>
                                            <?php endif; ?>
                                        </h6>
                                        <small class="text-muted"><?= esc($u['email']) ?></small>
                                    </div>
                                    <div>
                                        <?php if ($u['role'] === 'superadmin'): ?>
                                            <span class="badge badge-superadmin rounded-pill px-2 py-1">Superadmin</span>
                                        <?php elseif ($u['role'] === 'admin'): ?>
                                            <span class="badge badge-admin rounded-pill px-2 py-1">Admin</span>
                                        <?php else: ?>
                                            <span class="badge badge-user rounded-pill px-2 py-1">User</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between bg-light p-2 rounded small mb-2">
                                    <span><?= $u['submeter_count'] ?> Submeters</span>
                                    <span><?= $u['cycle_count'] ?> Bills Created</span>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <small class="text-muted">Joined <?= date('M d, Y', strtotime($u['created_at'])) ?></small>
                                    <div class="btn-group">
                                        <?php if ($currentUserRole === 'superadmin'): ?>
                                            <button class="btn btn-outline-primary btn-sm px-3 rounded-pill me-1" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#changeRoleModal<?= $u['id'] ?>">
                                                <i class="bi bi-arrow-repeat me-1"></i> Role
                                            </button>
                                        <?php endif; ?>

                                        <?php if ((int)$u['id'] !== (int)$currentUserId && ($currentUserRole === 'superadmin' || ($currentUserRole === 'admin' && $u['role'] === 'user'))): ?>
                                            <button class="btn btn-outline-danger btn-sm px-3 rounded-pill" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteUserModal<?= $u['id'] ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Modals Loop -->
            <?php foreach ($users as $u): ?>
                <!-- Change Role Modal (Superadmin Only) -->
                <?php if ($currentUserRole === 'superadmin'): ?>
                    <div class="modal fade" id="changeRoleModal<?= $u['id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="<?= site_url('admin/users/role/' . $u['id']) ?>" method="POST">
                                    <?= csrf_field() ?>
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title fw-bold">Change Role: <?= esc($u['name']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <p class="text-muted small mb-3">
                                            Select the new permission role for <strong><?= esc($u['email']) ?></strong>:
                                        </p>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Role</label>
                                            <select class="form-select form-select-lg" name="role" required>
                                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>
                                                    User (Standard Landlord / Meter Owner)
                                                </option>
                                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>
                                                    Admin (User Management & Stats)
                                                </option>
                                                <option value="superadmin" <?= $u['role'] === 'superadmin' ? 'selected' : '' ?>>
                                                    Superadmin (Full Unrestricted System Authority)
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top bg-light">
                                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary-custom btn-sm rounded-pill px-4">Update Role</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Delete User Modal -->
                <div class="modal fade" id="deleteUserModal<?= $u['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <form action="<?= site_url('admin/users/delete/' . $u['id']) ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header border-bottom">
                                    <h5 class="modal-title fw-bold text-danger">Confirm Delete User</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <p class="mb-2">Are you sure you want to delete user <strong><?= esc($u['name']) ?> (<?= esc($u['email']) ?>)</strong>?</p>
                                    <div class="alert alert-danger mb-0 small">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                        This will permanently remove the user, their 2 main meters, submeters, and all billing history.
                                    </div>
                                </div>
                                <div class="modal-footer border-top bg-light">
                                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4">Delete Account</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination Footer -->
    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div class="card-footer bg-white border-top py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="text-muted small">
                Showing <?= count($users) ?> user(s) on this page
            </span>
            <div>
                <?= $pager->links('default', 'bootstrap5') ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="<?= site_url('admin/users/create') ?>" method="POST" autocomplete="off">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Add New System User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" placeholder="e.g. Maria Santos" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" placeholder="maria@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="modalPassword" name="password" required minlength="6" placeholder="Initial password">
                            <button class="btn btn-outline-secondary" type="button" id="toggleModalPasswordBtn" title="Toggle password visibility">
                                <i class="bi bi-eye" id="toggleModalPasswordIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Assign Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="role" required>
                            <option value="user" selected>User (Standard Landlord / Submeter Owner)</option>
                            <?php if ($currentUserRole === 'superadmin'): ?>
                                <option value="admin">Admin (User Manager)</option>
                                <option value="superadmin">Superadmin (Full Authority)</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom btn-sm rounded-pill px-4">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Modal password eye toggle
    const toggleBtn = document.getElementById('toggleModalPasswordBtn');
    const inputField = document.getElementById('modalPassword');
    const icon = document.getElementById('toggleModalPasswordIcon');

    if (toggleBtn && inputField && icon) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const isPassword = inputField.getAttribute('type') === 'password';
            inputField.setAttribute('type', isPassword ? 'text' : 'password');
            if (isPassword) {
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash', 'text-primary');
            } else {
                icon.classList.remove('bi-eye-slash', 'text-primary');
                icon.classList.add('bi-eye');
            }
        });
    }
</script>
<?= $this->endSection() ?>
