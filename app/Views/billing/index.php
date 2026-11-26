<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 mb-md-4 animate-fade-in">
    <div>
        <h4 class="fw-bold text-dark mb-0">
            <i class="bi bi-receipt text-primary me-2"></i>Billing Cycles History
        </h4>
        <p class="text-muted small mb-0 d-none d-sm-block">View all past computed utility statements and submeter payment statuses.</p>
    </div>

    <div class="d-none d-md-flex flex-wrap gap-2 w-100 w-sm-auto justify-content-start justify-content-sm-end">
        <a href="<?= site_url('billing/create/electricity') ?>" class="btn btn-warning text-dark fw-semibold rounded-pill px-3 shadow-sm flex-fill flex-sm-grow-0">
            <i class="bi bi-lightning-charge-fill me-1"></i> New Electricity Bill
        </a>
        <a href="<?= site_url('billing/create/water') ?>" class="btn btn-info text-white fw-semibold rounded-pill px-3 shadow-sm flex-fill flex-sm-grow-0">
            <i class="bi bi-droplet-fill me-1"></i> New Water Bill
        </a>
    </div>
</div>

<!-- Filter Pills -->
<div class="d-flex flex-wrap gap-2 mb-3 animate-fade-in">
    <a href="<?= site_url('billing') ?>" 
       class="btn btn-sm rounded-pill px-3 <?= empty($filterType) ? 'btn-dark' : 'btn-light border text-muted' ?>">
        All Bills (<?= $totalCycles ?? 0 ?>)
    </a>
    <a href="<?= site_url('billing?type=electricity') ?>" 
       class="btn btn-sm rounded-pill px-3 <?= $filterType === 'electricity' ? 'btn-warning text-dark fw-bold' : 'btn-light border text-muted' ?>">
        <i class="bi bi-lightning-charge-fill me-1"></i> Electricity Only
    </a>
    <a href="<?= site_url('billing?type=water') ?>" 
       class="btn btn-sm rounded-pill px-3 <?= $filterType === 'water' ? 'btn-info text-white fw-bold' : 'btn-light border text-muted' ?>">
        <i class="bi bi-droplet-fill me-1"></i> Water Only
    </a>
</div>

