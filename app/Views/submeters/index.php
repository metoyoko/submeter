<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Navigation Pills for Electricity and Water -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 mb-md-4 animate-fade-in">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="fs-4 <?= $type === 'electricity' ? 'text-warning' : 'text-info' ?>">
                <i class="bi <?= $type === 'electricity' ? 'bi-lightning-charge-fill' : 'bi-droplet-fill' ?>"></i>
            </span>
            <h4 class="fw-bold text-dark mb-0"><?= ucfirst($type) ?> Submeters</h4>
        </div>
        <p class="text-muted small mb-0 d-none d-sm-block">
            Manage submeters connected to your main <?= $type ?> bill. Each submeter receives its calculated share plus equal discrepancy division.
        </p>
    </div>

    <div class="btn-group p-1 bg-white rounded-pill border shadow-sm w-100 w-sm-auto justify-content-center" role="group">
        <a href="<?= site_url('submeters/electricity') ?>" 
           class="btn btn-sm rounded-pill px-4 <?= $type === 'electricity' ? 'btn-warning text-dark fw-bold' : 'btn-light text-muted' ?>">
            <i class="bi bi-lightning-charge-fill me-1"></i> Electricity
        </a>
        <a href="<?= site_url('submeters/water') ?>" 
           class="btn btn-sm rounded-pill px-4 <?= $type === 'water' ? 'btn-info text-white fw-bold' : 'btn-light text-muted' ?>">
            <i class="bi bi-droplet-fill me-1"></i> Water
        </a>
    </div>
</div>

<!-- Main Meter Information Card -->
<div class="card card-custom shadow-sm border-0 mb-4 border-start border-4 <?= $type === 'electricity' ? 'border-warning' : 'border-info' ?> animate-fade-in">
    <div class="card-body p-3 p-md-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <span class="badge <?= $type === 'electricity' ? 'badge-elec' : 'badge-water' ?> text-uppercase mb-1">
                Main Meter
            </span>
            <h5 class="fw-bold text-dark mb-1"><?= esc($mainMeter['name']) ?></h5>
            <div class="text-muted small d-flex flex-wrap gap-2 gap-md-3">
                <span><i class="bi bi-tag me-1"></i>Measurement Unit: <strong><?= esc($mainMeter['unit']) ?></strong></span>
                <span><i class="bi bi-card-text me-1"></i>Account #: <strong><?= !empty($mainMeter['account_number']) ? esc($mainMeter['account_number']) : 'Not configured' ?></strong></span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 w-100 w-md-auto">
            <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 flex-fill flex-md-grow-0" data-bs-toggle="modal" data-bs-target="#editMainMeterModal">
                <i class="bi bi-pencil me-1"></i> Edit Main Meter
            </button>
            <a href="<?= site_url('billing/create/' . $type) ?>" class="btn <?= $type === 'electricity' ? 'btn-warning text-dark' : 'btn-info text-white' ?> btn-sm fw-semibold rounded-pill px-3 flex-fill flex-md-grow-0 shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> New Bill Cycle
            </a>
        </div>
    </div>
</div>

