<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row align-items-center mb-3 mb-md-4 animate-fade-in">
    <div class="col-md-7">
        <h4 class="fw-bold text-dark mb-0">
            <i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard Overview
        </h4>
        <p class="text-muted small mb-0 d-none d-sm-block">Manage your 1 Electricity and 1 Water main bills and tenant submeter allocations.</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-none d-md-flex flex-wrap justify-content-md-end gap-2">
        <a href="<?= site_url('billing/create/electricity') ?>" class="btn btn-warning text-dark fw-semibold rounded-pill px-3 shadow-sm flex-fill flex-md-grow-0">
            <i class="bi bi-lightning-charge-fill me-1"></i> New Electricity Bill
        </a>
        <a href="<?= site_url('billing/create/water') ?>" class="btn btn-info text-white fw-semibold rounded-pill px-3 shadow-sm flex-fill flex-md-grow-0">
            <i class="bi bi-droplet-fill me-1"></i> New Water Bill
        </a>
    </div>
</div>

<!-- Quick Stat Cards -->
<div class="row g-2 g-md-3 mb-3 mb-md-4 animate-fade-in">
    <div class="col-6 col-lg-4">
        <div class="stat-card shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total Billed</span>
                <h4 class="fw-bold mb-0 text-dark">₱<?= number_format($totalBilled, 2) ?></h4>
                <span class="text-muted small"><?= $totalCycles ?> billing cycles</span>
            </div>
            <div class="stat-icon bg-success-subtle text-success">
                <i class="bi bi-cash-stack"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="stat-card shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Discrepancy Shared</span>
                <h4 class="fw-bold mb-0 text-primary">₱<?= number_format($totalDiscrepancy, 2) ?></h4>
                <span class="text-muted small">Divided equally</span>
            </div>
            <div class="stat-icon bg-primary-subtle text-primary">
                <i class="bi bi-diagram-3-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="stat-card shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Active Submeters</span>
                <h4 class="fw-bold mb-0 text-dark"><?= count($elecSubmeters) + count($waterSubmeters) ?> total</h4>
                <span class="text-muted small"><?= count($elecSubmeters) ?> Electricity &bull; <?= count($waterSubmeters) ?> Water</span>
            </div>
            <div class="stat-icon bg-warning-subtle text-warning">
                <i class="bi bi-pie-chart-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Meters Row (1 Electricity, 1 Water) -->
<h5 class="fw-bold text-dark mb-3 animate-fade-in">
    <i class="bi bi-cpu me-2 text-secondary"></i>Your Mandatory Main Meters