<div class="card card-custom shadow-sm border-0 animate-fade-in">
    <div class="card-body p-0">
        <?php if (empty($cycles)): ?>
            <div class="text-center py-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle p-4 mb-3" style="width:72px;height:72px;">
                    <i class="bi bi-file-earmark-spreadsheet fs-1 text-muted"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">No Billing Cycles Found</h5>
                <p class="text-muted small mb-3">
                    <?= !empty($filterType) ? 'No ' . ucfirst($filterType) . ' billing records found.' : 'When you receive your monthly bill, compute tenant shares here.' ?>
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= site_url('billing/create/electricity') ?>" class="btn btn-warning text-dark btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-circle me-1"></i> Create Electricity Bill
                    </a>
                    <a href="<?= site_url('billing/create/water') ?>" class="btn btn-info text-white btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-circle me-1"></i> Create Water Bill
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Desktop Table View -->
            <div class="d-none d-md-block table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">Billing Date</th>
                            <th>Cycle Name</th>
                            <th>Utility Type</th>
                            <th class="text-end">Main Bill Amount</th>
                            <th class="text-end">Main Consumption</th>
                            <th class="text-end">Rate / Unit</th>
                            <th class="text-end">Submeters</th>
                            <th class="text-end">Shared Discrepancy</th>
                            <th class="text-center pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cycles as $c): ?>
                            <tr>
                                <td class="ps-4 fw-medium text-dark">
                                    <?= date('M d, Y', strtotime($c['billing_date'])) ?>
                                    <?php if (!empty($c['due_date'])): ?>
                                        <div class="text-muted small">Due: <?= date('M d, Y', strtotime($c['due_date'])) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong class="text-dark"><?= esc($c['cycle_name']) ?></strong>
                                    <div class="text-muted small"><?= esc($c['meter_name']) ?></div>
                                    <?php if (($c['status'] ?? 'completed') === 'pending_readings'): ?>
                                        <span class="badge bg-warning text-dark rounded-pill px-2 py-1 mt-1" style="font-size: 0.7rem;">
                                            <i class="bi bi-clock-history me-1"></i>Readings Pending
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($c['meter_type'] === 'electricity'): ?>
                                        <span class="badge badge-elec"><i class="bi bi-lightning-charge-fill me-1"></i>Electricity</span>
                                    <?php else: ?>
                                        <span class="badge badge-water"><i class="bi bi-droplet-fill me-1"></i>Water</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    ₱<?= number_format($c['total_amount'], 2) ?>
                                </td>
                                <td class="text-end">
                                    <?= number_format($c['total_consumption'], 2) ?> <?= esc($c['meter_unit']) ?>
                                </td>
                                <td class="text-end text-muted small">
                                    ₱<?= number_format($c['effective_rate'], 4) ?> / <?= esc($c['meter_unit']) ?>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-light text-dark border"><?= $c['submeter_count'] ?> units</span>
                                </td>
                                <td class="text-end">
                                    <?php if (($c['status'] ?? 'completed') === 'pending_readings'): ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis">Pending</span>
                                    <?php else: ?>
                                        <span class="fw-semibold text-primary">₱<?= number_format($c['discrepancy_amount'], 2) ?></span>
                                        <div class="text-muted small">
                                            (₱<?= number_format($c['discrepancy_share_per_submeter'], 2) ?> each)
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="btn-group">
                                        <?php if (($c['status'] ?? 'completed') === 'pending_readings'): ?>
                                            <a href="<?= site_url('billing/' . $c['id']) ?>" class="btn btn-warning text-dark btn-sm rounded-pill px-3 shadow-sm fw-semibold">
                                                <i class="bi bi-pencil-square me-1"></i> Enter Readings
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= site_url('billing/' . $c['id']) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm">
                                                View Breakdown
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= site_url('billing/summary/' . $c['id']) ?>" target="_blank" class="btn btn-light btn-sm text-secondary border" title="Print Master Summary">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="d-md-none p-3">
                <div class="row g-3">
                    <?php foreach ($cycles as $c): ?>
                        <div class="col-12">
                            <div class="card border rounded-3 p-3 shadow-none bg-white">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark"><?= esc($c['cycle_name']) ?></h6>
                                        <small class="text-muted"><?= date('M d, Y', strtotime($c['billing_date'])) ?></small>
                                        <?php if (($c['status'] ?? 'completed') === 'pending_readings'): ?>
                                            <div class="mt-1">
                                                <span class="badge bg-warning text-dark rounded-pill px-2 py-1" style="font-size: 0.68rem;">
                                                    <i class="bi bi-clock-history me-1"></i>Readings Pending
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($c['meter_type'] === 'electricity'): ?>
                                        <span class="badge badge-elec"><i class="bi bi-lightning-charge-fill me-1"></i>Elec</span>
                                    <?php else: ?>
                                        <span class="badge badge-water"><i class="bi bi-droplet-fill me-1"></i>Water</span>
                                    <?php endif; ?>
                                </div>

                                <div class="row g-2 py-2 my-1 bg-light rounded text-center small">
                                    <div class="col-6">
                                        <span class="text-muted d-block">Main Bill</span>
                                        <strong class="text-dark fs-6">₱<?= number_format($c['total_amount'], 2) ?></strong>
                                    </div>
                                    <div class="col-6">
                                        <span class="text-muted d-block">Consumption</span>
                                        <strong class="text-dark fs-6"><?= number_format($c['total_consumption'], 2) ?> <?= esc($c['meter_unit']) ?></strong>
                                    </div>
                                    <div class="col-6 border-top pt-1">
                                        <span class="text-muted d-block">Rate</span>
                                        <span>₱<?= number_format($c['effective_rate'], 4) ?></span>
                                    </div>
                                    <div class="col-6 border-top pt-1">
                                        <span class="text-muted d-block">Equal Discrepancy</span>
                                        <?php if (($c['status'] ?? 'completed') === 'pending_readings'): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis">Pending</span>
                                        <?php else: ?>
                                            <span class="text-primary fw-bold">+₱<?= number_format($c['discrepancy_share_per_submeter'], 2) ?> / ea</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-2 mt-1">
                                    <span class="badge bg-secondary-subtle text-secondary border">
                                        <?= $c['submeter_count'] ?> Submeters
                                    </span>
                                    <div class="d-flex gap-2">
                                        <a href="<?= site_url('billing/summary/' . $c['id']) ?>" target="_blank" class="btn btn-outline-secondary btn-sm px-3 rounded-pill" title="Print Summary">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <?php if (($c['status'] ?? 'completed') === 'pending_readings'): ?>
                                            <a href="<?= site_url('billing/' . $c['id']) ?>" class="btn btn-warning text-dark btn-sm px-3 rounded-pill fw-bold shadow-sm">
                                                <i class="bi bi-pencil-square me-1"></i> Enter Readings
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= site_url('billing/' . $c['id']) ?>" class="btn btn-primary-custom btn-sm px-3 rounded-pill">
                                                Breakdown <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination Footer -->
    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div class="card-footer bg-white border-top py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="text-muted small">
                Showing <?= count($cycles) ?> billing cycle(s)
            </span>
            <div>
                <?= $pager->links('default', 'bootstrap5') ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