<!-- Submeters Management Section -->
<div class="card card-custom shadow-sm border-0 animate-fade-in">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-list-columns me-2 text-primary"></i>Configured Submeters (<?= $totalSubmeters ?? count($submeters) ?>)
            </h6>
        </div>
        <button class="btn btn-primary-custom btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#addSubmeterModal">
            <i class="bi bi-plus-lg me-1"></i> Add New Submeter
        </button>
    </div>

    <div class="card-body p-0">
        <?php if (empty($submeters)): ?>
            <div class="text-center py-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle p-4 mb-3" style="width:72px;height:72px;">
                    <i class="bi bi-speedometer fs-1 text-muted"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">No Submeters Configured Yet</h5>
                <p class="text-muted small mb-3">Add tenant rooms, units, or common areas to start dividing your utility bills.</p>
                <button class="btn btn-primary-custom btn-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addSubmeterModal">
                    <i class="bi bi-plus-lg me-1"></i> Add Your First Submeter
                </button>
            </div>
        <?php else: ?>
            <!-- Desktop Table View (Hidden on mobile) -->
            <div class="d-none d-md-block table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">Submeter Name</th>
                            <th>Description / Location</th>
                            <th>Status</th>
                            <th>Unit</th>
                            <th>Added On</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($submeters as $sub): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="p-2 rounded bg-light text-primary">
                                            <i class="bi bi-speedometer2"></i>
                                        </div>
                                        <strong class="text-dark"><?= esc($sub['name']) ?></strong>
                                    </div>
                                </td>
                                <td class="text-muted small">
                                    <?= !empty($sub['description']) ? esc($sub['description']) : '<span class="text-muted fst-italic">None</span>' ?>
                                </td>
                                <td>
                                    <?php if ($sub['status'] === 'active'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small">
                                    <?= esc($mainMeter['unit']) ?>
                                </td>
                                <td class="text-muted small">
                                    <?= date('M d, Y', strtotime($sub['created_at'])) ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <button class="btn btn-light btn-sm text-secondary border" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editSubmeterModal<?= $sub['id'] ?>"
                                                title="Edit submeter">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-light btn-sm text-danger border" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteSubmeterModal<?= $sub['id'] ?>"
                                                title="Delete submeter">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View (Optimized for phones) -->
            <div class="d-md-none p-3">
                <div class="row g-3">
                    <?php foreach ($submeters as $sub): ?>
                        <div class="col-12">
                            <div class="card border rounded-3 p-3 shadow-none bg-white">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="p-2 rounded bg-light text-primary">
                                            <i class="bi bi-speedometer2"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark"><?= esc($sub['name']) ?></h6>
                                            <small class="text-muted"><?= esc($mainMeter['unit']) ?> Submeter</small>
                                        </div>
                                    </div>
                                    <?php if ($sub['status'] === 'active'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2">Inactive</span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($sub['description'])): ?>
                                    <p class="text-muted small mb-2 bg-light p-2 rounded">
                                        <i class="bi bi-info-circle me-1"></i><?= esc($sub['description']) ?>
                                    </p>
                                <?php endif; ?>

                                <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-1">
                                    <span class="text-muted small">
                                        Added: <?= date('M d, Y', strtotime($sub['created_at'])) ?>
                                    </span>
                                    <div class="btn-group">
                                        <button class="btn btn-outline-secondary btn-sm px-3 rounded-pill me-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editSubmeterModal<?= $sub['id'] ?>">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm px-3 rounded-pill" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteSubmeterModal<?= $sub['id'] ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Modals Loop -->
            <?php foreach ($submeters as $sub): ?>
                <!-- Edit Submeter Modal -->
                <div class="modal fade" id="editSubmeterModal<?= $sub['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <form action="<?= site_url('submeters/update/' . $sub['id']) ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header border-bottom">
                                    <h5 class="modal-title fw-bold">Edit Submeter: <?= esc($sub['name']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Submeter Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" value="<?= esc($sub['name']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Description / Notes</label>
                                        <input type="text" class="form-control" name="description" value="<?= esc($sub['description'] ?? '') ?>" placeholder="e.g. Unit 201, 2nd Floor">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Status</label>
                                        <select class="form-select" name="status">
                                            <option value="active" <?= $sub['status'] === 'active' ? 'selected' : '' ?>>Active (Included in bills)</option>
                                            <option value="inactive" <?= $sub['status'] === 'inactive' ? 'selected' : '' ?>>Inactive (Paused)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer border-top bg-light">
                                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary-custom btn-sm rounded-pill px-3">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Delete Submeter Modal -->
                <div class="modal fade" id="deleteSubmeterModal<?= $sub['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow">
                            <form action="<?= site_url('submeters/delete/' . $sub['id']) ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header border-bottom">
                                    <h5 class="modal-title fw-bold text-danger">Delete Submeter</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <p class="mb-1">Are you sure you want to delete submeter <strong>"<?= esc($sub['name']) ?>"</strong>?</p>
                                    <p class="small text-danger mb-0">Past billing cycle items for this submeter will be removed.</p>
                                </div>
                                <div class="modal-footer border-top bg-light">
                                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Confirm Delete</button>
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
                Showing <?= count($submeters) ?> of <?= $totalSubmeters ?> submeter(s)
            </span>
            <div>
                <?= $pager->links('default', 'bootstrap5') ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Add Submeter Modal -->
<div class="modal fade" id="addSubmeterModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="<?= site_url('submeters/' . $type) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Add New <?= ucfirst($type) ?> Submeter</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Submeter Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" placeholder="e.g. Unit 101, Apartment A, Garage" required>
                        <div class="form-text small">Give this submeter an identifiable name or tenant room number.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description / Notes (Optional)</label>
                        <input type="text" class="form-control" name="description" placeholder="e.g. Tenant: Michael, Ground floor left">
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom btn-sm rounded-pill px-4">Create Submeter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Main Meter Modal -->
<div class="modal fade" id="editMainMeterModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="<?= site_url('submeters/main-meter/update/' . $mainMeter['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Update Main <?= ucfirst($type) ?> Meter</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Main Meter Label</label>
                        <input type="text" class="form-control" name="name" value="<?= esc($mainMeter['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Utility Account / Meter Number</label>
                        <input type="text" class="form-control" name="account_number" value="<?= esc($mainMeter['account_number'] ?? '') ?>" placeholder="e.g. Meralco 12345678 or Manila Water 98765432">
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom btn-sm rounded-pill px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