</h5>
<div class="row g-3 mb-4 animate-fade-in">
    <!-- Electricity Main Meter Card -->
    <div class="col-md-6">
        <div class="card card-custom h-100 shadow-sm border-0 border-top border-warning border-4">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-warning-subtle text-warning rounded-circle">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <div>
                            <span class="badge badge-elec mb-1 text-uppercase">Electricity Main Meter</span>
                            <h5 class="fw-bold mb-0 text-dark"><?= esc($elecMeter['name']) ?></h5>
                        </div>
                    </div>
                    <span class="badge bg-light text-muted border">Unit: <?= esc($elecMeter['unit']) ?></span>
                </div>

                <p class="text-muted small mb-3">
                    <?= !empty($elecMeter['account_number']) ? 'Account #: ' . esc($elecMeter['account_number']) : 'No utility account # saved' ?>
                </p>

                <div class="d-flex align-items-center justify-content-between bg-light rounded-3 p-3 mb-3">
                    <div>
                        <span class="text-muted small d-block">Submeters Configured</span>
                        <strong class="fs-5 text-dark"><?= count($elecSubmeters) ?> submeter(s)</strong>
                    </div>
                    <a href="<?= site_url('submeters/electricity') ?>" class="btn btn-outline-warning text-dark btn-sm fw-semibold rounded-pill px-3">
                        Manage <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                    <a href="<?= site_url('billing/create/electricity') ?>" class="btn btn-warning text-dark fw-semibold btn-sm rounded-pill px-3 w-100 shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Create Electricity Bill
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Water Main Meter Card -->
    <div class="col-md-6">
        <div class="card card-custom h-100 shadow-sm border-0 border-top border-info border-4">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-info-subtle text-info rounded-circle">
                            <i class="bi bi-droplet-fill"></i>
                        </div>
                        <div>
                            <span class="badge badge-water mb-1 text-uppercase">Water Main Meter</span>
                            <h5 class="fw-bold mb-0 text-dark"><?= esc($waterMeter['name']) ?></h5>
                        </div>
                    </div>
                    <span class="badge bg-light text-muted border">Unit: <?= esc($waterMeter['unit']) ?></span>
                </div>

                <p class="text-muted small mb-3">
                    <?= !empty($waterMeter['account_number']) ? 'Account #: ' . esc($waterMeter['account_number']) : 'No utility account # saved' ?>
                </p>

                <div class="d-flex align-items-center justify-content-between bg-light rounded-3 p-3 mb-3">
                    <div>
                        <span class="text-muted small d-block">Submeters Configured</span>
                        <strong class="fs-5 text-dark"><?= count($waterSubmeters) ?> submeter(s)</strong>
                    </div>
                    <a href="<?= site_url('submeters/water') ?>" class="btn btn-outline-info text-dark btn-sm fw-semibold rounded-pill px-3">
                        Manage <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                    <a href="<?= site_url('billing/create/water') ?>" class="btn btn-info text-white fw-semibold btn-sm rounded-pill px-3 w-100 shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Create Water Bill
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Billing Cycles -->
<div class="card card-custom shadow-sm border-0 animate-fade-in">
    <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-clock-history me-2 text-primary"></i>Recent Billing Cycles
        </h6>
        <a href="<?= site_url('billing') ?>" class="btn btn-link btn-sm text-decoration-none fw-semibold p-0">
            View All Bills <i class="bi bi-chevron-right"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentCycles)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-receipt-cutoff fs-1 d-block mb-2 text-secondary"></i>
                <h6 class="fw-bold text-dark">No billing cycles yet</h6>
                <p class="small mb-3">Add your submeters and create your first utility billing cycle.</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= site_url('submeters/electricity') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">Add Electricity Submeters</a>
                    <a href="<?= site_url('submeters/water') ?>" class="btn btn-outline-info btn-sm rounded-pill px-3">Add Water Submeters</a>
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
                            <th>Meter Type</th>
                            <th class="text-end">Main Bill Amount</th>
                            <th class="text-end">Main Consumption</th>
                            <th class="text-end">Rate / Unit</th>
                            <th class="text-end">Discrepancy (Shared)</th>
                            <th class="text-center pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentCycles as $c): ?>
                            <tr>
                                <td class="ps-4 fw-medium text-dark">
                                    <?= date('M d, Y', strtotime($c['billing_date'])) ?>
                                </td>
                                <td>
                                    <strong><?= esc($c['cycle_name']) ?></strong>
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
                                    ₱<?= number_format($c['effective_rate'], 4) ?>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-light text-dark border">
                                        ₱<?= number_format($c['discrepancy_amount'], 2) ?>
                                        (<?= number_format($c['discrepancy_consumption'], 2) ?> <?= esc($c['meter_unit']) ?>)
                                    </span>
                                </td>
                                <td class="text-center pe-4">
                                    <a href="<?= site_url('billing/' . $c['id']) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm">
                                        View Breakdown <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards View -->
            <div class="d-md-none p-3">
                <div class="row g-3">
                    <?php foreach ($recentCycles as $c): ?>
                        <div class="col-12">
                            <div class="card border rounded-3 p-3 shadow-none bg-white">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark"><?= esc($c['cycle_name']) ?></h6>
                                        <small class="text-muted"><?= date('M d, Y', strtotime($c['billing_date'])) ?></small>
                                    </div>
                                    <?php if ($c['meter_type'] === 'electricity'): ?>
                                        <span class="badge badge-elec"><i class="bi bi-lightning-charge-fill me-1"></i>Elec</span>
                                    <?php else: ?>
                                        <span class="badge badge-water"><i class="bi bi-droplet-fill me-1"></i>Water</span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex justify-content-between bg-light p-2 rounded small mb-2">
                                    <span>Main: <strong>₱<?= number_format($c['total_amount'], 2) ?></strong> (<?= number_format($c['total_consumption'], 2) ?> <?= esc($c['meter_unit']) ?>)</span>
                                    <span class="text-primary fw-bold">+₱<?= number_format($c['discrepancy_share_per_submeter'], 2) ?> / ea</span>
                                </div>
                                <div class="text-end">
                                    <a href="<?= site_url('billing/' . $c['id']) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                        View Breakdown <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
